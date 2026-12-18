#!/usr/bin/env python3
"""
Dev.to Backlink Publisher (google-indexing-sentinel · Day 8)

Publishes the audited syndication files in blog-packs/devto-backlinks to
Dev.to via the Forem API, carrying canonical_url back to deepakbagada.in.

Setup:
  export DEVTO_API_KEY="your_key"   # dev.to → Settings → Extensions → DEV API Keys

Usage:
  python3 publish_devto.py --dry-run                 # show what would be sent
  python3 publish_devto.py --file path/to/post.md    # publish one (draft)
  python3 publish_devto.py --all --publish           # publish all 5 live

Default is draft (published: false) so you can review on Dev.to first.
"""

from __future__ import annotations

import argparse
import json
import os
import re
import sys
import urllib.error
import urllib.request
from pathlib import Path

API = "https://dev.to/api/articles"
ROOT = Path("blog-packs/devto-backlinks")


def parse(path: Path) -> dict:
    text = path.read_text(encoding="utf-8")
    m = re.match(r"^---\n(.*?)\n---\n(.*)$", text, re.S)
    if not m:
        raise SystemExit(f"FAIL: no front matter in {path}")
    front, body = m.group(1), m.group(2)

    raw: dict[str, str] = {}
    for line in front.splitlines():
        hit = re.match(r"^([a-z_]+):\s*(.*)$", line)
        if hit:
            raw[hit.group(1)] = hit.group(2).strip().strip('"')

    tags = [t.strip().lower() for t in raw.get("tags", "").split(",") if t.strip()][:4]
    return {
        "title": raw.get("title", path.stem),
        "published": raw.get("published", "false").lower() == "true",
        "description": raw.get("description", ""),
        "tags": tags,
        "canonical_url": raw.get("canonical_url", ""),
        "cover_image": raw.get("cover_image", ""),
        "body_markdown": body.strip(),
    }


def post(article: dict, api_key: str) -> dict:
    payload = json.dumps({"article": article}).encode()
    req = urllib.request.Request(
        API,
        data=payload,
        method="POST",
        headers={
            "api-key": api_key,
            "Content-Type": "application/json",
            "Accept": "application/vnd.forem.api-v1+json",
            "User-Agent": "deepakbagada-devto-syndicator",
        },
    )
    try:
        with urllib.request.urlopen(req, timeout=45) as res:
            return json.loads(res.read().decode())
    except urllib.error.HTTPError as e:
        detail = e.read().decode("utf-8", "replace")[:500]
        raise SystemExit(f"FAIL HTTP {e.code}: {detail}")
    except urllib.error.URLError as e:
        raise SystemExit(f"FAIL network: {e.reason}")


def main() -> None:
    ap = argparse.ArgumentParser()
    ap.add_argument("--file")
    ap.add_argument("--all", action="store_true")
    ap.add_argument("--publish", action="store_true", help="publish live instead of draft")
    ap.add_argument("--dry-run", action="store_true")
    args = ap.parse_args()

    if args.file:
        files = [Path(args.file)]
    elif args.all:
        files = sorted(ROOT.glob("*.md"))
    else:
        raise SystemExit("Pass --file <path> or --all")

    api_key = os.environ.get("DEVTO_API_KEY", "")
    if not api_key and not args.dry_run:
        raise SystemExit("FAIL: DEVTO_API_KEY is not set (dev.to → Settings → Extensions → DEV API Keys)")

    for path in files:
        article = parse(path)
        article["published"] = args.publish
        if args.dry_run:
            preview = {k: v for k, v in article.items() if k != "body_markdown"}
            preview["body_chars"] = len(article["body_markdown"])
            print(json.dumps(preview, indent=2, ensure_ascii=False))
            continue
        res = post(article, api_key)
        print(f"OK  {'LIVE' if article['published'] else 'DRAFT'}  {res.get('url')}")


if __name__ == "__main__":
    main()
