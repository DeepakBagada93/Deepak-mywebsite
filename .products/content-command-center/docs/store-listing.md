# Store Listing — Content Command Center

## Title

**Content Command Center — run 20 clients without losing a brief**

## Subtitle

The operating system for small Indian content agencies: workspace, brief, calendar, approval trail, capacity planner and a one-page monthly report.

## Short description (150 chars)

Run every client's content from one workspace. Scoped briefs, timestamped approvals, a capacity-and-margin planner, and a monthly report sent on time.

## Long description

You are not losing clients because the reels are bad.

You are losing them because the brief is a voice note from three weeks ago, the approval was "looks good" in a group chat with no name on it, the file is called `final_final_v2.mp4`, and the monthly report is being rebuilt from screenshots at 11pm on the 30th.

That is not a creativity problem. It is an operations problem, and it is why a five-person agency can carry twelve clients but not fifteen.

**Content Command Center is the operating layer that fixes it.**

### What you get

- **Client workspace card** — brand kit, voice guide, three pillars, formats, approvers, naming convention, commercial terms. Eight blocks, one page per client.
- **Nine-field brief** — objective, audience, format, count, references, success metric, deadline, **out of scope**, **revision limit**. The last two are what stop the retainer from quietly doubling.
- **Master 30-day calendar** — every client, every platform, one view. Each row has one owner, one approval due date and one status.
- **Approval pipeline** — briefed → drafting → internal QA → client review → approved → scheduled. Five stages, with the exact message that turns "looks good" into a named, dated approval.
- **Capacity and margin planner** — a dependency-free script that answers three questions with numbers: Can we take this client? Which client is below our hourly floor? Who is overloaded while the team average looks fine?
- **Quality gates** — ten checks per deliverable, including two stop gates: approved, and capacity-honest.
- **Report templates** — one-page monthly report, five-line weekly update, escalation message, capacity note. No 14-slide decks.
- **A Claude skill** — turns a client call transcript into a workspace, a brief, a calendar and a status update, in your voice.

### The part nobody else ships

Most "agency templates" are a Notion page and a colour-coded calendar. This product has a **deterministic planner**:

```text
2026-12: 5 active clients · 315h demand of 345.8h billable · 91.1% (tight)
Revenue ₹3,65,000 · blended ₹1159/h · headroom 30.8h
Prospect Rasa Foods: can take now
Prospect Orbit Finance: cannot take now — needs 1 more person or 24.2h of extra capacity
```

Run it on your own retainers and it will name the client that is 41% of your revenue, the two retainers below your floor, and the one writer carrying 134% load. That is the hire decision, before you make it badly.

### Who it is for

- Content agencies with 3–30 people and 5–20 retainers
- Freelancers who have quietly become agencies
- In-house marketing teams running multiple brands
- Founder's-office teams coordinating vendors

### Who it is not for

- Solo creators who need content ideas — that is Content Engine OS
- Teams that already run a disciplined PM tool and have no capacity problem
- Anyone who wants a SaaS dashboard. This is a workspace, a script and a process. It works offline.

### What makes it different

1. **India-first.** INR retainers, UPI-era payment terms, WhatsApp approvals, Hinglish client updates, 30/45/60-day credit cycles as a first-class field.
2. **A planner, not a dashboard.** It produces a decision, not a chart.
3. **Stop gates.** Two of the ten gates block publishing. A template pack cannot do that.
4. **Honest about the manual parts.** Approvals still need a human to ask. The product makes the ask provable.
5. **No lock-in.** Files are JSON, CSV and markdown. Move to Notion, Sheets or Asana whenever you want; the gates and the planner come with you.

### What is inside the download

| File | What it is |
|---|---|
| `skills/content-command-center/SKILL.md` | The operating skill |
| `references/` | Six SOPs: workspace, brief, approvals, capacity, quality gates, reports |
| `scripts/plan-capacity.mjs` | The capacity and margin planner (Node 18+, no dependencies) |
| `examples/` | A 3-person, 6-client sample agency with generated CSVs |
| `tests/` | 16 automated tests |
| `docs/` | Specification, architecture, tutorial, test plan, test results, release report |

### First run

Under three minutes, no API key, no `npm install`:

```bash
node scripts/plan-capacity.mjs examples/sample-workspace.json capacity-plan
```

### Pricing

| Tier | India (INR) | Global (USD — US, AU, UK, CA) | Seats | Client deployments |
|---|---:|---:|---:|---:|
| **Solo / Studio** | **₹1,999** | **$79** | 1–5 | Up to 15 |
| **Agency (White-Label)** | **₹4,999** | **$199** | 10–20 | Unlimited + white-label |
| **All-in-One Suite — Solo** | **₹2,499** | **$99** | 1 | All 5 OS products |
| **All-in-One Suite — Agency** | **₹6,999** | **$249** | 10 | All 5 OS products + white-label |

One extra retainer at ₹30,000–₹80,000 a month pays for the Agency tier 6–16 times over. Preventing one lost client pays for it for years.

### Honest limits

- Contracted hours are estimates, not a time tracker.
- No integration with schedulers, analytics, CRM or accounting. You copy two CSVs.
- It does not generate content. Pair it with Content Engine OS and Repurpose OS.
- The sample agency is illustrative, not a benchmark.

---

## FAQ

**Is this a Notion template?**
No. It is a Claude skill, six SOP references, a tested Node script and a report pack. You can put the calendar in Notion, Sheets, Asana or a spreadsheet; the planner and the gates do not care.

**Do I need to know how to code?**
You need to paste one command into a terminal. If that is too much, the skill and the references work without the script; you lose the capacity numbers.

**Does it work outside India?**
Yes. Change `floorRate`, currency labels and payment-day defaults. The templates are English-first with Hinglish variants.

**Will it stop my team from missing approvals?**
No. It makes an approval provable once it exists, and gate 4 stops unapproved work from being published. A human still has to ask.

**Can I white-label it for clients?**
On the White-label tier, yes, with attribution removed.

**Is my client data uploaded anywhere?**
No. The planner reads a local JSON file and writes local CSVs. The skill runs in your own LLM account under that account's terms.

---

## Category and tags

`Business & Operations` · `Agency` · `Content Operations` · `Capacity Planning` · `India` · `Claude Skill` · `Notion` · `Google Sheets`

## Status

Version 0.1.0. Build complete, 16/16 tests passing, package validated. **Ready for owner approval.** No independent third-party audit or public demand test has been run.
