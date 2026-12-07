# Content Command Center

> A multi-client content operations system for small Indian agencies: client workspace → scoped brief → 30-day calendar → timestamped approval trail → capacity and margin check → one-page monthly report.

**Version:** 0.1.0 · **Category:** AI OS (workspace + skill + script) · **Buyer:** 1–5 person content agencies and freelancers running 5–20 retainer clients in India

---

## The problem it solves

A small agency does not lose clients because the content is bad. It loses them because:

- the brief lives in a WhatsApp voice note nobody reopens,
- the approval was "looks good" in a group chat, unnamed,
- the file is called `final_final_v2.mp4`,
- the retainer quietly became 20 deliverables for 16,
- the founder says yes to a new client while the team is already at 134% load,
- the monthly report is a 14-slide deck sent three weeks late.

Content Command Center is the operating layer that fixes those six failures. It is not a content generator. It is the system that makes the work findable, approvable and billable.

---

## What you get

| Component | File | Purpose |
|---|---|---|
| Operating manual | `skills/content-command-center/SKILL.md` | The skill that turns a client call into a workspace, brief, calendar, approval trail, capacity check and report |
| Reference library | `skills/content-command-center/references/` | Client workspace, brief intake, approval pipeline, capacity and pricing, quality gates, report templates |
| Capacity planner | `scripts/plan-capacity.mjs` | Deterministic utilisation, per-person load, client margin, concentration and hiring signal (no dependencies, no API key) |
| Worked example | `examples/sample-workspace.json` + two CSVs | A 3-person, 6-client agency, including a paused client and two prospects |
| Product docs | `docs/` | Specification, architecture, tutorial, store listing, research, test plan, test results, release report |

---

## First successful run (under 3 minutes)

Requires Node.js 18 or newer. No `npm install`, no API keys.

```bash
# 1. Run the capacity planner on the sample agency
node scripts/plan-capacity.mjs examples/sample-workspace.json capacity-plan

# 2. Inspect the two outputs
cat capacity-plan.csv
cat capacity-plan-team.csv
```

Expected console summary:

```text
2026-12: 5 active clients · 315h demand of 345.8h billable · 91.1% (tight)
Revenue ₹3,65,000 · blended ₹1,159/h · headroom 30.8h
Prospect Rasa Foods: can take now
Prospect Orbit Finance: cannot take now — needs 1 more person or 24.2h of extra capacity
```

```bash
# 3. Run the tests
node --test tests/*.test.mjs
```

To use your own agency, copy `examples/sample-workspace.json`, replace the people, clients, allocations and prospects, then re-run. Then open `skills/content-command-center/SKILL.md` in Claude (or any LLM) and give it a client call transcript.

---

## How it fits together

```
client call / voice note
        │
        ▼
  SKILL.md ──► workspace card ──► scoped brief ──► 30-day calendar
                                                        │
                                                        ▼
                                              approval trail + status
                                                        │
                          workspace.json ──► plan-capacity.mjs ──► capacity-plan.csv
                                                        │
                                                        ▼
                                             one-page monthly report
```

The script answers "can we take this client, and which client is losing us money?" The skill answers "what do we do this month, who owns it, and who approved it?" They share one workspace file.

---

## What the planner checks

| Signal | Rule | Why it matters |
|---|---|---|
| Utilisation | demand ÷ team billable hours | < 70% underloaded, 70–89% healthy, 90–100% tight, > 100% overloaded |
| Per-person load | assigned ÷ billable per person | Catches the one writer carrying 134% while the team average looks fine |
| Client rate | retainer ÷ contracted hours | Flags retainers below the hourly floor |
| Concentration | largest client ÷ active revenue | Above 40%, one departure ends the agency |
| Payment terms | `paymentDays` | Above 45 days, the client is financing their retainer with your cash |
| Unallocated hours | contracted hours − allocated hours | Work promised but not assigned to anyone |
| Prospect fit | headroom vs prospect hours | Answers "can we take this client now?" with a number |

---

## The ten gates

Every deliverable passes ten gates before it leaves internal QA: traceable, scoped, named, approved, deadline-safe, one owner, rights recorded, no invented metrics, client-safe language, capacity-honest.

Gates 4 (approved) and 10 (capacity-honest) are **stop gates**. Full checklist: `skills/content-command-center/references/quality-gates.md`.

---

## Honest limits

- The planner is a planning aid, not a time tracker. It uses contracted hours, not actuals. If your actuals differ from your estimates, the plan is only as good as the estimates.
- It does not connect to Instagram, LinkedIn, YouTube, WhatsApp, Notion or your accounting tool. Inputs are a JSON file; outputs are two CSVs.
- It does not generate content. Use Content Engine OS or Repurpose OS for that.
- It does not enforce approvals. It gives you the log format and the gate; a human still has to ask for the named confirmation.
- The sample workspace is illustrative, not a benchmark. Your rates and loads will differ.

---

## Pricing (draft — owner approval required)

| Tier | India | US | Seats | Client deployments |
|---|---|---:|---:|---:|
| Studio | ₹2,999 | $79 | 5 | 15 |
| Agency | ₹7,999 | $199 | 10 | 30 |
| White-label | ₹14,999 | $349 | 20 | Unlimited |

---

## Repository layout

```
content-command-center/
├── README.md
├── LICENSE.md
├── CHANGELOG.md
├── COMPATIBILITY.md
├── product-manifest.json
├── progress.json
├── skills/content-command-center/
│   ├── SKILL.md
│   └── references/            # 6 reference files
├── scripts/plan-capacity.mjs
├── examples/                  # workspace + two generated CSVs
├── tests/                     # 16 tests
├── docs/                      # specification, architecture, tutorial, listing, research, QA, release
└── dist/                      # release ZIP
```

---

## Status

Build complete, tests passing, package validated. Release state: **READY FOR OWNER APPROVAL**. No independent third-party audit and no public demand test have been run; see `docs/release-report.md` for the exact evidence and the open items.
