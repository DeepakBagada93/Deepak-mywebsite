# Energy Map — Finding Your 2 Sharp Hours

Most Indian professionals schedule side-hustle or study work in whatever leftover hour remains at 10:30 PM after a 9-to-7 job and a 90-minute commute. Then they blame "lack of discipline" when they stare at a blank screen.

The issue is rarely willpower; it is **biological timing**.

## 1. The 4 Peak Windows

In `audit-week.mjs`, every day logs a `peakWindow`:

| Window | Typical Clock Slot | Best For | Common Trap |
|---|---|---|---|
| `morning` | 6:00 AM – 8:30 AM | Writing, coding, system design, exam mock tests | Checking WhatsApp/email before starting |
| `midday` | 12:30 PM – 2:00 PM | Deep reading, outlining, async client work (WFH/quiet lunch) | Letting colleagues book "quick syncs" over lunch |
| `evening` | 6:30 PM – 8:30 PM | Execution tasks, video edits, practice problems | Commute fatigue + family dinner overlap |
| `night` | 9:30 PM – 11:30 PM | Solo building, quiet study after house settles | Revenge bedtime procrastination (doomscrolling until 1 AM) |

## 2. The 2-Week Energy Log

Before locking a permanent schedule, track 3 numbers for 14 days (or use `examples/sample-week.json` as your baseline):
1. **Sleep hours** (`sleepHours`): Anything under `sleepTarget - 0.5h` degrades your next-day focus more than a missed block.
2. **Focus quality (1–5)** during your deep-work attempt.
3. **Window used** (`morning`, `midday`, `evening`, `night`).

`audit-week.mjs` sums your `deepWorkHours` by `peakWindow` and surfaces `bestWindow` — the window where you actually complete deep work, not the one you wish you used.

## 3. Matching Tasks to Energy

- **High-cognitive work** (writing from scratch, architecture, tough DSA/exam concepts, strategy) → goes **only** in your `bestWindow`.
- **Medium-cognitive work** (formatting, scheduling posts, replying to client emails, uploading assets) → goes in commute capture or low-energy pockets.
- **Zero-cognitive work** (file sorting, invoicing, grocery orders) → batch on weekends or between meetings.

## 4. Commute & Transition Buffer

If you commute 60–90 minutes each way:
- **Do not** force heavy laptop work on a crowded metro/cab.
- **Do** use the commute for *input* or *capture*: voice-note outlines, reading 15 pages, or reviewing flashcards.
- Leave a **15-minute decompression buffer** after reaching home before starting an evening block.
