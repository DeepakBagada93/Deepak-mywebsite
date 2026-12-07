# MCP & Website API Setup Guide (`04-mcp-and-api/`)

Connect the **Lead Enrichment & ICP Scorer Agent** as a native tool in **Claude Desktop, Cursor, Claude Code**, or **ChatGPT Custom GPT Actions**.

---

## Option A: Claude Desktop (MCP)
1. Open your Claude Desktop config file:
   - **macOS:** `~/Library/Application Support/Claude/claude_desktop_config.json`
   - **Windows:** `%APPDATA%\Claude\claude_desktop_config.json`
2. Paste the contents of `04-mcp-and-api/mcp-config-snippet.json` and replace `/ABS/PATH/TO/lead-enrichment-agent` with the absolute path on your machine.
3. Restart Claude Desktop. You will see the `enrich_and_score_lead` tool under the tools/hammer icon.
4. Ask Claude: *"Enrich maya@stripe.com with dry_run true."*

---

## Option B: Cursor / Claude Code (MCP)
- **Cursor:** Add `04-mcp-and-api/mcp-config-snippet.json` to `~/.cursor/mcp.json` (or `.cursor/mcp.json` in your project).
- **Claude Code:** Run:
  ```bash
  claude mcp add lead-enrichment-agent -- node /ABS/PATH/TO/lead-enrichment-agent/04-mcp-and-api/mcp-server.mjs
  ```

---

## Option C: ChatGPT Custom GPT / Website REST API
1. Deploy `02-code/` (`npm start`) to your server or tunnel locally with ngrok/Cloudflare Tunnel.
2. In **ChatGPT → Explore GPTs → Create → Configure → Actions → Import from URL/Schema**, paste `04-mcp-and-api/openapi.yaml` and set `servers[0].url` to your deployed URL.
