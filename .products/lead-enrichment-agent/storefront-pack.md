# Storefront Launch Pack: B2B Inbound Lead Enrichment & ICP Scorer Agent

## 1. SEO & Hero Metadata
- **Product Title:** B2B Inbound Lead Enrichment & ICP Scorer Agent (n8n + Node.js + Claude Code + MCP)
- **SEO Meta Title (≤60 chars):** AI Lead Enrichment & ICP Scorer Agent | Multi-Platform
- **SEO Meta Description (145–158 chars):** Enrich inbound leads in <10 seconds, score ICP fit 0–100, and route Tier-A buyers to Slack & CRM. Ships for n8n, Make, Node.js, Claude Code, Cursor & MCP.
- **One-Line Value Prop:** Turn every raw email signup into a scored, researched, ready-to-close lead profile in under 10 seconds across any stack.

---

## 2. Landing Page Copy (Problem → Agitation → Solution)

### Headline
Stop Letting Hot Enterprise Leads Die in Your Inbox While Your Team Googles Company Websites.

### Subheadline
An autonomous **Lead Enrichment & ICP Scorer Agent** that researches every inbound signup, scores buyer fit 0–100, drafts a personalized opener, and alerts your sales team — packaged ready-to-run for **n8n, Make, Node.js, Claude Code, Cursor, Antigravity, and MCP**.

### Why Business Owners Buy This
- **The Bleed:** Sales teams waste 6+ hours/week manually checking LinkedIn and company sites, and 40%+ of high-ticket leads go cold waiting for a reply.
- **The Old Way:** Paying $500+/mo for bloated enterprise enrichment suites or brittle single-platform scripts.
- **The Agent Way:** One clean, self-hosted AI agent you own forever — with `DRY_RUN` safety, free-email filtering, and instant Tier-A VIP routing.

### Works With Your Exact Stack (Included in One Download)
- **No-Code:** Importable `n8n` workflow JSON + Make.com & Zapier blueprint
- **Developer Code:** Zero-dependency Node.js 18+ CLI & webhook server with `.env.example` & `DRY_RUN=true`
- **AI Coding IDEs:** Plug-and-play `CLAUDE.md` (Claude Code), `.cursorrules` (Cursor), and `SKILL.md` (Antigravity / Codex)
- **MCP & Website API:** Ready-to-mount stdio MCP server + OpenAPI 3.1 spec

---

## 3. Architecture Diagram

```mermaid
flowchart LR
    A[Inbound Lead Email / Form] --> B[Domain & Free-Email Guard]
    B --> C[Homepage & Signal Enrichment]
    C --> D[AI ICP Scorer 0-100 + Opener]
    D --> E{Tier A & Live Mode?}
    E -->|Yes| F[Slack #vip-leads + CRM Upsert]
    E -->|No / Dry Run| G[Human Review Queue]
```

---

## 4. Buyer Sentiment & Geo-Pricing Strategy (India, US, Dubai/UAE, Australia)

### Regional Buyer Sentiment Analysis
| Market | Currency & Payment Rail | Buyer Sentiment & What Triggers the Buy | Top Objection & Conversion Fix |
|---|---|---|---|
| **India** | **INR (₹)** · UPI / Cashfree / Razorpay | Cost-conscious on one-off tools, **high appetite for agency resale** and replacing ₹15,000+/mo SaaS subscriptions with a one-time UPI purchase. | *"Why pay ₹2,499?"* → Show it pays for itself on **1 closed client** and includes zero-dependency code + n8n + Claude Code. |
| **United States** | **USD ($)** · Stripe / LemonSqueezy | Labor-cost driven; a US sales rep costs $40–$80/hr, so saving 6 hrs/week = **$1,000+/mo saved**. Demands SOC2-friendly `DRY_RUN` safety. | *"Will it spam our leads?"* → Spotlight `DRY_RUN=true` default, free-email cap, and Slack `#vip-leads` approval gate. |
| **Dubai / UAE** | **USD ($) / AED** · Stripe / Card | High-speed execution & prestige; real estate, clinics, and B2B agencies prefer **Done-For-You** or **Agency** tiers to launch in 24 hours. | *"Can your team wire it into our CRM?"* → Feature the **$899 DFY** tier prominently with 1-on-1 setup. |
| **Australia** | **USD ($) / AUD** · Stripe / Card | Lean SMB & agency buyers; value practical, no-fluff documentation, self-hosted ownership, and transparent one-time pricing. | *"Will it work with our existing stack?"* → Highlight 4-platform parity (n8n + Node.js + Claude Code + MCP). |

### Dual-Currency Pricing Tiers (Global USD + PPP-Adjusted India INR)

| Tier | Global Price (US / Dubai / AU) | India Price (PPP + UPI) | Who It's For | What's Included |
|---|---|---|---|---|
| **Business & Team License** | **$129** *(~AED 475 / AUD 195)* | **₹2,499** | Founders, sales teams, or single business | Full 4-platform bundle + Quickstart + internal team-wide use |
| **Agency / Multi-Client** | **$349** *(~AED 1,280 / AUD 535)* | **₹7,999** | Agencies, consultants, resellers | Unlimited client deployments + white-label docs |
| **Enterprise / Done-For-You** | **$899** *(~AED 3,300 / AUD 1,380)* | **₹24,999** | Scaling companies (US/UAE/AU/IN) | Everything above + 1-on-1 deployment & custom CRM/Slack wiring |

### Geo-Targeted Headline Hooks (For Ads & Regional Landing Sections)
- **India:** *"Stop Paying ₹15,000/Month for Lead Enrichment — Own the Complete AI Agent Forever for ₹2,499 (UPI Instant Download)."*
- **United States:** *"Save 6+ Hours of SDR Research Every Week — Self-Hosted AI Lead Enrichment & ICP Scorer for $129 One-Time."*
- **Dubai / UAE:** *"Qualify & Route High-Ticket Inbound Leads in Under 10 Seconds — Ready for n8n, Code, Claude Code, or Done-For-You Setup."*
- **Australia:** *"Zero-Bloat AI Lead Enrichment You Own Forever — Built for Lean Australian Agencies & SaaS Teams."*

---

## 5. Buyer FAQ (5 Objections Handled)
1. **Do I need to know how to code?** No — import `01-no-code/n8n-workflow.json` into n8n or follow the Make/Zapier guide in 5 minutes.
2. **Can I run it inside Claude Code, Cursor, or Antigravity?** Yes — copy `03-ide-agents/` into your workspace and use the included prompts directly.
3. **Does it work without expensive enrichment APIs?** Yes — it fetches public company homepage signals out of the box and optionally plugs into OpenAI/Apollo.
4. **Is it safe to test with real customer data?** Yes — `DRY_RUN=true` is enabled by default so no Slack messages or CRM writes fire until you turn it off.
5. **Can I customize the ICP scoring rules?** Yes — every prompt, threshold, and node is 100% editable source.

---

## 6. Post-Purchase Delivery Email
**Subject:** Your Lead Enrichment & ICP Scorer Agent is ready (5-min setup inside)

Hi there,  
Thanks for grabbing the **B2B Inbound Lead Enrichment & ICP Scorer Agent**! Open `BUYER-QUICKSTART.md` first — pick your stack (n8n/Make, Node.js, Claude Code/Cursor, or MCP) and run the included test payload in under 5 minutes.
