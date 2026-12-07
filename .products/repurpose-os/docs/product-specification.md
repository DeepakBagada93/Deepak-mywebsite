# Product Specification — Repurpose OS

**Version:** 0.1.0 · **Date:** 2026-12-06 · **Owner:** Deepak Bagada Systems
**Category:** AI OS (skill + deterministic script + SOP pack)
**Status:** build complete, release audit pending

---

## 1. Problem

An Indian creator spends 6–10 hours producing one long asset — a podcast, webinar, YouTube video or workshop — and then publishes it once. The same recording contains eight clips, three carousels, five LinkedIn posts, two WhatsApp broadcasts and a newsletter. Most of it is never used.

The alternatives are both bad:

- **Pay the market rate.** Short-form editing costs ₹1,000–₹3,500 per video; an 8-clip repurposing sprint is quoted at ₹7,999; agency retainers run ₹30,000–₹80,000 per month.
- **Do nothing.** The asset stays on a hard drive, and the creator concludes that long-form "doesn't work" because it did not produce short-term reach.

Missing: a **system** that decides which moments to clip, rewrites each one for its platform, and schedules the month — at near-zero marginal cost.

## 2. Buyer

| Attribute | Definition |
|---|---|
| Who | Podcaster, coach, course creator, YouTuber, webinar-led B2B founder, small content agency |
| Output | At least one long asset per month (20+ minutes) |
| Revenue | ₹50,000–₹5,00,000/month, or an agency with 3–20 clients |
| Team | 0–3 people; no full-time editor |
| Platforms | Instagram Reels + LinkedIn + WhatsApp first; YouTube Shorts and X next |
| Language | English or Hinglish; some buyers need Tamil/Telugu/Bengali adaptation |
| Current state | Records long, posts once, has a folder of unused footage |
| Willingness to pay | ₹499 to test; ₹1,999 for the full system; ₹4,999 for agency use |

## 3. Jobs to be done

1. "Tell me which 8 minutes of my 45-minute podcast are worth posting."
2. "Turn each clip into a reel, a carousel and a LinkedIn post — without copy-pasting."
3. "Keep my voice when you rewrite in Hinglish."
4. "Give me a 30-day schedule so I stop deciding what to post."
5. "Let me run this for clients without the files becoming a mess."

## 4. Scope

### In scope
- Asset audit: is this recording worth repurposing.
- 40 clip triggers, timestamp rules, and a /40 scoring rubric.
- Deterministic planner: transcript → 8 scored clips → 24-post schedule.
- Platform-native rewriting: reel, carousel, LinkedIn, X thread, WhatsApp, newsletter, quote card.
- Hinglish/Indic adaptation rules (rewrite the joke, not the words).
- Caption, hook and thumbnail formulas.
- Batch workflow with time budgets.
- Ten quality gates including a generic-AI blocklist.
- Agency folder structure and approval sheet.

### Out of scope (v0.1.0)
- Transcription (bring a transcript from YouTube, Whisper, Descript or the podcast host).
- Video cutting, caption burn-in, rendering.
- Auto-publishing to any platform.
- Semantic understanding: the scorer is lexical and returns a shortlist, not a verdict.
- Speaker diarisation for multi-host recordings.

## 5. Functional requirements

| ID | Requirement | Acceptance |
|---|---|---|
| F1 | Validate a transcript (segments, timestamps, text) | malformed input throws a named error |
| F2 | Build 20–60 second windows | every returned clip is within bounds |
| F3 | Score windows on numbers, contrast, money, story, lists, filler, position | finite score, top clips outrank weak ones |
| F4 | Return at most 8 clips, chronological, non-overlapping | asserted by test |
| F5 | Produce 3 posts per clip on Mon/Wed/Fri | 24 posts for 8 clips |
| F6 | Rotate Instagram → LinkedIn → WhatsApp | asserted by test |
| F7 | Accept `startDate` and `goal` | dated schedule with the matching CTA |
| F8 | Deterministic output | byte-identical CSVs across runs |
| F9 | Stable CSV headers | 8 columns per row in both files |
| F10 | No network calls | no `fetch`/`http`/`https` imports |

## 6. Non-functional requirements

- **Offline-first:** no account, key, subscription or internet.
- **Fast:** under 1 second for a 45-minute transcript.
- **Portable:** Node 18+ on macOS, Windows and Linux.
- **Readable:** plain CSV and Markdown, editable in Sheets, Excel or Notion.
- **Honest:** no reach or revenue guarantees; every number must come from the transcript.

## 7. Pricing

| Tier | India (INR) | US (USD) | Rights |
|---|---:|---:|---|
| Starter | 499 | 29 | 1 person, 1 asset per month, planner + quick-start |
| Full | 1,999 | 79 | 1 person, unlimited assets, full skill + references + agency SOPs |
| Agency | 4,999 | 199 | 5 seats, 20 client assets per month, white-label notes |

Anchor: the full tier is **₹6,000 cheaper than one ₹7,999 repurposing sprint**, and roughly **one-fortieth of a ₹80,000 monthly retainer**.

## 8. Success metrics (first 60 days)

| Metric | Target | Source |
|---|---:|---|
| Free "transcript → 8 clips" runs | 100 | landing page / DM |
| Free → paid conversion | ≥ 5% | manual count |
| Paid sales | 25 | payment provider |
| Refund rate | < 5% | payment provider |
| Time to first clip plan | < 10 minutes | tutorial test |
| Testimonial with a real client/result | 3 | customer interviews |

## 9. Risks and mitigations

| Risk | Severity | Mitigation |
|---|---|---|
| Output reads like generic AI | High | Human hook library, 60%-rewrite gate, anti-slop blocklist, 10-brief evaluation |
| Buyer expects video editing | High | Explicit "planner + writer, not an editor" in README, listing and onboarding |
| Lexical scorer misses a good moment | Medium | Score is a shortlist; skill mandates reading all 8 and applying the self-contained test |
| Cheap clip tools (Opus, Vizard) | Medium | They cut clips; this rewrites for Indian platforms and languages — the harder half |
| Rights and privacy | Medium | Gate 7 requires ownership, guest consent and anonymised client numbers |
| Price seems high vs ₹99 templates | Medium | Compared against a ₹7,999 sprint and ₹30k–₹80k retainers, not templates |

## 10. Dependencies

- Node.js 18+ (local only).
- A transcript in the documented JSON shape.
- An LLM that reads `SKILL.md`.
- No third-party packages, keys or credentials.

## 11. Acceptance decision

`READY FOR OWNER APPROVAL` requires:
- `node --test tests/*.test.mjs` passing 15/15;
- example CSVs regenerated and in sync (test asserts this);
- tutorial run end-to-end on a clean machine;
- LICENSE, pricing and refund terms owner-approved;
- independent release audit run.

Current state: tests pass; clean-machine test, license approval and audit are pending.
