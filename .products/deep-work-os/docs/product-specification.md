# Product Specification — Deep Work OS v0.1.0

**Slug:** `deep-work-os`
**Category:** `ai-os`
**Promise:** *"Two focused hours a day, without quitting your job."*

---

## 1. Buyer & Jobs-to-be-Done

**Primary buyer:** Indian salaried professional, freelancer with a day job, or exam/upskilling student who has 3–4 usable hours outside work and loses them to meetings, commute fatigue, WhatsApp, and phone scroll.

**Core jobs:**
1. **Audit where the week actually goes** without manual spreadsheet math (`scripts/audit-week.mjs`).
2. **Cut the top 2–3 time leaks** (recurring status meetings, WhatsApp groups, bedroom phone scroll).
3. **Lock 90-minute deep-work blocks** into the buyer's actual `bestWindow` without sacrificing sleep or a weekly rest day.
4. **Ship one 30-day sprint** and recover from bad weeks in 48 hours without guilt.

---

## 2. Scope (Included in v0.1.0)

| Deliverable | Path | Status |
|---|---|---|
| Deterministic weekly time auditor | `scripts/audit-week.mjs` | Implemented & tested |
| AI operator skill | `skills/deep-work-os/SKILL.md` | Implemented |
| Energy Map reference | `skills/deep-work-os/references/energy-map.md` | Implemented |
| Calendar Defence reference | `skills/deep-work-os/references/calendar-defence.md` | Implemented |
| 90-Minute Protocol reference | `skills/deep-work-os/references/ninety-minute-protocol.md` | Implemented |
| WhatsApp Hygiene reference | `skills/deep-work-os/references/whatsapp-hygiene.md` | Implemented |
| Weekly Review & 30-Day Sprint reference | `skills/deep-work-os/references/weekly-review-and-sprint.md` | Implemented |
| Relapse Plan reference | `skills/deep-work-os/references/relapse-plan.md` | Implemented |
| Sample 7-day week & CSVs | `examples/sample-week*` | Implemented & synced |
| Automated unit tests | `tests/test-week-audit.test.mjs` | 9/9 passing |

---

## 3. Non-Goals (Explicitly Excluded)

- No hosted SaaS web app, mobile app, or user login.
- No live API integration with Google Calendar, Outlook, WhatsApp, or Screen Time.
- No medical sleep advice, ADHD diagnosis, or employment-law guidance.
- No generic "wake up at 4 AM / quit your job" hustle content.

---

## 4. Draft Pricing Tiers (Pending Owner Approval)

| Tier | India (INR) | US (USD) | Includes |
|---|---:|---:|---|
| **Starter** | ₹299 | $9 | `audit-week.mjs` + sample week + 90-min & WhatsApp checklists |
| **Full OS** | ₹999 | $29 | Full 6-reference pack + `SKILL.md` + 30-day sprint & Sheets/Notion CSV templates |
| **Team / Cohort** | ₹2,499 | $79 | 10-seat internal team or student/upskilling cohort licence |

---

## 5. Acceptance Criteria

1. `node scripts/audit-week.mjs examples/sample-week.json` runs offline with zero dependencies and produces deterministic CSVs.
2. `node --test tests/*.test.mjs` passes 100% of unit tests.
3. `skills/deep-work-os/SKILL.md` has valid YAML frontmatter and references all six playbooks.
4. `node .agent/scripts/validate-product.mjs products/december/deep-work-os` and `audit-package.mjs` pass with zero failures.
