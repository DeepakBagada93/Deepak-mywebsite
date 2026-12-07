# Test Plan — Content Command Center v0.1.0

**Scope:** the deterministic planner (`scripts/plan-capacity.mjs`), the CSV contract, and the example fixtures. The skill's prose output is non-deterministic and is covered by a separate manual protocol (§4).

## 1. Automated tests

Command: `node --test tests/*.test.mjs`

| ID | What is tested | Method | Pass condition |
|---|---|---|---|
| T1 | One row per client, active separated from paused | generate, count rows | every client appears exactly once; `status` preserved |
| T2 | Capacity and billable hours per person | hand-computed fixture | `capacity = hoursPerWeek × (workingDays/5) − leaveDays × 8`; `billable = capacity × pct` |
| T3 | Utilisation, headroom and verdict | assert on summary | demand ÷ billable, headroom = billable − demand, verdict band matches |
| T4 | Revenue and blended rate from active clients only | fixture with paused client | paused retainer excluded from both |
| T5 | Revenue per hour and revenue share per client | hand-computed | `retainer / hours`; share of active revenue |
| T6 | Concentration flag above 40% | fixture with a 41.1% client | flag present; single-client workspace not flagged |
| T7 | Floor flag | retainer below `floorRate` | `below floor ₹X/h` present |
| T8 | Payment-risk flag | `paymentDays` 46 vs 45 | flagged above 45, not at 45 |
| T9 | Paused clients excluded from demand but listed | fixture | `paused` flag; zero contribution to demand and revenue |
| T10 | Per-person load and over-capacity | fixture with a 134% person | `over capacity` present; load correct to one decimal |
| T11 | Unallocated client hours | client with hours > allocations | `unallocated Nh` present |
| T12 | Prospect fit against headroom | one fitting, one not | "can take now" / "cannot take now" with shortfall |
| T13 | Malformed workspaces | six bad inputs | each throws a named error; no CSV written |
| T14 | Determinism | two runs, byte compare | identical CSV bytes |
| T15 | CSV integrity | custom parser | stable headers, 11 client columns, 7 team columns, all cells quoted |
| T16 | Example files in sync | regenerate, diff | committed CSVs equal fresh output |

## 2. Manual checks

| ID | Check | Method | Pass condition |
|---|---|---|---|
| M1 | No network calls | grep for `fetch`, `http`, `https`, `axios` in `scripts/` | none |
| M2 | No secrets | grep for keys, tokens, `.env` | none |
| M3 | No dependencies | inspect `package.json` (absent) and imports | only `node:*` built-ins |
| M4 | Tutorial runs | follow `docs/tutorial-guide.md` | completes in under 20 minutes |
| M5 | Sheets import | import both CSVs into Google Sheets | numbers parse, INR formatting works, quoted commas survive |
| M6 | Excel import | open both CSVs in Excel 365 | no column collapse in an en-IN locale |
| M7 | Notion import | import `capacity-plan.csv` as a database | `flags` becomes multi-select, `share_pct` a number |
| M8 | Skill frontmatter | open `SKILL.md` | YAML parses; description under 500 characters |
| M9 | Stop gates present | read `references/quality-gates.md` | gates 4 and 10 marked stop |
| M10 | Naming rule testable | search the client folder for `final` | the gate text tells the reader to do this |

## 3. Regression rules

- Any change to the capacity formula, verdict bands or flag thresholds requires re-running T1–T16 and updating `docs/product-specification.md` §6.
- Any change to CSV headers is a **breaking change**: bump the minor version, update `COMPATIBILITY.md` and the tutorial.
- New flags must add a test and a row in the specification's flag table.
- The example CSVs are generated artefacts; never hand-edit them. T16 will fail.

## 4. Skill evaluation protocol (manual, not yet executed)

The skill's output cannot be asserted by a unit test. The protocol:

1. Collect ten real (consented) agency inputs: five client call transcripts, three WhatsApp threads, two monthly-review notes.
2. Run `SKILL.md` on each with the same prompt.
3. A second reviewer scores each output against `references/quality-gates.md` **without seeing the input**.
4. Pass condition: **9 of 10 outputs pass all ten gates**, every number in the output traces to the input, and no gate-4 or gate-10 stop-gate failure is shipped as "approved".

**Status: not executed.** This is the largest untested risk in the product. The automated tests prove the arithmetic; they say nothing about whether the skill writes a usable brief from a messy call.

## 5. Out of scope for this version

- Load testing (there is no server).
- Multi-currency arithmetic.
- Time-tracking accuracy.
- Accessibility audit of the CSVs (they are plain text).
