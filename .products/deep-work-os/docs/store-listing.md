# Store Listing — Deep Work OS (Draft)

> **Status:** Draft pending owner approval of pricing, licence terms, and refund policy.

---

## Headline

**Deep Work OS: Two Focused Hours a Day, Without Quitting Your Job**

## Subheadline

An offline weekly time auditor, Claude/ChatGPT skill, and 6-playbook focus system built for Indian professionals juggling a 9-to-7 job, commute, WhatsApp groups, and family commitments.

---

## The Problem

Most productivity templates assume you have a silent home office, no commute, and total control over your calendar.

If you work 9-to-7 in India, your real week looks like this:
- Meetings expand to eat your afternoon.
- Commute + evening family expectations leave 2–3 tired hours.
- WhatsApp groups and phone scrolling turn a 20-minute break into 90 minutes.
- Sunday ends with guilt: *"I should have worked on my side hustle / studied."*

## What You Get

1. **Deterministic 2-Hour Audit (`scripts/audit-week.mjs`)** — Log 7 days in JSON, run one command (offline, zero dependencies), and see your exact `freeHours`, `fragmentation` score (0–100), `bestWindow`, and a defended 90-minute block schedule (`CSV` ready for Google Sheets & Notion).
2. **AI Focus Operator (`SKILL.md`)** — Paste your audit + 30-day goal into Claude, ChatGPT, or Gemini to get your "What to Cut" list, defended schedule, and weekly sprint targets.
3. **6 India-Specific Playbooks:**
   - **Energy Map:** Find your 2 sharp hours/day and match tasks to energy.
   - **Calendar Defence:** Meeting audit, no-meeting blocks, commute capture, family boundaries.
   - **90-Minute Protocol:** 3-minute start ritual, phone parking, single-task rule, 2-minute shutdown note.
   - **WhatsApp Hygiene:** 4-bucket group audit, 3 reply windows, and the "call if urgent" family script.
   - **Weekly Review & 30-Day Sprint:** 20-minute Sunday review (6 questions) + 4-week deliverable plan.
   - **Relapse Plan:** 48-hour minimum viable reset after a bad week—without guilt or burnout.

---

## Pricing (Draft — Pending Owner Approval)

| Tier | India (INR) | Global (USD — US, AU, UK, CA) | Rights & Scope |
|---|---:|---:|---|
| **Solo** | **₹299** | **$15** | 1 seat — full 6-playbook pack, `SKILL.md`, `audit-week.mjs`, and CSV templates |
| **Agency / Cohort** | **₹999** | **$49** | Up to 10 seats — internal team, upskilling cohort, or study group licence |
| **All-in-One Suite — Solo** | **₹2,499** | **$99** | All 5 December OS products (1 seat — save 46% INR / 53% USD) |
| **All-in-One Suite — Agency** | **₹6,999** | **$249** | All 5 December OS products (10 seats + client/white-label rights — save 50%+) |

---

## Requirements & Limitations

- Requires Node.js 18+ to run `scripts/audit-week.mjs` locally (no `npm install`, no API keys).
- Works with Claude, ChatGPT, Gemini, Google Sheets, Excel, and Notion.
- Measures what you log manually; does not auto-sync with Google Calendar or phone Screen Time.
- Personal planning aid only—not medical or career/legal advice.
