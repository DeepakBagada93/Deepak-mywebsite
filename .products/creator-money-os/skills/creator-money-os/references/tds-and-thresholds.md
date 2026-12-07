# TDS and Thresholds

Two numbers decide most of a creator's tax paperwork: **₹30,000** (professional fees, section 194J) and **₹20,000** (benefits and perquisites, section 194R). Both are per payer, per financial year.

This reference explains the rules as the planner applies them, shows the formulas, and states exactly where the planner simplifies. It is a planning aid, not a tax opinion.

---

## 1. The two sections

| Section | Applies to | Rate | Threshold | Who deducts |
|---|---|---:|---:|---|
| **194J** | Professional or technical fees | 10% | ₹30,000 per payer per FY | The brand or agency paying |
| **194R** | Benefits or perquisites from business | 10% | ₹20,000 per payer per FY | The brand providing the benefit |

### 1.1 Section 194J

A creator's content fee is usually a professional fee. Once a single payer's aggregate payments cross ₹30,000 in a financial year, the payer must deduct 10% TDS.

What counts:

- cash fees for posts, videos, UGC and appearances,
- retainer fees,
- amounts paid through an agency (the agency may deduct instead).

What does not:

- pure reimbursement of approved expenses, if billed separately and documented,
- GST (TDS is on the taxable value, not on GST).

### 1.2 Section 194R

194R covers benefits or perquisites a business gives in the course of business. For creators, that is usually **barter**: product, hotel stays, flights, subscriptions, equipment.

Once the aggregate value of benefits from one brand crosses ₹20,000 in a financial year, 10% TDS applies to the benefit value.

The awkward part: if the benefit is goods, there is no cash to deduct from. The brand may ask the creator to pay the tax amount, or bear it itself. Either way, the value is taxable and the credit should appear in the creator's 26AS. Ask the CA how the brand is handling it.

### 1.3 The 2026 change

From FY 2026-27, the Income-tax Act, 2025 consolidates TDS provisions into a single Section 393 table. The 10% rates and the ₹30,000 / ₹20,000 thresholds are carried over from 194J and 194R, but the section references in a contract or invoice may need updating.

The planner states `rulesVersion: 2026-27.1` and prints the note on every run. If a brand's finance team cites a different section, do not argue from this document; ask the CA for the current citation.

---

## 2. What the planner assumes

The script (`scripts/quote-deals.mjs`) applies these rules:

| Rule | Implementation | Simplification |
|---|---|---|
| 194J threshold | Brand's total cash fees in the input > ₹30,000 | Treats the whole dataset as one financial year; does not model part-year |
| 194J base | 10% of each deal's fee | Applies to every deal once the brand crosses, including deals before the crossing |
| 194R threshold | Brand's total barter in the input > ₹20,000 | Same |
| 194R base | 10% of the deal's barter value | Barter is valued at the figure the creator enters |
| GST | 18% on the fee if `gstRegistered` and the deal is taxable | Does not model composition, LUT or export |
| Late fee | Fee × rate × days overdue ÷ 30 | Simple interest, no compounding |
| Rights expiry | Invoice date + usage months | Calendar months, clamped to month end |

### 2.1 Why the 194J simplification matters

In practice, a deductor often starts deducting from the payment that crosses the threshold, not retroactively on earlier payments. The planner applies 10% to every deal in the brand's annual total once the threshold is crossed. That is a **conservative planning estimate**: it may overstate TDS slightly for a brand that crossed mid-year.

Use it to set money aside, not to compute the final credit. The final number comes from Form 26AS / AIS and the CA's computation.

### 2.2 Why barter valuation is the hard part

The "value" of a barter benefit is usually the fair market value of what was received, not the creator's rate for the post. A ₹28,000 skincare hamper is a ₹28,000 benefit even if the Reel would have cost ₹40,000.

Rules of thumb:

- Use the brand's retail price or the invoice value if supplied.
- If the product is discounted or free, use the price a normal customer would pay.
- Keep the brand's dispatch note or invoice. A number with no document is a guess.
- If the brand and creator disagree on value, get it in writing before the post goes live.

---

## 3. Formulas

```
brand_fee_total   = Σ fees for the brand in the FY
brand_barter_total= Σ barter values for the brand in the FY

tds_194j = brand_fee_total > 30000    ? fee    × 10% : 0
tds_194r = brand_barter_total > 20000 ? barter × 10% : 0

gst        = gst_registered ? fee × 18% : 0
invoice    = fee + gst
commission = fee × commission_pct
net_cash   = invoice − commission − tds_194j − gst
hourly     = net_cash ÷ hours
```

`net_cash` is the money the creator can actually use. GST is subtracted because it is collected on behalf of the government, not earned.

---

## 4. Worked example

A brand pays two invoices in one financial year:

| Deal | Fee | Barter | Hours |
|---|---:|---:|---:|
| Reel | ₹20,000 | ₹0 | 6 |
| Story set | ₹15,000 | ₹0 | 3 |
| **Total** | **₹35,000** | **₹0** | **9** |

- Brand fee total ₹35,000 > ₹30,000 → 194J applies.
- TDS on the Reel: ₹2,000. On the story set: ₹1,500.
- GST at 18%: ₹3,600 and ₹2,700.
- Invoice totals: ₹23,600 and ₹17,700.
- Cash received: ₹23,600 − ₹2,000 = ₹21,600, and ₹17,700 − ₹1,500 = ₹16,200.
- GST to set aside: ₹6,300.
- Net after everything: ₹21,600 + ₹16,200 − ₹6,300 = ₹31,500.
- Effective hourly: ₹31,500 ÷ 9 = ₹3,500.

If the creator had looked only at the ₹35,000 fee, they would have overestimated the usable money by ₹3,500 of TDS plus ₹6,300 of GST.

---

## 5. The annual close

Do this once a year, before filing. It takes an hour and prevents most notices.

### 5.1 Per-brand statement

| Column | Source |
|---|---|
| Brand legal name and TAN | Contract and invoice |
| Total fees invoiced | Invoice register |
| Total fees received | Bank statement |
| Total barter value | Dispatch notes and brand invoices |
| TDS deducted (194J) | Form 26AS / AIS |
| TDS deducted (194R) | Form 26AS / AIS |
| TDS expected (your computation) | This reference |
| Difference | Expected − actual |
| Invoices outstanding | Tracker |
| Usage rights still running | Contract pack |

### 5.2 Reconcile, do not assume

A difference between expected and actual TDS is normal and has three causes:

1. The brand crossed the threshold at a different payment than you assumed.
2. The brand deducted under a different section or rate.
3. The brand did not deduct at all.

Cause 3 is the one that costs money. Ask the brand for the correction before the quarter ends; after the return is filed, it is much harder.

### 5.3 Advance tax

TDS is not the only payment. If the creator's total tax liability after TDS is above ₹10,000 in a financial year, advance tax applies in four instalments. The planner does not compute this. The CA does. Keep a quarterly cash reserve for it.

---

## 6. Common mistakes

| Mistake | What happens | Fix |
|---|---|---|
| Treating the fee as the income | Spend the GST and the TDS | Track net cash, not gross |
| Ignoring barter because "no money changed hands" | 194R threshold and tax liability missed | Log every barter at retail value |
| Assuming TDS is a tax | It is a prepayment, not the final liability | Reconcile with 26AS and the return |
| Not checking 26AS | Credit missing, notice later | Check quarterly, not annually |
| One brand, multiple entities | Thresholds are per deductor entity | Track the legal entity, not the brand name |
| Agency deducts but creator also deducts | Double deduction | One deductor per payment chain |
| Invoice includes GST in the TDS base | Excess TDS | TDS on taxable value only |
| No dispatch note for barter | Value is unprovable | Keep the brand's invoice or delivery note |

---

## 7. What this reference will not do

- It will not tell you your final tax liability.
- It will not decide your GST registration date.
- It will not value a barter deal you cannot document.
- It will not replace Form 26AS, AIS or a CA.

Every output that uses these rules carries the same line: **planning estimate, confirm with your CA.**
