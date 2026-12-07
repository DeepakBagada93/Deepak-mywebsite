# Tutorial — First Clip Plan in 20 Minutes

**Goal:** turn one long recording into 8 scored clips and a 24-post schedule, then write the first three posts — using no paid tools.

---

## Step 0 — Check Node (1 minute)

```bash
node --version
```

You need **18 or newer**. There is nothing to install.

---

## Step 1 — Get a transcript (5 minutes)

Pick one source:

| Source | How |
|---|---|
| YouTube | Open the video → "..." → **Show transcript** → copy → save as text |
| Whisper | `whisper episode.mp3 --model small --output_format json` |
| Descript | Export → Transcript → plain text with timestamps |
| Podcast host | Most hosts (Spotify for Creators, Buzzsprout) export a transcript |

You need timestamps and text. If your tool exports plain paragraphs, split them into 10–30 second segments — a rough split is enough.

---

## Step 2 — Convert to the JSON shape (3 minutes)

Open `examples/sample-transcript.json` and copy the structure:

```json
{
  "title": "Episode 14 — pricing for Indian D2C brands",
  "source": "podcast",
  "startDate": "2026-12-08",
  "goal": "leads",
  "segments": [
    { "start": 0, "end": 14, "text": "Aaj hum pricing pe baat karenge." },
    { "start": 14, "end": 29, "text": "Maine ek brand ko ₹40,000 ka discount diya tha." }
  ]
}
```

Rules:
- `start` and `end` are **seconds**.
- Segments must not overlap.
- `end` must be greater than `start`.
- Every segment needs text.

If your transcript is plain text with timestamps like `00:01:23`, convert them to seconds (`83`). A one-line script helps:

```bash
# 00:01:23 → 83
node -e "const [h,m,s]='00:01:23'.split(':').map(Number);console.log(h*3600+m*60+s)"
```

---

## Step 3 — Run the planner (1 minute)

```bash
node scripts/plan-repurpose.mjs my-episode.json my-plan.csv
```

Expected:

```
Scored 13 windows → 8 clips → 24 scheduled posts
Written: my-plan.csv
Written: my-plan-posts.csv
```

Open `my-plan.csv`. You get 8 rows with start, end, duration, score, title, hook seed and the eight derivatives.

---

## Step 4 — Audit the 8 clips (3 minutes)

Read the `title` and `hook_seed` columns. For each clip ask:

1. Does it make sense with no prior context?
2. Is there exactly one idea?
3. Would the first line stop a scroll?

Drop any clip that fails. It is normal to keep 5–7 of the 8. If you keep fewer than 4, the recording was probably not repurposable — pick a different asset.

**Do not** trust the score blindly. A clip scoring 26 that contains your best story beats a clip scoring 31 that is generic advice.

---

## Step 5 — Write the words with the skill (5 minutes)

1. Open `skills/repurpose-os/SKILL.md`.
2. Paste it into Claude (or any LLM) as a project instruction.
3. Paste the 3 clips you kept, plus your buyer, offer and language.
4. Ask:

> "Rewrite these three clips for Instagram Reels, LinkedIn and WhatsApp in Hinglish. One idea, one CTA each. Keep the numbers exact."

5. The skill returns the reel scripts, carousel outlines, LinkedIn posts, thread, WhatsApp messages and the quality-gate table.

**Reject the output** if it contains "unlock", "game-changer", "dive in", an invented statistic, or the same opening sentence on two platforms.

---

## Step 6 — Schedule the month (2 minutes)

Import `my-plan-posts.csv` into Google Sheets or Notion:

### Google Sheets
1. File → Import → Upload → `my-plan-posts.csv`.
2. Format column A as Date.
3. Freeze row 1; filter by `platform`.

### Notion
1. New page → Import → CSV.
2. Convert to a database.
3. Set `date` → Date, `platform` → Select, `clip` → Number.

Publish only what is in the sheet. If you miss a day, move the post; do not add a new one.

---

## Troubleshooting

| Symptom | Fix |
|---|---|
| `segment 3 overlaps the previous segment` | Fix the timestamps so segment 3 starts at or after segment 2's end |
| `segment 1 ends before it starts` | Swap the start and end values |
| `segment 5 has no text` | Remove the segment or fill in the text |
| Only 2 clips returned | The recording is short or mostly filler; use a longer asset |
| Titles are cut mid-sentence | Edit the title in the CSV; the planner only seeds it |
| Dates start on a Sunday | No — posting days are Mon/Wed/Fri; check `startDate` in the JSON |
| Everything scores 18–22 | The transcript has no numbers or stories; add a case-study section |

---

## What "done" looks like

- [ ] 5–8 clips you would actually publish.
- [ ] Three full platform rewrites for the top clips.
- [ ] A 24-post schedule imported into Sheets or Notion.
- [ ] Every number in the rewrites matches the transcript.
- [ ] Nothing in the output says "unlock" or "game-changer".
- [ ] You have booked the next batch (same day, next month).
