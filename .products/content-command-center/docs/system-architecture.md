# System Architecture — Content Command Center

## 1. Component map

```
client call / voice note / WhatsApp thread
              │
              ▼
   skills/content-command-center/SKILL.md        (LLM layer — writes and decides)
              │
   ┌──────────┼───────────────┬─────────────────┬──────────────────┐
   ▼          ▼               ▼                 ▼                  ▼
workspace   scoped brief   30-day calendar   approval trail     status update
  card        (9 fields)    (one row/asset)   (timestamped)      (5 lines)
              │
              ▼
       workspace.json ───► scripts/plan-capacity.mjs ───► capacity-plan.csv
                                                     └──► capacity-plan-team.csv
              │
              ▼
      one-page monthly report
```

Two layers, on purpose:

| Layer | Runs on | Deterministic | Answers |
|---|---|---|---|
| Skill | Buyer's LLM | No | What do we do, who owns it, who approved it, what do we tell the client |
| Planner | Local Node.js | Yes | Can we take this client, which client loses money, who is overloaded |

The split means the product still works offline when the LLM is unavailable, and the arithmetic is testable instead of being asserted by a model.

## 2. Data contracts

### 2.1 Workspace card (markdown, inside the buyer's drive)

Eight blocks, defined in `references/client-workspace.md`: identity, contacts, brand kit, voice guide, pillars, formats and cadence, naming and access, commercial terms. It is a document, not a database, so it survives tool migrations.

### 2.2 Brief (nine fields)

`objective · audience · format · count · references · success metric · deadline · out of scope · revision limit`

The last two fields are the commercial protection. A brief without them is an invitation to donate work.

### 2.3 Calendar row

| Column | Type | Rule |
|---|---|---|
| `publish_date` | `YYYY-MM-DD` | Future date |
| `client` | string | Must match a workspace |
| `item` | string | `CLIENT_YYYY-MM-DD_FORMAT_NN` |
| `pillar` | string | One of the client's three pillars |
| `platform` / `format` | string | Inside the retainer's format list |
| `owner` | string | Exactly one person |
| `status` | enum | `briefed` → `drafting` → `internal_qa` → `client_review` → `approved` → `scheduled` → `published` |
| `approval_due` | date | At least two working days before `publish_date` |
| `asset_link` | URL | Opens the current version |
| `rights` | string | Music / stock / talent / usage window |
| `notes` | string | Revision number and change-request ID |

### 2.4 Approval log row

`timestamp | client | item | from | to | by | note`

One row per transition. `by` names the person and channel; `note` quotes the approval or the numbered change. This is the file that settles a payment argument.

### 2.5 Planner input — `workspace.json`

```json
{
  "month": "2026-12",
  "currency": "INR",
  "workingDays": 22,
  "floorRate": 900,
  "people": [{ "name": "Priya", "role": "Account lead", "hoursPerWeek": 40, "billablePct": 70, "leaveDays": 2 }],
  "clients": [{ "name": "Kaya Skincare", "owner": "Priya", "status": "active", "retainer": 150000, "hours": 78, "deliverables": 16, "platforms": ["Instagram Reels"], "paymentDays": 30 }],
  "allocations": [{ "person": "Priya", "client": "Kaya Skincare", "hours": 45 }],
  "prospects": [{ "name": "Rasa Foods", "hours": 26, "retainer": 40000 }]
}
```

Validation is strict and named: unknown status, duplicate person or client name, non-numeric hours, allocation to an unknown person or client, allocation total above contracted hours, `billablePct` outside 0–100. On failure the script throws before writing anything, so a partial CSV never reaches a client.

### 2.6 Planner output

`capacity-plan.csv` — one row per client:

```
client, owner, status, retainer, hours, revenue_per_hour, share_pct,
deliverables, payment_days, platforms, flags
```

`capacity-plan-team.csv` — one row per person:

```
person, role, capacity_hours, billable_hours, assigned_hours, load_pct, flags
```

Every cell is quoted, so client names containing commas survive the round trip into Sheets or Excel.

## 3. Algorithms

### 3.1 Capacity

```
capacity_hours = hours_per_week × (working_days / 5) − leave_days × 8
billable_hours = capacity_hours × billable_pct / 100
demand_hours   = Σ hours of active clients
utilisation    = demand_hours / Σ billable_hours × 100
headroom       = Σ billable_hours − demand_hours
```

`paused` clients are listed but excluded from demand and revenue, so a restart can be costed before it is agreed.

### 3.2 Per-person load

```
load_pct = assigned_hours / billable_hours × 100
```

`> 100` → `over capacity`; `< 50` with allocations → `underused`; `0` assigned → `no allocation`. This is the check that catches the 134% writer while the team average still looks healthy.

### 3.3 Margin and concentration

```
revenue_per_hour = retainer / contracted_hours
share_pct        = retainer / Σ active retainers × 100
```

Flags: `below floor ₹X/h` when `revenue_per_hour < floorRate`; `concentration X%` when one client exceeds 40% of active revenue and there is more than one active client.

### 3.4 Payment risk and unallocated work

`paymentDays > 45` → `payment risk net N`. Contracted hours minus allocated hours → `unallocated Nh`, i.e. work promised to a client but not assigned to a person.

### 3.5 Prospect fit

A prospect fits when `prospect.hours ≤ headroom`. Otherwise the script states the shortfall and the equivalent headcount at the current average billable load.

### 3.6 Verdict bands

| Utilisation | Verdict |
|---:|---|
| < 70% | underloaded |
| 70–89% | healthy |
| 90–100% | tight |
| > 100% | overloaded |

## 4. Failure modes and handling

| Failure | Detection | Handling |
|---|---|---|
| Optimistic hours entered | Blended rate and unallocated hours shown next to utilisation | Skill requires the estimate source in the brief |
| Missing owner | `no owner` flag | Gate 6 fails; row cannot be published |
| Approval given verbally | Approval log has no `by` name and quote | Gate 4 fails; ask for one written line |
| Client exceeds scope | Delivered count vs retainer count in the monthly report | Change request with hours and price |
| Capacity oversold | Utilisation `tight`/`overloaded` plus `over capacity` | Gate 10 stop gate; no date promised |

## 5. Dependencies and privacy

- Node.js built-in modules only (`node:fs`, `node:path`, `node:url`). No `npm install`.
- No network calls, no telemetry, no credentials.
- Reads one local JSON, writes two local CSVs. Nothing is uploaded.
- The skill runs in the buyer's own LLM account; client data handling is governed by that account's terms and the DPDP Act, 2023.

## 6. Deliberate non-architecture

No database, no server, no scheduler integration. A 3–30 person agency already has too many tools; the product adds a file format and a decision, not another login. When the agency outgrows it, the calendar moves to Asana or ClickUp and the gates and the planner still apply.
