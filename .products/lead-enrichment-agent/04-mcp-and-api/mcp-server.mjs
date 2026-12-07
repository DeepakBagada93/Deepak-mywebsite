#!/usr/bin/env node
/**
 * Minimal zero-dependency stdio MCP Server for Lead Enrichment Agent.
 * Implements JSON-RPC 2.0 initialize, tools/list, and tools/call.
 */
import readline from 'node:readline';
import { enrichLead } from '../02-code/src/index.mjs';

const TOOLS = [
  {
    name: 'enrich_and_score_lead',
    description:
      'Enrich an inbound B2B lead by email/domain, score ICP fit (0-100, Tier A/B/C), and generate a personalized opener.',
    inputSchema: {
      type: 'object',
      properties: {
        email: { type: 'string', description: 'Lead email address' },
        name: { type: 'string', description: 'Lead full name' },
        company_domain: { type: 'string', description: 'Optional company domain override' },
        dry_run: { type: 'boolean', description: 'Default true (no external side effects)' },
      },
      required: ['email'],
    },
  },
];

const rl = readline.createInterface({ input: process.stdin, crlfDelay: Infinity });

rl.on('line', async (line) => {
  if (!line.trim()) return;
  let req;
  try {
    req = JSON.parse(line);
  } catch {
    return;
  }

  const reply = (result) => {
    process.stdout.write(JSON.stringify({ jsonrpc: '2.0', id: req.id, result }) + '\n');
  };

  if (req.method === 'initialize') {
    reply({
      protocolVersion: '2024-11-05',
      capabilities: { tools: {} },
      serverInfo: { name: 'lead-enrichment-agent', version: '1.0.0' },
    });
  } else if (req.method === 'tools/list') {
    reply({ tools: TOOLS });
  } else if (req.method === 'tools/call') {
    const args = req.params?.arguments || {};
    const enriched = await enrichLead({ ...args, dry_run: args.dry_run !== false });
    reply({
      content: [{ type: 'text', text: JSON.stringify(enriched, null, 2) }],
    });
  }
});
