# System Architecture — Deep Work OS

## 1. Component Overview

Deep Work OS is a **local-first, zero-dependency operating system** with three layers:

1. **Deterministic Computation Layer (`scripts/audit-week.mjs`)**
   - Pure ESM Node.js script using only `node:fs`, `node:path`, and `node:url`.
   - Validates `week.json` inputs strictly (dates, ranges, `committed <= awake`, `meetingsHours <= jobHours`).
   - Computes daily `free`, `utilisation`, `fragmentation` (0–100), `bestWindow`, `recommendedWeekly` (capped at `60%` of `freeHours`), `sessionsPerWeek`, `thirtyDayProjection`, and actionable `flags`.
   - Outputs two UTF-8 CSVs: `<prefix>.csv` (daily audit) and `<prefix>-plan.csv` (90-minute block schedule, max 2/day, 0 on `restDay`).
2. **Knowledge & SOP Layer (`skills/deep-work-os/references/*.md`)**
   - Six focused markdown playbooks: Energy Map, Calendar Defence, 90-Minute Protocol, WhatsApp Hygiene, Weekly Review & Sprint, and Relapse Plan.
3. **AI Operator Layer (`skills/deep-work-os/SKILL.md`)**
   - Portable prompt/skill instructions for Claude, ChatGPT, or Gemini that read the audit numbers + user's 30-day goal and output a tailored "What to Cut" list, defended schedule, and weekly sprint.

---

## 2. Data Flow

```text
week.json (user's 7-day log)
   │
   ▼
scripts/audit-week.mjs  ──(offline, deterministic)──▶  <prefix>.csv + <prefix>-plan.csv
   │                                                          │
   ▼                                                          ▼
Summary + Flags  ──▶  skills/deep-work-os/SKILL.md  ──▶  Sheets / Notion / Weekly Plan
```

---

## 3. Setup, Dependencies & Permissions

- **Setup:** Unzip archive, `cd deep-work-os`, run `node scripts/audit-week.mjs examples/sample-week.json`.
- **Dependencies:** Node.js 18+ only. Zero `npm` packages, zero `.env` files, zero API keys.
- **Permissions:** Local file read (input JSON) and local file write (output CSVs) in the user-specified directory. No network access, no child processes, no registry/system changes.
- **Prompt-injection boundary:** `SKILL.md` operates only on the user's own time log and goal; it never executes shell commands on untrusted external content.

---

## 4. Rollback

Because `audit-week.mjs` is stateless and writes only the two target CSV files:
- To undo a run, delete `<prefix>.csv` and `<prefix>-plan.csv`.
- No database migrations, background daemons, or global config files are created.
