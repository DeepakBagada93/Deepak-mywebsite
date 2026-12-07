# Buyer Quickstart: B2B Inbound Lead Enrichment & ICP Scorer Agent

Welcome! You can run this AI agent in **under 10 minutes** using **any** workflow tool, programming language, LLM chat UI, AI IDE, or CLI you already use.

## Pick Your Stack in 30 Seconds

| If you want to use... | Open this folder | Time to live |
|---|---|---|
| **No-Code** (n8n, Make.com, Zapier) | `01-no-code/` | ~5 mins |
| **Code** (Node.js 18+ CLI & Webhook API) | `02-code/` | ~5 mins |
| **Any LLM Chat** (ChatGPT, Claude.ai, Gemini, Ollama) | `03-ide-agents/prompts.md` | ~1 min |
| **AI IDEs & CLIs** (Claude Code, Antigravity, Cursor, Windsurf, Codex CLI, Gemini CLI) | `03-ide-agents/` | ~2 mins |
| **MCP & Website API** (Claude Desktop, Custom GPT Actions, REST) | `04-mcp-and-api/` | ~5 mins |

---

## Credentials Checklist
- [ ] **LLM API Key** (`OPENAI_API_KEY`, `ANTHROPIC_API_KEY`, or `GEMINI_API_KEY`) — optional in `02-code/` if testing heuristic/dry-run mode first.
- [ ] **Optional Slack Alert:** `SLACK_WEBHOOK_URL` (fires for Tier-A VIP leads when `DRY_RUN=false`).

---

## Track 1: No-Code (`01-no-code/`) — n8n, Make.com, Zapier
1. **n8n:** Open n8n → **Workflows → Import from File** → select `01-no-code/n8n-workflow.json`.
2. Attach your **OpenAI** and **Slack** credentials to the highlighted nodes.
3. Click **Test Workflow** and POST the sample payload below to the Webhook URL.
4. **Make.com / Zapier:** Follow `01-no-code/make-zapier-guide.md`.
5. **Go Live:** Set `dry_run: false` in the incoming payload and activate the workflow.
*Full walkthrough & troubleshooting:* `01-no-code/README.md`

---

## Track 2: Code (`02-code/`) — CLI & Webhook Server
1. **Configure:**
   ```bash
   cd 02-code
   cp .env.example .env
   ```
   *(Leave `DRY_RUN=true` for your first test — no external Slack/CRM calls will fire.)*
2. **One-Shot CLI Test:**
   ```bash
   npm run test:sample
   # or any custom lead:
   node src/index.mjs --email maya@stripe.com --name "Maya Lin"
   ```
3. **Webhook Server Mode (`POST /enrich`):**
   ```bash
   npm start
   ```
*Full endpoints, `curl` examples, and production deployment:* `02-code/README.md`

---

## Track 3: Any LLM, AI IDE & CLI (`03-ide-agents/`)
- **ChatGPT / Claude.ai / Gemini / Perplexity Web UI:** Copy the **Universal LLM System + User Prompt** from `03-ide-agents/prompts.md` and paste your lead email/domain.
- **Claude Code (`claude` CLI):** Copy `03-ide-agents/CLAUDE.md` to your project root, run `claude`, and ask it to enrich any lead or CSV.
- **Antigravity (`agy`):** Copy `03-ide-agents/agent-skill/` to `.agent/skills/lead-enrichment-agent/`, then ask Antigravity to run `lead-enrichment-agent`.
- **Cursor / Windsurf:** Copy `03-ide-agents/.cursorrules` to your project root, open Chat/Composer (`Cmd+L` / `Cmd+I`), and paste a prompt from `03-ide-agents/prompts.md`.
- **Codex CLI / Gemini CLI:** Copy `03-ide-agents/agent-skill/SKILL.md` into your workspace and run your CLI with a prompt from `03-ide-agents/prompts.md`.
*Full per-tool setup & commands:* `03-ide-agents/README.md`

---

## Track 4: MCP & Website API (`04-mcp-and-api/`)
1. **Claude Desktop / Cursor / Claude Code MCP:** Copy `04-mcp-and-api/mcp-config-snippet.json` into your MCP config (replace `/ABS/PATH/TO/` with your real path) and restart.
2. **ChatGPT Custom GPT / Website Form:** Import `04-mcp-and-api/openapi.yaml` or point your form webhook to `POST http://localhost:3099/enrich`.
*Full macOS/Windows/Linux MCP paths:* `04-mcp-and-api/README.md`

---

## Sample Test Payload
```json
{
  "email": "maya@stripe.com",
  "name": "Maya Lin",
  "source": "web_form",
  "dry_run": true
}
```
