# Report Templates

Four templates, one page each. Copy them, fill the brackets, delete the instructions. Never send a deck when a page will do.

Rules that apply to all four:

- Send on the same date every month. Predictability is part of the service.
- One ask per document. If you need five things, you have a prioritisation problem, not a reporting problem.
- Every number carries a source and a date: `Instagram Insights, 1–30 Nov 2026`.
- If a metric was not supplied, write "not supplied" rather than estimating.
- Bad news goes in the document, not in a separate call after it.

---

## 1. One-page monthly client report

```markdown
# [Client] — [Month] report

**Prepared by:** [Name] · **Sent:** [Date] · **Next report:** [Date]

## 1. What shipped

| Format | Promised | Delivered | Notes |
|---|---:|---:|---|
| Reels | 12 | 12 | 1 published a day late (see §3) |
| Carousels | 4 | 4 | |
| Static posts | 0 | 2 | Change request #7, approved 12 Nov |

**Total deliverables:** 18 of 16 promised, 2 via approved change request.

## 2. What happened

| Metric | This month | Last month | Source |
|---|---:|---:|---|
| Accounts reached | [ ] | [ ] | Instagram Insights, [range] |
| Saves | [ ] | [ ] | Instagram Insights, [range] |
| Profile visits | [ ] | [ ] | Instagram Insights, [range] |
| Website clicks | [ ] | [ ] | GA4, [range] |
| Leads / orders | [ ] | [ ] | Client CRM, [range] |

**Top asset:** [file name] — [one line on why it worked, using the numbers above].
**Weakest asset:** [file name] — [one line on what we will change].

## 3. What was late, and why

- [Item] moved from [date] to [date] because [cause]. Owner: [name]. Fixed by: [action].

If nothing was late, write "Nothing shipped late this month." Do not delete the section.

## 4. Next month

**Focus:** [one sentence].
**Plan:** [count] deliverables: [breakdown].
**One ask:** [the single thing you need from the client, with a date].
```

**Length check:** if it runs past one screen, cut §2 to the three metrics the client actually uses.

---

## 2. Weekly status update (WhatsApp or email)

Five lines. No attachments unless something needs approval.

```text
[Client] — week of [date]

Shipped: [n] of [n] planned. [Names/links]
In review: [n] items with [approver], due [date].
Blocked: [item] — waiting on [input] since [date].
Next week: [n] items, starting [date].
Ask: [one line, or "nothing this week"].
```

Rules:

- "Blocked" always names the input and the date it was requested.
- "In review" always names the approver, not "the client".
- If the ask is an approval, include the file name and version.

---

## 3. Escalation message

Three lines, sent to the named escalation contact, not the group.

```text
Subject: [Client] — [item] blocked since [date]

Blocked: [item] needs [specific input] to move.
Impact: publish date [date] is at risk; the next available slot is [date].
Need: [input] by [date/time] to keep the date.
```

Rules:

- No blame. State the dependency, the date and the consequence.
- Send at the first missed SLA, not after the publish date passes.
- Log the escalation in the approval trail with the timestamp.

---

## 4. Capacity and margin note (internal, monthly)

Produced by the planner, not by hand.

```bash
node scripts/plan-capacity.mjs workspace.json capacity-plan
```

Then write four lines above the CSV:

```text
[Month] capacity — [n] active clients, [n] people

Utilisation: [ ]% ([verdict]) · Demand [ ]h of [ ]h billable · Headroom [ ]h
Revenue: ₹[ ] · Blended ₹[ ]/h · Largest client [ ] at [ ]%
Risks: [concentration / below-floor retainers / payment terms / overloaded person]
Decision: [hire / hold / cut scope / raise price] by [date], owner [name].
```

The decision line is mandatory. A capacity report without a decision is a dashboard.

---

## 5. Approval log format

One row per transition. Keep it in the same sheet as the calendar.

```text
timestamp | client | item | from | to | by | note
2026-12-08 18:42 | Kaya Skincare | KAYA_2026-12-08_REEL_01_v2 | client_review | approved | Founder (WhatsApp) | "Reel 01 approved"
```

Rules:

- `by` names the person and the channel.
- `note` quotes the approval or the numbered change.
- A verbal approval is entered with "verbal, confirmed in writing on [date]" only after the written confirmation arrives.

---

## 6. What not to send

- A 14-slide deck for a retainer under ₹1,00,000.
- A metrics screenshot with no interpretation.
- A report that ends with five asks.
- A "sorry for the delay" paragraph with no new date.
- A monthly report sent after the invoice.
