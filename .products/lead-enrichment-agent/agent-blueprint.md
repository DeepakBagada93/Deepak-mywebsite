# Agent Blueprint: B2B Inbound Lead Enrichment & ICP Scorer Agent

**Slug:** `lead-enrichment-agent`  
**Target Buyer:** B2B SaaS Founders, Marketing Agencies, Sales Teams  
**Core ROI Claim:** Eliminates 6+ hours/week of manual lead research and routes high-ticket Tier-A leads in under 10 seconds  
**Recommended Website Price:**
- **Global (US / Dubai / Australia):** $129 Business & Team · $349 Agency / Multi-Client · $899 Enterprise / Done-For-You
- **India (PPP + UPI/Cashfree):** ₹2,499 Business & Team · ₹7,999 Agency / Multi-Client · ₹24,999 Enterprise / Done-For-You

---

## 1. Canonical Input / Output Contract

| Field | Type | Required | Description |
|---|---|---|---|
| `email` | string | Yes | Lead's work or personal email address |
| `name` | string | No | Lead's full name |
| `company_domain` | string | No | Optional explicit domain (extracted from `email` if omitted) |
| `source` | string | No | Acquisition channel (`web_form`, `stripe_trial`, `meta_ad`, `csv_import`) |
| `dry_run` | boolean | No | Default `true` on first run; simulates CRM write and Slack/email outreach |

**Expected Output Schema (JSON):**
```json
{
  "status": "success | needs_review | error",
  "lead": {
    "email": "maya@acmecloud.io",
    "name": "Maya Lin",
    "domain": "acmecloud.io",
    "is_free_email": false
  },
  "company": {
    "name": "Acme Cloud Inc.",
    "industry": "B2B SaaS",
    "estimated_size": "51-200",
    "summary": "Cloud observability platform for Kubernetes teams.",
    "signals": ["Hiring DevOps Engineers", "Enterprise pricing page detected"]
  },
  "icp_score": 88,
  "tier": "A | B | C",
  "personalized_opener": "Saw Acme Cloud is scaling Kubernetes observability — happy to share how teams cut triage time by 40%.",
  "actions_taken": ["dry_run: would upsert HubSpot contact", "dry_run: would notify #vip-leads"],
  "human_approval_required": true
}
```

---

## 2. System Prompt & Guardrails

```text
Role: Senior B2B Revenue Operations & Lead Enrichment Analyst
Goal: Given a raw inbound lead and fetched company website/API signals, produce an accurate company profile, a 0-100 ICP fit score, a Tier (A >= 80, B = 50-79, C < 50), and a concise, non-generic 1-sentence outreach opener.
Constraints:
- Never fabricate employee counts, funding rounds, or tech stack items not present in the fetched evidence.
- If the email uses a free consumer domain (gmail.com, yahoo.com, outlook.com) and no company_domain is given, cap icp_score at 45 and set tier="C" with status="needs_review".
- Always return valid JSON matching the output schema.
- Set human_approval_required=true before any external outreach or CRM overwrite when icp_score >= 80 or dry_run=true.
```

---

## 3. Human-in-the-Loop (HITL) Checkpoints

- **Irreversible Action:** Sending personalized outreach emails or overwriting existing CRM deal stages.
- **Approval Channel:** Slack `#vip-leads` interactive alert (with lead summary, score, and suggested opener) or CLI/IDE confirmation prompt.
- **Fallback on Timeout/Error:** Log raw payload + error reason to Google Sheets / Airtable dead-letter tab and continue without dropping the lead.

---

## 4. Multi-Platform Mapping Matrix

| Capability | 01 No-Code (n8n / Make) | 02 Code (Node.js) | 03 AI IDE (Claude Code / Cursor / Antigravity) | 04 MCP & API |
|---|---|---|---|---|
| **Trigger** | Webhook Node (`POST /enrich-lead`) | HTTP server (`POST /enrich`) or CLI | Slash command / Skill invocation | MCP tool `enrich_and_score_lead` / OpenAPI |
| **Enrichment** | HTTP Request (Homepage + Apollo/Clearbit) | `fetchCompanySignals()` + optional Apollo API | `prompts.md` + web/shell fetch | MCP tool fetches domain metadata |
| **Scoring** | OpenAI / Anthropic JSON Node | `scoreLeadWithLLM()` + deterministic fallback | Host IDE model + `CLAUDE.md` / `SKILL.md` | MCP server returns structured JSON |
| **Safety Gate** | `IF` node checking `dry_run` & `tier` | `DRY_RUN=true` env flag (default on) | Explicit user confirmation before sending | `dry_run` boolean param (default `true`) |
