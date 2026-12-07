# Product Specification — Content Engine OS

**Version:** 0.1.0 · **Date:** 2026-12-06 · **Owner:** Deepak Bagada Systems
**Category:** AI OS (workspace + skill + deterministic script)
**Status:** build complete, release audit pending

---

## 1. Problem

Indian solo creators and founder-led brands do not lack ideas. They lack a **repeatable production week**. Output depends on mood, so publishing is inconsistent, the algorithm never gets enough signal, and the creator concludes "content doesn't work for me".

Existing alternatives fail this buyer:
- **Courses** teach theory and are not opened after week 1.
- **Template packs** give a calendar with no hooks, scripts or review loop.
- **Agencies** cost ₹30,000–₹80,000/month, which is the buyer's entire margin at the start.
- **Schedulers** (Buffer, Later) solve publishing, not deciding what to publish.

## 2. Buyer

| Attribute | Definition |
|---|---|
| Who | Solo creator, consultant, coach or founder-led brand |
| Revenue | ₹50,000–₹2,00,000/month (or aiming for it) |
| Team | 0–2 people; no full-time editor |
| Platforms | Instagram + LinkedIn + WhatsApp first; YouTube/X later |
| Language | English or Hinglish |
| Current state | Posts in bursts, has 40 drafts, no review loop |
| Willingness to pay | ₹499 to start; ₹2,999 for the full system; ₹7,999 for a team/agency |

## 3. Jobs to be done

1. "Tell me what to post for the next 90 days, without me brainstorming."
2. "Give me hooks that don't sound like AI."
3. "Turn one idea into content for every platform."
4. "Tell me what worked and what to change next week."
5. "Make it work in Hinglish, for Indian buyers."

## 4. Scope

### In scope
- Positioning one-pager.
- Three weighted pillars with offer links.
- 90-day calendar with dates, weekday, pillar, platform, format, title, hook, CTA and India overlays.
- 10 hooks, 3 scripts, repurposing map, weekly scorecard (produced by the skill).
- Deterministic calendar generator (Node, no dependencies).
- Quality gates that block AI slop and fabricated proof.

### Out of scope (v0.1.0)
- Auto-publishing to any platform.
- Analytics API imports.
- Image, video or voice generation.
- Paid ads, funnels, landing pages.
- Multi-user collaboration or a hosted app.

## 5. Functional requirements

| ID | Requirement | Acceptance |
|---|---|---|
| F1 | Generate 90 sequential days from a JSON brief | `rows.length === 90`, dates +1 day |
| F2 | Respect cadence 1–7 and an optional mid-calendar upgrade | weekly publish count never exceeds the active cadence, never more than 1 below |
| F3 | Assign three pillars by declared weights | each share within ±8 percentage points |
| F4 | Never repeat a pillar three times consecutively | asserted by test |
| F5 | Rotate platforms in the declared order | asserted by test |
| F6 | Tag fixed-date India overlays only | 1 Jan, 26 Jan present; no lunar festivals |
| F7 | Deterministic output | two runs produce byte-identical CSV |
| F8 | Valid CSV with a stable 12-column header | parsed row width equals 12 |
| F9 | Reject invalid input | weights ≠ 100 and cadence > 7 throw |
| F10 | No network calls | generator has no `fetch`/`http` import |

## 6. Non-functional requirements

- **Offline-first:** runs with no account, key or internet.
- **Fast:** under 1 second for 90 days on a laptop.
- **Portable:** Node 18+ on macOS, Windows, Linux.
- **Readable:** plain CSV + Markdown, editable in Notion/Sheets/Excel.
- **Honest:** no fabricated statistics, no guarantees of reach or revenue.

## 7. Pricing

| Tier | India (INR) | US (USD) | Rights |
|---|---:|---:|---|
| Solo | 499 | 29 | 1 person, 1 client |
| Agency | 2,999 | 79 | 5 seats, 10 client deployments |
| White-label | 7,999 | 149 | 10 seats, unlimited clients, branding removed |

Entry product = ₹499 calendar + starter SOPs. Flagship = ₹2,999 full skill + references + repurposing map.

## 8. Success metrics (first 60 days)

| Metric | Target | Source |
|---|---:|---|
| Free calendar downloads | 100 | landing page |
| Reply → paid conversion | ≥ 5% | manual count |
| Paid sales | 25 | payment provider |
| Refund rate | < 5% | payment provider |
| Time to first calendar | < 5 minutes | support tickets + tutorial test |
| Testimonial with a real number | 3 | customer interviews |

## 9. Risks and mitigations

| Risk | Severity | Mitigation |
|---|---|---|
| Category is crowded with ₹99 calendars | High | Differentiate on the deterministic generator + India overlays + quality gates, not the CSV |
| Output sounds like AI | High | Hook library, voice capture, anti-slop gate, human rewrite step |
| Buyer never runs Node | Medium | Provide the CSV example and a step-by-step tutorial; the skill can build the table without the script |
| Festival dates wrong | Medium | Only fixed dates auto-tagged; lunar festivals marked "verify" |
| Buyer expects auto-posting | Medium | Explicit "not a scheduler" section in README and store listing |
| Price too high for Indian solo creators | Medium | ₹499 entry tier; flagship anchored against ₹8,000 repurposing sprints |

## 10. Dependencies

- Node.js 18+ (local only).
- An LLM that reads `SKILL.md`.
- Notion or Google Sheets (free tier is enough).
- No third-party packages, no API keys, no credentials.

## 11. Acceptance decision

The product is **READY FOR OWNER APPROVAL** when:
- `node --test tests/*.test.mjs` passes 11/11,
- the sample calendar is regenerated and committed,
- the tutorial has been run end-to-end on a clean machine,
- LICENSE and refund terms are owner-approved,
- the independent release audit has run.

Current state: tests pass; tutorial untested on a clean machine; license and audit pending.
