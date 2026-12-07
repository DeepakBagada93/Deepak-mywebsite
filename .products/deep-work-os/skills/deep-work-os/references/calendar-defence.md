# Calendar Defence — Protecting Time in a 9-to-7 Job

You cannot create hours out of thin air. Every 90-minute deep-work block must be **defended** against three predictable leaks: expanding meetings, commute dead-time, and unscheduled family/chore collisions.

## 1. The Meeting Audit (Fragmentation Score)

`audit-week.mjs` computes a daily `fragmentation` score (0–100) from your meeting share (`meetingsHours / jobHours`) and screen time (`screenHours`).

- **Under 30:** Healthy buffer; 2 blocks/day is realistic.
- **30–49:** Moderate drag; protect one 90-minute block before the workday starts.
- **50+:** High fragmentation; your calendar is owned by other people. Fix meetings before adding goals.

### 3-Question Meeting Filter
For every recurring meeting on your calendar this week, ask:
1. **Decision or status?** Status meetings belong in a 5-line Slack/Teams/WhatsApp update.
2. **My presence required?** Ask to be marked "Optional — send notes" on 1 recurring sync.
3. **60 minutes or 25 minutes?** Default new invites to 25 or 45 minutes, never 60.

## 2. "No-Meeting" & Focus Blocks

- Block a recurring **"Focus / Deep Work — Do Not Book"** slot on your work calendar (even if it is 7:30–9:00 AM before standup, or 1:00–2:00 PM).
- If you work in an Indian corporate or agency environment where early-morning blocks get ignored, set Slack/Teams status to *"In deep work — replying at 11:30 AM"* during your block.

## 3. Commute Capture

Turn travel time into a **zero-guilt prep lane**:
- Morning commute: pick the **single task** for tonight's or tomorrow morning's 90-minute block. Write the first 3 bullet points on your phone Notes app.
- Evening commute: decompress (music/podcast) so you do not bring office frustration into family time or your side-hustle block.

## 4. Family-Time Boundaries

In Indian households, unspoken expectations cause more friction than lack of time.
- **Name the window:** Tell your family/partner: *"From 7:00 AM to 8:30 AM I am unreachable for my project; from 8:30 PM to 10:00 PM my phone is away and I am 100% present."*
- **Protect 1 rest day (`restDay: true`):** Never schedule deep work on your rest day. Guilt-free rest prevents mid-week burnout.
