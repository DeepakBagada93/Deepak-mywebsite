#!/usr/bin/env python3
"""
Dev.to Backlink Pack Auditor (google-indexing-sentinel · Day 8)

Validates every syndication file in blog-packs/devto-backlinks:
  - front matter completeness (title, published, description, tags, canonical_url)
  - canonical_url matches the source journal post
  - zero relative internal links
  - zero leftover page-chrome HTML
  - balanced fenced code blocks
  - minimum content depth

Exit code 0 = all PASS, 1 = at least one FAIL.
"""

from __future__ import annotations

import json
import re
import sys
from pathlib import Path

ROOT = Path("blog-packs/devto-backlinks")
SITE = "https://deepakbagada.in"
REQUIRED_KEYS = ["title", "published", "description", "tags", "canonical_url"]


def audit(path: Path) -> list[tuple[str, bool, str]]:
    text = path.read_text(encoding="utf-8")
    checks: list[tuple[str, bool, str]] = []

    # Front matter
    m = re.match(r"^---\n(.*?)\n---\n(.*)$", text, re.S)
    if not m:
        return [("front-matter", False, "missing YAML front matter block")]
    front, body = m.group(1), m.group(2)
    fields = dict(
        re.match(r"^([a-z_]+):\s*(.*)$", line).groups()
        for line in front.splitlines()
        if re.match(r"^[a-z_]+:\s*", line)
    )
    for key in REQUIRED_KEYS:
        checks.append((f"fm-{key}", key in fields, f"{key} present"))
    checks.append(
        (
            "fm-tags-count",
            1 <= len([t for t in fields.get("tags", "").split(",") if t.strip()]) <= 4,
            "1-4 tags",
        )
    )
    title = fields.get("title", "").strip().strip('"')
    checks.append(("fm-title-len", len(title) <= 128, f"title {len(title)}/128 chars"))

    # Canonical points at the matching journal URL
    slug = path.stem
    canonical = fields.get("canonical_url", "").strip().strip('"')
    checks.append(
        (
            "canonical-url",
            canonical == f"{SITE}/journal/{slug}",
            f"canonical -> {canonical or 'MISSING'}",
        )
    )

    # Link hygiene: no relative links, no /public/ leakage
    prose = re.sub(r"^```.*?^```", "", body, flags=re.S | re.M)
    rel = re.findall(r"\]\((/(?!/)[^)]*)\)", prose) + re.findall(
        r'(?:href|src)="(/[^"]*)"', prose
    )
    checks.append(("no-relative-links", not rel, f"{len(rel)} relative link(s)"))
    checks.append(("no-public-path", "/public/" not in prose, "no /public/ paths"))

    # Leftover page chrome (outside code samples)
    junk = re.findall(
        r"</?(?:div|section|span|button|form|input|nav|aside)[\s>]", prose
    )
    checks.append(("no-page-chrome", not junk, f"{len(junk)} leftover HTML tag(s)"))
    checks.append(("no-empty-comment", "<!-- -->" not in body, "no empty HTML comments"))

    # Code fences balanced
    fences = len(re.findall(r"^```", body, re.M))
    checks.append(("balanced-fences", fences % 2 == 0, f"{fences} fence markers"))

    # Depth + outbound authority
    words = len(re.findall(r"\b[\w'-]+\b", body))
    checks.append(("min-words", words >= 600, f"{words} words"))
    checks.append(
        (
            "journal-link",
            f"{SITE}/journal" in body,
            "links back to the journal hub",
        )
    )
    return checks


def main() -> None:
    files = sorted(p for p in ROOT.glob("*.md") if p.name != "README.md")
    if not files:
        print(f"FAIL: no markdown files in {ROOT}")
        sys.exit(1)

    total_fail = 0
    report = []
    for path in files:
        checks = audit(path)
        failed = [c for c in checks if not c[1]]
        total_fail += len(failed)
        report.append({"file": path.name, "checks": len(checks), "failed": len(failed)})
        status = "PASS" if not failed else "FAIL"
        print(f"{status}  {path.name}")
        for name, ok, detail in checks:
            if not ok:
                print(f"      x {name}: {detail}")

    (ROOT / "audit.json").write_text(json.dumps(report, indent=2), encoding="utf-8")
    print(f"\n{len(files)} files · {total_fail} failed check(s)")
    sys.exit(1 if total_fail else 0)


if __name__ == "__main__":
    main()
