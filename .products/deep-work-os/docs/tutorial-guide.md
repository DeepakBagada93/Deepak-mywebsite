# Tutorial Guide — Deep Work OS

Get from zero to your first defended 90-minute schedule in **10 minutes**.

---

## Step 1 — Run the 2-Hour Audit on the Sample Week

```bash
cd products/december/deep-work-os
node scripts/audit-week.mjs examples/sample-week.json /tmp/sample-check
```

Look at the console output:
- **Free hours:** `19h` across the week.
- **Actual deep work:** `6h` (`31.6%` of free hours) — `13h` unclaimed.
- **Best window:** `morning` (`4h` logged).
- **Recommended:** `10h/week` (`7 sessions of 90 min`).
- **Flags:** `screen above 3h on 3 days`, `2 days with no deep work`.

---

## Step 2 — Log Your Own 7 Days

Copy `examples/sample-week.json` to `my-week.json` and fill in your honest numbers for the last 7 days:
- `sleepHours`: actual sleep (not time in bed scrolling).
- `jobHours` & `meetingsHours`: total work hours and how many were spent in meetings.
- `commuteHours`, `familyHours`, `choresHours`: non-negotiable daily commitments.
- `screenHours`: phone/social/YouTube time outside work.
- `deepWorkHours`: uninterrupted focus time on your side hustle or study.
- `peakWindow`: `morning`, `midday`, `evening`, or `night`.
- `restDay`: set `true` on at least one day (e.g., Sunday) so zero blocks are scheduled.

Run:

```bash
node scripts/audit-week.mjs my-week.json my-week-audit
```

---

## Step 3 — Generate Your Weekly Action Plan with AI

1. Open Claude, ChatGPT, or Gemini.
2. Paste `skills/deep-work-os/SKILL.md` (and `references/whatsapp-hygiene.md` or `references/calendar-defence.md` if needed).
3. Paste the console summary from Step 2 + your **single 30-day goal** (e.g., *"Finish 4 AWS mock exams"* or *"Publish 8 LinkedIn posts + 1 lead magnet"*).
4. Ask for your **"What to Cut" list, defended 90-minute schedule, and Week 1 sprint targets**.

---

## Step 4 — Import Into Google Sheets or Notion

- Import `my-week-audit.csv` into Google Sheets to track `fragmentation` and `deep_hours` week over week.
- Import `my-week-audit-plan.csv` into Notion or Google Calendar as your `90-minute` blocks for the upcoming week.

---

## Step 5 — Sunday 20-Minute Review

Every Sunday at 8:00 PM:
1. Update `my-week.json` and re-run `audit-week.mjs`.
2. Answer the 6 review questions in `skills/deep-work-os/references/weekly-review-and-sprint.md`.
3. If you had a bad week, follow the 48-hour reset in `skills/deep-work-os/references/relapse-plan.md` — never carry missed blocks as debt.
