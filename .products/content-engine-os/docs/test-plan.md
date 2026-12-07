# Test Plan — Content Engine OS v0.1.0

**Scope:** the deterministic generator (`scripts/generate-calendar.mjs`) and the CSV contract. The skill's prose output is evaluated manually (see §4) because it is non-deterministic.

## 1. Automated tests

Command: `node --test tests/*.test.mjs`

| ID | What is tested | Method | Pass condition |
|---|---|---|---|
| T1 | Calendar length and date sequence | generate, diff timestamps | 90 rows, +1 day each, no duplicates |
| T2 | Cadence compliance and mid-calendar upgrade | count publishes per week | never above the active cadence, never more than 1 below |
| T3 | Pillar weighting | share of publish rows | each within ±8 percentage points of 40/35/25 |
| T4 | No monotone runs | scan publish pillars | never three identical in a row |
| T5 | Platform rotation | compare to brief order | exact rotation |
| T6 | Overlay correctness | check 1 Jan and 26 Jan | fixed dates tagged; no lunar festival invented |
| T7 | Empty content on rest/batch | field inspection | title, hook, pillar, platform, CTA all empty |
| T8 | Determinism | two runs, byte compare | identical CSV |
| T9 | CSV integrity | custom parser | 12 columns per row, stable header, trailing newline |
| T10 | Invalid weights | assert throws | error contains "total 100" |
| T11 | Invalid cadence | assert throws | error mentions cadence |

## 2. Manual checks

| ID | Check | Method | Pass condition |
|---|---|---|---|
| M1 | No network calls | grep for `fetch`, `http`, `https`, `axios` | none in `scripts/` |
| M2 | No secrets | grep for keys, tokens, `.env` | none |
| M3 | Tutorial runs | follow `docs/tutorial-guide.md` start to finish | completes in under 20 minutes |
| M4 | Notion import | import the CSV into a Notion database | 90 rows, status/pillar filters work |
| M5 | Sheets import | import into Google Sheets | dates parse, filters work |
| M6 | Mobile readability | open the CSV on an Android phone | columns readable, no broken quotes |
| M7 | Skill frontmatter | open `SKILL.md` | YAML parses, description is under 500 chars |

## 3. Regression rules

- Any change to `CADENCE_PATTERNS`, pillar assignment, or overlay maps requires re-running T1–T9.
- Any change to the CSV header is a **breaking change**; bump the minor version and update the tutorial.
- New platforms must add a `DEFAULT_FORMATS` entry and a T5 case.

## 4. Skill evaluation (manual, 10 briefs)

Run the skill on ten briefs (CA firm, D2C, coaching, clinic, wedding vendor, agency, creator, SaaS, real estate, exports). For each output, a second reviewer scores against `references/quality-gates.md` without seeing the brief.

Pass condition: **9/10 outputs pass all 10 gates**, and zero fabricated statistics.

Not yet executed — this is the main quality risk before release.
