#!/usr/bin/env node
/**
 * B2B Inbound Lead Enrichment & ICP Scorer Agent
 * Zero-dependency Node.js 18+ runtime (CLI + HTTP webhook).
 */
import http from 'node:http';
import fs from 'node:fs';
import path from 'node:path';

function loadEnv() {
  const envPath = path.resolve(process.cwd(), '.env');
  if (!fs.existsSync(envPath)) return;
  for (const line of fs.readFileSync(envPath, 'utf8').split('\n')) {
    const trimmed = line.trim();
    if (!trimmed || trimmed.startsWith('#')) continue;
    const eq = trimmed.indexOf('=');
    if (eq === -1) continue;
    const key = trimmed.slice(0, eq).trim();
    const val = trimmed.slice(eq + 1).trim();
    if (!(key in process.env)) process.env[key] = val;
  }
}

loadEnv();

const FREE_DOMAINS = new Set([
  'gmail.com',
  'yahoo.com',
  'outlook.com',
  'hotmail.com',
  'icloud.com',
  'proton.me',
]);

async function fetchSiteMetadata(domain) {
  if (!domain || FREE_DOMAINS.has(domain)) return { title: '', description: '', signals: [] };
  try {
    const controller = new AbortController();
    const timer = setTimeout(() => controller.abort(), 5000);
    const res = await fetch(`https://${domain}`, {
      signal: controller.signal,
      headers: { 'User-Agent': 'LeadEnrichmentAgent/1.0' },
    });
    clearTimeout(timer);
    const html = (await res.text()).slice(0, 25000);
    const titleMatch = html.match(/<title[^>]*>([^<]+)<\/title>/i);
    const descMatch = html.match(/<meta[^>]+name=["']description["'][^>]+content=["']([^"']+)["']/i);
    const signals = [];
    if (/enterprise|pricing|book a demo/i.test(html)) signals.push('B2B SaaS / Enterprise Funnel');
    if (/careers|hiring|jobs/i.test(html)) signals.push('Active Hiring');
    if (/api|docs|developers/i.test(html)) signals.push('Developer / API Product');
    return {
      title: titleMatch ? titleMatch[1].trim() : domain,
      description: descMatch ? descMatch[1].trim() : '',
      signals,
    };
  } catch {
    return { title: domain, description: '', signals: ['Site unreachable or blocked'] };
  }
}

async function scoreWithOpenAI(lead, meta) {
  const apiKey = process.env.OPENAI_API_KEY;
  if (!apiKey) return null;
  const model = process.env.OPENAI_MODEL || 'gpt-4o-mini';
  const res = await fetch('https://api.openai.com/v1/chat/completions', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      Authorization: `Bearer ${apiKey}`,
    },
    body: JSON.stringify({
      model,
      response_format: { type: 'json_object' },
      messages: [
        {
          role: 'system',
          content:
            'You are a B2B Revenue Operations Lead Enrichment Analyst. Return JSON with: company_name, industry, estimated_size, summary, icp_score (0-100), tier (A|B|C), personalized_opener.',
        },
        {
          role: 'user',
          content: JSON.stringify({ lead, site_metadata: meta }),
        },
      ],
    }),
  });
  if (!res.ok) return null;
  const data = await res.json();
  return JSON.parse(data.choices[0].message.content);
}

export async function enrichLead(input) {
  const email = String(input.email || '').trim().toLowerCase();
  if (!email.includes('@')) {
    return { status: 'error', message: 'Valid email is required.' };
  }
  const domain = String(input.company_domain || email.split('@')[1] || '').trim().toLowerCase();
  const isFreeEmail = FREE_DOMAINS.has(domain);
  const dryRun = input.dry_run !== undefined ? Boolean(input.dry_run) : process.env.DRY_RUN !== 'false';

  const meta = await fetchSiteMetadata(domain);
  let aiResult = null;
  if (!isFreeEmail) {
    try {
      aiResult = await scoreWithOpenAI({ email, name: input.name || '', domain }, meta);
    } catch {
      aiResult = null;
    }
  }

  const baseScore = isFreeEmail ? 40 : 65 + Math.min(25, meta.signals.length * 10);
  const icpScore = aiResult?.icp_score ?? baseScore;
  const tier = icpScore >= 80 ? 'A' : icpScore >= 50 ? 'B' : 'C';

  const actionsTaken = [];
  if (dryRun) {
    actionsTaken.push(`dry_run: would route Tier-${tier} lead (${email}) to CRM`);
    if (tier === 'A') actionsTaken.push('dry_run: would send #vip-leads Slack alert');
  } else if (tier === 'A' && process.env.SLACK_WEBHOOK_URL) {
    await fetch(process.env.SLACK_WEBHOOK_URL, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({
        text: `Tier-A Lead: ${input.name || email} (${domain}) — Score ${icpScore}/100`,
      }),
    });
    actionsTaken.push('Sent #vip-leads Slack alert');
  }

  return {
    status: isFreeEmail ? 'needs_review' : 'success',
    lead: { email, name: input.name || '', domain, is_free_email: isFreeEmail },
    company: {
      name: aiResult?.company_name || meta.title || domain,
      industry: aiResult?.industry || (isFreeEmail ? 'Consumer / Unknown' : 'B2B / Online'),
      estimated_size: aiResult?.estimated_size || 'Unknown',
      summary: aiResult?.summary || meta.description || 'No public meta description found.',
      signals: meta.signals,
    },
    icp_score: icpScore,
    tier,
    personalized_opener:
      aiResult?.personalized_opener ||
      `Hi ${input.name || 'there'}, noticed ${meta.title || domain} — happy to share how teams automate inbound lead qualification.`,
    actions_taken: actionsTaken,
    human_approval_required: dryRun || tier === 'A',
  };
}

function getArg(flag) {
  const idx = process.argv.indexOf(flag);
  return idx !== -1 ? process.argv[idx + 1] : null;
}

if (process.argv.includes('--serve')) {
  const port = Number(process.env.PORT || 3099);
  const server = http.createServer(async (req, res) => {
    if (req.method === 'POST' && req.url === '/enrich') {
      let body = '';
      for await (const chunk of req) body += chunk;
      try {
        const result = await enrichLead(JSON.parse(body || '{}'));
        res.writeHead(200, { 'Content-Type': 'application/json' });
        res.end(JSON.stringify(result, null, 2));
      } catch (err) {
        res.writeHead(400, { 'Content-Type': 'application/json' });
        res.end(JSON.stringify({ status: 'error', message: err.message }));
      }
      return;
    }
    res.writeHead(404);
    res.end('POST /enrich');
  });
  server.listen(port, () => console.log(`Lead Enrichment Agent listening on :${port}`));
} else if (getArg('--email')) {
  const result = await enrichLead({
    email: getArg('--email'),
    name: getArg('--name') || '',
    company_domain: getArg('--domain') || '',
  });
  console.log(JSON.stringify(result, null, 2));
}
