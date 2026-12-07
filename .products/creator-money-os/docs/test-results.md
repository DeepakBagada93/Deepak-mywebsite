# Test Results — Creator Money OS v0.1.0

**Run date:** 2026-12-07
**Environment:** macOS (darwin), Node v25.9.0
**Command:** `node --test tests/*.test.mjs`

## Summary

| Metric | Result |
|---|---:|
| Tests | 19 |
| Passed | 19 |
| Failed | 0 |
| Duration | ~73 ms |
| Dependencies installed | 0 |
| Network calls | 0 |
| Files written by tests | 0 (temp dir only) |

## Detail

| # | Test | Result |
|---:|---|---|
| 1 | returns one row per deal and preserves identity fields | Pass |
| 2 | commission is charged on the cash fee only, not on barter | Pass |
| 3 | GST is added on top of the fee when registered, and is zero when not | Pass |
| 4 | GST can be switched off per deal while the creator is registered | Pass |
| 5 | 194J applies only once a brand crosses the ₹30,000 annual threshold | Pass |
| 6 | 194J is skipped when the deal is marked none, even above the threshold | Pass |
| 7 | 194R applies to barter above ₹20,000 per brand per year | Pass |
| 8 | 194R does not apply to cash fees with no barter | Pass |
| 9 | net after GST subtracts commission, TDS and the GST that must be remitted | Pass |
| 10 | effective hourly rate reflects hours worked | Pass |
| 11 | due date, overdue days and status follow the payment terms | Pass |
| 12 | late fee accrues per month of delay at the configured rate | Pass |
| 13 | usage rights expiry is computed and flagged | Pass |
| 14 | floor breach uses total deal value, including barter | Pass |
| 15 | brand summary aggregates fees, barter, TDS and outstanding amounts | Pass |
| 16 | rejects malformed inputs with named errors and never writes partial output | Pass |
| 17 | flags turnover above ₹20 lakh when GST is marked unregistered | Pass |
| 18 | output is deterministic and CSV headers stay stable | Pass |
| 19 | the committed example files match a fresh run | Pass |

## Planner output on the sample deals

```
$ node scripts/quote-deals.mjs examples/sample-deals.json examples/sample-deal-quotes
FY 2026-27 · rules 2026-27.1 · as of 2026-12-07
9 deals across 7 brands · invoiced ₹4,66,100 (fee ₹3,95,000 + GST ₹71,100)
Net after commission and TDS ₹3,03,300 · outstanding ₹2,19,840 · overdue ₹1,61,400
TDS 194J ₹35,500 · TDS 194R on barter ₹2,800 · late fee accrued ₹4,545
Overdue deals 2 (oldest 98d) · below floor 2 · rights expired 1 · no contract 1
Planning aid, not tax advice. Confirm sections and thresholds with your CA.
```

### Deal rows worth reading

| Deal | Fee | Barter | GST | TDS 194J | TDS 194R | Net after GST | Status | Flags |
|---|---:|---:|---:|---:|---:|---:|---|---|
| Kaya D-001 | 75,000 | 0 | 13,500 | 7,500 | 0 | 56,250 | paid, 6d late | TDS 194J |
| Kaya D-003 | 40,000 | 8,000 | 7,200 | 4,000 | 0 | 30,000 | outstanding | TDS 194J |
| Brew & Co D-004 | 18,000 | 28,000 | 3,240 | 0 | 2,800 | 18,000 | outstanding | TDS 194R, below floor |
| Nivaan D-005 | 1,20,000 | 0 | 21,600 | 12,000 | 0 | 84,000 | overdue 23d | TDS 194J, late fee 1,380 |
| Orbit D-009 | 60,000 | 0 | 10,800 | 6,000 | 0 | 45,000 | overdue 98d | TDS 194J, late fee 2,940 |

### Brand summary

| Brand | Deals | Fees | Barter | TDS 194J | TDS 194R | Flags |
|---|---:|---:|---:|---:|---:|---|
| Kaya Skincare | 3 | 1,40,000 | 8,000 | 14,000 | 0 | 194J crossed, outstanding |
| Nivaan Realty | 1 | 1,20,000 | 0 | 12,000 | 0 | 194J crossed, overdue |
| Orbit Finance | 1 | 60,000 | 0 | 6,000 | 0 | 194J crossed, overdue |
| Sable Studio | 1 | 35,000 | 0 | 3,500 | 0 | 194J crossed, rights expired, no contract |
| Loom & Loom | 1 | 22,000 | 0 | 0 | 0 | — |
| Brew & Co | 1 | 18,000 | 28,000 | 0 | 2,800 | 194R crossed, outstanding |
| Tula Tea | 1 | 0 | 12,000 | 0 | 0 | — |

The sample is built to demonstrate five findings, and all five appear: a ₹75,000 fee that pays ₹56,250, a barter deal with a 194R liability and almost no cash, a 98-day overdue invoice, an expired usage window with no contract, and two below-floor deals.

## Manual checks completed

| Check | Result |
|---|---|
| No `fetch` / `http` / `https` in `scripts/` | Pass |
| No secrets, tokens or `.env` files | Pass |
| Only `node:*` built-in imports | Pass |
| `SKILL.md` YAML frontmatter parses, description under 500 chars | Pass |
| Gates 6 and 10 marked as stop gates | Pass |
| Rules version and CA note printed on every run | Pass |
| README console output matches the actual run | Pass |

## Not yet tested

| Item | Risk | Why it matters |
|---|---|---|
| CA review of tax wording and the 194J simplification | High | The arithmetic is tested; the legal position is not |
| Skill output on ten real brand deals | High | The writing layer is unproven |
| GST portal / 26AS reconciliation | Medium | Explicitly out of scope, but buyers will ask |
| Barter valuation in practice | Medium | The planner trusts the entered value |
| Google Sheets / Excel import | Low | Plain quoted CSV, not verified in each tool |
| Section 393 citation after 1 April 2026 | Medium | The product flags it, but the final citation needs a CA |

## Verdict

The deterministic layer is tested and reproducible. The product is **ready for owner approval**, not ready for a claim that it has been independently audited or CA-reviewed. The manual skill evaluation and the CA review in `docs/test-plan.md` §4 must be run before any marketing claim about tax accuracy.
