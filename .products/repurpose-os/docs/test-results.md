# Test Results — Repurpose OS v0.1.0

**Run date:** 2026-12-06
**Environment:** macOS (darwin), Node v25.9.0
**Command:** `node --test tests/*.test.mjs`

## Summary

| Metric | Result |
|---|---:|
| Tests | 15 |
| Passed | 15 |
| Failed | 0 |
| Duration | ~63 ms |
| Clips selected | 8 |
| Posts scheduled | 24 |
| Sample transcript segments | 41 |
| Windows scored | 13 |

## Detail

| ID | Test | Result |
|---|---|---|
| T1 | selects at most 8 clips from the sample transcript | Pass |
| T2 | every clip is 20–60 seconds and inside the recording | Pass |
| T3 | clips are returned in chronological order and do not overlap | Pass |
| T4 | clip titles and hook seeds are present and bounded | Pass |
| T5 | scores are finite, bounded and prefer stronger windows | Pass |
| T6 | schedule has 3 posts per clip on Monday, Wednesday and Friday | Pass |
| T7 | platforms rotate Instagram → LinkedIn → WhatsApp | Pass |
| T8 | each clip supplies exactly three posts before the next clip starts | Pass |
| T9 | the schedule uses the requested start date and goal CTA | Pass |
| T10 | output is deterministic | Pass |
| T11 | CSV files have stable headers and consistent widths | Pass |
| T12 | rejects empty or malformed transcripts | Pass |
| T13 | rejects overlapping segments and reversed timestamps | Pass |
| T14 | short transcripts still produce a usable clip | Pass |
| T15 | the generated example files are in sync with the script | Pass |

## Planner output

```
$ node scripts/plan-repurpose.mjs examples/sample-transcript.json examples/sample-repurpose-plan.csv
Scored 13 windows → 8 clips → 24 scheduled posts
Written: examples/sample-repurpose-plan.csv
Written: examples/sample-repurpose-plan-posts.csv

$ wc -l examples/sample-repurpose-plan*.csv
       9 examples/sample-repurpose-plan.csv
      25 examples/sample-repurpose-plan-posts.csv
```

Clip plan: header + 8 clips. Schedule: header + 24 posts.

## Not yet tested

- Windows and Node 18/20 (only v25.9.0 was executed).
- A real 45-minute transcript from a third-party source (the sample is synthetic but realistic).
- Google Sheets and Notion import (manual M5/M6).
- Skill output against 10 real transcripts (manual §4 of the test plan).
- Mobile CSV readability.
- Rights workflow with a real client recording.

## Verdict

The deterministic layer is verified: validation, windowing, scoring bounds, selection, scheduling, determinism and CSV contracts all pass.

The prose layer is **not verified**. Release state remains `READY FOR OWNER APPROVAL`, not `RELEASE VERIFIED`.
