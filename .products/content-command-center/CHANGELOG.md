# Changelog

All notable changes to Content Command Center are recorded here. Format follows Keep a Changelog; versions follow Semantic Versioning.

## [0.1.0] — 2026-12-07

### Added
- `skills/content-command-center/SKILL.md` — the operations-lead skill: workspace card, scoped brief, 30-day calendar, approval pipeline, capacity check, monthly report.
- `skills/content-command-center/references/client-workspace.md` — the eight blocks every client gets, plus the naming convention and access list.
- `skills/content-command-center/references/brief-intake.md` — call or voice note → nine-field brief, with out-of-scope and revision limit.
- `skills/content-command-center/references/approval-pipeline.md` — five stages, SLAs, the timestamped log format and the day-30 payment ladder.
- `skills/content-command-center/references/capacity-and-pricing.md` — utilisation, per-person load, margin, concentration, payment risk and the hiring signal.
- `skills/content-command-center/references/quality-gates.md` — ten gates, two of them stop gates, plus the weekly 15-minute gate audit.
- `skills/content-command-center/references/report-templates.md` — monthly report, weekly update, escalation, capacity note and approval log.
- `scripts/plan-capacity.mjs` — dependency-free, deterministic capacity and margin planner (two CSVs + console summary).
- `examples/sample-workspace.json` — 3 people, 6 clients (1 paused), 9 allocations, 2 prospects.
- `examples/sample-capacity-plan.csv`, `examples/sample-capacity-plan-team.csv` — generated and kept in sync by a test.
- `tests/test-capacity-planner.test.mjs` — 16 tests: capacity maths, per-person load, margin, concentration, floor, payment risk, unallocated hours, prospect fit, validation errors, determinism, CSV integrity.
- `docs/` — product specification, architecture, tutorial, store listing, research dossier, test plan, test results, release report.

### Design decisions
- The deterministic core is a **capacity and margin planner**, not a content generator. The buyer's pain is agency operations (lost briefs, unnamed approvals, oversold capacity), and that pain is measurable.
- The planner treats `paused` clients as listed but excluded from demand and revenue, so the agency can see what a restart would cost.
- Concentration is computed on active revenue only and flagged above 40%, because a single-client dependency is the most common small-agency failure.
- The skill uses `report-templates.md` for the one-page report instead of generating a long deck.

### Known limitations
- Contracted hours are not actual hours. The plan is only as good as the estimates.
- No integration with schedulers, analytics, CRM, Notion or accounting tools.
- No content generation; pair with Content Engine OS and Repurpose OS.
- Approval enforcement is procedural: the system defines the gate and the log, a human still asks for the named confirmation.
- Sample workspace is illustrative, not a benchmark.
