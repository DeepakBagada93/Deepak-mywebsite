# Test Plan — Repurpose OS v0.1.0

**Scope:** the deterministic planner (`scripts/plan-repurpose.mjs`) and its two CSV contracts. The skill's prose output is evaluated manually (§4) because it is non-deterministic.

## 1. Automated tests

Command: `node --test tests/*.test.mjs`

| ID | What is tested | Method | Pass condition |
|---|---|---|---|
| T1 | Clip count | generate from sample | exactly 8, numbered 1–8 |
| T2 | Clip duration and bounds | inspect start/end/duration | 20–60s, inside the recording |
| T3 | Chronology and overlap | compare consecutive clips | ascending start, no overlap |
| T4 | Title and hook bounds | length assertions | title ≤73 chars, hook ≤120 chars, 8 derivatives |
| T5 | Score sanity | finite, bounded, top ≥ bottom | finite; 0 < score ≤ 60 |
| T6 | Schedule shape | count and weekday | 3 posts per clip, Mon/Wed/Fri only |
| T7 | Platform rotation | compare order | Instagram → LinkedIn → WhatsApp |
| T8 | Clip rotation | map post to clip | 3 posts per clip, in order |
| T9 | Start date and goal CTA | inspect first post | date ≥ startDate; CTA matches goal |
| T10 | Determinism | two runs, compare CSV | byte-identical |
| T11 | CSV integrity | custom parser | headers stable, 8 columns per row, trailing newline |
| T12 | Empty/malformed input | assert throws | segments error |
| T13 | Overlap/reversed/bad types | assert throws | named errors |
| T14 | Short transcript fallback | 2 segments, 12s | 1 clip, 3 posts, no crash |
| T15 | Example files in sync | regenerate and compare | example CSVs match script output |

## 2. Manual checks

| ID | Check | Method | Pass condition |
|---|---|---|---|
| M1 | No network calls | grep for `fetch`, `http`, `https`, `axios` | none in `scripts/` |
| M2 | No secrets | grep for keys, tokens, `.env` | none |
| M3 | Tutorial runs | follow `docs/tutorial-guide.md` end to end | completes in under 20 minutes |
| M4 | Real transcript | convert a 30–45 minute episode | 5–8 usable clips |
| M5 | Sheets import | import the posts CSV | dates parse, filters work |
| M6 | Notion import | import the posts CSV | database with date/platform selects |
| M7 | Mobile readability | open the CSV on a phone | no broken quotes or truncated columns |
| M8 | Skill frontmatter | open `SKILL.md` | YAML parses, description under 500 chars |

## 3. Regression rules

- Any change to windowing (`MIN_CLIP_SEC`, `MAX_CLIP_SEC`) requires re-running T1–T5.
- Any change to `PLATFORM_PLAN` requires updating T7 and the tutorial.
- Any change to a CSV header is a **breaking change**: bump the minor version and update the tutorial.
- The example CSVs must be regenerated whenever the script changes; T15 enforces this.

## 4. Skill evaluation (manual, 10 transcripts)

Run the skill on ten real recordings across: solo podcast, interview podcast, webinar, YouTube tutorial, workshop, livestream, agency client call, coaching session, D2C founder interview and a Hindi-only episode.

A second reviewer scores each output against `references/quality-gates.md` without seeing the transcript.

Pass condition: **9/10 outputs pass all 10 gates**, and zero fabricated statistics.

Not yet executed — this is the main quality risk before release.
