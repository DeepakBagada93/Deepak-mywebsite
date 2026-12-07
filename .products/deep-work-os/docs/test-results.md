# Test Results — Deep Work OS v0.1.0

**Date:** 2026-12-07
**Environment:** macOS, Node.js (ESM)

## 1. Automated Unit Tests

Command:

```bash
cd products/december/deep-work-os
node --test tests/*.test.mjs
```

Result: **9/9 passing, 0 failed, 0 skipped.**

- `sample-week.json produces expected summary and flags` — PASS
- `committed example CSVs match a fresh run byte-for-byte` — PASS
- `output is deterministic and CSV headers stay stable` — PASS
- `rest days receive zero scheduled blocks and missing rest day is flagged` — PASS
- `daily flags trigger at exact thresholds` — PASS
- `recommendedWeekly is capped by 60% of free hours` — PASS
- `renderSummary includes key metrics and flags` — PASS
- `invalid inputs throw descriptive errors` — PASS
- `audit-week.mjs makes no network calls and has no external dependencies` — PASS

## 2. CLI Sample Run

Command:

```bash
node products/december/deep-work-os/scripts/audit-week.mjs products/december/deep-work-os/examples/sample-week.json /tmp/dw-check
```

Result: **PASS** — exited 0, printed summary (`Free hours 19 · actual deep 6 (31.6% of free) · gap 13h`), wrote both CSVs.

## 3. Manual Checks Pending

- 10-input live skill evaluation (`SKILL.md` across 10 real week logs): `not_tested`.
- Public demand test (50+ completions on free 2-Hour Audit post): `not_tested`.
