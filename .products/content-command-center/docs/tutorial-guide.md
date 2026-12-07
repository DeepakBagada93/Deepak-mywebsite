# Tutorial — Content Command Center

**Time:** 20 minutes for setup, then 10 minutes a week.
**You need:** Node.js 18+, a terminal, and one real client you are willing to test on.

---

## Part 1 — Run the planner on the sample agency (3 minutes)

```bash
cd content-command-center
node scripts/plan-capacity.mjs examples/sample-workspace.json capacity-plan
```

You should see:

```text
2026-12: 5 active clients · 315h demand of 345.8h billable · 91.1% (tight)
Revenue ₹3,65,000 · blended ₹1159/h · headroom 30.8h
Prospect Rasa Foods: can take now
Prospect Orbit Finance: cannot take now — needs 1 more person or 24.2h of extra capacity
```

Open the two files it wrote:

- `capacity-plan.csv` — one row per client. Look at the `flags` column. Kaya Skincare carries `concentration 41.1%`; Loom & Loom and Tula Tea carry `below floor ₹900/h`; Nivaan Realty carries `payment risk net 60`.
- `capacity-plan-team.csv` — one row per person. Meera is at `134.4%` with `over capacity`.

Read those three lines as a business, not a spreadsheet:

1. One client is 41% of revenue. If Kaya leaves, the agency loses two-fifths of its income in a week.
2. Two retainers are below the hourly floor. The team is busy and those two clients are not paying for the busyness.
3. The team average is fine but one writer is 34% over. That is where the late work comes from.

That is the whole product in one screen. Everything else is process around it.

---

## Part 2 — Set up your own workspace (10 minutes)

```bash
cp examples/sample-workspace.json workspace.json
```

Edit `workspace.json`:

1. `people[]` — one entry per person. `hoursPerWeek` is contracted hours, `billablePct` is the share of those hours that can be sold (start at 70, not 100), `leaveDays` is planned leave this month.
2. `clients[]` — one entry per retainer. `hours` is what you promised, not what it feels like. `retainer` is the monthly fee before GST. `paymentDays` is the agreed credit period.
3. `allocations[]` — who actually does the work. Leave a client unallocated on purpose once; the `unallocated Nh` flag will show you why that is dangerous.
4. `prospects[]` — the next client you are pitching. This is the question the founder actually asks.

Run it:

```bash
node scripts/plan-capacity.mjs workspace.json capacity-plan
```

### How to read the verdict

| Verdict | What it means | What to do this week |
|---|---|---|
| underloaded | Fixed cost is paid and idle | Sell. Do not cut price to fill it. |
| healthy | Room for one more small client | Protect one slack day per person |
| tight | No room without a change | New client needs a hire or a scope cut |
| overloaded | Work is already late | Stop selling; fix delivery first |

### The one rule

Do not promise a start date to a new client while utilisation is above 90% and no hire is approved. Gate 10 exists because that promise is the most expensive sentence in a small agency.

---

## Part 3 — Run one client through the system (one evening)

Open `skills/content-command-center/SKILL.md` in Claude (or any LLM) and paste a real client call transcript or voice-note transcript.

Ask for, in this order:

1. **Workspace card.** "Turn this call into a workspace card using the eight blocks."
2. **Brief.** "Write the nine-field brief. Put everything I did not confirm into out-of-scope."
3. **Calendar.** "Give me the next 30 days as calendar rows with owner, approval due date and status."
4. **Approval request.** "Write the one message that asks for a named approval, with the file name and version."

Then do the human part:

- Send the brief to the client and ask for one word: **confirmed**.
- Put the calendar rows in your sheet or Notion database.
- Send the approval request with the actual file name.

The skill will not invent the client's approval. It gives you the format that makes an approval provable.

---

## Part 4 — The weekly 15-minute audit (every Friday)

Pick five random rows from the master calendar and run five gates:

| Gate | Question | Fail action |
|---|---|---|
| 1 Traceable | Can I reach the brief and the approval from this row? | Fix the row before Monday |
| 3 Named | Is the file named `CLIENT_YYYY-MM-DD_FORMAT_NN_vN`? | Rename |
| 4 Approved | Is there a written approval naming the item? | Do not publish |
| 5 Deadline-safe | Is approval due at least two working days before publish? | Move the date |
| 7 Rights | Can I name the music licence and the talent consent? | Replace the asset |

- 5/5 pass → the system is working.
- 1–2 fail → fix and note the cause.
- 3+ fail → stop production Monday and rebuild intake. The calendar is decorative.

---

## Part 5 — The monthly close (30 minutes, same date every month)

1. Re-run the planner with the month's actual client list.
2. Fill the one-page report from `references/report-templates.md`. Every number gets a source and a date.
3. Write the four-line capacity note above the CSV. The **decision line is mandatory**: hire / hold / cut scope / raise price, with a date and an owner.
4. Send the report before the invoice, not after.

---

## Part 6 — What to change when the agency grows

| Signal | Change |
|---|---|
| Two people at 90%+ for a month | Hire, or cut the lowest-margin retainer |
| One client above 40% of revenue | Add a second anchor client before raising prices |
| More than 20 active clients | Move the calendar to a real PM tool; keep the gates and the planner |
| Revisions above the limit every month | Raise the limit in the brief, not the goodwill in the call |
| Reports slipping past the date | Shorten the report to three metrics and send it anyway |

---

## Troubleshooting

| Message | Cause | Fix |
|---|---|---|
| `clients must contain at least one active client` | All clients paused | Mark one active or add a client |
| `allocation total N exceeds contracted hours M` | Allocated more than sold | Fix the allocation or the contracted hours |
| `owner "X" is not in people[]` | Name mismatch | Use the exact person name |
| `billablePct must be between 0 and 100` | Entered `0.7` | Use `70` |
| CSV opens with all columns in one cell | Regional separator | Import as CSV, not double-click |

---

## What this product will not do

It will not write your content, post it, pull your analytics, invoice your client, or make an approval appear. It makes the operation visible and the promises checkable. The rest is still your job, which is why agencies get paid.
