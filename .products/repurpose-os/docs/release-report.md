# Release Report — Repurpose OS v0.1.0

**Date:** 2026-12-06
**State:** `READY FOR OWNER APPROVAL` (not released)
**Auditor:** self-check only — independent audit not run

---

## 1. Test evidence

| Check | Command | Result |
|---|---|---|
| Planner runs | `node scripts/plan-repurpose.mjs examples/sample-transcript.json examples/sample-repurpose-plan.csv` | Pass — 13 windows → 8 clips → 24 posts |
| Unit tests | `node --test tests/*.test.mjs` | Pass — 15/15 on Node v25.9.0 |
| Clip CSV | `wc -l examples/sample-repurpose-plan.csv` | 9 lines (header + 8 clips) |
| Schedule CSV | `wc -l examples/sample-repurpose-plan-posts.csv` | 25 lines (header + 24 posts) |
| Examples in sync | test T15 | Pass — regenerated output matches committed files |
| Determinism | test T10 | Pass — byte-identical CSVs |
| Network use | manual inspection | Pass — no `fetch`, `http`, `https` imports |
| Secrets | manual inspection | Pass — no keys, tokens or credentials |
| Product validation | `.agent/scripts/validate-product.mjs` | Pass — 0 failures |
| Package audit | `.agent/scripts/audit-package.mjs` | Pass — safe zip entries only |

## 2. Stage states

| Stage | State | Evidence |
|---|---|---|
| Discovery | `completed` | `products/december/idea.md` §2 |
| Research | `completed` | `docs/research-dossier.md` |
| Strategy | `completed` | `docs/product-specification.md` §2–§7 |
| Development | `completed` | `scripts/plan-repurpose.mjs`, `skills/repurpose-os/SKILL.md` |
| Quality assurance | `partial` | 15/15 automated tests; skill not evaluated on 10 real transcripts |
| Documentation | `completed` | README, tutorial, architecture, store listing, worked example |
| Store listing | `completed` | `docs/store-listing.md` |
| Packaging | `completed` | `dist/repurpose-os-0.1.0.zip` + `FILE-INVENTORY.md`; audit 0 failures |
| Release audit | `not_tested` | independent audit not run |

## 3. Known gaps

1. **Skill not evaluated.** `SKILL.md` is written and internally consistent, but has not been run against 10 real transcripts with a blind quality review. The writing layer is the commercial risk.
2. **Sample transcript is synthetic.** It is realistic in tone and signals, but not a third-party recording. Real transcripts may have worse segmentation and no timestamps.
3. **No clean-machine test.** Executed on Node v25.9.0 only; Windows and Node 18 are untested.
4. **Lexical scorer.** It ranks by words, numbers and fillers. It can miss a strong moment with no lexical markers, and it can rank a generic number-heavy window highly. The skill mandates human review of all 8.
5. **License unapproved.** Commercial terms, refund policy and update window are drafts.
6. **No demand test.** Zero free runs and zero paid sales.
7. **No independent audit.** Nothing is `RELEASE VERIFIED` until an independent audit inspects the packaged archive.

## 4. Owner-approval items

- [ ] Approve the license terms, tier limits and refund windows.
- [ ] Approve INR/USD pricing (₹499 / ₹1,999 / ₹4,999 and $29 / $79 / $199).
- [ ] Approve the comparison claims in the store listing ("₹7,999 sprint", "₹30,000–₹80,000 retainer") — confirm they are current.
- [ ] Approve the rights/privacy wording (buyer must own the recording; guests must consent).
- [ ] Decide whether the sample transcript ships with the product (recommended: yes, it makes the first run instant).
- [ ] Authorise packaging and the independent release audit.

## 5. Recommended next step

1. Run the skill on 10 real transcripts (solo podcast, interview, webinar, YouTube, workshop, livestream, agency call, coaching, D2C founder, Hindi-only).
2. Have a second reviewer score the outputs against `references/quality-gates.md` without seeing the transcript.
3. Fix any gate failures, then update the sample pack.
4. Only then run the independent audit and publish.

## 6. Self-assessment

The planner is solid and testable. The risk is the **rewrite layer**: clip tools are commoditising, so the product only wins if the Hinglish/Indic rewrites are visibly better than a generic LLM. Do not sell the Full tier until the 10-transcript evaluation is done.

The second risk is scope confusion. Buyers will assume "repurpose" means "edit my video". The README, listing and onboarding all say "planner and writer, not an editor" — keep that line everywhere.
