# Test Plan — Deep Work OS v0.1.0

## 1. Scope

Verify the deterministic time auditor (`scripts/audit-week.mjs`), example data sync, input validation boundaries, offline safety, skill frontmatter, and customer archive integrity.

## 2. Automated Unit Tests (`tests/test-week-audit.test.mjs`)

| # | Case | Expected Result |
|---|---|---|
| 1 | Sample week analysis | Matches exact `freeHours` (19), `deepHours` (6), `utilisation` (31.6), `avgSleep` (6.9), `fragmentation` (37), `bestWindow` (morning), `sessionsPerWeek` (7) |
| 2 | Example CSV sync | Fresh run matches committed `examples/sample-week-audit.csv` and `sample-week-audit-plan.csv` byte-for-byte |
| 3 | Determinism & headers | Repeated runs are deep-equal; CSV headers match schema |
| 4 | Rest day & block cap | `restDay: true` receives 0 blocks; non-rest days capped at 2 blocks; missing rest day raises `no rest day` flag |
| 5 | Boundary flags | `sleep < target - 0.5`, `meetingShare > 0.4`, `screen > 3`, `free < 0` all trigger exact flags |
| 6 | Capacity cap | `recommendedWeekly` is capped at `60%` of `freeHours` |
| 7 | Summary rendering | `renderSummary` formats key metrics and flags |
| 8 | Invalid inputs | Bad dates, duplicate dates, `committed > awake`, `meetingsHours > jobHours`, bad `peakWindow`, empty `days` throw errors |
| 9 | Offline & zero-dep | No `fetch`, `http`, `https`, or non-`node:` imports in `scripts/audit-week.mjs` |

## 3. Repository & Package Gates

- `node .agent/scripts/validate-product.mjs products/december/deep-work-os` → 0 failures.
- `node .agent/scripts/audit-package.mjs products/december/deep-work-os` → 0 failures.

## 4. Manual Evaluation (Before Public Launch)

- Run `SKILL.md` on 10 real Indian professional week logs (IT engineer, MBA aspirant, agency freelancer, etc.) and verify output specificity and Hinglish/India-context accuracy.
- Verify Sheets and Notion CSV import formatting.
