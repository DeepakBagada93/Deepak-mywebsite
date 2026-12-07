# Research Dossier — Content Command Center

**Compiled:** 2026-12-07
**Decision:** build a multi-client content operations system for small Indian agencies, priced at ₹2,999 / ₹7,999 / ₹14,999.
**Evidence base:** `research/2026-12-06-india-best-digital-product.md`, `products/december/idea.md` §3, and the agency pricing sources listed below.

---

## 1. Why this job exists

An agency's constraint is not production capacity. It is **coordination capacity**: the number of clients a small team can carry before briefs, approvals and reports start falling through.

AI made production faster. Editing that took a day takes an afternoon; captions take minutes. That did not increase the number of clients an agency can hold, because the bottleneck moved to coordination:

- who asked for what,
- which version was approved,
- whether the new client fits the hours already promised,
- and what the client is told on the 1st of the month.

The market has tools for each fragment (Notion for docs, Asana for tasks, Drive for files, WhatsApp for everything) but nothing that connects **the brief, the approval and the capacity number** for an Indian agency working in INR and Hinglish.

## 2. Evidence

| # | Source | Observation | Confidence |
|---|---|---|---|
| 1 | `research/2026-12-06-india-best-digital-product.md` (line 79) | Small agencies (2–20 people) already buy delivery SOPs, proposals, pricing and white-label kits at ₹1,999–₹9,999 | Medium–high |
| 2 | Content Engine OS research dossier, sources 4–5 | Agency retainers ₹30k–₹80k/month; short-form edit ₹1,000–₹3,500; 8-clip sprint ₹7,999 | High (listed prices) |
| 3 | Content Engine OS research dossier, source 8 (Meta) | WhatsApp marketing ₹0.8631 vs utility ₹0.1150 per delivered message, India, from Oct 2026 | High |
| 4 | `products/december/idea.md` §3 | Buyer is a business owner with a hiring decision pending; one extra client pays for the product 10–30× | Medium–high |
| 5 | Idea scoring in `idea.md` | Content Command Center scores 85/100 (demand 20, urgency 20, WTP 20, feasibility 15, differentiation 15, distribution 10) | Internal estimate |

### What the evidence supports

- Agencies already pay for operational artefacts, not just creative ones. The ₹1,999–₹9,999 band is proven for SOP packs.
- The economics are easy to justify: at ₹30,000–₹80,000 per client per month, one extra retainer dwarfs the product price.
- WhatsApp is the real approval channel, so a product that assumes email approvals is solving the wrong problem.
- Coordination, not creation, is the bottleneck that AI exposed.

### What the evidence does not support

- **No public data on how many Indian agencies would pay ₹7,999 for a template-based system.** The WTP score is an inference from adjacent purchases, not a measured conversion.
- **No churn or retention data.** Agency ops leads change jobs; that is a distribution advantage and a retention risk.
- **No benchmark for "healthy utilisation" in Indian content agencies.** The 70/90/100 bands are a reasoned default, not an industry standard. The product says so.
- **Retainer price bands come from listed packages, not signed contracts.** They are a floor, not an average.

## 3. Competitive gap

| Alternative | What it does | What it misses |
|---|---|---|
| Notion agency templates | Docs, databases, calendars | No approval gate, no capacity maths, no margin view |
| Asana / ClickUp | Tasks and deadlines | No client-facing report, no retainer economics |
| Spreadsheets | Anything you build | No SOP, no gates, breaks when the builder leaves |
| Agency PM SaaS (e.g. project tools) | Time tracking and billing | Priced per seat in USD, assumes timesheets, not WhatsApp |
| A senior ops hire | Solves it properly | ₹40,000–₹80,000 a month and three months to hire |

The gap is the **decision layer**: a number that says "do not take this client" and a gate that says "do not publish this asset". Templates do not do that.

## 4. Buyer evidence and objections

| Objection | Honest response |
|---|---|
| "This should be a SaaS." | It is a workspace. A SaaS needs onboarding, logins and a subscription; a 5-person agency needs a file and a decision. The planner is the only software part. |
| "We already use Notion." | Keep Notion. Put the calendar there. The gates, the approval log format and the planner are what you are buying. |
| "Our team will not follow a process." | Gate 4 and gate 10 stop work. A process that only advises is a suggestion. |
| "₹7,999 is a lot for templates." | Compare it to one month of a junior hire, or to one lost retainer. |
| "Customisation?" | Fixed template, one onboarding call. Bespoke work is how template products die. |

## 5. Design decisions traced to evidence

1. **Capacity planner as the deterministic core.** Evidence point 1 shows buyers pay for operational kits; the planner is what makes this one different from a Notion template, and it is the part that can be tested.
2. **WhatsApp-first approval templates.** Evidence point 3 and the idea brief both put approvals in WhatsApp. An email-only approval flow would be ignored.
3. **INR and payment-day fields.** Credit cycles of 30/45/60 days are normal in Indian services; a 45-day threshold for "payment risk" is a product rule, stated as such.
4. **Concentration flag at 40%.** Single-client dependency is the most common small-agency failure and is invisible in a utilisation-only view. The threshold is a rule of thumb, not a benchmark.
5. **One-page report, not a deck.** The idea brief names "report rebuilt from screenshots at 11pm" as the pain; a shorter artefact is more likely to be sent on time.

## 6. Open research questions

1. What is the actual WTP for a ₹7,999 operations pack among 3–8 person agencies? Needs 20 conversations, not desk research.
2. What utilisation band do Indian agencies actually run at? Needs anonymised planner runs from 20 agencies.
3. Does the white-label tier sell to agencies reselling to clients, or is it a vanity tier? Needs 5 sales conversations.
4. Which gate fails most often in the first month? That determines the next reference file.

None of these is answered in this build. The product ships as a tested system with an unproven demand curve, and the release report says so.
