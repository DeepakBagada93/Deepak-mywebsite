# Capacity and Pricing

The founder's real constraint is not creativity. It is **billable hours already promised**. This reference turns the retainer list into a capacity number, a margin number and a hiring decision.

## 1. The formula

```
capacity_hours   = hours_per_week × (working_days / 5) − leave_days × 8
billable_hours   = capacity_hours × billable_pct
team_billable    = Σ billable_hours
demand_hours     = Σ active client hours
utilisation      = demand_hours / team_billable × 100
headroom_hours   = team_billable − demand_hours
blended_rate     = active revenue / demand_hours
client_rate      = retainer / contracted hours
```

`working_days` defaults to 22. `billable_pct` defaults to 70% — the other 30% is sales, admin, revisions and the work nobody invoices.

Run it:

```bash
node scripts/plan-capacity.mjs examples/sample-workspace.json capacity-plan
```

Outputs `capacity-plan.csv` (clients) and `capacity-plan-team.csv` (people), plus a console summary.

## 2. Worked example (the sample workspace)

| Person | Hours/week | Capacity | Billable at % | Assigned | Load |
|---|---:|---:|---:|---:|---:|
| Priya (account lead) | 40 | 160 | 112 (70%) | 75 | 67% |
| Arjun (editor) | 40 | 176 | 140.8 (80%) | 115 | 81.7% |
| Meera (writer) | 30 | 124 | 93 (75%) | 125 | **134.4%** |
| **Team** | | **460** | **345.8** | **315** | **91.1%** |

Demand: 315 hours. Revenue: ₹3,65,000. Blended: ₹1,159/hour. Headroom: 30.8 hours.

Read it in four lines:

1. The team is **tight** at 91.1%; there is less than one client-week of slack.
2. **Meera is over capacity** at 134.4%. The team number hides the real problem.
3. **Kaya Skincare is 41.1% of revenue.** One departure ends the month.
4. **Rasa Foods (30h) fits; Orbit Finance (55h) needs one more person.**

That is the whole capacity conversation, in one page, before the founder promises a start date.

## 3. Utilisation bands

| Utilisation | Verdict | What to do |
|---:|---|---|
| < 50% | structurally underloaded | Cut fixed cost or sell hard; the team is being paid to wait |
| 50–69% | underloaded | Sell; protect one slack day per person |
| 70–89% | healthy | Hold; no new client without a scope conversation |
| 90–100% | tight | New client only with a hire, a swap or a scope cut |
| > 100% | overloaded | Stop selling; work is already late or being done badly |

Two cautions:

- A team can be 80% utilised overall and still have one person at 130%. Always read the per-person rows.
- Billable percentage is a policy, not a fact. If the founder bills 90% of the week, sales and admin are being done at night.

## 4. Hiring math

```
extra_hours_needed = demand + prospect_hours − team_billable
average_billable_per_person = team_billable / headcount
hire_needed = ceil(extra_hours_needed / average_billable_per_person)
```

For Orbit Finance (55 hours): `315 + 55 − 345.8 = 24.2`; average billable per person is `115.3`; so **one hire** covers it.

But a hire is not free. Before hiring, check:

1. **Pipeline:** is there a second prospect behind this one? One client does not justify a salary.
2. **Ramp:** a new editor needs 2–4 weeks before billable output.
3. **Cash:** three months of salary in the bank, or a signed retainer that covers it.
4. **Alternative:** can the work be scoped down, freelanced for one month, or moved to a template?

A freelancer at ₹500–₹1,200/hour is usually cheaper than a hire until demand is sustained for three months.

## 5. Retainer floor

A retainer is below the floor when `retainer / contracted_hours < floor_rate`.

Set the floor from the **cost** side, not the market side:

```
floor_rate = (monthly_cost + target_profit) / billable_hours
```

Example: ₹4,50,000 monthly cost (salaries, tools, rent) + ₹1,50,000 target profit = ₹6,00,000; divided by 345.8 billable hours = **₹1,735/hour**. Any client below that rate is subsidised by the rest.

In the sample, the floor is set to ₹900/hour to keep the first run simple. Loom & Loom (₹818/h) and Tula Tea (₹700/h) are flagged. The fix is one of three:

1. Raise the retainer at renewal.
2. Reduce the hours (fewer revisions, fewer formats).
3. Replace the client with one at or above the floor.

Do not keep a below-floor client "for the portfolio" unless the portfolio is measurably winning better clients.

## 6. Concentration risk

`client_revenue / total_active_revenue > 40%` is flagged as concentration.

Why 40%: at 40%, losing the client removes two-fifths of revenue and likely one or two salaries. At 50%, the client effectively owns the agency and will start acting like it.

Mitigations:

- Cap any single client at 35% of revenue at the next renewal.
- Keep two prospects warm even when full.
- Build one productised offer that does not depend on a single retainer.
- Do not hire against a single client's demand.

## 7. Scope creep

Scope creep is any recurring work that is not in the retainer. It usually arrives as a small favour.

| Signal | Cost | Response |
|---|---|---|
| "Just one more reel" every week | 2–4 h/month | Show the deliverable count and the change-request price |
| Approvals over WhatsApp at 11pm | Founder burnout | Reply window; written requests only |
| Client edits the caption after approval | Version churn | Freeze the version; change = new version |
| New platform "for free" | 4–8 h/month | Add it to the retainer or decline |
| Monthly report becomes a 12-slide deck | 3–5 h/month | One page, fixed template |

The rule: **one exception is a favour; two is the new baseline.** Log the first one.

## 8. Pricing the tiers

| Tier | Price (INR) | Client capacity | Use |
|---|---:|---:|---|
| Studio | 2,999 | up to 5 clients | Solo founder or two-person team |
| Agency | 7,999 | up to 20 clients | 3–15 person agency |
| White-label | 14,999 | unlimited clients, 5 seats | Agency reselling the workspace as a client portal |

Price against the cost of the problem, not the template:

- One extra client at ₹50,000/month pays for the Agency tier **6× in the first month**.
- One prevented client loss is worth **3–5 years** of the price.
- One junior hire costs ₹25,000–₹40,000/month; the product is cheaper than the first month.

## 9. Monthly capacity review (20 minutes)

On the same date as the client reports:

1. Re-run the planner with the new month's hours and retainers.
2. Check the verdict and per-person load.
3. List clients below the floor and clients above 35% of revenue.
4. Decide one action: raise a price, cut a scope, hire, or decline a prospect.
5. Write the decision in `progress.json` or the agency log, with a date.

A capacity review that produces no decision is a report, not a review.
