# Research Dossier — Repurpose OS

**Compiled:** 2026-12-06
**Decision:** build a self-serve repurposing system for Indian creators, priced at ₹499 / ₹1,999 / ₹4,999.
**Full evidence base:** `research/2026-12-06-india-best-digital-product.md` and `idea/2026-12-06/5-content-productivity-os-ideas.md`

---

## 1. Why this job exists

An Indian creator's production cost is concentrated in the **long asset**: 6–8 hours for a 40-minute episode. The distribution layer — clips, carousels, posts, broadcasts — has a near-zero marginal cost but is priced per unit by editors and agencies. So the creator either pays ₹8,000 for eight clips or publishes once and moves on.

The market has solved editing and scheduling. It has not solved the **decision layer** ("which minute is worth clipping") for an Indian buyer who posts in Hinglish and sells to Indian customers.

## 2. Evidence

| # | Source | Observation | Confidence |
|---|---|---|---|
| 1 | [Shinel Studios — shorts editing price](https://shinelstudios.in/blog/shorts-editing-price-india) | Short-form editing ₹1,000–₹3,500 per video | High (listed price) |
| 2 | [Aznova — reels production](https://aznovadigital.com/services/studio/reels-short-videos) | Package pricing consistent with the ₹1,000–₹3,500 band | Medium–high |
| 3 | [Visioworkz — social video](https://visioworkz.com/video-production/social-media-reels) | 8-clip repurposing sprint quoted at ₹7,999 | High (listed package) |
| 4 | [Topmate — selling digital products in India](https://topmate.io/blog/how-to-sell-digital-products-in-india) | 30,700 sales in Oct 2026; 72% of sales under ₹299; sales above ₹3,000 produce 46% of revenue | High (platform data) |
| 5 | [Qolab — Indian creator economy](https://qolab.in/blog/creator-economy-india-2026) | 2–2.5M monetised creators; 8–10% monetise effectively | Medium–high (BCG cited) |
| 6 | [Meta — WhatsApp pricing](https://developers.facebook.com/documentation/business-messaging/whatsapp/pricing) | Marketing ₹0.8631 vs utility ₹0.1150 per delivered message (India, Oct 2026) | High |
| 7 | [Government/ET — 900M+ internet users](https://government.economictimes.indiatimes.com/news/digital-india/internet-users-to-surpass-900-million-in-india-this-year-indic-content-drives-growth/117316729) | Indic content drives the next growth wave | High for scale |

### What the evidence supports

- There is a visible market price for the labour being replaced: ₹1,000–₹3,500 per edit, ₹7,999 per sprint, ₹30k–₹80k retainers.
- Indian digital-product volume sits under ₹299, while revenue concentrates above ₹3,000. A ₹499 entry and ₹1,999 flagship matches both behaviours.
- Short-form is the discovery layer for courses, cohorts and consulting, so output volume has a direct revenue link.
- Language is a real differentiator: most repurposing tools optimise for English, US platforms and text-only output.

### What the evidence does not support

- No public data measures demand for a **self-serve** repurposing system at ₹1,999. The ₹7,999 sprint is a service price, not proof of product willingness.
- Clip tools (Opus, Vizard, Klap) already have distribution; their pricing and churn are not public.
- "Creators will pay to save time" is an assumption. Many will keep doing it manually.
- The 3–5% free-to-paid conversion in the plan is an assumption, not a benchmark.
- No verified data on how many Indian podcasts publish 20+ minute episodes monthly.

## 3. Competitive alternatives

| Alternative | Price | Why it loses |
|---|---|---|
| Manual clipping in CapCut | ₹0 + 2–4 hours | Time cost exceeds the product price |
| Freelance editor | ₹1,000–₹3,500 per clip | Correct output, per-unit cost, no system |
| 8-clip sprint | ₹7,999 | One-off; no repeatable process |
| Agency retainer | ₹30,000–₹80,000/month | Only viable above a revenue threshold |
| Opus / Vizard / Klap | $20–$100/month | Cut clips; weak on Indian languages and platform-native rewriting |
| Prompt packs | ₹199–₹999 | One-off text, no clip selection or schedule |

**Position:** between a free CapCut workflow and a ₹7,999 sprint, with a deterministic planner and an India-specific writing layer.

## 4. Price rationale

| Tier | Price | Anchor | Job |
|---|---:|---|---|
| Starter | ₹499 | One hour of an editor | Test on one recording |
| Full | ₹1,999 | One ₹7,999 sprint | Carry the monthly workflow |
| Agency | ₹4,999 | One week of a junior editor | 20 client assets per month |

The Starter tier exists because 72% of Indian digital-product sales are under ₹299 and ₹499 is the first "serious" purchase. The Full tier is priced at 25% of a single sprint — an easy comparison on a sales page.

## 5. Open questions to validate

1. Do buyers run the planner, or only use the skill? Track support questions and file opens.
2. Is the lexical score good enough, or do buyers want semantic clip selection (which would require an LLM call)?
3. Does Hinglish rewriting matter more than clip selection? Ask the first 10 buyers which output they used.
4. Will agencies pay ₹4,999, or do they need per-client seats and approval workflows first?
5. What is the real time-to-first-clip? If it exceeds 20 minutes, the tutorial is the bottleneck.

## 6. Sources not used (and why)

- **"Creators can 10× their reach with repurposing"** — vendor claim, no methodology.
- **"90% of podcasts fail"** — definition-dependent and unverifiable.
- **Course testimonials claiming ₹1 lakh months** — unaudited; excluded from the listing.

Every number in the store listing is either sourced or labelled as a market rate. The product's credibility depends on it.
