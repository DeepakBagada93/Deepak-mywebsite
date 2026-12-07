# Compatibility

| Component | Supported | Notes |
|---|---|---|
| Node.js | 18, 20, 22 LTS | ESM only. No dependencies to install. |
| OS | macOS, Windows, Linux | Reads UTF-8 JSON, writes UTF-8 CSV with quoted cells. |
| Claude | Claude Code, Claude web, Claude Desktop | `SKILL.md` uses YAML frontmatter + plain instructions. |
| Other LLMs | ChatGPT, Gemini, Cursor, Windsurf | Paste `SKILL.md` and the relevant reference file as context. |
| Notion | Free, Plus, Business | Import `capacity-plan.csv` as a database; `flags` works as a multi-select. |
| Google Sheets | Free, Workspace | Import both CSVs; format `retainer` as currency (INR) and `share_pct` as a number. |
| Excel | 2019+, Microsoft 365 | Import both CSVs; watch the decimal separator in non-English locales. |
| Language | English (primary) | Client-facing templates ship in English; the skill can produce Hinglish updates on request. |
| Currency | INR by default | Retainers are plain numbers; the planner does not convert currencies. Change `floorRate` and labels for other markets. |

## Input schema (workspace.json)

| Field | Type | Required | Rule |
|---|---|---|---|
| `month` | string | yes | `YYYY-MM` |
| `workingDays` | integer | no | 1–31, default 22 |
| `floorRate` | number | no | ≥ 0, in currency per hour |
| `people[]` | array | yes | at least one; unique `name` |
| `people[].hoursPerWeek` | number | yes | > 0 and ≤ 80 |
| `people[].billablePct` | number | no | 0–100, default 70 |
| `people[].leaveDays` | number | no | 0–31, default 0 |
| `clients[]` | array | yes | at least one active; unique `name` |
| `clients[].status` | string | no | `active` or `paused`, default `active` |
| `clients[].retainer` | number | yes | ≥ 0 |
| `clients[].hours` | number | yes | > 0 |
| `clients[].deliverables` | integer | no | ≥ 0 |
| `clients[].paymentDays` | number | no | 0–365, default 30 |
| `clients[].owner` | string | no | must match a person name |
| `allocations[]` | array | no | unique `person|client`; sum per client ≤ contracted hours |
| `prospects[]` | array | no | `name`, `hours` > 0, `retainer` ≥ 0 |

Invalid input stops the run with a named error; the planner never writes a partial CSV.

## Output schema

`capacity-plan.csv` — one row per client:

```
client, owner, status, retainer, hours, revenue_per_hour, share_pct,
deliverables, payment_days, platforms, flags
```

`capacity-plan-team.csv` — one row per person:

```
person, role, capacity_hours, billable_hours, assigned_hours, load_pct, flags
```

## Not supported

- Time tracking or actual-hours import.
- Currency conversion or multi-currency retainers in one workspace.
- Automated posting, analytics imports, CRM sync, invoicing.
- Content generation, image generation or scheduling.
- Timezone-aware dates (the planner works in working days, not timestamps).

## Data and permissions

- The planner reads one local JSON file and writes two local CSV files. It makes **no network requests** and stores no state.
- The skill runs inside the buyer's LLM account; no credentials are included or required.
- No personal data is collected by the product. Buyers are responsible for DPDP compliance when client names, staff names or approval messages are stored in their own tools.
