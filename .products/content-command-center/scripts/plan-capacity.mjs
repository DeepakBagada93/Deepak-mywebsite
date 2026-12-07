#!/usr/bin/env node
/**
 * Content Command Center — deterministic capacity and client-margin planner.
 * No dependencies, no network, no API keys.
 *
 * Usage:
 *   node scripts/plan-capacity.mjs <workspace.json> [out-prefix]
 *
 * Writes:
 *   <out-prefix>.csv        one row per client
 *   <out-prefix>-team.csv   one row per person
 */

import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const CLIENT_STATUSES = new Set(['active', 'paused']);
const DEFAULT_WORKING_DAYS = 22;
const DEFAULT_PAYMENT_DAYS = 30;
const CONCENTRATION_LIMIT = 40;
const PAYMENT_RISK_DAYS = 45;

function assert(condition, message) {
  if (!condition) throw new Error(message);
}

function round1(value) {
  return Math.round(value * 10) / 10;
}

function text(value, fallback = '') {
  return String(value ?? fallback).trim();
}

function number(value, field) {
  const parsed = Number(value);
  assert(Number.isFinite(parsed), `${field} must be a number`);
  return parsed;
}

function normalizePeople(people, workingDays) {
  assert(Array.isArray(people) && people.length > 0, 'workspace.people must be a non-empty array');
  const seen = new Set();
  const weeks = workingDays / 5;

  return people.map((person, index) => {
    assert(person && typeof person === 'object', `person ${index + 1} must be an object`);
    const name = text(person.name);
    assert(name, `person ${index + 1} needs a name`);
    assert(!seen.has(name), `duplicate person name "${name}"`);
    seen.add(name);

    const hoursPerWeek = number(person.hoursPerWeek, `person "${name}" hoursPerWeek`);
    assert(hoursPerWeek > 0 && hoursPerWeek <= 80, `person "${name}" hoursPerWeek must be between 0 and 80`);

    const billablePct = number(person.billablePct ?? 70, `person "${name}" billablePct`);
    assert(billablePct >= 0 && billablePct <= 100, `person "${name}" billablePct must be between 0 and 100`);

    const leaveDays = number(person.leaveDays ?? 0, `person "${name}" leaveDays`);
    assert(leaveDays >= 0 && leaveDays <= 31, `person "${name}" leaveDays must be between 0 and 31`);

    const capacity = Math.max(0, round1(hoursPerWeek * weeks - leaveDays * 8));
    const billable = round1(capacity * (billablePct / 100));

    return {
      person: name,
      role: text(person.role),
      capacity_hours: capacity,
      billable_hours: billable,
      assigned_hours: 0,
      load_pct: 0,
      flags: '',
    };
  });
}

function normalizeClients(clients, peopleNames) {
  assert(Array.isArray(clients) && clients.length > 0, 'workspace.clients must be a non-empty array');
  const seen = new Set();

  return clients.map((client, index) => {
    assert(client && typeof client === 'object', `client ${index + 1} must be an object`);
    const name = text(client.name);
    assert(name, `client ${index + 1} needs a name`);
    assert(!seen.has(name), `duplicate client name "${name}"`);
    seen.add(name);

    const status = text(client.status, 'active').toLowerCase();
    assert(CLIENT_STATUSES.has(status), `client "${name}" status must be active or paused`);

    const retainer = number(client.retainer, `client "${name}" retainer`);
    assert(retainer >= 0, `client "${name}" retainer must be zero or more`);

    const hours = number(client.hours, `client "${name}" hours`);
    assert(hours > 0, `client "${name}" hours must be greater than zero`);

    const deliverables = number(client.deliverables ?? 0, `client "${name}" deliverables`);
    assert(Number.isInteger(deliverables) && deliverables >= 0, `client "${name}" deliverables must be a non-negative integer`);

    const paymentDays = number(client.paymentDays ?? DEFAULT_PAYMENT_DAYS, `client "${name}" paymentDays`);
    assert(paymentDays >= 0 && paymentDays <= 365, `client "${name}" paymentDays must be between 0 and 365`);

    const owner = text(client.owner);
    if (owner) assert(peopleNames.has(owner), `client "${name}" owner "${owner}" is not in workspace.people`);

    const platforms = Array.isArray(client.platforms)
      ? client.platforms.map((platform) => text(platform)).filter(Boolean)
      : [];

    return {
      client: name,
      owner,
      status,
      retainer,
      hours,
      deliverables,
      payment_days: paymentDays,
      platforms: platforms.join(' + '),
      allocated_hours: 0,
    };
  });
}

function normalizeAllocations(allocations, peopleNames, clientsByName) {
  if (allocations === undefined) return [];
  assert(Array.isArray(allocations), 'workspace.allocations must be an array when present');
  const seen = new Set();

  return allocations.map((allocation, index) => {
    assert(allocation && typeof allocation === 'object', `allocation ${index + 1} must be an object`);
    const person = text(allocation.person);
    const client = text(allocation.client);
    assert(peopleNames.has(person), `allocation ${index + 1} person "${person}" is not in workspace.people`);
    assert(clientsByName.has(client), `allocation ${index + 1} client "${client}" is not in workspace.clients`);
    assert(!seen.has(`${person}|${client}`), `duplicate allocation for ${person} on ${client}`);
    seen.add(`${person}|${client}`);

    const hours = number(allocation.hours, `allocation ${person} on ${client} hours`);
    assert(hours > 0, `allocation ${person} on ${client} hours must be greater than zero`);
    return { person, client, hours };
  });
}

function normalizeProspects(prospects) {
  if (prospects === undefined) return [];
  assert(Array.isArray(prospects), 'workspace.prospects must be an array when present');

  return prospects.map((prospect, index) => {
    assert(prospect && typeof prospect === 'object', `prospect ${index + 1} must be an object`);
    const name = text(prospect.name);
    assert(name, `prospect ${index + 1} needs a name`);
    const hours = number(prospect.hours, `prospect "${name}" hours`);
    assert(hours > 0, `prospect "${name}" hours must be greater than zero`);
    const retainer = number(prospect.retainer ?? 0, `prospect "${name}" retainer`);
    assert(retainer >= 0, `prospect "${name}" retainer must be zero or more`);
    return { name, hours, retainer };
  });
}

export function planCapacity(workspace) {
  assert(workspace && typeof workspace === 'object', 'workspace must be an object');
  const month = text(workspace.month);
  assert(/^\d{4}-(0[1-9]|1[0-2])$/.test(month), 'workspace.month must be YYYY-MM');

  const workingDays = number(workspace.workingDays ?? DEFAULT_WORKING_DAYS, 'workspace.workingDays');
  assert(Number.isInteger(workingDays) && workingDays >= 1 && workingDays <= 31, 'workspace.workingDays must be an integer between 1 and 31');

  const floorRate = number(workspace.floorRate ?? 0, 'workspace.floorRate');
  assert(floorRate >= 0, 'workspace.floorRate must be zero or more');

  const peopleRows = normalizePeople(workspace.people, workingDays);
  const peopleNames = new Set(peopleRows.map((row) => row.person));
  const clients = normalizeClients(workspace.clients, peopleNames);
  const clientsByName = new Map(clients.map((client) => [client.client, client]));
  const allocations = normalizeAllocations(workspace.allocations, peopleNames, clientsByName);
  const prospects = normalizeProspects(workspace.prospects);

  const teamBillable = round1(peopleRows.reduce((sum, person) => sum + person.billable_hours, 0));
  assert(teamBillable > 0, 'team billable capacity must be greater than zero; check hoursPerWeek and billablePct');

  // Apply allocations before margin maths so unallocated hours can be flagged.
  const byPerson = new Map(peopleRows.map((row) => [row.person, row]));
  allocations.forEach((allocation) => {
    const client = clientsByName.get(allocation.client);
    assert(
      client.allocated_hours + allocation.hours <= client.hours,
      `allocations for "${client.client}" exceed the contracted ${client.hours} hours`,
    );
    client.allocated_hours = round1(client.allocated_hours + allocation.hours);
    const person = byPerson.get(allocation.person);
    person.assigned_hours = round1(person.assigned_hours + allocation.hours);
  });

  const activeClients = clients.filter((client) => client.status === 'active');
  assert(activeClients.length > 0, 'workspace.clients needs at least one active client');

  const revenue = round1(activeClients.reduce((sum, client) => sum + client.retainer, 0));
  const demand = round1(activeClients.reduce((sum, client) => sum + client.hours, 0));
  const unallocatedHours = round1(activeClients.reduce((sum, client) => sum + Math.max(0, client.hours - client.allocated_hours), 0));

  const clientRows = clients.map((client) => {
    const revenuePerHour = Math.round(client.retainer / client.hours);
    const share = client.status === 'active' && revenue > 0 ? round1((client.retainer / revenue) * 100) : 0;
    const flags = [];

    if (client.status !== 'active') {
      flags.push('paused');
    } else {
      if (!client.owner) flags.push('no owner');
      if (floorRate > 0 && revenuePerHour < floorRate) flags.push(`below floor ₹${floorRate}/h`);
      if (activeClients.length > 1 && share > CONCENTRATION_LIMIT) flags.push(`concentration ${share}%`);
      if (client.payment_days > PAYMENT_RISK_DAYS) flags.push(`payment risk net ${client.payment_days}`);
      const gap = round1(client.hours - client.allocated_hours);
      if (gap > 0) flags.push(`unallocated ${gap}h`);
    }

    return {
      client: client.client,
      owner: client.owner,
      status: client.status,
      retainer: client.retainer,
      hours: client.hours,
      revenue_per_hour: revenuePerHour,
      share_pct: share,
      deliverables: client.deliverables,
      payment_days: client.payment_days,
      platforms: client.platforms,
      flags: flags.join('; '),
    };
  });

  peopleRows.forEach((person) => {
    person.load_pct = person.billable_hours > 0 ? round1((person.assigned_hours / person.billable_hours) * 100) : 0;
    const flags = [];
    if (person.assigned_hours === 0) flags.push('no allocation');
    if (person.load_pct > 100) flags.push('over capacity');
    if (person.assigned_hours > 0 && person.load_pct < 50) flags.push('underused');
    person.flags = flags.join('; ');
  });

  const utilisation = round1((demand / teamBillable) * 100);
  let verdict = 'underloaded';
  if (demand > teamBillable) verdict = 'overloaded';
  else if (utilisation >= 90) verdict = 'tight';
  else if (utilisation >= 70) verdict = 'healthy';

  const headroom = round1(teamBillable - demand);
  const blendedRate = demand > 0 ? Math.round(revenue / demand) : 0;
  const largest = activeClients.reduce((best, client) => (client.retainer > best.retainer ? client : best), activeClients[0]);
  const largestShare = revenue > 0 ? round1((largest.retainer / revenue) * 100) : 0;
  const averageBillablePerPerson = round1(teamBillable / peopleRows.length);

  const prospectRows = prospects.map((prospect) => {
    const fits = headroom >= prospect.hours;
    const hireNeeded = fits
      ? 0
      : Math.max(1, Math.ceil((demand + prospect.hours - teamBillable) / averageBillablePerPerson));
    return {
      name: prospect.name,
      retainer: prospect.retainer,
      hours: prospect.hours,
      fits,
      hire_needed: hireNeeded,
      note: fits
        ? `fits current headroom (${headroom}h free)`
        : `needs ${hireNeeded} more ${hireNeeded === 1 ? 'person' : 'people'} or ${round1(demand + prospect.hours - teamBillable)}h of extra capacity`,
    };
  });

  const summary = {
    month,
    active_clients: activeClients.length,
    paused_clients: clients.length - activeClients.length,
    team_billable_hours: teamBillable,
    demand_hours: demand,
    headroom_hours: headroom,
    utilisation_pct: utilisation,
    verdict,
    revenue,
    blended_rate: blendedRate,
    largest_client: largest.client,
    largest_client_share_pct: largestShare,
    unallocated_hours: unallocatedHours,
    prospects: prospectRows,
  };

  return { clients: clientRows, people: peopleRows, summary };
}

function escapeCell(value) {
  return `"${text(value).replaceAll('"', '""')}"`;
}

export function toClientsCSV(rows) {
  const headers = [
    'client',
    'owner',
    'status',
    'retainer',
    'hours',
    'revenue_per_hour',
    'share_pct',
    'deliverables',
    'payment_days',
    'platforms',
    'flags',
  ];
  const lines = [headers.join(',')];
  rows.forEach((row) => lines.push(headers.map((key) => escapeCell(row[key])).join(',')));
  return `${lines.join('\n')}\n`;
}

export function toTeamCSV(rows) {
  const headers = ['person', 'role', 'capacity_hours', 'billable_hours', 'assigned_hours', 'load_pct', 'flags'];
  const lines = [headers.join(',')];
  rows.forEach((row) => lines.push(headers.map((key) => escapeCell(row[key])).join(',')));
  return `${lines.join('\n')}\n`;
}

function main() {
  const [workspacePath, outPrefix = 'capacity-plan'] = process.argv.slice(2);
  if (!workspacePath) {
    console.error('Usage: node scripts/plan-capacity.mjs <workspace.json> [out-prefix]');
    process.exit(1);
  }

  const workspace = JSON.parse(fs.readFileSync(path.resolve(workspacePath), 'utf8'));
  const { clients, people, summary } = planCapacity(workspace);

  const clientPath = path.resolve(`${outPrefix}.csv`);
  const teamPath = path.resolve(`${outPrefix}-team.csv`);
  fs.writeFileSync(clientPath, toClientsCSV(clients), 'utf8');
  fs.writeFileSync(teamPath, toTeamCSV(people), 'utf8');

  console.log(`${summary.month}: ${summary.active_clients} active clients · ${summary.demand_hours}h demand of ${summary.team_billable_hours}h billable · ${summary.utilisation_pct}% (${summary.verdict})`);
  console.log(`Revenue ₹${summary.revenue.toLocaleString('en-IN')} · blended ₹${summary.blended_rate}/h · headroom ${summary.headroom_hours}h`);
  summary.prospects.forEach((prospect) => {
    console.log(`Prospect ${prospect.name}: ${prospect.fits ? 'can take now' : `cannot take now — ${prospect.note}`}`);
  });
  console.log(`Written: ${clientPath}`);
  console.log(`Written: ${teamPath}`);
}

if (process.argv[1] && path.resolve(process.argv[1]) === path.resolve(fileURLToPath(import.meta.url))) {
  main();
}
