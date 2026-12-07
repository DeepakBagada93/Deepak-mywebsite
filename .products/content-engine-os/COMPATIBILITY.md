# Compatibility

| Component | Supported | Notes |
|---|---|---|
| Node.js | 18, 20, 22 LTS | ESM only. No dependencies to install. |
| OS | macOS, Windows, Linux | CSV uses UTF-8 with CRLF-safe parsing. |
| Claude | Claude Code, Claude web, Claude Desktop | `SKILL.md` uses YAML frontmatter + plain instructions. |
| Other LLMs | ChatGPT, Gemini, Cursor, Windsurf | Paste `SKILL.md` and the relevant reference file as context. |
| Notion | Free, Plus, Business | Calendar CSV imports as a database; select `status` as a select property. |
| Google Sheets | Free, Workspace | Import CSV, then format `date` as a date column. |
| Excel | 2019+, Microsoft 365 | CSV import; watch the date locale. |
| Language | English, Hinglish, Hindi (Devanagari) | Templates ship in English + Hinglish; Hindi copy is produced by the skill. |

## Not supported

- Automated posting to Instagram, LinkedIn, X, YouTube or WhatsApp.
- Analytics API imports (Meta, YouTube, LinkedIn).
- Image or video generation.
- Timezone-aware scheduling (dates are calendar dates, not timestamps).

## Data and permissions

- The generator reads one local JSON file and writes one local CSV file. It makes **no network requests**.
- The skill runs inside the buyer's LLM account; no credentials are included or required.
- No personal data is collected by the product. Buyers are responsible for DPDP compliance when their content includes customer data.
