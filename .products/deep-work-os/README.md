# Deep Work OS

**Two focused hours a day, without quitting your job.**

A Claude skill, six-reference focus pack, and deterministic weekly time-audit planner built for Indian professionals with a 9-to-7 job, commute, WhatsApp groups, and family commitments.

> Built on one rule: **measure what you logged, not what you intended.**

---

## First successful run (under 60 seconds)

Requires Node.js 18+. Zero external dependencies, zero network calls, zero API keys.

```bash
cd products/december/deep-work-os
node scripts/audit-week.mjs examples/sample-week.json /tmp/my-week-audit
```

Expected output:

```text
Week of 2026-12-01 · target 10h deep work
Free hours 19 · actual deep 6 (31.6% of free) · gap 13h
Sleep avg 6.9h (target 7) · fragmentation 37/100 · best window morning (4h logged)
Recommended 10h/week (7 sessions of 90 min) · 30-day projection 42.9h
Flags: deep work below target; most free hours unclaimed; screen above 3h on 3 days; 2 days with no deep work; unclaimed free time 13h
Written: /tmp/my-week-audit.csv
Written: /tmp/my-week-audit-plan.csv
```

Run the unit test suite:

```bash
node --test tests/*.test.mjs
```

---

## What is inside

| Component | Path | Purpose |
|---|---|---|
| **Deterministic Time Auditor** | `scripts/audit-week.mjs` | Reads `week.json`, computes free hours, fragmentation (0–100), peak window, and a 90-minute block schedule (`*.csv` + `*-plan.csv`). |
| **AI Operator Skill** | `skills/deep-work-os/SKILL.md` | Turns your audit + 30-day goal into a "What to Cut" list, defended schedule, and sprint targets. |
| **Energy Map** | `skills/deep-work-os/references/energy-map.md` | 2-week log to find your 2 sharp hours/day and match tasks to energy. |
| **Calendar Defence** | `skills/deep-work-os/references/calendar-defence.md` | Meeting audit, no-meeting blocks, commute capture, and family-time boundaries. |
| **90-Minute Protocol** | `skills/deep-work-os/references/ninety-minute-protocol.md` | Start ritual, phone parking, single-task rule, and 2-minute shutdown note. |
| **WhatsApp Hygiene** | `skills/deep-work-os/references/whatsapp-hygiene.md` | 4-bucket group audit, 3 reply windows, and "call if urgent" family protocol. |
| **Weekly Review & Sprint** | `skills/deep-work-os/references/weekly-review-and-sprint.md` | 20-minute Sunday review (6 questions) + 30-day side-hustle sprint structure. |
| **Relapse Plan** | `skills/deep-work-os/references/relapse-plan.md` | 48-hour minimum viable reset after a bad week—without guilt or burnout. |
| **Sample Data** | `examples/sample-week.json` | Realistic 7-day Indian weekday + weekend log with pre-generated CSVs. |
| **Automated Tests** | `tests/test-week-audit.test.mjs` | 9 deterministic unit tests covering boundaries, flags, CSV stability, and offline safety. |

---

## Import into Google Sheets or Notion

1. Import `<prefix>.csv` for your daily audit (`awake_hours`, `committed_hours`, `screen_hours`, `free_hours`, `deep_hours`, `fragmentation`, `flags`).
2. Import `<prefix>-plan.csv` for your defended 90-minute blocks (`date`, `weekday`, `block`, `window`, `minutes`, `guard`).

---

## Scope & limitations

- This is a personal planning aid, not medical, mental-health, or employment-law advice.
- It measures what you log; it does not sync automatically with Google Calendar, Outlook, or Screen Time.
- See `COMPATIBILITY.md` for schema rules and `docs/release-report.md` for current verification status.
