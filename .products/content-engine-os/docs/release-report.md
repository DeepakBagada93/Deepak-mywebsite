# Release Report — Content Engine OS v0.1.0

**Date:** 2026-12-06
**State:** `READY FOR OWNER APPROVAL` (not released)
**Auditor:** self-check only — independent audit not run

---

## 1. Test evidence

| Check | Command | Result |
|---|---|---|
| Generator runs | `node scripts/generate-calendar.mjs examples/sample-brief.json examples/sample-90-day-calendar.csv` | Pass — "Generated 90 days, 57 publish slots" |
| Unit tests | `node --test tests/*.test.mjs` | Pass — 11/11 on Node v25.9.0 |
| Calendar length | `wc -l examples/sample-90-day-calendar.csv` | 91 lines (header + 90 days) |
| Determinism | test "output is deterministic" | Pass — byte-identical CSV across runs |
| Network use | manual inspection | Pass — no `fetch`, `http`, `https` imports |
| Secrets | manual inspection | Pass — no keys, tokens or credentials in any file |

Test list:

1. generates exactly 90 sequential days
2. publishing respects the cadence, including the mid-calendar upgrade
3. pillar mix follows the declared weights
4. never repeats the same pillar three times in a row
5. platforms rotate in the order declared in the brief
6. fixed-date overlays are tagged and lunar dates are not invented
7. rest and batch rows carry no content fields
8. output is deterministic
9. CSV has a stable header and valid row widths
10. rejects pillar weights that do not total 100
11. rejects a cadence outside 1–7

## 2. Stage states

| Stage | State | Evidence |
|---|---|---|
| Discovery | `completed` | `products/december/idea.md` |
| Research | `completed` | `docs/research-dossier.md` |
| Strategy | `completed` | `docs/product-specification.md` §2–§7 |
| Development | `completed` | `scripts/generate-calendar.mjs`, `skills/content-engine-os/SKILL.md` |
| Quality assurance | `partial` | 11/11 tests pass; skill output not yet tested with 10 real briefs |
| Documentation | `completed` | README, tutorial, architecture, store listing |
| Store listing | `completed` | `docs/store-listing.md` |
| Packaging | `completed` | `dist/content-engine-os-0.1.0.zip` (30 entries) + `FILE-INVENTORY.md`; `audit-package.mjs` 0 failures |
| Release audit | `not_tested` | independent audit not run |

## 3. Known gaps

1. **Skill not evaluated.** `SKILL.md` is written and internally consistent, but has not been run against 10 real briefs with a blind quality review. Until then, treat the writing layer as unproven.
2. **No clean-machine test.** The tutorial was executed in the build environment (Node v25). Windows and Node 18 are untested.
3. **Packaging verified structurally, not functionally.** The zip has 30 safe entries and a SHA-256 inventory, but it has not been extracted and run on a clean machine.
4. **License unapproved.** Commercial terms, refund policy and update window are drafts.
5. **No demand test.** Zero free downloads and zero paid sales. The 3% / 0.8% conversion assumptions in the idea doc are unmeasured.
6. **No independent audit.** Per the factory rules, nothing is `RELEASE VERIFIED` until an independent audit inspects the packaged archive.

## 4. Owner-approval items

- [ ] Approve the license terms and refund windows.
- [ ] Approve INR/USD pricing (₹499 / ₹2,999 / ₹7,999 and $29 / $79 / $149).
- [ ] Approve the "not legal, tax or financial advice" disclaimer wording.
- [ ] Approve the store listing copy, especially the comparison claims ("₹7,999 sprint", "₹30,000–₹80,000 retainer").
- [ ] Decide whether the sample calendar ships with the product or only the brief.
- [ ] Authorise packaging and the independent release audit.

## 5. Recommended next step

1. Run the skill on 10 real briefs (one per niche: CA, D2C, coaching, clinic, wedding, agency, creator, SaaS, real estate, exports).
2. Have a second reviewer score the outputs against `references/quality-gates.md` without seeing the brief.
3. Fix any gate failures, then package.
4. Only then run the independent audit and publish.

## 6. Self-assessment

The generator is solid and testable. The skill is the commercial risk: if its output reads like generic AI copy, the product fails regardless of how good the calendar is. Do not sell the flagship tier until the 10-brief evaluation is done.
