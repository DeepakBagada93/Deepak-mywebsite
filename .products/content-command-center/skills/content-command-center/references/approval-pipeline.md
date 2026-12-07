# Approval Pipeline

Approval is the bottleneck that caps an agency's client count. Not editing, not ideation — the two days between "draft is ready" and "client replied". This reference makes that wait visible, bounded and billable.

## 1. Stages and exit conditions

| Stage | Owner | Max time | Exit condition | What blocks it |
|---|---|---|---|---|
| `briefed` | Account lead | — | Nine-field brief confirmed in writing | Missing assets, unconfirmed objective |
| `drafting` | Writer/editor | Per calendar | Asset link + caption + hook in the library | Brief ambiguity |
| `internal_qa` | Account lead | 1 working day | All ten gates in `quality-gates.md` pass | Spelling, claim, rights, brand error |
| `client_review` | Client approver | 2 working days | Written approval or numbered changes | Client silence, approver unavailable |
| `approved` | Account lead | Same day | Version frozen; change = new version | Unnamed "looks good" |
| `scheduled` | Publisher | 1 day before publish | Scheduler shows the item | Missing caption, thumbnail, link |
| `published` | Publisher | Publish day | Live link recorded on the row | Platform error |
| `blocked` | Whoever raised it | — | Blocker named with owner and due date | Missing input, legal review, payment |

Two rules that make the pipeline real:

1. **No stage can be skipped.** A "quick post" still goes through internal QA and approval. The exception becomes the process.
2. **A stage change is a timestamped event.** If it is not logged, it did not happen.

## 2. The approval log

One table per client, append-only:

| Timestamp (IST) | Item | From | To | By | Channel | Note |
|---|---|---|---|---|---|---|
| 2026-12-04 18:42 | KAYA_2026-12-08_REEL_01_v2 | client_review | approved | Founder | WhatsApp | "Reel 01 approved" |
| 2026-12-04 19:05 | KAYA_2026-12-10_REEL_02_v2 | client_review | drafting | Founder | WhatsApp | "Change hook to the price line" |
| 2026-12-05 11:20 | KAYA_2026-12-10_REEL_02_v3 | drafting | internal_qa | Arjun | Notion | Hook rewritten |

Rules:

- The `By` column is a **named person**, not "client".
- The `Note` column quotes the approval or the change. A screenshot is attached for WhatsApp approvals.
- The `Item` column uses the file name. "The reel" is not an item.
- Timestamps are IST, 24-hour. No "yesterday".

## 3. What counts as approval

| Signal | Counts? | Why |
|---|---|---|
| "Looks good" in a group with 6 people, no item named | No | Ambiguous; ask which item |
| "Reel 01 approved" from the named approver | Yes | Named item, named approver |
| Thumbs-up emoji on the file | Yes, if the approver sent it on the file | The file identifies the item |
| "Go ahead" after seeing the calendar | No | Approves the plan, not the asset |
| Approval from a person not on the access list | No | Ask the named approver to confirm |
| Silence for 2 working days | No, but escalate | Silence is not consent |

When in doubt, send one line:

> Confirming approval for KAYA_2026-12-08_REEL_01_v2 (the price-hook version). Reply "approved" and I will schedule it.

## 4. The SLA clock

The clock starts when the asset link is sent **with the item name in the message**. It stops when a named approver replies in writing.

| Elapsed | Action |
|---|---|
| 0 | Send the asset with the file name, the deadline and one question |
| +1 working day | Nudge in the same thread; tag the backup approver |
| +2 working days | Call the escalation contact; offer a decision by default |
| +3 working days | Move the publish date; tell the client in writing |
| +5 working days | Pause the affected deliverables; raise it in the monthly report |

"Decision by default" is a written option, not a threat:

> If I do not hear by 4pm tomorrow, I will publish version 2 as approved so the date is not missed. Reply "hold" if you want more time.

Use it only after the SLA has already been missed once, and only for low-risk content.

## 5. WhatsApp protocol

WhatsApp is the client's tool, not the agency's filing cabinet. Use it for speed, then move the decision into the log.

**Message shape (one message, three lines):**

> KAYA_2026-12-08_REEL_01_v2 — price-hook version, 28s.
> Needs approval by Tue 5pm for the Wed 8am slot.
> Reply "approved" or send numbered changes.

**Rules:**

- One item per message. Never a folder of 12 files with "please check".
- File name in the first line. Always.
- Deadline in the second line. Always.
- One question in the third line. Always.
- Voice notes are acceptable from the client, not from the agency. Agency decisions are written.
- After approval, screenshot into the log within the hour. WhatsApp retention is not a records system.

## 6. Revision policy

| Round | Included | What the client can change |
|---|---|---|
| 1 | Yes | Hook, caption, edit, thumbnail |
| 2 | Yes | One consolidated set of changes on the approved direction |
| 3+ | Change request | New direction, new asset, reshoot, new platform |

Rules:

- Consolidate feedback. Five separate messages are one round only if they arrive before the first revision is delivered.
- A change to the **brief** is not a revision; it is a new brief.
- A change caused by a client-supplied asset (wrong logo, wrong price) is not a revision; it is a rework and is billed at the hourly rate.
- Write the revision count on the calendar row: `rev 1/2`.

## 7. Escalation matrix

| Trigger | First contact | Second contact | Timing |
|---|---|---|---|
| Approval overdue 1 day | Primary approver | — | Same thread |
| Approval overdue 2 days | Primary approver | Backup approver | Call + written summary |
| Approval overdue 3 days | Escalation contact | Account lead | Publish date moved |
| Missing brand asset | Client marketing contact | Primary approver | Same day |
| Scope dispute | Account lead | Founder | Before work continues |
| Invoice 15 days overdue | Accounts | Founder | Written reminder |
| Invoice 30 days overdue | Founder | Escalation contact | Production pause warning |
| Invoice 45 days overdue | Founder | — | Production paused; handover of published files only |

## 8. Payment ladder

| Day | Message | Tone |
|---:|---|---|
| 0 | Invoice + delivery note | Neutral, complete |
| 7 | "Checking the invoice reached accounts" | Helpful |
| 15 | "Payment is due; sharing the invoice again" | Direct |
| 30 | "Production for [month] is on hold until this clears" | Firm |
| 45 | "Pausing all work and scheduling a call" | Final |
| 60 | Handover of published files only; collections process | Formal |

Keep every message to three lines: invoice number and amount, days overdue, the action you are taking. No paragraphs about trust.

## 9. Incident note

When something goes wrong in public — a wrong price, a deleted post, a missed launch, a compliance issue:

1. **Fix first.** Remove or correct the asset before writing the explanation.
2. **Tell the client within one hour**, even before you know the cause.
3. **One owner** communicates; everyone else stays silent.
4. **Write the incident note** within 24 hours: what happened, when, impact, fix, prevention.
5. **Do not blame** a junior, the platform or the client in writing. Own the process failure.

Incident note shape:

```
Incident: [one line]
Detected: [timestamp]
Impact: [what the audience saw, for how long]
Fixed: [timestamp + action]
Cause: [process failure, not a person]
Prevention: [one change, with an owner and a date]
```

One page. Sent to the client and stored in `/06_reports`.
