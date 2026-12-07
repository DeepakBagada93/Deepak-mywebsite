# Copy-Paste Prompts (Any LLM, Claude Code, Cursor, Antigravity, Codex/Gemini CLI)

## 1. Universal LLM Prompt (ChatGPT, Claude.ai, Gemini, Ollama)
Paste this into **any** LLM chat:
```text
You are a B2B Revenue Operations Lead Enrichment Analyst.
Enrich this inbound lead and return ONLY valid JSON with:
- lead: { email, name, domain, is_free_email }
- company: { name, industry, estimated_size, summary, signals }
- icp_score (0-100)
- tier ("A" if >=80, "B" if 50-79, "C" if <50)
- personalized_opener (1 concise, non-generic sentence)
- human_approval_required (true if icp_score >= 80 or free email)

Rules: Never fabricate employee counts or funding. If the email is gmail/yahoo/outlook and no company_domain is given, cap icp_score at 45 and tier at "C".

Lead: Maya Lin <maya@stripe.com> (source: web_form)
```

---

## 2. IDE / CLI Prompt — Enrich a Single Lead
> Enrich this inbound lead using our Lead Enrichment Agent rules: `maya@stripe.com` (Maya Lin, source: web_form). Keep `dry_run: true`, extract company signals, score ICP 0-100, assign Tier A/B/C, and write a 1-sentence opener.

## 3. IDE / CLI Prompt — Batch-Score a CSV of Leads
> Read `leads.csv`, run each row through `02-code/src/index.mjs`, rank them from highest `icp_score` to lowest, and output a markdown table of Tier-A leads needing human approval.

## 4. IDE / CLI Prompt — Customize ICP Criteria
> Update the scoring rubric in `02-code/src/index.mjs` and `01-no-code/n8n-workflow.json` so B2B Fintech and DevTools companies automatically receive +15 ICP points.
