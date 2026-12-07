# Changelog

All notable changes to Creator Money OS are recorded here. Format follows Keep a Changelog; versions follow Semantic Versioning.

## [0.1.0] — 2026-12-07

### Added
- `skills/creator-money-os/SKILL.md` — the business-manager skill: quote, contract summary, invoice, tax note, disclosure line, payment ladder, annual close.
- `skills/creator-money-os/references/rate-card.md` — component pricing (production, usage, exclusivity, rush), the floor formula, negotiation scripts.
- `skills/creator-money-os/references/contract-pack.md` — twelve clauses, red flags, a confirmed deal-summary template, the deal folder structure.
- `skills/creator-money-os/references/invoice-and-gst.md` — valid tax invoice fields, the ₹20 lakh threshold, SAC guidance, export caveat, invoice hygiene.
- `skills/creator-money-os/references/tds-and-thresholds.md` — 194J / 194R, the 2026 Section 393 change, formulas, barter valuation, annual 26AS reconciliation.
- `skills/creator-money-os/references/disclosure-checklist.md` — ASCI and platform labels per format, material-connection list, pre-publish gate.
- `skills/creator-money-os/references/late-payment-ladder.md` — day 7/15/30/45/60 messages, legal routes, prevention rules.
- `scripts/quote-deals.mjs` — dependency-free, deterministic deal planner: commission, GST, TDS 194J/194R, net cash, effective hourly, floor breach, overdue days, late fee, rights expiry, brand thresholds.
- `examples/sample-deals.json` — 9 deals across 7 brands: cash, barter, overdue, paid-late, expired rights, below-floor, missing contract.
- `examples/sample-deal-quotes.csv`, `examples/sample-deal-quotes-brands.csv` — generated and kept in sync by a test.
- `tests/test-deal-calculator.test.mjs` — 19 tests: identity, commission, GST, both TDS thresholds, net cash, hourly, due dates, late fee, rights, floor, brand aggregation, validation, determinism, CSV integrity, example sync.
- `docs/` — product specification, architecture, tutorial, store listing, research dossier, test plan, test results, release report.

### Design decisions
- The deterministic core is a **deal payout and threshold planner**, not an invoice PDF generator. The expensive mistakes are arithmetic and threshold mistakes, and those are testable.
- 194J is applied conservatively to every deal once a brand crosses ₹30,000 in the dataset, and the simplification is documented in the reference and the README.
- 194R is modelled on barter value separately from cash TDS, because the two have different thresholds and different cash effects.
- The product carries a rules version (`2026-27.1`) and prints the Section 393 note on every run, so a future law change is visible rather than silent.
- Tax and legal outputs are labelled planning estimates with a CA escalation, because a wrong confident number is worse than no number.

### Known limitations
- 194J is applied on the whole brand total after the threshold, which may overstate TDS slightly versus a deductor's payment-by-payment method.
- Barter valuation is only as good as the entered figure.
- No GST portal, 26AS, bank or accounting integration.
- No composition-scheme, export-of-services or e-invoicing computation; those route to a CA.
- Sample deals are illustrative, not market benchmarks.
