# Make.com & Zapier Setup Guide — Lead Enrichment Agent

## Make.com Scenario Mapping (5 Modules)
1. **Webhooks → Custom Webhook:** Receives `{ email, name, company_domain, source, dry_run }`.
2. **Tools → Set Variables:** Extract `domain = split(email; "@")[2]` and check if it is a free consumer domain (`gmail.com`, `yahoo.com`, `outlook.com`).
3. **HTTP → Make a Request:** `GET https://{{domain}}` (strip HTML tags with Text Parser).
4. **OpenAI → Create a Completion (JSON Mode):** Pass the system prompt from `agent-blueprint.md` to return `icp_score`, `tier`, `company`, and `personalized_opener`.
5. **Router (HITL & Dry-Run Gate):**
   - Route 1 (`dry_run = false` AND `icp_score >= 80`): **HubSpot → Create/Update Contact** + **Slack → Send Message** to `#vip-leads`.
   - Route 2 (`dry_run = true` OR `icp_score < 80`): **Google Sheets → Add a Row** for human review.

## Zapier Zap Mapping (4 Steps)
1. **Trigger:** Webhooks by Zapier (Catch Hook) or Typeform / HubSpot New Contact.
2. **Formatter by Zapier:** Text → Split on `@` to isolate domain.
3. **Webhooks by Zapier (GET)** or **Clearbit/Apollo** step to pull company summary.
4. **ChatGPT (OpenAI) → Conversation (Structured Output)** → **Filter by Zapier** (`dry_run` is false) → **Slack / HubSpot**.
