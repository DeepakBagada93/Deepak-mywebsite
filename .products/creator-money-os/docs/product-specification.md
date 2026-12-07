# Product Specification — Creator Money OS

**Version:** 0.1.0 · **Date:** 2026-12-07 · **Owner:** Deepak Bagada Systems
**Category:** AI OS (skill + deterministic planner + SOP pack)
**Status:** build complete, release audit pending

---

## 1. Problem

An Indian creator earning ₹50,000–₹5,00,000 a month from brand deals is running a small business with no back office. The money leaks in seven places:

1. **Bundled pricing.** One number for "a Reel with everything" hides 12 months of paid usage and 30 days of exclusivity inside the production fee.
2. **Unpriced usage.** "Perpetual, worldwide, all media" is accepted because nobody knows what it costs.
3. **TDS confusion.** The brand deducts 10% and the creator treats the bank credit as the fee.
4. **GST timing.** GST is charged before registration, or not charged after crossing ₹20 lakh.
5. **Unlogged barter.** Free product is never valued, so the 194R threshold appears from nowhere at year end.
6. **Missing disclosure.** `#ad` is buried or absent, exposing both creator and brand.
7. **Late payment with no consequence.** The invoice is 90 days late and the creator is still delivering.

The product addresses each with a document or a number. It does not find brands, negotiate on the creator's behalf, or file returns.

## 2. Buyer

| Attribute | Definition |
|---|---|
| Who | Creator earning ₹50,000+/month from brand deals, or their manager / small talent agency |
| Followers | 20k–500k, or a niche authority with fewer followers and higher fees |
| Deals | 2–10 brand deals a month, cash and barter |
| Current stack | Instagram/YouTube DMs, WhatsApp, a Google Doc invoice, a CA who asks for documents in March |
| Language | English at work; Hinglish/Hindi with audience and some brands |
| Current state | No rate card, no contract template, invoice made in a doc, TDS discovered at filing |
| Willingness to pay | ₹999 to start; ₹2,999 for the full system; ₹7,999 for a manager or agency |

## 3. Jobs to be done

1. "Quote this deal so I don't give away usage and exclusivity for free."
2. "Tell me what this contract actually says, and which clause will hurt me."
3. "Make an invoice the brand's finance team cannot reject."
4. "Tell me how much TDS and GST to set aside, and whether I crossed a threshold."
5. "Tell me the exact disclosure line for this platform."
6. "Write the message that gets this 45-day-late invoice paid."
7. "Give me a year-end statement my CA can use."

## 4. Scope

### In scope

- Component rate card with a floor formula and negotiation scripts.
- Contract summary of twelve clauses, red flags and a confirmed deal-summary template.
- GST invoice fields, threshold guidance, SAC placeholder, export caveat.
- TDS 194J / 194R tracking, barter valuation, annual 26AS reconciliation.
- ASCI and platform disclosure checklist.
- Dated late-payment ladder with message templates.
- Deterministic deal planner: commission, GST, TDS, net cash, effective hourly, floor, overdue, late fee, rights expiry, brand thresholds.

### Out of scope

- Tax filing, final tax computation, advance tax, regime choice.
- Legal drafting or review of contracts.
- GST return filing, e-invoicing / IRN, LUT documentation.
- Finding brands, outreach, negotiation on the creator's behalf.
- Accounting software, bank feeds, 26AS import.
- Content creation or posting.

## 5. Components

| Component | Path | Type |
|---|---|---|
| Operating skill | `skills/creator-money-os/SKILL.md` | Instruction set for an LLM |
| Rate card | `references/rate-card.md` | Pricing framework |
| Contract pack | `references/contract-pack.md` | Clause guide + templates |
| Invoice and GST | `references/invoice-and-gst.md` | Document guide |
| TDS and thresholds | `references/tds-and-thresholds.md` | Rules + formulas |
| Disclosure checklist | `references/disclosure-checklist.md` | Compliance checklist |
| Late-payment ladder | `references/late-payment-ladder.md` | Message templates |
| Deal planner | `scripts/quote-deals.mjs` | Deterministic Node script |
| Sample deals | `examples/sample-deals.json` | Fixture |
| Tests | `tests/test-deal-calculator.test.mjs` | 19 tests |

## 6. The money model

```
commission   = fee × commission_pct
gst          = gst_registered ? fee × 18% : 0
invoice      = fee + gst
tds_194j     = brand_fee_total > 30000    ? fee × 10%    : 0
tds_194r     = brand_barter_total > 20000 ? barter × 10% : 0
net_cash     = invoice − commission − tds_194j − gst
hourly       = net_cash ÷ hours
late_fee     = fee × late_fee_pct × days_overdue ÷ 30
rights_expiry= invoice_date + usage_months
```

Defaults: GST 18%, 194J 10% / ₹30,000, 194R 10% / ₹20,000, late fee 1.5%/month, payment terms 30 days.

### Verdicts and flags

| Flag | Trigger | Meaning |
|---|---|---|
| `TDS 194J` | brand fees > ₹30,000 | 10% will be deducted from cash |
| `TDS 194R on barter` | brand barter > ₹20,000 | 10% benefit tax on product |
| `overdue Nd` | unpaid past due date | Chase on the ladder |
| `paid Nd late` | paid after due date | Note the behaviour for the next deal |
| `below floor ₹X/deal` | fee + barter < format floor | The deal is a discount |
| `rights expired` | usage window ended | The brand needs a renewal to keep using it |
| `no usage window` | usage months = 0 | No defined licence; fix before publishing |
| `no contract on file` | contractOnFile = false | No written terms |

## 7. Pricing

| Tier | India | US | Seats | Creators covered |
|---|---|---:|---:|---:|
| Starter | ₹999 | $29 | 1 | 1 |
| Pro | ₹2,999 | $79 | 3 | 3 |
| Agency | ₹7,999 | $199 | 10 | 25 |

Rationale: one recovered late invoice, or one correctly priced usage buyout, is worth more than the Pro tier. The entry price is deliberately below the ₹1,000 impulse threshold; the Agency tier matches a manager's need to run several creators.

## 8. Success metric

After 30 days, the buyer should be able to:

1. quote a deal in components in under 15 minutes;
2. state the TDS and GST set-aside for any deal without asking the CA;
3. produce a valid invoice the first time;
4. send the day-7 and day-15 messages on the date;
5. name every brand that has crossed a TDS threshold this year.

## 9. Non-goals (explicit)

- It is not a CA. It prepares documents and estimates.
- It is not a contract lawyer. It summarises and flags; it does not draft a binding agreement.
- It is not an accounting system. It tracks deals, not ledgers.
- It is not a negotiation service. It gives the creator the number and the script.

## 10. Risks

| Risk | Mitigation |
|---|---|
| Wrong tax number creates liability | Rules version + date on every run; "confirm with your CA" on every output; 194J simplification documented |
| Law change (194J/194R → Section 393) | Versioned rules note; the reference explains the 2026 consolidation |
| Creator avoids paperwork | The product is a rate card and an invoice first, an accounting course never |
| Barter valued wrongly | Dispatch-note rule; the planner does not invent values |
| Buyer treats the contract pack as legal advice | Explicit disclaimer in SKILL.md, LICENSE and every reference |
| GST registration timing | Reference routes the effective-date question to a CA rather than guessing |
