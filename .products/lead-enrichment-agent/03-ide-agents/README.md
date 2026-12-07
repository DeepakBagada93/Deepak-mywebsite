# AI IDEs, CLIs & Any LLM Setup Guide (`03-ide-agents/`)

Use this agent directly inside **Claude Code, Antigravity, Cursor, Windsurf, Codex CLI, Gemini CLI**, or **any LLM web chat (ChatGPT, Claude.ai, Gemini, Ollama)**.

---

## 1. Claude Code (`claude` CLI)
1. Copy `03-ide-agents/CLAUDE.md` into your project root.
2. Start Claude Code in your terminal:
   ```bash
   claude
   ```
3. Run a prompt:
   > Enrich `maya@stripe.com` (Maya Lin) using our `CLAUDE.md` rules and return the ICP score JSON.

---

## 2. Antigravity (`agy`)
1. Copy `03-ide-agents/agent-skill/` to `.agent/skills/lead-enrichment-agent/` in your workspace.
2. Ask Antigravity naturally:
   > Use the `lead-enrichment-agent` skill to enrich `leads.csv` and rank Tier-A leads.

---

## 3. Cursor & Windsurf
1. Copy `03-ide-agents/.cursorrules` into your project root.
2. Open Chat/Composer (`Cmd+L` / `Cmd+I` in Cursor) and paste any prompt from `03-ide-agents/prompts.md`.

---

## 4. Codex CLI / Gemini CLI / OpenCode
1. Copy `03-ide-agents/agent-skill/SKILL.md` (or `CLAUDE.md` renamed to `AGENTS.md` / `GEMINI.md`) into your project root.
2. Invoke your CLI and pass the lead email/CSV with a prompt from `03-ide-agents/prompts.md`.

---

## 5. Any LLM Web UI (ChatGPT, Claude.ai, Gemini, Perplexity, Local Ollama)
No setup needed — open `03-ide-agents/prompts.md`, copy the **Universal LLM Prompt**, and paste your lead email/domain or CSV rows directly into chat.
