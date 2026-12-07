# Test Plan — Creator Money OS v0.1.0

**Scope:** the deterministic planner (`scripts/quote-deals.mjs`), the CSV contract and the example fixtures. The skill's prose output is non-deterministic and is covered by a separate manual protocol (§4).

## 1. Automated tests

Command: `node --test tests/*.test.mjs`

| ID | What is tested | Method | Pass condition |
|---|---|---|---|
| T1 | One row per deal, identity preserved | generate, inspect | count and fields match input |
| T2 | Commission on cash fee only | fixture with barter | commission ignores barter |
| T3 | GST added on top when registered | fixture, hand-computed | `fee × 18%`, invoice = fee + GST |
| T4 | GST zero when unregistered | fixture | GST 0, invoice = fee |
| T5 | Per-deal GST switch | fixture | `gstApplicable: false` gives 0 GST |
| T6 | 194J threshold at exactly ₹30,000 | two deals summing to 30,000 | no TDS |
| T7 | 194J above the threshold | 30,001 total | 10% on each deal fee |
| T8 | 194J disabled per deal | `tdsSection: none` | 0 TDS, net cash rises |
| T9 | 194R threshold at ₹20,000 | barter exactly 20,000 | no TDS |
| T10 | 194R above ₹20,000 | barter 25,000 | 2,500 TDS and flag |
| T11 | 194R ignores cash fees | fee 5,00,000, barter 0 | 0 194R |
| T12 | Net receivable and net after GST | hand-computed | invoice − commission − TDS − GST |
| T13 | Effective hourly rate | fixture with hours | net after GST ÷ hours |
| T14 | Due date, overdue days, status | as-of date fixture | paid / outstanding / overdue correct |
| T15 | Late fee accrual | 6 and 30 days late | simple interest on fee, per 30-day month |
| T16 | Rights expiry and flags | expired, current, zero months | `rights expired` / `no usage window` |
| T17 | Floor uses fee + barter | two fixtures around the floor | correct flag presence |
| T18 | Brand aggregation | 2 brands, mixed TDS | fees, barter, TDS, outstanding, flags |
| T19 | Validation errors | 11 bad inputs | named error, no output written |
| T20 | ₹20 lakh flag | unregistered + high turnover | warning present in summary |
| T21 | Determinism and CSV integrity | two runs, byte compare | identical bytes, 20 / 11 columns, all quoted |
| T22 | Example files in sync | regenerate, diff | committed CSVs equal fresh output |

(The suite reports 19 test cases because T6/T7, T9/T10 and T21/T22 are grouped into single test functions.)

## 2. Manual checks

| ID | Check | Method | Pass condition |
|---|---|---|---|
| M1 | No network calls | grep for `fetch`, `http`, `https`, `axios` in `scripts/` | none |
| M2 | No secrets | grep for keys, tokens, `.env` | none |
| M3 | No dependencies | inspect imports | only `node:*` built-ins |
| M4 | Tutorial runs | follow `docs/tutorial-guide.md` | completes in under 20 minutes |
| M5 | Sheets import | import both CSVs | numbers parse, INR formatting works |
| M6 | Excel import | open in Excel 365 | no column collapse in en-IN |
| M7 | Skill frontmatter | open `SKILL.md` | YAML parses; description under 500 characters |
| M8 | Stop gates present | read `SKILL.md` §4 | gates 6 and 10 marked stop |
| M9 | Rules version printed | run the planner | `rules 2026-27.1` and the CA note appear |
| M10 | Sample outputs match README | compare console output | identical summary lines |

## 3. Regression rules

- Any change to a TDS threshold, GST rate or late-fee default requires re-running T1–T22, bumping `RULES.version` and updating `references/tds-and-thresholds.md`.
- A new tax section is a new field and a new test, not a comment.
- Any change to CSV headers is a **breaking change**: bump the minor version, update `COMPATIBILITY.md` and the tutorial.
- The example CSVs are generated artefacts; never hand-edit them. T22 will fail.
- Any change to the 194J simplification must be reflected in the README, the specification and the reference, because it changes the estimate.

## 4. Skill evaluation protocol (manual, not yet executed)

1. Collect ten real (consented) creator inputs: five brand DMs or briefs, three contracts, two invoice disputes.
2. Run `SKILL.md` on each with the same prompt.
3. A second reviewer scores each output against `SKILL.md` §4 **without seeing the input**.
4. A CA reviews the tax lines on all ten for accuracy and for the "confirm with your CA" framing.
5. Pass condition: **9 of 10 outputs pass all ten gates**, every number traces to the input, no invented rate or threshold, and no output presents a tax computation as final.

**Status: not executed.** This is the largest untested risk in the product. The automated tests prove the arithmetic against the stated rules; they do not prove the rules are applied to the right facts, and they are not a CA's opinion.

## 5. Out of scope for this version

- GST return filing accuracy.
- 26AS / AIS reconciliation automation.
- Contract enforceability.
- Multi-currency and export documentation.
- Accessibility audit of the CSVs (plain text).
