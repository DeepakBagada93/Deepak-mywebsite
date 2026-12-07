# Compatibility

| Component | Supported | Notes |
|---|---|---|
| Node.js | 18, 20, 22 LTS | ESM only. No dependencies to install. |
| OS | macOS, Windows, Linux | Reads UTF-8 JSON, writes UTF-8 CSV with quoted cells. |
| Claude | Claude Code, Claude web, Claude Desktop | `SKILL.md` uses YAML frontmatter + plain instructions. |
| Other LLMs | ChatGPT, Gemini, Cursor, Windsurf | Paste `SKILL.md` and the relevant reference file as context. |
| Google Sheets | Free, Workspace | Import both CSVs; format money columns as INR, `status` as a filter. |
| Excel | 2019+, Microsoft 365 | Import both CSVs; watch the decimal separator in non-English locales. |
| Notion | Free, Plus, Business | Import `deal-quotes.csv` as a database; `flags` becomes a multi-select. |
| Currency | INR only | The planner does not convert currencies. USD pricing on the store listing is for international buyers of the same INR-based system. |
| Tax year | FY 2026-27 (`rulesVersion 2026-27.1`) | Thresholds and section notes are dated. Re-verify before each new financial year. |

## Input schema (deals.json)

| Field | Type | Required | Rule |
|---|---|---|---|
| `financialYear` | string | yes | `YYYY-YY`, e.g. `2026-27` |
| `gstRegistered` | boolean | no | Default `false`; when false, GST is zero |
| `annualTurnover` | number | no | Used only to flag the ₹20 lakh threshold |
| `asOfDate` | `YYYY-MM-DD` | no | Default is the rules date; set it for reproducible overdue maths |
| `lateFeePctPerMonth` | number | no | 0–10, default 1.5 |
| `floors` | object | no | `{ "Format name": number }`; floor per deliverable |
| `deals[]` | array | yes | At least one deal |
| `deals[].id` | string | no | Defaults to `D-001`; must be unique |
| `deals[].brand` | string | yes | Used for the per-brand TDS threshold |
| `deals[].format` | string | yes | Must match a `floors` key to trigger the floor check |
| `deals[].fee` | number | yes | ≥ 0; cash fee before GST |
| `deals[].barter` | number | no | ≥ 0; retail value of goods/services received |
| `deals[].hours` | number | yes | > 0 |
| `deals[].commissionPct` | number | no | 0–50, default 0 |
| `deals[].tdsSection` | enum | no | `194J` or `none`, default `194J` |
| `deals[].paymentDays` | number | no | 0–180, default 30 |
| `deals[].invoiceDate` | `YYYY-MM-DD` | yes | Issue date |
| `deals[].receivedDate` | `YYYY-MM-DD` | no | Must not be before `invoiceDate` |
| `deals[].usageRightsMonths` | number | no | 0–60; 0 means "no usage window" and is flagged |
| `deals[].gstApplicable` | boolean | no | Default `true`; set `false` for exempt or non-taxable items |
| `deals[].contractOnFile` | boolean | no | Default `true`; `false` raises `no contract on file` |

Invalid input stops the run with a named error; the planner never writes a partial CSV.

## Output schema

`deal-quotes.csv` — one row per deal, 20 columns:

```
deal_id, brand, format, fee, barter, commission, gst, invoice_total,
tds_194j, tds_194r, net_receivable, net_after_gst, effective_hourly,
invoice_date, due_date, status, days_overdue, late_fee_accrued,
rights_expiry, flags
```

`deal-quotes-brands.csv` — one row per brand, 11 columns:

```
brand, deals, fees, barter, gst, tds_194j, tds_194r, net,
outstanding, overdue, flags
```

`status` is one of `paid`, `outstanding`, `overdue`.

## Not supported

- Filing GST returns or generating e-invoices / IRN.
- Computing final income-tax liability, advance tax or regime choice.
- Composition scheme, LUT / export documentation, SEZ, or foreign-currency invoices.
- Importing 26AS, AIS, bank statements or accounting exports.
- Multi-currency deals in one file.
- Contract drafting, e-signature or legal review.

## Data and permissions

- The planner reads one local JSON file and writes two local CSV files. It makes **no network requests** and stores no state.
- The skill runs inside the buyer's LLM account; no credentials are included or required.
- The product does not store brand contracts, invoices or personal data. Buyers are responsible for DPDP compliance in their own tools.
- Tax figures are planning estimates with a dated rules version. They are not a filing position.
