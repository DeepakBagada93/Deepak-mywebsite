# No-Code Setup Guide (`01-no-code/`) — n8n, Make.com & Zapier

Run the **Lead Enrichment & ICP Scorer Agent** with zero coding required.

---

## Option A: n8n (Recommended — 5 Minutes)

### 1. Import the Workflow
1. Open your n8n dashboard (Cloud or Self-Hosted).
2. Click **Workflows → Add Workflow → Import from File**.
3. Select `01-no-code/n8n-workflow.json`.

### 2. Connect Your Credentials
- **OpenAI: Enrich & Score ICP** node → Select or create your OpenAI API credential (`gpt-4o-mini` works great and costs ~$0.0005 per lead).
- **Slack: Notify Sales Team** node → Connect your Slack OAuth/Bot credential and choose your channel (default `#vip-leads`).

### 3. Test in Safe Dry-Run Mode
1. Click **Test Workflow** at the bottom of the n8n canvas.
2. Send a `POST` request to the **Test Webhook URL** shown in the first node:
   ```bash
   curl -X POST https://YOUR-N8N-URL/webhook-test/enrich-lead \
     -H "Content-Type: application/json" \
     -d '{"email":"maya@stripe.com","name":"Maya Lin","dry_run":true}'
   ```
3. Inspect the **Code: Dry Run Output** node — you will see the full enriched JSON (`icp_score`, `tier`, `personalized_opener`) without posting to Slack.

### 4. Go Live
1. Toggle the workflow **Active** (top-right switch).
2. Point your website form (Typeform, Tally, Webflow, HubSpot, Meta Lead Ads) to the **Production Webhook URL** with `"dry_run": false`.

---

## Option B: Make.com & Zapier
Follow the exact module-by-module mapping in `01-no-code/make-zapier-guide.md`.

---

## Troubleshooting
- **Free email leads (`gmail.com`, `yahoo.com`):** The `IF: Corporate Domain?` node intentionally routes free emails straight to `Code: Dry Run Output` so you don't waste LLM tokens scraping `gmail.com`.
- **Company website blocks scraping:** `HTTP: Fetch Company Homepage` has `continueOnFail: true`, so the workflow still completes cleanly.
