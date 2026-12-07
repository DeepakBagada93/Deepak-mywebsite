---
name: lead-enrichment-agent
description: >-
  Enrich inbound B2B leads from email or domain, extract company signals, score ICP fit (0-100, Tier A/B/C), and draft a personalized outreach opener with DRY_RUN safety.
---

# skill: lead-enrichment-agent

## Workflow
1. Accept `email`, optional `name`, `company_domain`, and `dry_run` (default `true`).
2. Run `node 02-code/src/index.mjs --email "<email>" --name "<name>"` or inspect the corporate domain directly.
3. Return the canonical JSON enrichment report (`icp_score`, `tier`, `signals`, `personalized_opener`).
4. Require explicit user approval before triggering live CRM or Slack/email actions.
