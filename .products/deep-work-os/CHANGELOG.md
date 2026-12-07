# Changelog

All notable changes to Deep Work OS are documented in this file.

The format follows [Keep a Changelog](https://keepachangelog.com/en/1.1.0/) and uses Semantic Versioning.

## [0.1.0] - 2026-12-07

### Added
- Deterministic weekly time auditor and 90-minute block planner (`scripts/audit-week.mjs`) with zero external dependencies and zero network calls.
- Claude skill (`skills/deep-work-os/SKILL.md`) and six reference guides:
  - `energy-map.md`
  - `calendar-defence.md`
  - `ninety-minute-protocol.md`
  - `whatsapp-hygiene.md`
  - `weekly-review-and-sprint.md`
  - `relapse-plan.md`
- Sample 7-day Indian professional week (`examples/sample-week.json`) and generated CSV outputs (`examples/sample-week-audit.csv`, `examples/sample-week-audit-plan.csv`).
- Automated unit test suite (`tests/test-week-audit.test.mjs`, 9 tests).
- Full product documentation, compatibility guide, store listing, and release report (`docs/`).
