# Product Specification — Content Command Center

**Version:** 0.1.0 · **Date:** 2026-12-07 · **Owner:** Deepak Bagada Systems
**Category:** AI OS (workspace + skill + deterministic script)
**Status:** build complete, release audit pending

---

## 1. Problem

A small Indian content agency does not lose clients because the work is bad. It loses them because the operation is invisible.

The pattern is consistent across 3–30 person agencies:

- **Briefs arrive as voice notes.** A four-minute WhatsApp recording is the only record of what the client wanted. Three weeks later, nobody can find it.
- **Approvals happen in DMs.** "Looks good" in a group chat, with no item named, becomes an argument when the client says they meant the other reel.
- **Files have no index.** `final.mp4`, `final_v2.mp4`, `final_final.mp4` across three drives. Every new team member asks the same five questions.
- **Scope expands silently.** A 16-deliverable retainer becomes 22 deliverables because "just one more reel" is cheaper to accept than to refuse.
- **Capacity is guessed.** The founder says yes to a new client while one writer is already at 134% load. The team average looks fine, so nobody notices until work is late.
- **The report is rebuilt at 11pm.** Screenshots are assembled into a deck on the 30th, sent late, and ends with five asks.

None of these is a creativity problem. They are operations problems, and they cap how many clients the agency can carry without hiring.

## 2. Buyer

| Attribute | Definition |
|---|---|
| Who | Owner or operations lead of a content agency, or the marketing lead of an in-house team |
| Team size | 3–30 people (first buyer: 3–8) |
| Clients | 5–20 active retainers |
| Revenue | ₹3,00,000–₹25,00,000 per month |
| Current stack | WhatsApp, Google Drive, Notion or Sheets, a scheduler, an editor's folder |
| Language | English at work; Hinglish with clients |
| Current state | Briefs in chats, approvals in DMs, no capacity view, reports rebuilt monthly |
| Willingness to pay | ₹2,999 to start; ₹7,999 for the agency system; ₹14,999 white-label |

## 3. Jobs to be done

1. "Turn a client call into a brief I can send back for a one-word confirmation."
2. "Show me every deliverable across every client, with one owner and one approval date."
3. "Tell me who approved what, when, and which version."
4. "Tell me whether we can take this new client without breaking the team."
5. "Tell me which client is below our hourly floor or too large a share of revenue."
6. "Give me a one-page monthly report I can send on the same date every month."

## 4. Scope

### In scope

- Client workspace card: identity, brand kit, voice, pillars, formats, approvers, naming, access.
- Nine-field brief with out-of-scope and revision limit.
- Master 30-day calendar across clients, with status, owner and approval due date.
- Approval pipeline with five stages, SLAs and a timestamped log.
- File naming convention and rights record.
- Deterministic capacity and margin planner: utilisation, per-person load, client rate, concentration, payment risk, unallocated hours, prospect fit.
- One-page monthly report, weekly update, escalation message, capacity note.

### Out of scope

- Content generation (use Content Engine OS or Repurpose OS).
- Publishing, scheduling, analytics imports, CRM sync, invoicing.
- Time tracking (the planner uses contracted hours, not actuals).
- Legal advice on contracts, DPDP or employment.
- Client acquisition.

## 5. Components

| Component | Path | Type |
|---|---|---|
| Operating skill | `skills/content-command-center/SKILL.md` | Instruction set for an LLM |
| Client workspace reference | `references/client-workspace.md` | SOP |
| Brief intake reference | `references/brief-intake.md` | SOP |
| Approval pipeline reference | `references/approval-pipeline.md` | SOP |
| Capacity and pricing reference | `references/capacity-and-pricing.md` | SOP + formula |
| Quality gates | `references/quality-gates.md` | Checklist |
| Report templates | `references/report-templates.md` | Templates |
| Capacity planner | `scripts/plan-capacity.mjs` | Deterministic Node script |
| Sample workspace | `examples/sample-workspace.json` | Fixture |
| Tests | `tests/test-capacity-planner.test.mjs` | 16 tests |

## 6. The capacity model

```
capacity_hours  = hours_per_week × (working_days / 5) − leave_days × 8
billable_hours  = capacity_hours × billable_pct
team_billable   = Σ billable_hours
demand_hours    = Σ active client hours
utilisation     = demand_hours / team_billable × 100
headroom_hours  = team_billable − demand_hours
blended_rate    = active revenue / demand_hours
client_rate     = retainer / contracted hours
share_pct       = client retainer / active revenue × 100
```

Defaults: `workingDays = 22`, `billablePct = 70`, `paymentDays = 30`, concentration limit 40%, payment-risk threshold 45 days.

### Verdict bands

| Utilisation | Verdict | Action |
|---:|---|---|
| < 70% | underloaded | Sell; fixed cost is already paid |
| 70–89% | healthy | Hold; protect one slack day per person |
| 90–100% | tight | No new client without a hire or a scope cut |
| > 100% | overloaded | Stop selling; work is already late |

### Flags

| Flag | Trigger | Meaning |
|---|---|---|
| `no owner` | active client with empty owner | Nobody is accountable |
| `below floor ₹X/h` | client rate < `floorRate` | Busy month can lose money |
| `concentration X%` | share > 40% and more than one active client | One departure ends the agency |
| `payment risk net N` | `paymentDays` > 45 | The client is financing the retainer with your cash |
| `unallocated Nh` | contracted hours > allocated hours | Work promised, nobody assigned |
| `paused` | status = paused | Excluded from demand and revenue |
| `over capacity` | person load > 100% | That person is the bottleneck |
| `underused` | person load < 50% with allocations | Rebalance before hiring |
| `no allocation` | person assigned 0 hours | Capacity exists but is not deployed |

## 7. Pricing

| Tier | India | US | Seats | Client deployments |
|---|---|---:|---:|---:|
| Studio | ₹2,999 | $79 | 5 | 15 |
| Agency | ₹7,999 | $199 | 10 | 30 |
| White-label | ₹14,999 | $349 | 20 | Unlimited |

Rationale: at ₹30,000–₹80,000 per client per month, one extra client pays for the product 10–30× over. Preventing one lost client is worth 3–5 years of the price.

## 8. Success metric

The product works when, after 30 days:

1. every active deliverable has one owner and one approval date;
2. the agency can answer "can we take this client?" in under five minutes with a number;
3. the monthly report is sent on the agreed date, not after it;
4. no person is above 100% load for two consecutive weeks without a written plan.

## 9. Non-goals (explicit)

- It is not a project-management suite. If the agency already runs Asana or ClickUp well, the calendar can live there; the gates and the planner still apply.
- It is not a pricing consultancy. It gives a floor and a rate; the owner sets the price.
- It is not an AI content tool. Pair it with the content products.

## 10. Risks

| Risk | Mitigation |
|---|---|
| Buyer enters optimistic hours, planner gives false comfort | Show blended rate and unallocated hours next to utilisation; state that estimates are the input |
| Buyer treats flags as optional | Gates 4 and 10 are stop gates; the weekly 15-minute audit exists for this |
| Client data in LLM prompts | The product stores nothing; buyers follow their tool's data terms and DPDP |
| Planner becomes a dashboard nobody acts on | Every capacity note ends with a decision line, owner and date |
