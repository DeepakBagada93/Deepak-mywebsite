# Test Results — Content Engine OS v0.1.0

**Run date:** 2026-12-06
**Environment:** macOS (darwin), Node v25.9.0
**Command:** `node --test tests/*.test.mjs`

## Summary

| Metric | Result |
|---|---:|
| Tests | 11 |
| Passed | 11 |
| Failed | 0 |
| Duration | ~65 ms |
| Calendar rows verified | 90 |
| Publish slots verified | 57 |

## Detail

| ID | Test | Result |
|---|---|---|
| T1 | generates exactly 90 sequential days | Pass |
| T2 | publishing respects the cadence, including the mid-calendar upgrade | Pass |
| T3 | pillar mix follows the declared weights | Pass |
| T4 | never repeats the same pillar three times in a row | Pass |
| T5 | platforms rotate in the order declared in the brief | Pass |
| T6 | fixed-date overlays are tagged and lunar dates are not invented | Pass |
| T7 | rest and batch rows carry no content fields | Pass |
| T8 | output is deterministic | Pass |
| T9 | CSV has a stable header and valid row widths | Pass |
| T10 | rejects pillar weights that do not total 100 | Pass |
| T11 | rejects a cadence outside 1–7 | Pass |

## Generator output

```
$ node scripts/generate-calendar.mjs examples/sample-brief.json examples/sample-90-day-calendar.csv
Generated 90 days, 57 publish slots → examples/sample-90-day-calendar.csv
Niche: content systems for Indian creators · Cadence: 4/week · Goal: leads

$ wc -l examples/sample-90-day-calendar.csv
91 examples/sample-90-day-calendar.csv
```

## Not yet tested

- Windows and Node 18/20 (only v25.9.0 was executed).
- Notion and Google Sheets import (manual M4/M5).
- Skill output against 10 briefs (manual §4 of the test plan).
- Mobile CSV readability.
- Listener accessibility of the generated hooks (needs human review).

## Verdict

The deterministic layer is verified. The prose layer is **not verified**. Release state remains `READY FOR OWNER APPROVAL`, not `RELEASE VERIFIED`.
