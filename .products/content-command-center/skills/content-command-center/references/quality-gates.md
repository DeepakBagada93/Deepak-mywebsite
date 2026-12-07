# Quality Gates — Content Command Center

Ten gates. A deliverable does not leave internal QA until all ten pass. Gates 4 and 10 are stop gates: if either fails, nothing ships, regardless of how good the content is.

Run this checklist per deliverable, not per client. One bad reel is enough to lose a retainer.

---

## 1. Traceable

- [ ] The deliverable has a brief, and the brief has a client confirmation (one word is enough).
- [ ] The calendar row names an owner.
- [ ] The approval log shows who approved it, when, and which item.
- [ ] The asset link in the calendar opens the current version, not a dead link.

**Test:** open the calendar row. If you cannot reach the brief and the approval from that row in two clicks, it fails.

---

## 2. Scoped

- [ ] The count matches the retainer (e.g. 12 reels, 4 carousels).
- [ ] Anything beyond the count is a written change request with hours and price.
- [ ] The out-of-scope list is attached to the brief, not remembered.

**Test:** count the deliverables shipped this month against the contract. If the number is higher and no change request exists, the agency donated the difference.

---

## 3. Named

- [ ] File follows `CLIENT_YYYY-MM-DD_FORMAT_NN_vN`.
- [ ] Client-facing files start at `v2`; `v1` is internal only.
- [ ] The word `final` does not appear in any filename.
- [ ] Working files and delivery files are in separate folders.
- [ ] Rights fields are filled: music, stock, talent, usage window.

**Test:** search the client folder for `final`. Any hit fails the gate.

---

## 4. Approved (stop gate)

- [ ] The approver is the named approver on the workspace card.
- [ ] The approval is written and names the item or the version.
- [ ] A group-chat "looks good" has been converted into a named confirmation.
- [ ] The version is frozen after approval; any change creates `vN+1`.

**Test:** read the approval message. If it does not identify the item, it is not an approval. Ask for one line: "Confirming approval for KAYA_2026-12-08_REEL_01_v2."

**If this gate fails, stop.** Publishing unapproved work is the fastest way to lose a client and the argument about payment.

---

## 5. Deadline-safe

- [ ] `approval_due` is at least two working days before `publish`.
- [ ] The publish date avoids the client's blackout dates and major festivals unless planned.
- [ ] The scheduler contains the item, not a promise to post it.

**Test:** subtract two working days from the publish date. If the approval due date is later, the calendar is lying.

---

## 6. One owner

- [ ] Exactly one person is accountable per row.
- [ ] Reviewers are named separately; review is not ownership.
- [ ] Handovers are logged with a date and a name.

**Test:** if two names appear in the owner column, there is no owner.

---

## 7. Rights recorded

- [ ] Music: licensed, platform-native, or absent.
- [ ] Stock footage: licence type and expiry recorded.
- [ ] Talent and client staff: consent recorded for face and voice.
- [ ] Client-supplied assets: usage window and restrictions noted.
- [ ] No personal data (phone numbers, addresses, IDs) in frame or caption.

**Test:** pick any published asset and name the music licence. If you cannot, the asset is a claim waiting to happen.

---

## 8. No invented metrics

- [ ] Every number in the report has a source and a date.
- [ ] Platform metrics are labelled with the platform and the date range.
- [ ] No "reach grew 3x" without the two numbers behind it.
- [ ] No client name in a case study without written permission.

**Test:** for each number in the monthly report, ask "where did this come from?" A blank answer removes the number.

---

## 9. Client-safe language

- [ ] No blame ("the delay was because your team did not respond").
- [ ] No internal jargon in client-facing documents.
- [ ] No emoji-only status updates.
- [ ] Bad news arrives with a date and an option, not an apology paragraph.

**Test:** read the update as the client. Would you forward it to your own boss?

---

## 10. Capacity-honest (stop gate)

- [ ] The month's promised hours are inside the capacity plan.
- [ ] No person is above 100% load without a written plan to fix it.
- [ ] A new client has been checked against headroom, not against optimism.
- [ ] Concentration above 40% of revenue is named in the report.

**Test:** run `node scripts/plan-capacity.mjs workspace.json`. If utilisation is above 90% and a new client was promised anyway, the gate fails.

**If this gate fails, stop.** Overselling capacity produces late work, unpaid revisions and a churn event that costs more than the new retainer.

---

## Gate summary

| # | Gate | Type | Failure action |
|---:|---|---|---|
| 1 | Traceable | system | Fix the calendar row before publishing |
| 2 | Scoped | commercial | Raise a change request |
| 3 | Named | system | Rename before delivery |
| 4 | Approved | **stop** | Do not publish |
| 5 | Deadline-safe | system | Move the publish date or the approval due date |
| 6 | One owner | system | Assign one name |
| 7 | Rights recorded | legal | Replace the asset or record the licence |
| 8 | No invented metrics | trust | Remove the number |
| 9 | Client-safe language | trust | Rewrite before sending |
| 10 | Capacity-honest | **stop** | Do not promise the date |

---

## Weekly gate audit (15 minutes)

Every Friday, pick five rows at random from the master calendar and run gates 1, 3, 4, 5 and 7. Record the result in the status update.

- Five of five pass: the system is working.
- One or two fail: fix them and note the cause.
- Three or more fail: the calendar is decorative. Stop production on Monday and rebuild the intake.
