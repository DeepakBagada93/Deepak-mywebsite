# Repurpose OS

> Turn one long asset into 30 platform-native posts — with clip selection that is scored, not guessed, and a Claude skill that rewrites for each platform instead of copy-pasting.

**Version:** 0.1.0 · **Category:** AI OS (skill + deterministic script) · **Buyer:** podcasters, coaches, YouTubers, webinar-led founders in India

---

## What you get

| Component | File | Purpose |
|---|---|---|
| Operating manual | `skills/repurpose-os/SKILL.md` | Scores clips, rewrites per platform, adapts to Hinglish, gates quality |
| Reference library | `skills/repurpose-os/references/` | Clip rules, derivative matrix, platform grammar, quality gates, language notes |
| Clip planner | `scripts/plan-repurpose.mjs` | Deterministic transcript → 8 scored clips → 24-post schedule |
| Worked example | `examples/sample-transcript.json`, `examples/sample-repurpose-plan.csv`, `examples/sample-repurpose-plan-posts.csv`, `examples/sample-rewrites.md` | A real transcript, its clips, the schedule and full platform rewrites |
| Product docs | `docs/` | Spec, architecture, tutorial, store listing, research, tests, release report |

---

## First successful run (under 3 minutes)

Requires Node.js 18+. No dependencies, no API keys, no network.

```bash
node scripts/plan-repurpose.mjs examples/sample-transcript.json examples/sample-repurpose-plan.csv
```

Expected:

```
Scored 13 windows → 8 clips → 24 scheduled posts
Written: examples/sample-repurpose-plan.csv
Written: examples/sample-repurpose-plan-posts.csv
```

```bash
node --test tests/*.test.mjs
```

---

## How it works

```
transcript.json ──► plan-repurpose.mjs ──► clip plan CSV + 24-post schedule
                              │
                              ▼
                 SKILL.md (LLM) ──► platform-native rewrites:
                                    reel scripts, carousels, LinkedIn posts,
                                    X threads, WhatsApp broadcasts, newsletter sections
```

The script decides **which minutes are worth clipping** and **when to publish**. The skill writes **the words for each platform**. The script is testable; the skill is quality-gated.

---

## What this is not

- Not a video editor. It does not cut, caption or render clips.
- Not a transcription tool. You bring the transcript (from YouTube, Whisper, or your podcast host).
- Not an auto-poster. It plans; you publish.
- Not a guarantee of virality. It removes the "I don't know what to post" problem.

---

## Requirements

- Node.js 18+ for the planner and tests.
- A transcript in the expected JSON shape (see `examples/sample-transcript.json`).
- An LLM that can follow `SKILL.md`.

---

## License

Commercial product by Deepak Bagada Systems. Terms are owner-approval pending — see `LICENSE.md`.
