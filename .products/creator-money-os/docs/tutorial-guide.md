# Tutorial — Creator Money OS

**Time:** 20 minutes to set up, 10 minutes per deal after that.
**You need:** Node.js 18+, a terminal, and one real brand deal you are currently negotiating.

---

## Part 1 — Run the planner on the sample deals (3 minutes)

```bash
cd creator-money-os
node scripts/quote-deals.mjs examples/sample-deals.json examples/sample-deal-quotes
```

You should see:

```text
FY 2026-27 · rules 2026-27.1 · as of 2026-12-07
9 deals across 7 brands · invoiced ₹4,66,100 (fee ₹3,95,000 + GST ₹71,100)
Net after commission and TDS ₹3,03,300 · outstanding ₹2,19,840 · overdue ₹1,61,400
TDS 194J ₹35,500 · TDS 194R on barter ₹2,800 · late fee accrued ₹4,545
Overdue deals 2 (oldest 98d) · below floor 2 · rights expired 1 · no contract 1
Planning aid, not tax advice. Confirm sections and thresholds with your CA.
```

Open `examples/sample-deal-quotes.csv` and read four rows as a business:

1. **Kaya Skincare D-001** — a ₹75,000 Reel. After 15% commission, 10% TDS and 18% GST set aside, the usable money is ₹56,250, not ₹75,000.
2. **Brew & Co D-004** — ₹18,000 cash plus ₹28,000 of product. The product crosses the 194R threshold, so ₹2,800 of TDS applies to a deal with almost no cash in it.
3. **Nivaan Realty D-005** — ₹1,20,000 invoice, 23 days overdue, ₹1,380 of late fee already accrued.
4. **Sable Studio D-008** — usage rights expired on 10 July, and there is no contract on file. The brand may still be using the asset.

That is the whole product in one screen: the fee is not the income, barter has a tax, and an expired licence is a renewal quote waiting to happen.

---

## Part 2 — Build your own deal file (10 minutes)

```bash
cp examples/sample-deals.json deals.json
```

Edit it:

1. `financialYear` — the Indian financial year, e.g. `2026-27`.
2. `gstRegistered` — `true` only if you actually have a GSTIN. If you are unsure, leave it `false` and read `references/invoice-and-gst.md` §1.
3. `annualTurnover` — your expected total for the year. This is the only way the planner can flag the ₹20 lakh threshold.
4. `floors` — your per-format floor from `references/rate-card.md`. The planner will flag every deal below it.
5. `deals[]` — one entry per deal. `fee` is cash before GST, `barter` is the retail value of goods received, `hours` is the real time you spent.
6. `asOfDate` — set today's date so the overdue numbers are real.

Run it:

```bash
node scripts/quote-deals.mjs deals.json deal-quotes
```

### How to read the deal CSV

| Column | What it tells you |
|---|---|
| `net_receivable` | What the brand should transfer to your bank |
| `net_after_gst` | What you can treat as income after setting GST aside |
| `effective_hourly` | What the deal really pays per hour |
| `days_overdue` | How long the brand is late, in days |
| `late_fee_accrued` | What your late-fee clause has earned so far |
| `rights_expiry` | The date the brand's licence ends |
| `flags` | Everything you need to act on |

### The one rule

If `net_after_gst` is below your floor, the deal is a discount. Either renegotiate the scope or accept it as a written decision, not a habit.

---

## Part 3 — Quote the next brand DM (10 minutes)

Open `skills/creator-money-os/SKILL.md` in Claude (or any LLM) and paste the brand's message plus your numbers:

> "Kaya Skincare wants one Reel plus three stories, 6 months usage including paid ads, 30 days exclusivity. They offered ₹40,000 plus ₹8,000 product. I'm GST-registered, my manager takes 15%, and I spend 14 hours on a deal like this."

Ask for, in this order:

1. **Component quote** — production, usage, exclusivity, rush, total.
2. **Floor comparison** — is the offer above or below it.
3. **Deal summary** — the twelve terms, with risky clauses quoted.
4. **Money table** — commission, GST, TDS, net cash, effective hourly.

The skill will separate the components. If the offer is ₹40,000 + ₹8,000 product against a ₹51,000 floor, it will say so and offer two options: the real price, or a smaller scope.

### Negotiation in one message

Use the script in `references/rate-card.md` §4.1:

> "At ₹[offer] this works out below my cost once production, usage and the 30-day exclusivity are included. I can do it at ₹[floor] for the scope as described, or at ₹[offer] if we drop [usage rights / exclusivity / one deliverable]. Which works better?"

Two options. Never three.

---

## Part 4 — Raise the invoice (5 minutes)

Read `references/invoice-and-gst.md` §3 and fill the template.

Checklist before sending:

- [ ] Invoice number in a single series for the financial year
- [ ] Your legal name, address and GSTIN (if registered)
- [ ] Brand's **legal entity** name and GSTIN, not the agency's trading name
- [ ] SAC placeholder (`9983__`) until the CA confirms the code
- [ ] Taxable value and GST shown separately
- [ ] Place of supply
- [ ] TDS note
- [ ] Payment terms and late-fee line
- [ ] Bank / UPI details
- [ ] Delivery proof linked

If you are not GST-registered, do not show a GSTIN and do not charge GST. If you crossed ₹20 lakh this year, stop and talk to your CA before the next invoice.

---

## Part 5 — Set the disclosure before the caption (2 minutes)

Read `references/disclosure-checklist.md` and pick the row for your format.

For an Instagram Reel:

- [ ] `Paid partnership` tag enabled
- [ ] `#ad` in the first line of the caption
- [ ] Label visible before the "more" cut
- [ ] Same language as the content
- [ ] Screenshot of the live post filed with the invoice

For a YouTube integration: paid-promotion checkbox, spoken disclosure in the first 15 seconds, and the description line.

Barter is not exempt. Free product is a material connection.

---

## Part 6 — Chase the payment (on the date, not when you remember)

Read `references/late-payment-ladder.md`.

| Day past due | Send |
|---:|---|
| 7 | The polite reminder, invoice re-attached |
| 15 | The second reminder, cc the signatory, name the late-fee clause |
| 30 | The formal notice with a 7-day deadline and a consequence |
| 45 | The pause notice, with a restart condition |
| 60+ | Decide: settlement, collection, or write-off with a reason |

Every message includes: invoice number, amount, due date, days overdue, one ask. No apology for asking to be paid.

---

## Part 7 — Close the year (1 hour, once)

Read `references/tds-and-thresholds.md` §5.

1. Run the planner on the full year's deals.
2. Export the brand CSV. One line per brand: fees, barter, TDS, outstanding, rights still running.
3. Reconcile TDS against Form 26AS / AIS.
4. Note every difference and its cause.
5. Send the one-page statement to your CA with the invoices.

The planner gives the expected TDS. 26AS gives the actual. The difference is the conversation.

---

## Troubleshooting

| Message | Cause | Fix |
|---|---|---|
| `financialYear must look like 2026-27` | Wrong format | Use `YYYY-YY` |
| `deals must be a non-empty array` | No deals | Add at least one deal |
| `hours must be greater than 0` | Hours left blank | Enter real hours, even an estimate |
| `receivedDate cannot be before invoiceDate` | Typo | Fix one of the dates |
| `duplicate deal id` | Copied a row | Give each deal a unique id |
| `tdsSection must be 194J or none` | Old template | Use `194J` or `none` |
| CSV opens in one column | Regional separator | Import as CSV, do not double-click |
| GST shows zero | `gstRegistered` is false | Set it true only if you have a GSTIN |

---

## What this product will not do

It will not file your GST return, compute your final income tax, draft a binding contract, or get the brand to pay. It prepares the documents, does the arithmetic you would otherwise get wrong at 11pm, and tells you when to call your CA. The rest is still your business.
