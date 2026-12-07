# Compatibility

| Component | Supported | Notes |
|---|---|---|
| Node.js | 18, 20, 22+ LTS | ESM only (`node:*` built-ins). No `npm install` required. |
| OS | macOS, Windows, Linux | Reads UTF-8 JSON, writes UTF-8 CSV with quoted cells. |
| Claude | Claude Code, Claude web, Claude Desktop | `SKILL.md` uses YAML frontmatter + plain markdown instructions. |
| Other LLMs | ChatGPT, Gemini, Cursor, Windsurf | Paste `SKILL.md` and the relevant reference file as context. |
| Google Sheets | Free, Workspace | Import both CSVs; filter `flags` or sort by `fragmentation`. |
| Excel | 2019+, Microsoft 365 | Import both CSVs as UTF-8. |
| Notion | Free, Plus, Business | Import `<prefix>-plan.csv` as a database for your weekly 90-minute blocks. |

## Input schema (`week.json`)

| Field | Type | Required | Rule |
|---|---|---|---|
| `weekOf` | `YYYY-MM-DD` | yes | Real calendar date |
| `targetWeeklyDeepHours` | number | no | 0–80, default `10` |
| `sleepTargetHours` | number | no | > 0 and ≤ 12, default `7` |
| `days[]` | array | yes | 1 to 14 entries, unique dates |
| `days[].date` | `YYYY-MM-DD` | yes | Real calendar date |
| `days[].sleepHours` | number | yes | > 0 and ≤ 14 |
| `days[].jobHours` | number | no | 0–24, default `0` |
| `days[].meetingsHours` | number | no | 0–24, must be ≤ `jobHours` |
| `days[].commuteHours` | number | no | 0–24, default `0` |
| `days[].familyHours` | number | no | 0–24, default `0` |
| `days[].choresHours` | number | no | 0–24, default `0` |
| `days[].screenHours` | number | no | 0–24, default `0` |
| `days[].deepWorkHours` | number | no | 0–24, must be ≤ awake hours |
| `days[].peakWindow` | enum | no | `morning`, `midday`, `evening`, `night` (default `morning`) |
| `days[].restDay` | boolean | no | Default `false`; `true` schedules 0 blocks |

Total committed hours (`jobHours + commuteHours + familyHours + choresHours`) must not exceed `24 - sleepHours`. Invalid input throws a descriptive error and writes no partial CSV.

## Output schema

`<prefix>.csv` — one row per day, 11 columns:
`date, weekday, awake_hours, committed_hours, screen_hours, free_hours, deep_hours, utilisation_pct, fragmentation, peak_window, flags`

`<prefix>-plan.csv` — recommended 90-minute blocks (max 2/day, 0 on rest days), 6 columns:
`date, weekday, block, window, minutes, guard`

## Not supported

- Automatic sync with Google Calendar, Outlook, Apple Screen Time, or Android Digital Wellbeing.
- Mobile app or hosted SaaS dashboard.
- Medical sleep diagnosis or clinical ADHD/mental-health guidance.

## Data, permissions, and rollback

- **Data:** `audit-week.mjs` reads one local JSON file and writes two local CSV files. Zero network calls, zero telemetry.
- **Permissions:** Requires local read/write access only in the working directory where you run it.
- **Rollback:** Delete the generated CSV files or revert `week.json`; the script modifies no system state.
