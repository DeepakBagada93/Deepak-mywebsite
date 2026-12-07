# System Architecture — Creator Money OS

## 1. Component map

```
brand DM / brief / contract
           │
           ▼
skills/creator-money-os/SKILL.md          (LLM layer — writes and flags)
           │
   ┌───────┼──────────────┬───────────────┬────────────────┐
   ▼       ▼              ▼               ▼                ▼
 quote   contract      invoice         disclosure      payment ladder
         summary        draft            line
   │
   ▼
deals.json ───► scripts/quote-deals.mjs ───► deal-quotes.csv
                                          └──► deal-quotes-brands.csv
   │
   ▼
annual brand statement (for the CA)
```

Two layers:

| Layer | Runs on | Deterministic | Answers |
|---|---|---|---|
| Skill | Buyer's LLM | No | What do I quote, what does the contract say, what do I send |
| Planner | Local Node.js | Yes | What is the net cash, TDS, GST, overdue days, rights expiry |

The split keeps the arithmetic testable and the documents flexible. A model should not be trusted to multiply a fee by 18% and subtract three deductions; a script should not be trusted to write a negotiation message.

## 2. Data contracts

### 2.1 Quote document

One page, seven lines: deliverables, production fee, usage rights, exclusivity, rush/extras, total exclusive of GST, payment terms. Defined in `references/rate-card.md`.

### 2.2 Deal summary

Twelve fields, defined in `references/contract-pack.md`. It is used when there is no signed contract, and it is confirmed in writing before production.

### 2.3 Invoice

Fields per CGST Rules, listed in `references/invoice-and-gst.md` §2. The invoice is a document the skill drafts; the planner supplies the numbers behind it.

### 2.4 Planner input — `deals.json`

| Field | Type | Required | Default |
|---|---|---|---|
| `financialYear` | string `YYYY-YY` | yes | — |
| `gstRegistered` | boolean | no | `false` |
| `annualTurnover` | number | no | `0` |
| `asOfDate` | `YYYY-MM-DD` | no | `2026-12-07` (rules date) |
| `lateFeePctPerMonth` | number | no | `1.5` |
| `floors` | `{ format: number }` | no | `{}` |
| `deals[]` | array | yes | — |
| `deals[].id` | string | no | `D-001…` |
| `deals[].brand` | string | yes | — |
| `deals[].format` | string | yes | — |
| `deals[].fee` | number | yes | — |
| `deals[].barter` | number | no | `0` |
| `deals[].hours` | number | yes | — |
| `deals[].commissionPct` | number 0–50 | no | `0` |
| `deals[].tdsSection` | `194J` \| `none` | no | `194J` |
| `deals[].paymentDays` | number 0–180 | no | `30` |
| `deals[].invoiceDate` | date | yes | — |
| `deals[].receivedDate` | date | no | `null` |
| `deals[].usageRightsMonths` | number 0–60 | no | `0` |
| `deals[].gstApplicable` | boolean | no | `true` |
| `deals[].contractOnFile` | boolean | no | `true` |

Validation is strict and named: bad year shape, empty deals, negative fee, zero hours, commission outside 0–50, unknown TDS section, malformed or impossible date, received date before invoice date, payment days outside 0–180, usage months outside 0–60, duplicate deal id. The script throws before writing, so a partial CSV never reaches the creator's records.

### 2.5 Planner output

`deal-quotes.csv` — 20 columns per deal, every cell quoted:

```
deal_id, brand, format, fee, barter, commission, gst, invoice_total,
tds_194j, tds_194r, net_receivable, net_after_gst, effective_hourly,
invoice_date, due_date, status, days_overdue, late_fee_accrued,
rights_expiry, flags
```

`deal-quotes-brands.csv` — 11 columns per brand:

```
brand, deals, fees, barter, gst, tds_194j, tds_194r, net,
outstanding, overdue, flags
```

## 3. Algorithms

### 3.1 Brand threshold pass

The script first aggregates fees and barter per brand, because both TDS thresholds are per payer per financial year. Deal-level TDS is then computed against the brand total, not the deal total.

### 3.2 194J

```
tds_194j = brand_fee_total > 30000 ? fee × 10% : 0
```

Conservative simplification: once the brand crosses, every deal in the dataset attracts 10%, including deals dated before the crossing. A real deductor may start from the crossing payment. Documented in `references/tds-and-thresholds.md` §2.1.

### 3.3 194R

```
tds_194r = brand_barter_total > 20000 ? barter × 10% : 0
```

Barter is valued at the figure entered by the creator. The planner does not infer retail value.

### 3.4 GST

```
gst = gst_registered && deal.gstApplicable && fee > 0 ? fee × 18% : 0
invoice_total = fee + gst
```

GST is added on top of the fee, never deducted from it, and is subtracted again when computing spendable cash.

### 3.5 Net cash and effective hourly

```
net_receivable = invoice_total − commission − tds_194j
net_after_gst  = net_receivable − gst
effective_hourly = net_after_gst ÷ hours
```

`net_receivable` is the cash the brand should transfer. `net_after_gst` is what the creator can treat as income after setting aside the tax collected.

### 3.6 Time and rights

```
due_date      = invoice_date + paymentDays
days_overdue  = max(0, (receivedDate ?? asOfDate) − due_date)
status        = receivedDate ? paid : days_overdue > 0 ? overdue : outstanding
late_fee      = fee × lateFeePctPerMonth × days_overdue ÷ (100 × 30)
rights_expiry = invoice_date + usageRightsMonths (calendar months, clamped)
```

Late fee is simple interest on the fee, not on GST, and is labelled "accrued" whether or not it was charged.

### 3.7 Floor and contract flags

Floor compares **fee + barter** to the per-format floor, so a barter-heavy deal is judged on total value. A missing usage window and a missing contract are separate flags.

## 4. Failure modes and handling

| Failure | Detection | Handling |
|---|---|---|
| Brand underpays because TDS was forgotten | `net_after_gst` next to `fee` | Skill shows both, every time |
| GST spent as income | `gst` column | Separate set-aside instruction |
| Barter threshold surprise | Brand summary `194R threshold crossed` | Year-end brand statement |
| Rights used after expiry | `rights_expiry` and `rights expired` | Renewal quote before the window closes |
| Invoice rejected by finance | Invoice field checklist | SAC placeholder and full recipient details |
| Wrong tax rule | `rulesVersion` and date | Explicit CA escalation, never a silent guess |
| Partial CSV after a bad input | Validation before write | Throws first, writes nothing |

## 5. Dependencies and privacy

- Node.js built-ins only (`node:fs`, `node:path`, `node:url`). No `npm install`.
- No network calls, no telemetry, no credentials.
- Reads one local JSON, writes two local CSVs.
- The skill runs in the buyer's own LLM account. Brand contracts and creator financial data are the buyer's responsibility under their tool's terms and the DPDP Act, 2023.

## 6. Deliberate non-architecture

No database, no GST portal integration, no 26AS import, no bank feed. Those would require credentials, compliance surface and a support burden that a ₹999–₹7,999 product cannot carry. The product is a document system with a calculator, and the CA remains the system of record for tax.
