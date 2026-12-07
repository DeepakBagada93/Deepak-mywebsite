# Relapse Plan — What to Do After a Bad Week

Every working professional will have a bad week: a production outage, a family function, travel, fever, or an intense sprint at the day job. Most productivity systems break here because the user feels behind, tries to "catch up" with a 4-hour Sunday marathon, burns out, and quits.

Deep Work OS assumes bad weeks **will** happen and builds in a 48-hour reset.

## 1. The Zero-Guilt Rule

- **Never carry missed blocks forward as debt.** If you missed 4 blocks during a wedding week, you do **not** owe yourself 6 hours next week. Debt creates avoidance.
- Mark the week honestly in `week.json` (`deepWorkHours: 0` where needed) and move on.

## 2. The 48-Hour Minimum Viable Reset

After a bad week, do **not** aim for your full `targetWeeklyDeepHours`. Run a 2-day reset:
1. **Sleep first:** Hit `sleepTargetHours` for 2 consecutive nights. If `avgSleep < sleepTarget - 0.5`, sleep is your only productivity task.
2. **One 45-minute micro-block:** Pick the smallest possible next action from your last shutdown note and do just 45 minutes (half a block) to break inertia.
3. **Clear the physical & digital desk:** Close 30 browser tabs, mute 2 noisy WhatsApp groups, and write tomorrow's single task on a sticky note.

## 3. When to Lower Your Weekly Target

Lower `targetWeeklyDeepHours` for 2 weeks if:
- `jobHours + commuteHours > 55h/week` temporarily, or
- `freeHours < 10h/week` in `audit-week.mjs`, or
- `avgSleep < 6.0h` for 5+ days.

**5 honest hours/week for 12 weeks (60 hours)** beats **15 planned hours/week that you quit in Week 3 (0 hours)**.
