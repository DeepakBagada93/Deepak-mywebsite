# Research Dossier — Creator Money OS

**Compiled:** 2026-12-07
**Decision:** build a brand-deal money system for Indian creators, priced at ₹999 / ₹2,999 / ₹7,999.
**Evidence base:** `products/december/idea.md` §4, the Income-tax Act sections cited below, CGST Rules, ASCI influencer guidelines, and the creator-economy research in `research/2026-12-06-india-best-digital-product.md`.

---

## 1. Why this job exists

Indian creators crossed from hobby income to small-business income without building the back office. The money now arrives through four systems that do not talk to each other:

- brand DMs (the deal),
- WhatsApp (the approval and the chase),
- a Google Doc (the invoice),
- a CA's inbox in March (the tax).

The tax code assumes a business with an invoice series, a TDS reconciliation and a GST registration date. Most creators have none of the three until something goes wrong.

The leak is not the tax rate. It is **unbilled work, unpriced usage, uncontracted scope, unlogged barter and late payments**. A single ₹50,000 deal paid 90 days late, or one 12-month usage buyout given away, costs more than the product.

## 2. Evidence

| # | Source | Observation | Confidence |
|---|---|---|---|
| 1 | Income-tax Act, s.194J (incometaxindia.gov.in) | 10% TDS on professional/technical fees above ₹30,000 per payer per FY | High |
| 2 | Income-tax Act, s.194R (incometaxindia.gov.in) | 10% TDS on benefits/perquisites above ₹20,000 per payer per FY | High |
| 3 | Income-tax Act, 2025, s.393 (effective 1 April 2026) | TDS provisions consolidated into a single table; rates and thresholds carried over | Medium–high (new Act; confirm current citation with a CA) |
| 4 | CGST Act / CGST Rules | ₹20 lakh registration threshold for services (₹10 lakh special category); 18% on advertising/marketing services; invoice field requirements | High |
| 5 | ASCI — Guidelines for Influencer Advertising in Digital Media (2021, as updated) | Disclosure must be prominent, up front, in the same language; applies to barter and free product | High |
| 6 | Consumer Protection Act, 2019, s.21 | CCPA can penalise endorsers for false or misleading ads; repeat penalties are higher | High |
| 7 | `idea.md` §4 | Indian influencer marketing market growing toward ₹5,000 crore by 2027 | Medium (secondary estimate) |
| 8 | Content Engine OS research dossier, sources 1–2 (Qolab/BCG; Retales) | 2–2.5M monetised creators; median Reel ask ~₹19,367 in the 100k–1M band | Medium |
| 9 | Content Engine OS research dossier, source 8 (Meta) | WhatsApp is the dominant business channel in India; approvals happen there | High |

### What the evidence supports

- The TDS thresholds and rates are statutory and stable enough to build a planner around, provided the rules carry a version and a date.
- GST registration and invoicing obligations are triggered by turnover, which creators routinely cross without noticing.
- Disclosure is a legal obligation on both creator and brand, not a platform preference.
- There is a large, growing population of creators whose income has outgrown their paperwork.
- The failure modes (late payment, unpriced usage, unlogged barter) are document problems, which means a document product can fix them.

### What the evidence does not support

- **No public data on how many Indian creators would pay ₹2,999 for a money system.** The WTP is inferred from adjacent purchases (templates, courses, CA fees), not measured.
- **No benchmark for creator effective hourly rates in India.** The rate card gives a formula, not market numbers, on purpose.
- **No data on the average delay in brand payments to Indian creators.** The day 7/15/30/45 ladder is a reasoned default from B2B practice, not a measured distribution.
- **The ₹5,000 crore market figure is a secondary estimate.** It is used for context, not for pricing.
- **The Section 393 consolidation is new.** The product cites it with a "confirm with your CA" note rather than asserting the final citation.

## 3. Competitive gap

| Alternative | What it does | What it misses |
|---|---|---|
| A CA | Files returns, computes tax | Does not quote deals, draft invoices or chase brands |
| Invoice apps (Vyapar, Zoho, Refrens) | Creates GST invoices | No rate card, no contract summary, no disclosure, no ladder |
| Influencer platforms | Connects brands and creators | Take a commission; do not protect the creator's terms |
| Notion templates | A place to store deals | No arithmetic, no thresholds, no dated chase |
| A manager | Negotiates and chases | 15–20% of everything, and not available at ₹50k/month |
| "Know your worth" content | Motivation | No number, no document, no date |

The gap is the **money layer between the DM and the bank account**: quote components, summarise the contract, invoice correctly, set aside the tax, disclose, chase.

## 4. Buyer evidence and objections

| Objection | Honest response |
|---|---|
| "My CA handles this." | Your CA handles filing. They do not quote your next deal, price your usage rights or send the day-15 reminder. |
| "I don't earn enough to need this." | Then the Starter tier and the rate card are the relevant part. The full system pays off at ₹50k+/month. |
| "Tax rules change; the product will be wrong." | Every run prints a rules version and a date, and routes the final decision to a CA. A dated estimate is safer than no estimate. |
| "I'll just use a template." | A template does not compute 194J across a brand's annual total, or flag a 98-day overdue invoice. |
| "₹2,999 is a lot." | One recovered late invoice or one correctly priced usage buyout is larger. |
| "I don't want to enter all my deals." | Enter the last 90 days. The threshold alerts and the overdue list are visible after five deals. |

## 5. Design decisions traced to evidence

1. **Planner, not a PDF invoice generator.** Evidence 1–4 shows the expensive mistakes are arithmetic and thresholds; those are testable.
2. **Barter as a first-class field.** Evidence 2 and 5 make barter a tax and disclosure issue, not a freebie.
3. **Dated rules version.** Evidence 3 is a live law change; a silent template would be wrong within a year.
4. **Component pricing.** The idea brief names unbilled work and uncontracted scope as the leak; bundling is how both happen.
5. **Dated payment ladder.** Evidence 9 puts the relationship in WhatsApp, where a dated, written message is the only escalation that survives.
6. **CA escalation on every tax output.** Evidence 1–4 is statutory, but the creator's facts (registration date, entity, barter value) decide the answer. The product supplies the structure, not the opinion.

## 6. Open research questions

1. What is the actual WTP at ₹999 / ₹2,999 / ₹7,999? Needs 20 creator conversations and 5 paid conversions.
2. What is the median payment delay for Indian brand deals? Needs 50 invoice records.
3. Do creators value the contract summary or the invoice more? That decides the entry product.
4. Does the Agency tier sell to managers or to agencies? Needs 5 sales conversations.
5. Which gate fails most in the first month — quote, invoice, or chase? That decides v0.2.

None of these is answered in this build. The product ships as a tested system with an unproven demand curve, and the release report says so.
