# Weekly Review (20 Min) & 30-Day Side-Hustle Sprint

Consistency fails when you track **hours** without **outputs**, or when you plan a whole quarter and abandon it by Week 2. Use a 20-minute Sunday review and a 30-day sprint.

## 1. The 20-Minute Sunday Review (6 Questions)

Run `node scripts/audit-week.mjs week.json` every Sunday evening, then answer these 6 questions:

1. **How many 90-minute blocks did I actually complete?** (Compare `deepHours` vs `recommendedWeekly`.)
2. **What was my biggest time leak?** (Look at `screenHours`, `fragmentation`, and `flags`.)
3. **Which `peakWindow` produced the best work?** (Verify against `bestWindow`.)
4. **What 1 concrete deliverable did I ship this week?** (If zero, the scope was too big.)
5. **What 1 meeting, group, or habit will I cut next week?**
6. **What is my single non-negotiable target for next week?**

- **One metric:** `deepHours` completed (and 1 shipped output).
- **One commitment:** Next week's `sessionsPerWeek` locked on the calendar before Monday 9:00 AM.

## 2. The 30-Day Side-Hustle Sprint

Never run more than **one primary 30-day goal** alongside a full-time job.

| Week | Focus | Example (Creator) | Example (Developer / Upskilling) |
|---|---|---|---|
| **Week 1** | Baseline + Setup | Run 7-day audit; write 3 scripts | Run 7-day audit; finish 2 core modules |
| **Week 2** | Volume / Reps | Record & publish 3 short-form assets | Build 1 working feature / 12 practice problems |
| **Week 3** | Distribution / Polish | Publish 3 more + 1 lead magnet | Add tests, README, deploy live demo |
| **Week 4** | Review + Ship | Audit 30-day numbers; plan Month 2 | Publish case study / apply or pitch 5 leads |

## 3. Capacity Reality Check

`audit-week.mjs` computes `thirtyDayProjection = (recommendedWeekly * 30) / 7`.
If your realistic projection is **30–45 hours/month**, do not plan a 120-hour project for a 30-day sprint. Scope the sprint to fit **35 hours** and actually finish it.
