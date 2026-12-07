# Creator Money OS

> A brand-deal money system for Indian creators: quote in components → summarise the contract → raise a GST invoice → track TDS 194J / 194R and the ₹20 lakh threshold → disclose correctly → chase on a dated ladder.

**Version:** 0.1.0 · **Category:** AI OS (skill + deterministic planner + SOP pack) · **Buyer:** creators earning ₹50,000+/month from brand deals, plus their managers and small talent agencies

---

## The problem it solves

Indian creators are paid like freelancers and run like amateurs, and the paperwork punishes that:

- a ₹75,000 Reel is quoted as one number, with 12 months of paid usage buried inside it,
- the contract says "perpetual, worldwide, all media" and nobody priced it,
- the brand deducts 10% TDS and the creator treats the reduced bank credit as income,
- GST is charged before registration, or not charged after crossing ₹20 lakh,
- the barter hamper is never logged, so the 194R threshold appears from nowhere,
- `#ad` sits under 25 hashtags, or is missing,
- the invoice is 90 days late and the creator is still delivering.

None of these is a talent problem. They are money problems, and each one is a document or a number.

Creator Money OS is the system that makes the deal **quoted, contracted, invoiced and collected**. It is not accounting software and it is not tax advice. It prepares the documents and the numbers, and it says "confirm with your CA" where the law requires a human.

---

## What you get

| Component | File | Purpose |
|---|---|---|
| Operating manual | `skills/creator-money-os/SKILL.md` | Turns a brand DM into a quote, contract summary, invoice, disclosure line and payment message |
| Rate card reference | `references/rate-card.md` | Component pricing: production, usage, exclusivity, rush; the floor formula |
| Contract pack | `references/contract-pack.md` | Twelve clauses, red flags, a deal-summary template |
| Invoice and GST | `references/invoice-and-gst.md` | Valid tax invoice fields, threshold, SAC, export caveat |
| TDS and thresholds | `references/tds-and-thresholds.md` | 194J / 194R, formulas, barter valuation, annual close |
| Disclosure checklist | `references/disclosure-checklist.md` | ASCI and platform labels, per-format gate |
| Late-payment ladder | `references/late-payment-ladder.md` | Day 7 / 15 / 30 / 45 / 60 messages and legal routes |
| Deal planner | `scripts/quote-deals.mjs` | Deterministic payout, TDS, GST, late fee, rights expiry and brand-threshold tracker |
| Worked example | `examples/sample-deals.json` + two CSVs | 9 deals across 7 brands, including barter, overdue and expired rights |
| Product docs | `docs/` | Specification, architecture, tutorial, listing, research, test plan, results, release report |

---

## First successful run (under 3 minutes)

Requires Node.js 18 or newer. No `npm install`, no API keys.

```bash
node scripts/quote-deals.mjs examples/sample-deals.json examples/sample-deal-quotes
```

Expected console summary:

```text
FY 2026-27 · rules 2026-27.1 · as of 2026-12-07
9 deals across 7 brands · invoiced ₹4,66,100 (fee ₹3,95,000 + GST ₹71,100)
Net after commission and TDS ₹3,03,300 · outstanding ₹2,19,840 · overdue ₹1,61,400
TDS 194J ₹35,500 · TDS 194R on barter ₹2,800 · late fee accrued ₹4,545
Overdue deals 2 (oldest 98d) · below floor 2 · rights expired 1 · no contract 1
Planning aid, not tax advice. Confirm sections and thresholds with your CA.
```

```bash
node --test tests/*.test.mjs
```

Then open `skills/creator-money-os/SKILL.md` in Claude (or any LLM) and give it a real brand DM or brief.

---

## How it fits together

```
brand DM / brief
      │
      ▼
 SKILL.md ──► quote (components) ──► contract summary ──► invoice draft
      │                                                        │
      │                                        deals.json ───► quote-deals.mjs
      │                                                        │
      │                                     deal-quotes.csv + brands.csv
      ▼                                                        │
 disclosure line ──► publish ──► payment ladder ──► annual brand statement
```

The skill writes the documents. The planner does the arithmetic that creators get wrong at 11pm: commission, TDS, GST set-aside, net cash, effective hourly, overdue days, rights expiry.

---

## What the planner checks

| Signal | Rule | Why it matters |
|---|---|---|
| Commission | fee × commission % | The manager's cut is on the cash fee, not on barter |
| GST | 18% on the fee when registered | GST is collected, not earned; it must be set aside |
| TDS 194J | 10% once a brand crosses ₹30,000 in the FY | The bank credit is not the fee |
| TDS 194R | 10% on barter above ₹20,000 | Free product is a benefit, not a gift |
| Net cash | invoice − commission − TDS − GST | The only number the creator can spend |
| Effective hourly | net cash ÷ hours | Shows when a "good" deal is a discount |
| Floor breach | total deal value < format floor | Catches the ₹22,000 Reel that took 12 hours |
| Overdue days and late fee | due date vs as-of date | Turns "they're late" into a number |
| Rights expiry | invoice date + usage months | Stops the brand using the asset after the window |
| Brand thresholds | annual fees and barter per brand | The alert that prevents a TDS surprise |

---

## The ten gates

Every output passes ten gates before it leaves the skill: quoted not guessed, components separated, floor stated, contract summarised, invoice valid, tax labelled, disclosure explicit, cash math shown, ladder dated, no invented rule.

Gates 6 (tax labelled) and 10 (no invented rule) are **stop gates**. A confident wrong tax number is the most expensive sentence this product can write.

---

## Honest limits

- **Not tax advice.** Every TDS and GST figure is a planning estimate with a rules version and a date. The CA decides.
- **Not legal advice.** The contract pack is a summarising and negotiating aid, not a drafted agreement.
- **The 194J threshold is applied conservatively.** The planner deducts 10% on every deal once a brand crosses ₹30,000; a deductor may start from the crossing payment. Expect a small difference.
- **Barter value is only as good as the figure entered.** The planner cannot value a hamper; keep the brand's dispatch note.
- **The ₹20 lakh GST threshold is on aggregate turnover**, which the planner cannot see unless you enter `annualTurnover`.
- **No integration** with GST portal, 26AS, bank feeds or accounting software. Inputs are JSON; outputs are two CSVs.
- **The sample deals are illustrative**, not benchmarks.

---

## Pricing (draft — owner approval required)

| Tier | India | US | Seats | Creators covered |
|---|---|---:|---:|---:|
| Starter | ₹999 | $29 | 1 | 1 |
| Pro | ₹2,999 | $79 | 3 | 3 |
| Agency | ₹7,999 | $199 | 10 | 25 |

One avoided TDS mistake or one recovered 90-day-late invoice pays for the Pro tier several times over.

---

## Repository layout

```
creator-money-os/
├── README.md
├── LICENSE.md
├── CHANGELOG.md
├── COMPATIBILITY.md
├── product-manifest.json
├── progress.json
├── skills/creator-money-os/
│   ├── SKILL.md
│   └── references/            # 6 reference files
├── scripts/quote-deals.mjs
├── examples/                  # deals + two generated CSVs
├── tests/                     # 19 tests
├── docs/                      # specification, architecture, tutorial, listing, research, QA, release
└── dist/                      # release ZIP
```

---

## Status

Build complete, 19/19 tests passing, package validated. Release state: **READY FOR OWNER APPROVAL**. No independent third-party audit, no CA review and no public demand test have been run; see `docs/release-report.md` for the exact evidence and the open items.
