# Changelog

All notable changes to Content Engine OS are recorded here. Format follows Keep a Changelog; versions follow Semantic Versioning.

## [0.1.0] — 2026-12-06

### Added
- `skills/content-engine-os/SKILL.md` — Claude skill for brief → calendar → hooks → scripts → captions → repurposing → weekly review.
- `skills/content-engine-os/references/` — pillar design, 60-hook library, platform format specs, India calendar overlays, quality gates.
- `scripts/generate-calendar.mjs` — dependency-free, deterministic 90-day calendar generator (CSV).
- `examples/sample-brief.json` and generated `examples/sample-90-day-calendar.csv`.
- `tests/test-calendar-generator.test.mjs` — structure, determinism, overlay and CSV integrity tests.
- `docs/` — product specification, architecture, tutorial, store listing, research dossier, release report.

### Known limitations
- Calendar overlays use fixed-date observances only; lunar festivals must be verified by the buyer (see `references/india-calendar.md`).
- The generator does not call an LLM; scripts and captions require the skill.
- No auto-publishing, analytics import, or image generation.
