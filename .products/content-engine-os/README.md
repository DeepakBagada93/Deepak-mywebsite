# Content Engine OS

> A 90-day content operating system for Indian solo creators and founder-led brands: positioning → pillars → calendar → scripts → repurposing → weekly review, with a Claude skill and a deterministic calendar generator.

**Version:** 0.1.0 · **Category:** AI OS (workspace + skill + script) · **Buyer:** solo creators, consultants, founder-led brands in India

---

## What you get

| Component | File | Purpose |
|---|---|---|
| Operating manual | `skills/content-engine-os/SKILL.md` | The Claude skill that turns a brief into a calendar, hooks, scripts and captions |
| Reference library | `skills/content-engine-os/references/` | Pillars, 60 hooks, platform formats, India calendar, quality gates |
| Calendar generator | `scripts/generate-calendar.mjs` | Deterministic 90-day calendar from a JSON brief (no API key, no dependencies) |
| Worked example | `examples/sample-brief.json`, `examples/sample-90-day-calendar.csv` | A real brief and its generated calendar |
| Product docs | `docs/` | Specification, architecture, tutorial, store listing, research, release report |

---

## First successful run (under 5 minutes)

Requires Node.js 18 or newer. No `npm install`, no API keys.

```bash
# 1. Generate a 90-day calendar from the sample brief
node scripts/generate-calendar.mjs examples/sample-brief.json calendar.csv

# 2. Check it
head -5 calendar.csv
wc -l calendar.csv        # 91 lines = header + 90 days
```

Expected output: a CSV with one row per day, `status` set to `publish`, `batch` or `rest`, and India seasonal overlays applied.

```bash
# 3. Run the tests
node --test tests/*.test.mjs
```

To use your own brief, copy `examples/sample-brief.json`, edit the fields, and re-run. Then open `skills/content-engine-os/SKILL.md` in Claude (or paste it into any LLM) and ask it to turn the brief into scripts and captions.

---

## How it fits together

```
brief.json ──► generate-calendar.mjs ──► calendar.csv ──► Notion / Google Sheets
                                              │
                                              ▼
                              SKILL.md (Claude) ──► hooks, scripts, captions,
                                                    repurposing map, weekly review
```

The generator decides **when** and **what pillar/format**; the skill writes **the actual words**. Neither needs an integration, an account, or a paid API.

---

## What this is not

- Not a scheduler. It does not post to Instagram, LinkedIn or YouTube.
- Not an analytics tool. The weekly review is a manual 15-minute scorecard.
- Not a guarantee of reach. It removes the blank page; it does not promise virality.
- Not a replacement for taste. Every output must pass the quality gates in `references/quality-gates.md`.

---

## Requirements

- Node.js 18+ (only for the generator and tests)
- A Notion or Google Sheets workspace (free tiers are enough)
- An LLM that can follow a `SKILL.md` (Claude, ChatGPT, Gemini, Cursor, or any agent that reads markdown)

---

## License

Commercial product by Deepak Bagada Systems. Terms are owner-approval pending — see `LICENSE.md`. Do not redistribute before approval.
