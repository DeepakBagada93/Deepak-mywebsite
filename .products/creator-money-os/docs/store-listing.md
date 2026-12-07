# Store Listing — Creator Money OS

## Title

**Creator Money OS — quote, invoice and get paid for brand deals (India edition)**

## Subtitle

The money system for Indian creators: component rate card, contract summary, GST invoice, TDS 194J / 194R tracker, ASCI disclosure and a dated late-payment ladder.

## Short description (150 chars)

Price brand deals in components, invoice with GST, set aside TDS, disclose correctly, and chase late payments on a dated ladder. Built for Indian creators.

## Long description

You did not lose money on that brand deal because the brand was cheap.

You lost it because the ₹75,000 Reel included 12 months of paid usage for free, because the contract said "perpetual, worldwide, all media" and nobody priced it, because the brand deducted 10% TDS and you spent the rest, because the barter hamper was never logged, and because the invoice is now 90 days late while you are still delivering.

That is not a talent problem. It is a **money problem**, and every part of it is a document or a number.

**Creator Money OS is the back office you never built.**

### What you get

- **Component rate card** — price production, usage rights, exclusivity and rush separately, with a floor formula and four negotiation scripts. Stop quoting one number for four things.
- **Contract pack** — the twelve clauses that decide whether a deal is good, the red flags, and a confirmed deal-summary template for brands that will not sign.
- **GST invoice guide** — the fields a valid Indian tax invoice needs, the ₹20 lakh threshold, SAC guidance, export caveat, and the mistakes that get invoices rejected.
- **TDS tracker** — 194J on professional fees above ₹30,000 per brand per year, 194R on barter above ₹20,000, with the 2026 Section 393 note and a year-end reconciliation sheet.
- **ASCI disclosure checklist** — the exact label and placement for Reels, Stories, YouTube, podcasts, blogs and barter.
- **Late-payment ladder** — day 7, 15, 30, 45 and 60 messages, written, dated, and firm without being rude.
- **A deterministic deal planner** — net cash, TDS, GST set-aside, effective hourly rate, floor breach, overdue days, late fee and rights expiry, from one JSON file.

### The number most creators never calculate

Run the planner on a ₹75,000 Reel with a 15% manager cut and GST registration:

```text
Fee ₹75,000 · GST ₹13,500 · invoice ₹88,500
Commission ₹11,250 · TDS 194J ₹7,500
Cash receivable ₹69,750
GST to set aside ₹13,500
Usable income ₹56,250 · effective ₹4,018/hour at 14 hours
```

The deal felt like ₹75,000. It paid ₹56,250. And if the same deal had 12 months of paid usage priced at zero, it paid less than that.

### Who it is for

- Creators earning ₹50,000+ a month from brand deals
- Influencers moving from one-off posts to retainers
- Podcasters and YouTubers with integration deals
- Managers and small talent agencies running several creators
- UGC creators who invoice brands directly

### Who it is not for

- Creators who have never been paid for a post (start with the rate card, not the whole system)
- Anyone looking for a CA or a lawyer. This prepares documents; it does not file or advise.
- Agencies that already run a full finance stack with GST and TDS automation

### What makes it different

1. **India-first.** 194J, 194R, the ₹20 lakh GST threshold, SAC, ASCI, UPI payment terms, INR.
2. **Components, not bundles.** Usage and exclusivity are priced lines, because that is where the money disappears.
3. **Net cash, not gross fee.** Every output shows what actually reaches the creator after commission, TDS and GST.
4. **A dated ladder.** "Chase the payment" is not a strategy; day 15 cc'ing the signatory is.
5. **Honest about the limits.** Every tax figure carries a rules version and "confirm with your CA". No confident wrong numbers.

### What is inside the download

| File | What it is |
|---|---|
| `skills/creator-money-os/SKILL.md` | The business-manager skill |
| `references/` | Six money references: rate card, contract, invoice/GST, TDS, disclosure, late payment |
| `scripts/quote-deals.mjs` | The deal planner (Node 18+, no dependencies) |
| `examples/` | 9 sample deals across 7 brands, with generated CSVs |
| `tests/` | 19 automated tests |
| `docs/` | Specification, architecture, tutorial, test plan, test results, release report |

### First run

Under three minutes, no API key, no `npm install`:

```bash
node scripts/quote-deals.mjs examples/sample-deals.json examples/sample-deal-quotes
```

### Pricing

| Tier | India (INR) | Global (USD — US, AU, UK, CA) | Seats | Creators covered |
|---|---:|---:|---:|---:|
| **Solo** | **₹999** | **$49** | 1 | 1 |
| **Agency** | **₹2,999** | **$119** | 10 | 25 |
| **All-in-One Suite — Solo** | **₹2,499** | **$99** | 1 | All 5 OS products |
| **All-in-One Suite — Agency** | **₹6,999** | **$249** | 10 | All 5 OS products + white-label |

One recovered late invoice pays for the Solo tier. One correctly priced usage buyout pays for it ten times.

### Honest limits

- Not tax advice. Every TDS/GST figure is a planning estimate with a date; your CA decides.
- Not legal advice. The contract pack summarises and flags; it does not draft a binding agreement.
- The 194J estimate is conservative and may differ slightly from a deductor's method.
- Barter value is only as good as the figure you enter.
- No GST portal, 26AS, bank or accounting integration.

---

## FAQ

**Is this a CA replacement?**
No. It prepares the documents and the numbers, and tells you when to call the CA. It never presents a tax computation as final.

**I'm not GST-registered. Is this still useful?**
Yes. The rate card, contract pack, TDS tracker and late-payment ladder work without GST. The planner simply shows zero GST until you register.

**Does it work for barter deals?**
Yes. Barter is a first-class field, with the 194R threshold, valuation guidance and the disclosure rule.

**Does it handle foreign brands?**
It flags the export case and routes it to a CA. It does not compute LUT or zero-rated documentation.

**Will it write my invoice?**
It gives you the exact field list, a template and the numbers. You paste them into your invoice tool or doc.

**Is my financial data uploaded anywhere?**
No. The planner reads a local JSON file and writes local CSVs. The skill runs in your own LLM account.

**Can my manager use it for several creators?**
On the Pro and Agency tiers, yes.

---

## Category and tags

`Business & Money` · `Creator Economy` · `Invoicing` · `GST` · `TDS` · `India` · `Claude Skill` · `Freelance`

## Status

Version 0.1.0. Build complete, 19/19 tests passing, package validated. **Ready for owner approval.** No independent third-party audit, no CA review and no public demand test have been run.
