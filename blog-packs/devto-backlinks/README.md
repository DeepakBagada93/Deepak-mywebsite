# Dev.to Backlink Syndication Pack — Day 8

Five flagship `deepakbagada.in/journal` posts, converted into Dev.to-ready
markdown with a verified `canonical_url` pointing back to the original.
This is the Day 8 action from `.agent/skills/google-indexing-sentinel`.

## What is in here

| # | Dev.to file | Original journal post | Tags | Words |
|---|---|---|---|---|
| 1 | `pydantic-ai-vs-langgraph-5-benchmark-showdowns-2026.md` | `/journal/pydantic-ai-vs-langgraph-5-benchmark-showdowns-2026` | ai, python, agents, benchmark | 1,189 |
| 2 | `fastmcp-langgraph-multi-agent-swarm-2026.md` | `/journal/fastmcp-langgraph-multi-agent-swarm-2026` | mcp, ai, python, architecture | 1,408 |
| 3 | `why-we-migrated-aws-to-vps-45k-monthly-cut-2026.md` | `/journal/why-we-migrated-aws-to-vps-45k-monthly-cut-2026` | devops, aws, infrastructure, cost | 1,395 |
| 4 | `why-we-killed-kubernetes-microservices-monolith-2026.md` | `/journal/why-we-killed-kubernetes-microservices-monolith-2026` | kubernetes, devops, architecture, monolith | 1,383 |
| 5 | `nextjs-15-image-compression-sub-10ms-webassembly-2026.md` | `/journal/nextjs-15-image-compression-sub-10ms-webassembly-2026` | nextjs, webassembly, javascript, performance | 1,444 |

Every file carries:

- `canonical_url` → the live journal URL (so Google credits your domain, not Dev.to's)
- `published: false` (draft — review then flip)
- 4 tags, a ≤160-char description, and a 1200×630 brand cover
- an author footer linking back to `/journal`

## Publish via API (fast path)

1. Get a key: Dev.to → **Settings → Extensions → DEV API Keys** → *Generate new key*.
2. Export it:

```bash
export DEVTO_API_KEY="your_key_here"
```

3. Dry run first (no network writes):

```bash
python3 .agent/skills/google-indexing-sentinel/scripts/publish_devto.py --all --dry-run
```

4. Publish one as a draft, review it on Dev.to, then flip to live:

```bash
# draft
python3 .agent/skills/google-indexing-sentinel/scripts/publish_devto.py \
  --file blog-packs/devto-backlinks/pydantic-ai-vs-langgraph-5-benchmark-showdowns-2026.md

# live (all 5)
python3 .agent/skills/google-indexing-sentinel/scripts/publish_devto.py --all --publish
```

## Publish by hand (no key)

1. Open <https://dev.to/new>.
2. Paste a file's **entire contents** into the editor — Dev.to auto-fills the
   front matter fields (title, tags, canonical URL, cover).
3. Review the preview, set *Publish* when ready.

## Suggested cadence

Do not dump all five in one hour. Dev.to's feed rewards consistency:

| Day | Post |
|---|---|
| Day 1 | PydanticAI vs LangGraph |
| Day 3 | FastMCP & LangGraph swarm |
| Day 5 | AWS → VPS migration |
| Day 7 | Killed Kubernetes |
| Day 9 | Next.js WebAssembly compression |

After each post goes live, copy the Dev.to URL into the journal post as an
optional "Discuss on Dev.to" line — this closes the link loop and gives
readers a second surface.

## Rebuild / re-audit

```bash
# pull fresh copies from the live site and rebuild the pack
python3 .agent/skills/google-indexing-sentinel/scripts/devto_backlink_builder.py \
  --out blog-packs/devto-backlinks

# validate front matter, canonical URLs, link hygiene, fences, depth
python3 .agent/skills/google-indexing-sentinel/scripts/audit_devto_backlinks.py
```

`audit.json` is written on every run. Exit code 1 means at least one check
failed — fix before publishing.
