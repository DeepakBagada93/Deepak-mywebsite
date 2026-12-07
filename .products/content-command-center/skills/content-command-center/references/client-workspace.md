# Client Workspace

Every client gets the same workspace, in the same order, whether it lives in Notion, Google Sheets or a shared drive. Consistency is the product. A workspace that differs per client cannot be searched, handed over or audited.

## 1. The eight blocks

| # | Block | Contents | Owner |
|---:|---|---|---|
| 1 | Identity | Legal name, brand name, category, website, city, GSTIN (if invoicing), contract dates | Founder |
| 2 | Brand kit | Logo files, palette hex codes, fonts, image links, usage restrictions | Designer |
| 3 | Voice guide | Five real sentences the client has said or posted; do/don't list; banned words | Writer |
| 4 | Pillars | Exactly three, each with a job: reach, trust, conversion | Strategist |
| 5 | Formats | What the retainer includes, with monthly counts | Account lead |
| 6 | Approvers | Primary, backup, escalation contact, working hours, channel | Account lead |
| 7 | Naming | `CLIENT_YYYY-MM-DD_FORMAT_NN_vN` | Editor |
| 8 | Access | Who can edit, approve, publish; who is read-only | Founder |

If a block is empty, the client is **not onboarded**. Do not build a calendar on an incomplete workspace; the missing block becomes the reason a deliverable is late.

## 2. Workspace fields (Notion or Sheets)

Use these exact property names so a new team member can search without a handover call.

| Property | Type | Values |
|---|---|---|
| Client | Title | Kaya Skincare |
| Status | Select | onboarding / active / paused / offboarding / archived |
| Retainer | Number | 150000 |
| Contract hours | Number | 78 |
| Deliverables/month | Number | 16 |
| Primary approver | Person | Founder name |
| Backup approver | Person | — |
| Escalation contact | Text | Name + phone |
| Approval channel | Select | WhatsApp / Email / Notion / Call |
| Working hours | Text | "Mon–Fri 10:00–18:00 IST" |
| Payment terms | Select | Net 15 / Net 30 / Net 45 / Net 60 |
| GSTIN | Text | 27ABCDE1234F1Z5 |
| Start date | Date | 2026-12-01 |
| Renewal date | Date | 2027-03-01 |

## 3. Brand kit minimum

A brand kit that cannot answer these six questions is not usable by an editor:

1. Which logo file goes on a dark background?
2. What are the three hex codes, in order of use?
3. Which font is the headline, and which is the caption?
4. Can we use the founder's face? On which platforms?
5. Which claims are legally restricted (health, finance, beauty results)?
6. What must never appear next to the logo?

Store the answers as text, not a PDF. A PDF is where brand guidelines go to die.

## 4. Asset library and naming

### Folder layout

```
/CLIENT
  /00_contract        contract, SOW, invoices
  /01_brand           logo, palette, fonts, guidelines
  /02_briefs          one brief per campaign or month
  /03_working         drafts, project files, raw footage
  /04_delivery        approved exports, captions, thumbnails
  /05_published       final published files + links
  /06_reports         monthly reports
```

Working and delivery files never mix. If a client opens `/04_delivery`, everything there must be safe to publish.

### Naming convention

```
CLIENT_YYYY-MM-DD_FORMAT_NN_vN.ext
```

Examples:

```
KAYA_2026-12-08_REEL_01_v2.mp4
KAYA_2026-12-08_REEL_01_v2.srt
KAYA_2026-12-08_CAROUSEL_01_v2.pdf
NIVAAN_2026-12-10_SHORT_03_v3.mp4
```

Rules:

- `CLIENT` is uppercase, no spaces, max 8 characters.
- `FORMAT` is one of `REEL`, `SHORT`, `CAROUSEL`, `POST`, `STORY`, `THREAD`, `NEWSLETTER`, `REPORT`.
- `NN` is the sequence within the month, zero-padded.
- `vN` starts at 1 internally; the first client-facing file is `v2`.
- `final` is banned. Approval freezes a version; it does not rename it.
- Captions share the video's name, with `.srt` or `.txt`.

### Asset row

Every delivery file gets one row:

| Field | Example |
|---|---|
| File name | KAYA_2026-12-08_REEL_01_v2.mp4 |
| Client | Kaya Skincare |
| Publish date | 2026-12-08 |
| Platform | Instagram Reels |
| Pillar | trust |
| Owner | Arjun |
| Approver | Founder |
| Approval date | 2026-12-05 |
| Music licence | Artlist, active |
| Stock licence | None |
| Talent consent | Founder, written, WhatsApp 2026-11-28 |
| Usage window | Organic only, 6 months |
| Status | approved |

If the rights columns are empty, the asset is not approved for publishing. This is the cheapest legal insurance an agency can buy.

## 5. Access and permissions

| Role | Can edit | Can approve | Can publish | Can see invoices |
|---|---|---|---|---|
| Founder | Yes | Yes | Yes | Yes |
| Account lead | Yes | Yes (internal) | Yes | No |
| Writer/editor | Assigned only | No | No | No |
| Client approver | Comment | Yes | No | Own invoices |
| Client viewer | No | No | No | No |

Two rules:

1. A person who edits a file cannot be the only approver of that file.
2. A person who approves a file cannot publish it without the account lead's schedule confirmation.

These are not bureaucracy; they prevent the two most common agency failures: unapproved work going live and approved work never being scheduled.

## 6. Onboarding checklist (one page)

- [ ] Contract signed; scope, hours, revision limit and payment terms in writing.
- [ ] Advance invoice raised (if the contract requires one).
- [ ] Identity and GSTIN captured.
- [ ] Brand kit received; six questions answered.
- [ ] Five voice samples captured.
- [ ] Three pillars agreed and written down.
- [ ] Deliverable count and formats confirmed.
- [ ] Primary and backup approvers named, with working hours.
- [ ] Approval channel and response SLA agreed.
- [ ] Workspace created from the template; access list set.
- [ ] Kickoff call held; brief template walked through.
- [ ] First month's calendar shared and approved.
- [ ] Report date fixed (same date every month).

Do not mark the client active until all thirteen are ticked. The first month is where the relationship is won or lost.

## 7. Offboarding (the part nobody documents)

When a client leaves or pauses:

1. Freeze the workspace; change status to `offboarding`.
2. Export the published files and the report history to a single folder.
3. Confirm in writing which assets the client may keep using, and for how long.
4. Revoke access on the last working day, after the final invoice is acknowledged.
5. Archive the workspace; do not delete it. Renewals come from archived clients.
6. Record the reason in one line: price, results, communication, internal change, or agency capacity.

An offboarding that takes ten minutes protects referrals. A messy one produces a public complaint.
