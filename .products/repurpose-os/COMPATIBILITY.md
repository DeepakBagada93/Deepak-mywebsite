# Compatibility

| Component | Supported | Notes |
|---|---|---|
| Node.js | 18, 20, 22 LTS | ESM. No dependencies. |
| OS | macOS, Windows, Linux | UTF-8 input and output. |
| Transcript sources | YouTube auto-captions, Whisper, Descript, podcast host exports | Convert to the JSON shape in `examples/sample-transcript.json`. |
| Claude | Claude Code, web, Desktop | `SKILL.md` uses YAML frontmatter + plain instructions. |
| Other LLMs | ChatGPT, Gemini, Cursor | Paste `SKILL.md` plus `references/` as context. |
| Excel / Sheets / Notion | Any current version | Clip plan and schedule are CSV. |
| Language | English, Hinglish, Hindi (Devanagari) | The script is language-agnostic; the skill handles Indic rewriting. |

## Not supported

- Audio/video processing, transcription, clip cutting, subtitle burn-in.
- Auto-publishing to any platform.
- Speaker diarisation (the script treats the transcript as one stream).
- Multi-language transcripts mixed in one file.

## Limits

- Best with transcripts between 10 and 120 minutes.
- Windows shorter than 20 seconds are discarded; windows longer than 60 seconds are split.
- Selection is lexical (numbers, questions, contrast, story markers), not semantic. Review the top 8 manually.

## Data and permissions

- Reads one local JSON file; writes local CSVs. No network calls.
- No credentials, tokens or personal data are required.
- The buyer is responsible for having the rights to the transcript they process.
