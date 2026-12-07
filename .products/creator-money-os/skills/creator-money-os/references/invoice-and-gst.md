# Invoice and GST

An invoice is not paperwork. It is the document that gets you paid and keeps you out of a GST notice.

This reference covers the Indian GST invoice for creator services, the registration threshold, the fields that are usually missing, and the export case that creators should not improvise. It is a document-preparation guide, not tax advice.

---

## 1. Do you charge GST?

| Situation | What to do |
|---|---|
| Turnover below ₹20 lakh (services) and not registered | Do not charge GST. Do not show a GSTIN. Issue a plain invoice with your PAN. |
| Turnover above ₹20 lakh | Registration is required. Charge GST from the effective registration date. |
| Voluntarily registered | Charge GST on every taxable supply, even below the threshold. |
| Special category state | The threshold may be ₹10 lakh. Confirm your state's notification. |
| Export of services | Zero-rated, but the documentation differs. Stop and read §6. |

**The ₹20 lakh threshold is on aggregate turnover, not on one brand.** It includes all your taxable services across all clients in a financial year. A creator with ₹18 lakh of deals who signs a ₹4 lakh retainer has crossed it.

Registration timing matters. GST applies from the date you become liable, not from the date you get the certificate. If you crossed the threshold in September and registered in December, the CA needs to regularise the intervening invoices. Do not backdate; get advice.

---

## 2. What a valid tax invoice contains

Under the CGST Rules, a tax invoice needs:

| # | Field | Notes |
|---:|---|---|
| 1 | Supplier name, address, GSTIN | Your legal name, not your handle |
| 2 | Invoice number | Consecutive, unique, max 16 characters, one series per year |
| 3 | Invoice date | The date of issue, not the shoot date |
| 4 | Recipient name, address, GSTIN | The brand's registered entity, not the agency's trading name |
| 5 | Place of supply | Usually the recipient's state; matters for IGST vs CGST+SGST |
| 6 | SAC code | Services Accounting Code; confirm the correct code with your CA |
| 7 | Description of service | "Influencer marketing / content creation services" |
| 8 | Quantity and unit | "1 campaign", "3 deliverables" |
| 9 | Taxable value | Fee before GST |
| 10 | Discount, if any | Shown before tax |
| 11 | GST rate and amount | Shown separately, not bundled into the total |
| 12 | Total value | Figures and words |
| 13 | Reverse charge | "No" for most creator services |
| 14 | Signature | Digital or physical |

Missing any of these is a defective invoice, and a defective invoice is a reason for a brand's finance team to delay payment.

### 2.1 SAC codes

Creator services usually sit under the professional, technical and business services group (9983). Advertising and marketing services have their own codes within it.

Do not guess. Put `SAC: 9983__ (confirm with CA)` on the first invoice and get the exact six-digit code from your CA. A wrong SAC is a small problem; an invented one is a bigger one.

### 2.2 GST rate

Advertising and marketing services are taxed at **18%** under the current slab structure. Rates change; confirm the rate on the invoice date. Never carry a rate forward from an old template without checking.

### 2.3 Composition scheme

A small service provider can sometimes opt for the composition scheme at a lower rate with no input tax credit and no tax collection on the invoice. It restricts inter-state supply and B2B invoicing. Whether it suits a creator depends on who the clients are. That is a CA decision, not a template decision.

---

## 3. Invoice template

```text
TAX INVOICE

[Creator legal name]
[Address]
GSTIN: [ ]
PAN: [ ]
Email: [ ] · Phone: [ ]

Invoice no.: CMO/2026-27/014          Invoice date: 2026-12-08
Place of supply: Maharashtra (27)      Reverse charge: No

Bill to:
[Brand legal entity]
[Address]
GSTIN: [ ]

------------------------------------------------------------------
#  Description                              SAC      Qty   Rate      Amount
1  Influencer marketing — 1 Instagram Reel  9983__   1     40,000.00  40,000.00
   + 3 stories, 6-month paid usage
------------------------------------------------------------------
Taxable value                                                 40,000.00
CGST @ 9%                                                      3,600.00
SGST @ 9%                                                      3,600.00
------------------------------------------------------------------
Invoice total                                                 47,200.00
Total in words: Rupees Forty-Seven Thousand Two Hundred Only

Payment terms: Net 30 from invoice date.
Late fee: 1.5% per month on amounts unpaid after the due date.
TDS: Deductible under the applicable section; Form 16A expected within 15 days of quarter end.

Bank: [Account name] · A/c [ ] · IFSC [ ] · UPI [ ]
```

For an inter-state brand, replace CGST + SGST with IGST at 18%.

---

## 4. TDS on the invoice

TDS is deducted by the payer, not charged by you. Show it as a note so the brand's finance team does not "forget" and so your own records match.

- Professional fees: 10% under section 194J once the payer's annual aggregate crosses ₹30,000.
- Benefits and perquisites, including barter: 10% under section 194R above ₹20,000 per payer per year.
- From FY 2026-27 the Income-tax Act, 2025 consolidates these into Section 393. The rate and thresholds carry over, but confirm with your CA.

The invoice total is **not** reduced by TDS. The brand pays the invoice total minus TDS, and the TDS appears in your Form 26AS / AIS as a credit.

---

## 5. Invoice hygiene

- **One series per financial year.** `CMO/2026-27/001`. Restart on 1 April.
- **No gaps and no duplicates.** A missing number in a series is an audit question.
- **Issue on delivery, not on payment.** The invoice date starts the credit clock.
- **Attach the deliverable proof.** Link to the live post or the shared drive folder.
- **Never backdate.** If you forgot, issue today and note the delay.
- **Keep the payment proof.** Bank statement line or UPI reference, filed with the invoice.
- **Reconcile monthly.** Invoice total = amount received + TDS credit + outstanding. If it does not add up, one of the three is wrong.

### 5.1 E-invoicing

Above the e-invoicing turnover threshold, a B2B invoice needs an IRN from the GST portal. The threshold changes; check the current limit with your CA before assuming you are exempt. A creator with agency clients can cross it faster than expected.

### 5.2 Credit notes

If a deal is cancelled after invoicing, issue a credit note with the original invoice reference. Do not delete or edit the invoice. A cancelled invoice that still sits in your GSTR-1 is a mismatch.

---

## 6. Export of services

A brand outside India can be a zero-rated supply, but only if the conditions for "export of services" are met (supplier in India, recipient outside, place of supply outside, payment in convertible foreign exchange or as permitted, and the supplier and recipient are not establishments of the same person).

Two routes:

- **LUT (Letter of Undertaking):** export without paying IGST, subject to filing.
- **Pay IGST and claim refund:** more cash-flow drag.

Both require documentation and a CA. Do not issue a plain "no GST" invoice to a foreign brand without confirming the route. A wrong export invoice can turn a zero-rated supply into a taxable one with interest.

---

## 7. Common mistakes

| Mistake | Consequence | Fix |
|---|---|---|
| Charging GST before registration | Illegal collection; refund and penalty risk | Stop, correct, get advice |
| Not charging GST after crossing ₹20 lakh | Short payment with interest | Register and regularise |
| GST bundled into the fee ("₹47,200 all-inclusive") | Under-invoicing; brand cannot claim credit | Show taxable value and GST separately |
| Invoice to the agency, service to the brand | Place-of-supply and contract mismatch | Invoice the contracting entity |
| No invoice number series | Defective invoice | One series per FY |
| TDS deducted but not reconciled | Notice for short credit | Match 26AS / AIS quarterly |
| Foreign brand invoiced without LUT | IGST liability | Fix the route with the CA |
| Invoice dated before the deliverable | Payment dispute and audit question | Invoice on delivery |

---

## 8. Monthly five-minute close

1. Every delivered deal has an invoice number.
2. Every invoice has a due date and a status: paid / outstanding / overdue.
3. GST collected is sitting in a separate account, not spent.
4. TDS deducted by brands is checked against 26AS.
5. One line in the tracker: invoiced, received, outstanding, TDS credit.

If step 3 is false, the creator is spending tax money and will discover it in a notice.
