# Code Setup Guide (`02-code/`) — Node.js CLI, Webhook API & Production

Zero external npm dependencies — runs on **Node.js 18+** using built-in `http` and `fetch`.

---

## 1. Quickstart (3 Commands)
```bash
cd 02-code
cp .env.example .env
npm run test:sample
```

## 2. Environment Variables (`.env`)
| Variable | Default | Description |
|---|---|---|
| `DRY_RUN` | `true` | Keep `true` while testing; set `false` to enable live Slack alerts |
| `PORT` | `3099` | Port for the HTTP webhook server (`npm start`) |
| `OPENAI_API_KEY` | *(empty)* | Optional. When set, uses GPT for deep company summary & custom opener; when empty, runs deterministic heuristic scoring |
| `OPENAI_MODEL` | `gpt-4o-mini` | Any OpenAI-compatible model |
| `SLACK_WEBHOOK_URL` | *(empty)* | Incoming Slack webhook for Tier-A (`icp_score >= 80`) leads when `DRY_RUN=false` |

---

## 3. CLI Usage (One-Shot or Scripts)
```bash
# Test a corporate lead
node src/index.mjs --email maya@stripe.com --name "Maya Lin"

# Test a free email (triggers needs_review guard)
node src/index.mjs --email john@gmail.com --name "John Doe"

# Override domain when lead used a personal email
node src/index.mjs --email john@gmail.com --name "John Doe" --domain acme.com
```

---

## 4. Webhook Server Mode (`POST /enrich`)
Start the server:
```bash
npm start
```
Test with `curl`:
```bash
curl -X POST http://localhost:3099/enrich \
  -H "Content-Type: application/json" \
  -d '{"email":"maya@stripe.com","name":"Maya Lin","source":"web_form","dry_run":true}'
```

---

## 5. Import Into Your Own Node.js / Next.js App
```js
import { enrichLead } from './02-code/src/index.mjs';

const result = await enrichLead({
  email: 'maya@stripe.com',
  name: 'Maya Lin',
  dry_run: true,
});
console.log(result.icp_score, result.tier, result.personalized_opener);
```

## 6. Production Deployment
Run behind PM2, Railway, Render, Fly.io, or Docker (`node src/index.mjs --serve`) with `DRY_RUN=false` and your `OPENAI_API_KEY` + `SLACK_WEBHOOK_URL` set in environment secrets.
