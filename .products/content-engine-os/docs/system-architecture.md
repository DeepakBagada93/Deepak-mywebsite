# System Architecture — Content Engine OS

## 1. Component map

```
brief.json ─────────────► scripts/generate-calendar.mjs ─────► calendar.csv
   (human edits)                  (deterministic)                │
                                                                 ▼
                                                  Notion database / Google Sheets
                                                                 │
                                                                 ▼
                                       skills/content-engine-os/SKILL.md (LLM)
                                                                 │
                    ┌────────────────────────────────────────────┼────────────────────────────┐
                    ▼                    ▼                       ▼                            ▼
                 hooks (10)         scripts (3)          repurposing map              weekly review
```

Two independent layers:

| Layer | Runs on | Deterministic | Purpose |
|---|---|---|---|
| Generator | Local Node.js | Yes | Decides **when**, **which pillar**, **which format** |
| Skill | Buyer's LLM | No (instructions) | Writes **the words** and applies quality gates |

Separating them means the product still works when the LLM is unavailable, and the calendar can be tested automatically.

## 2. File contract

### Input — `brief.json`

| Field | Type | Required | Default | Notes |
|---|---|---|---|---|
| `niche` | string | Yes | — | Used as a fallback topic |
| `buyer` | string | Recommended | — | Used by the skill, not the generator |
| `promise` | string | Recommended | — | Used by the skill |
| `platforms` | string[] | Yes | — | Must match a key in `DEFAULT_FORMATS` or supply `formats` |
| `language` | string | No | `English` | Passed through to every row |
| `goal` | enum | No | `reach` | `reach` / `leads` / `sales` / `authority` |
| `cadence` | 1–7 | No | `5` | Posts per week |
| `cadenceUpgrade` | 1–7 | No | `cadence` | Optional ramp-up |
| `upgradeAfter` | integer | No | end | Day index after which the upgrade applies |
| `startDate` | `YYYY-MM-DD` | No | `2026-12-08` | UTC dates |
| `days` | 1–366 | No | `90` | Product default is 90 |
| `pillars` | 3 × `{name, weight}` | Yes | — | Weights must total 100 |
| `topics` | string[] | No | `[niche]` | Cycled across publish slots |
| `hooks` | string[] | No | pillar templates | Cycled across publish slots |
| `formats` | string[] | No | per-platform defaults | Overrides platform formats |
| `overlays` | boolean | No | `true` | Disable seasonal tags if needed |

### Output — `calendar.csv`

12 columns, every cell quoted: `date, weekday, week, status, pillar, platform, format, title, hook, cta, overlay, language`.

`status` is one of:
- `publish` — a content slot; all content fields are filled.
- `batch` — the day before the first publish day of the week; production day.
- `rest` — no content; text fields are empty.

## 3. Algorithms

### Publishing schedule

Fixed weekday patterns per cadence (see `CADENCE_PATTERNS`). The upgrade switches the pattern mid-calendar without renumbering weeks.

### Pillar assignment

Smooth weighted round-robin over **publish slots only**, then `breakRuns()` swaps items to eliminate any run of three identical pillars without changing total counts. This keeps the mix close to the declared weights while preventing monotone stretches.

### Overlays

Two maps:
- `FIXED_OVERLAYS` — exact `MM-DD` matches (New Year, Republic Day, FY-end, etc.).
- `MONTH_WINDOWS` — a seasonal label per month.

Anything lunar is deliberately excluded; the skill instructs the buyer to verify those dates.

## 4. Permissions and data flow

| Concern | Implementation |
|---|---|
| Network | None. The generator imports only `node:fs`, `node:path`, `node:url`. |
| Secrets | None required or stored. |
| Personal data | The product processes a business brief only. No customer data. |
| File access | Reads the brief path given on the CLI; writes the CSV path given on the CLI. |
| Skill | Runs inside the buyer's LLM account under that account's terms. |

## 5. Setup

```bash
# no install step
node --version           # must be 18+
node scripts/generate-calendar.mjs examples/sample-brief.json out.csv
node --test tests/*.test.mjs
```

## 6. Rollback

The product has no runtime state and no database. Rollback is:
1. Delete the generated CSV.
2. Restore `brief.json` from version control or a copy.
3. Re-run the generator.

Nothing is written outside the paths passed on the command line.

## 7. Failure handling

| Failure | Behaviour | User action |
|---|---|---|
| Missing brief | CLI prints usage, exit code 1 | Pass a brief path |
| Malformed JSON | Node throws a parse error with line/column | Fix the JSON |
| Invalid weights | Throws `pillar weights must total 100` | Adjust weights |
| Unknown platform | Throws with the platform name and the fix | Add `formats` or rename the platform |
| CSV opens with wrong dates | Locale issue in Excel | Import as UTF-8 and set the date column explicitly |

## 8. Extension points

- **Add a platform:** extend `DEFAULT_FORMATS`.
- **Add an overlay:** add an exact `MM-DD` entry to `FIXED_OVERLAYS`; never add lunar dates.
- **Add a language:** add the label to the brief; the skill handles the copy.
- **Add a pillar:** the generator enforces exactly three; changing this requires a version bump and updated tests.
