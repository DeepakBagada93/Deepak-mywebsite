# Tutorial — First Successful Run in 20 Minutes

**Goal:** go from zero to a 90-day calendar with hooks in under 20 minutes, with no accounts and no paid tools.

---

## Step 0 — Check Node (1 minute)

```bash
node --version
```

You need **18 or newer**. If you see `v18`, `v20`, `v22` or `v24`, you are fine. Nothing to install.

---

## Step 1 — Generate the sample calendar (2 minutes)

From the product folder:

```bash
node scripts/generate-calendar.mjs examples/sample-brief.json calendar.csv
```

Expected output:

```
Generated 90 days, 57 publish slots → calendar.csv
Niche: content systems for Indian creators · Cadence: 4/week · Goal: leads
```

Open `calendar.csv`. You should see 90 rows, with `publish`, `batch` and `rest` statuses.

---

## Step 2 — Write your own brief (5 minutes)

Copy `examples/sample-brief.json` to `my-brief.json` and edit these fields:

```json
{
  "niche": "AI bookkeeping for Indian CA firms",
  "buyer": "CA firm partners with 20-300 GST clients",
  "promise": "cut GST prep time by half",
  "platforms": ["LinkedIn", "WhatsApp"],
  "language": "Hinglish",
  "goal": "leads",
  "cadence": 3,
  "startDate": "2026-12-08",
  "days": 90,
  "pillars": [
    { "name": "Teach", "weight": 40 },
    { "name": "Prove", "weight": 35 },
    { "name": "Story", "weight": 25 }
  ],
  "topics": [
    "the three checks before GSTR-3B",
    "why purchase registers and GSTR-2B disagree",
    "the client document chase",
    "ITC recovery in 30 minutes"
  ]
}
```

Rules:
- Pillar weights must total **100**.
- `platforms` must be known: `Instagram Reels`, `Instagram`, `YouTube Shorts`, `LinkedIn`, `X`, `WhatsApp`, `Newsletter`.
- `startDate` must be `YYYY-MM-DD`.

Generate:

```bash
node scripts/generate-calendar.mjs my-brief.json my-calendar.csv
```

---

## Step 3 — Import into Notion or Sheets (5 minutes)

### Notion
1. New page → **Import → CSV**.
2. Select `my-calendar.csv`.
3. Turn it into a database, then set:
   - `date` → Date
   - `status` → Select (publish / batch / rest)
   - `pillar` → Select
   - `platform` → Select
4. Create a view filtered to `status = publish`. This is your working calendar.

### Google Sheets
1. File → Import → Upload → `my-calendar.csv`.
2. Format column A as **Date** (Format → Number → Date).
3. Freeze row 1 and add a filter on `status`.

---

## Step 4 — Write the words with the skill (5 minutes)

1. Open `skills/content-engine-os/SKILL.md`.
2. Paste it into Claude (or your LLM) as a project/instruction.
3. Paste your brief and say:

> "Use this brief and calendar. Write the 10 hooks for rows 1–10, then the three scripts for the first Teach, Prove and Story rows."

4. The skill will return the hooks, scripts, captions, repurposing map and the weekly scorecard.

**Quality rule:** if an output contains "game-changer", "unlock", "dive in" or an invented statistic, reject it and ask the skill to run the quality gates again.

---

## Step 5 — Set the weekly review (2 minutes)

Block 15 minutes every Sunday. Open `skills/content-engine-os/references/quality-gates.md` → gate 10. Record:

- reach
- saves + shares
- DMs / replies
- profile visits
- leads or sales
- the top post and why

Decision rule: if one pillar underperforms for three weeks, change the **format**, not the pillar. If all three underperform, change the **positioning**.

---

## Troubleshooting

| Symptom | Fix |
|---|---|
| `SyntaxError: Unexpected token` | The JSON has a trailing comma or a missing quote. Run `node -e "JSON.parse(require('fs').readFileSync('my-brief.json'))"` to locate it. |
| `pillar weights must total 100, got 105` | Adjust the three weights. |
| `No default formats for platform "Instagram"` | Use `Instagram Reels`, or add a `formats` array to the brief. |
| Dates look wrong in Excel | Import as UTF-8; set the column type to Date. |
| Calendar has only 3 posts a week but I asked for 5 | Check `cadence` and whether `cadenceUpgrade`/`upgradeAfter` override it. |
| Skill output feels generic | Add 5 real phrases the buyer uses, and 1 real number, to the brief before re-running. |

---

## What "done" looks like

- [ ] `my-calendar.csv` has 90 rows and the right number of publish days per week.
- [ ] Every publish row has a title, a hook and one CTA.
- [ ] The pillars match the weights you set.
- [ ] You have 10 hooks and 3 scripts you would actually publish.
- [ ] The Sunday review is in your calendar, recurring.
