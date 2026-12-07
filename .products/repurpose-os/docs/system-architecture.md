# System Architecture — Repurpose OS

## 1. Component map

```
transcript.json ──► plan-repurpose.mjs ──► clip plan CSV
      │                   │                       │
      │                   ▼                       ▼
      │            8 scored clips          24-post schedule CSV
      │                   │
      ▼                   ▼
  SKILL.md (LLM) ──► platform-native rewrites
                     reel · carousel · LinkedIn · X · WhatsApp
                     newsletter · quote card · Hinglish adaptation
```

Two layers, deliberately separated:

| Layer | Runs on | Deterministic | Purpose |
|---|---|---|---|
| Planner | Local Node.js | Yes | Decides **which moments** and **when to post** |
| Skill | Buyer's LLM | No (instructions) | Writes **the words** for each container and applies gates |

The planner is testable and works offline. The skill handles judgement: is this clip actually good, and does the rewrite sound human.

## 2. File contract

### Input — `transcript.json`

| Field | Type | Required | Default | Notes |
|---|---|---|---|---|
| `segments` | array | Yes | — | Ordered, non-overlapping, numeric start/end, non-empty text |
| `segments[].start` | number (sec) | Yes | — | Must be ≥ previous `end` |
| `segments[].end` | number (sec) | Yes | — | Must be > `start` |
| `segments[].text` | string | Yes | — | Spoken text for that segment |
| `title` | string | No | `Untitled` | Used in metadata only |
| `source` | string | No | `unknown` | podcast / webinar / youtube |
| `durationSec` | number | No | last `end` | Enables the end-of-recording score penalty |
| `startDate` | `YYYY-MM-DD` | No | `2026-12-08` | UTC dates |
| `goal` | enum | No | `leads` | `reach` / `leads` / `sales` / `authority` |

### Output — two CSVs

**`<name>.csv` (clips)** — 8 columns:
`clip, start, end, duration_sec, score, title, hook_seed, derivatives`

**`<name>-posts.csv` (schedule)** — 8 columns:
`date, weekday, week, clip, platform, format, hook_seed, cta`

Every cell is quoted; text uses `""` escaping for embedded quotes.

## 3. Algorithms

### Windowing

Segments accumulate into windows until the next segment would push the window past 60 seconds. Windows shorter than 20 seconds are discarded. If no window survives (very short transcript), all segments are joined into one clip so the output is never empty.

### Scoring

```
score = 10
      + min(numbers × 3, 12)
      + (contains "?" ? 4 : 0)
      + min(contrast × 3, 12)
      + min(money × 3, 9)
      + min(story × 2, 8)
      + min(list × 2, 6)
      - min(filler × 2, 8)
      - (within 20s of start/end ? 5 : 0)
```

The score is a **shortlist ranker**, not a quality verdict. It is lexical by design so it is testable, fast and language-tolerant; the skill applies the semantic judgement.

### Selection

Sort by score descending, take 8, re-sort chronologically, number 1–8.

### Scheduling

Walk forward from `startDate`, post only on Monday, Wednesday and Friday, rotate platforms Instagram → LinkedIn → WhatsApp, and advance the clip after every three posts. Stop at `clips × 3` posts.

## 4. Permissions and data flow

| Concern | Implementation |
|---|---|
| Network | None. Imports only `node:fs`, `node:path`, `node:url`. |
| Secrets | None required or stored. |
| Personal data | The product processes a transcript the buyer supplies; it does not collect data independently. |
| File access | Reads the input path, writes the output paths given on the CLI. |
| Skill | Runs inside the buyer's LLM account under that account's terms. |

## 5. Setup

```bash
node --version                                          # 18+
node scripts/plan-repurpose.mjs examples/sample-transcript.json plan.csv
node --test tests/*.test.mjs
```

## 6. Rollback

No runtime state, no database. Delete the generated CSVs and re-run. Nothing is written outside the paths passed on the command line.

## 7. Failure handling

| Failure | Behaviour | User action |
|---|---|---|
| No input path | CLI prints usage, exit 1 | Pass a transcript path |
| Malformed JSON | Node parse error with line/column | Fix the JSON |
| Overlapping segments | `segment N overlaps the previous segment` | Fix timestamps |
| Reversed timestamps | `segment N ends before it starts` | Fix timestamps |
| Empty text | `segment N has no text` | Remove the segment or fill it |
| Fewer than 8 clips | Returns what exists; no padding | Repurpose a longer asset |
| Wrong dates in Excel | Locale import issue | Import as UTF-8, set date column |

## 8. Extension points

- **Change cadence:** edit the weekday check in `planRepurpose`.
- **Add a platform:** add an entry to `PLATFORM_PLAN`; the rotation follows the array length.
- **Change clip limits:** `MIN_CLIP_SEC`, `MAX_CLIP_SEC`, `MAX_CLIPS`.
- **Add a scoring signal:** add a regex and a capped term in `scoreText`; add a test.
- **Custom CTA:** extend `DEFAULT_CTA`; the skill can override it per brief.
