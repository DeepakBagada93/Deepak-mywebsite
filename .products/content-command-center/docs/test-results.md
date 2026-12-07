# Test Results — Content Command Center v0.1.0

**Run date:** 2026-12-07
**Environment:** macOS (darwin), Node v25.9.0
**Command:** `node --test tests/*.test.mjs`

## Summary

| Metric | Result |
|---|---:|
| Tests | 16 |
| Passed | 16 |
| Failed | 0 |
| Duration | ~64 ms |
| Dependencies installed | 0 |
| Network calls | 0 |
| Files written by tests | 0 (temp dir only) |

## Detail

| ID | Test | Result |
|---|---|---|
| T1 | returns one row per client and separates active from paused | Pass |
| T2 | computes capacity and billable hours per person | Pass |
| T3 | summarises utilisation, headroom and verdict | Pass |
| T4 | computes revenue and blended hourly rate from active clients only | Pass |
| T5 | computes revenue per hour and revenue share per client | Pass |
| T6 | flags concentration above 40 percent | Pass |
| T7 | flags retainers below the hourly floor | Pass |
| T8 | flags payment risk beyond 45 days | Pass |
| T9 | excludes paused clients from demand and revenue but still lists them | Pass |
| T10 | computes per-person load and flags over-capacity | Pass |
| T11 | flags client hours that no allocation covers | Pass |
| T12 | answers whether a prospect fits the current headroom | Pass |
| T13 | rejects malformed workspaces with named errors | Pass |
| T14 | output is deterministic | Pass |
| T15 | CSV files have stable headers and consistent widths | Pass |
| T16 | the generated example files are in sync with the script | Pass |

## Planner output on the sample workspace

```
$ node scripts/plan-capacity.mjs examples/sample-workspace.json capacity-plan
2026-12: 5 active clients · 315h demand of 345.8h billable · 91.1% (tight)
Revenue ₹3,65,000 · blended ₹1159/h · headroom 30.8h
Prospect Rasa Foods: can take now
Prospect Orbit Finance: cannot take now — needs 1 more person or 24.2h of extra capacity
Written: capacity-plan.csv
Written: capacity-plan-team.csv
```

### Client table

| Client | Retainer | Hours | ₹/h | Share | Flags |
|---|---:|---:|---:|---:|---|
| Kaya Skincare | 1,50,000 | 78 | 1,923 | 41.1% | concentration 41.1% |
| Nivaan Realty | 75,000 | 70 | 1,071 | 20.5% | payment risk net 60 |
| Brew & Co | 60,000 | 62 | 968 | 16.4% | — |
| Loom & Loom | 45,000 | 55 | 818 | 12.3% | below floor ₹900/h |
| Tula Tea | 35,000 | 50 | 700 | 9.6% | below floor ₹900/h |
| Sable Studio (paused) | 50,000 | 24 | 2,083 | 0% | paused |

### Team table

| Person | Role | Capacity | Billable | Assigned | Load | Flags |
|---|---|---:|---:|---:|---:|---|
| Priya | Account lead | 160 | 112 | 75 | 67.0% | — |
| Arjun | Editor | 176 | 140.8 | 115 | 81.7% | — |
| Meera | Writer | 124 | 93 | 125 | 134.4% | over capacity |

The three findings the sample is built to demonstrate all appear: a 41.1% concentration risk, two retainers below the ₹900 floor, and one person at 134% while the team average is 91.1%.

## Manual checks completed

| Check | Result |
|---|---|
| No `fetch` / `http` / `https` in `scripts/` | Pass |
| No secrets, tokens or `.env` files | Pass |
| Only `node:*` built-in imports | Pass |
| `SKILL.md` YAML frontmatter parses, description under 500 chars | Pass |
| Gates 4 and 10 marked as stop gates | Pass |
| Tutorial command sequence executes as written | Pass |

## Not yet tested

| Item | Risk | Why it matters |
|---|---|---|
| Skill output on ten real client calls | High | The writing layer is unproven; only the arithmetic is tested |
| Google Sheets / Excel / Notion import | Low | Format is plain quoted CSV, but not verified in each tool |
| Agency with 20+ clients | Low | Performance is trivial; the workflow is untested at that size |
| Non-INR currency | Low | Numbers are unit-agnostic but labels are INR-first |
| DPDP compliance in a buyer's LLM account | Medium | Out of the product's control; stated in LICENSE and COMPATIBILITY |

## Verdict

The deterministic layer is tested and reproducible. The product is **ready for owner approval**, not ready for a claim that it has been independently audited. The manual skill evaluation in `docs/test-plan.md` §4 must be run before any marketing claim about output quality.
