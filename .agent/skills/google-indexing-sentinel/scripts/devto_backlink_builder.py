#!/usr/bin/env python3
"""
Dev.to Backlink Syndication Builder (google-indexing-sentinel · Day 8)

Pulls a live deepakbagada.in journal article, extracts the article body,
converts it to GitHub-flavoured Markdown, absolutises every internal link,
and emits a Dev.to-ready markdown file with a canonical_url pointing back
to the original journal post.

Usage:
  python3 devto_backlink_builder.py --out blog-packs/devto-backlinks
"""

from __future__ import annotations

import argparse
import html
import json
import re
import subprocess
import sys
import urllib.request
from html.parser import HTMLParser
from pathlib import Path

SITE = "https://deepakbagada.in"

# 5 flagship journal posts chosen for the Dev.to developer audience.
POSTS = [
    {
        "slug": "pydantic-ai-vs-langgraph-5-benchmark-showdowns-2026",
        "tags": ["ai", "python", "agents", "benchmark"],
        "description": "PydanticAI vs LangGraph benchmarked across 10,000 runs: schema validation, cold starts, cyclic graphs, checkpointing and P95 latency.",
    },
    {
        "slug": "fastmcp-langgraph-multi-agent-swarm-2026",
        "tags": ["mcp", "ai", "python", "architecture"],
        "description": "A production blueprint for wiring FastMCP tool servers into a LangGraph 7-agent swarm, with queues, retries and a hard stop at the human checkpoint.",
    },
    {
        "slug": "why-we-migrated-aws-to-vps-45k-monthly-cut-2026",
        "tags": ["devops", "aws", "infrastructure", "cost"],
        "description": "The exact migration that cut our AWS bill by 45,000 rupees a month: what moved, what broke, and the numbers behind the decision.",
    },
    {
        "slug": "why-we-killed-kubernetes-microservices-monolith-2026",
        "tags": ["kubernetes", "devops", "architecture", "monolith"],
        "description": "Why a paying client's Kubernetes microservice stack was replaced with a single Laravel monolith, and what it saved every month.",
    },
    {
        "slug": "nextjs-15-image-compression-sub-10ms-webassembly-2026",
        "tags": ["nextjs", "webassembly", "javascript", "performance"],
        "description": "Client-side image compression that finishes in under 10ms using WebAssembly inside Next.js 15, with no upload round trip and no server cost.",
    },
]

BANNED_TAGS = set()


class BodyExtractor(HTMLParser):
    """Collect inner HTML of <div class="article__body"> with depth tracking."""

    def __init__(self) -> None:
        super().__init__(convert_charrefs=False)
        self.depth = 0
        self.capturing = False
        self.chunks: list[str] = []

    def handle_starttag(self, tag, attrs):
        if not self.capturing:
            if tag == "div" and any(
                k == "class" and "article__body" in (v or "") for k, v in attrs
            ):
                self.capturing = True
                self.depth = 1
            return
        if tag == "div":
            self.depth += 1
        self.chunks.append(self.get_starttag_text())

    def handle_startendtag(self, tag, attrs):
        if self.capturing:
            self.chunks.append(self.get_starttag_text())

    def handle_endtag(self, tag):
        if not self.capturing:
            return
        if tag == "div":
            self.depth -= 1
            if self.depth == 0:
                self.capturing = False
                return
        self.chunks.append(f"</{tag}>")

    def handle_data(self, data):
        if self.capturing:
            self.chunks.append(data)

    def handle_entityref(self, name):
        if self.capturing:
            self.chunks.append(f"&{name};")

    def handle_charref(self, name):
        if self.capturing:
            self.chunks.append(f"&#{name};")


def fetch(url: str) -> str:
    req = urllib.request.Request(url, headers={"User-Agent": "Mozilla/5.0 devto-backlink-builder"})
    with urllib.request.urlopen(req, timeout=30) as res:
        if res.status != 200:
            raise SystemExit(f"FAIL preflight: {url} -> HTTP {res.status}")
        return res.read().decode("utf-8", "replace")


def extract_meta(page: str) -> dict:
    out = {}
    m = re.search(r"<title>(.*?)</title>", page, re.S)
    if m:
        out["title"] = html.unescape(re.sub(r"\s+", " ", m.group(1)).strip())
    m = re.search(r'<meta name="description" content="(.*?)"', page, re.S)
    if m:
        out["description"] = html.unescape(m.group(1)).strip()
    m = re.search(r'"datePublished":"([^"]+)"', page)
    if m:
        out["published"] = m.group(1)
    m = re.search(r'<span class="ep-journal-card__cat">(.*?)</span>', page, re.S)
    if m:
        out["category"] = html.unescape(m.group(1)).strip()
    return out


def html_to_markdown(body_html: str) -> str:
    proc = subprocess.run(
        ["pandoc", "-f", "html", "-t", "gfm", "--wrap=none"],
        input=body_html,
        capture_output=True,
        text=True,
    )
    if proc.returncode != 0:
        raise SystemExit(f"pandoc failed: {proc.stderr}")
    return proc.stdout


def absolutise(md: str) -> str:
    # href="/x" and src="/x" -> absolute site URLs
    md = re.sub(r'(\]\(\s*)/(?!/)', rf"\1{SITE}/", md)
    md = re.sub(r'(src=")/(?!/)', rf"\1{SITE}/", md)
    md = re.sub(r'(href=")/(?!/)', rf"\1{SITE}/", md)
    # Drop leftover raw-html wrappers that Dev.to would sanitize away
    md = re.sub(r"</?div[^>]*>\n?", "", md)
    md = re.sub(r"</?section[^>]*>\n?", "", md)
    # Dev.to niceties: no empty HTML comments, clean fences, tidy rules.
    md = re.sub(r"^\s*<!--\s*-->\s*$\n?", "", md, flags=re.M)
    md = re.sub(r"^```\s+(mermaid|python|javascript|typescript|bash|json|sql|php|yaml|text)$", r"```\1", md, flags=re.M)
    md = re.sub(r"^-{20,}$", "---", md, flags=re.M)
    return md.strip()


def clean_body(md: str, title: str) -> str:
    lines = md.splitlines()
    # Remove the duplicated leading H1 that the site body repeats.
    for i, line in enumerate(lines[:5]):
        if line.startswith("# "):
            lines.pop(i)
            break
    md = "\n".join(lines).strip()
    # Collapse 3+ blank lines
    md = re.sub(r"\n{3,}", "\n\n", md)
    return md


def yaml_value(value: str) -> str:
    return json.dumps(value, ensure_ascii=False)


def build_post(meta: dict, body: str, canonical: str, tags: list[str], description: str) -> str:
    title = meta.get("title") or canonical.rsplit("/", 1)[-1]
    # Dev.to caps titles at 128 chars; trim on word boundary if needed.
    if len(title) > 128:
        title = title[:125].rsplit(" ", 1)[0] + "..."
    tags = [t.lower().replace(" ", "") for t in tags][:4]
    front = [
        "---",
        f"title: {yaml_value(title)}",
        f"published: false",
        f"description: {yaml_value(description)}",
        f"tags: {', '.join(tags)}",
        f"canonical_url: {canonical}",
        "cover_image: https://deepakbagada.in/images/og-cover.jpg",
        "---",
        "",
    ]
    footer = (
        "\n\n---\n\n"
        f"_Originally published on [deepakbagada.in]({canonical}) — I build AI agents and "
        "high-performance web systems from Junagadh, Gujarat. "
        "More engineering write-ups at [deepakbagada.in/journal](https://deepakbagada.in/journal)._\n"
    )
    return "\n".join(front) + body.strip() + footer


def main() -> None:
    ap = argparse.ArgumentParser()
    ap.add_argument("--out", default="blog-packs/devto-backlinks")
    args = ap.parse_args()

    outdir = Path(args.out)
    outdir.mkdir(parents=True, exist_ok=True)
    manifest = []

    for post in POSTS:
        slug = post["slug"]
        url = f"{SITE}/journal/{slug}"
        page = fetch(url)
        meta = extract_meta(page)

        parser = BodyExtractor()
        parser.feed(page)
        if not parser.chunks:
            raise SystemExit(f"FAIL: could not find .article__body on {url}")

        raw_html = "".join(parser.chunks)
        raw_html = re.sub(r'(href|src)="/', rf'\1="{SITE}/', raw_html)
        raw_html = re.sub(r"<script.*?</script>", "", raw_html, flags=re.S)
        raw_html = re.sub(r"<style.*?</style>", "", raw_html, flags=re.S)
        # Force fenced code blocks for pre blocks that carry no language class.
        raw_html = re.sub(r"<pre><code>", '<pre><code class="language-text">', raw_html)

        md = html_to_markdown(raw_html)
        md = absolutise(md)
        md = clean_body(md, meta.get("title", ""))

        description = post["description"]
        if len(description) > 160:
            description = description[:157].rsplit(" ", 1)[0] + "..."

        doc = build_post(meta, md, url, post["tags"], description)
        path = outdir / f"{slug}.md"
        path.write_text(doc, encoding="utf-8")

        words = len(re.findall(r"\b[\w'-]+\b", md))
        manifest.append(
            {
                "slug": slug,
                "file": str(path),
                "canonical_url": url,
                "title": meta.get("title"),
                "words": words,
                "chars": len(md),
            }
        )
        print(f"OK  {slug}  ({words} words, {len(md)} chars) -> {path}")

    (outdir / "manifest.json").write_text(json.dumps(manifest, indent=2), encoding="utf-8")
    print(f"\nBuilt {len(manifest)} Dev.to backlink posts in {outdir}")


if __name__ == "__main__":
    main()
