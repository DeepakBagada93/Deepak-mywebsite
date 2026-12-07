# Changelog

All notable changes to Repurpose OS are recorded here. Keep a Changelog format; Semantic Versioning.

## [0.1.0] — 2026-12-06

### Added
- `skills/repurpose-os/SKILL.md` — clip scoring, platform-native rewriting, Hinglish adaptation, quality gates.
- `skills/repurpose-os/references/` — clip rules, derivative matrix, platform grammar, language notes, quality gates.
- `scripts/plan-repurpose.mjs` — deterministic transcript → 8 scored clips → 24-post schedule.
- `examples/sample-transcript.json` and generated clip/post CSVs.
- `examples/sample-rewrites.md` — full worked pack: audit, scored clips, reel/carousel/LinkedIn/X/WhatsApp/newsletter rewrites, Hinglish notes and gate results.
- `tests/test-plan-repurpose.test.mjs` — selection, ordering, determinism, validation, CSV integrity.
- `docs/` — specification, architecture, tutorial, store listing, research dossier, test plan/results, release report.

### Known limitations
- The scorer is lexical, not semantic; it finds signals, not meaning. Human review of the top 8 is mandatory.
- No transcription, video cutting or caption rendering.
- Hinglish/Indic rewriting is produced by the skill, not the script.
