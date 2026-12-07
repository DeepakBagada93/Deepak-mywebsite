#!/usr/bin/env node
/**
 * Repurpose OS — deterministic transcript → clip plan → posting schedule.
 * No dependencies, no network, no API keys.
 *
 * Usage:
 *   node scripts/plan-repurpose.mjs <transcript.json> [out.csv]
 *
 * Transcript shape: see examples/sample-transcript.json
 */

import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const DAY_MS = 86_400_000;
const MIN_CLIP_SEC = 20;
const MAX_CLIP_SEC = 60;
const MAX_CLIPS = 8;
const POSTS_PER_CLIP = 3;

const CONTRAST = /\b(but|actually|wrong|mistake|problem|nobody|most people|myth|truth|however|instead)\b/gi;
const MONEY = /\b(cost|lost|pay|paid|invoice|salary|price|revenue|profit|margin|₹)\b/gi;
const STORY = /\b(i|we|my|our|lost|failed|started|quit|built)\b/gi;
const LIST = /\b(first|second|third|two|three|four|five|steps?)\b/gi;
const FILLER = /\b(um|uh|you know|basically|kind of|sort of|like)\b/gi;
const NUMBERS = /(₹\s?\d[\d,]*|\brs\.?\s?\d[\d,]*|\b\d+(\.\d+)?%|\b\d{2,}\b)/gi;

const DERIVATIVES = [
  'Reel 30s',
  'Reel 45s',
  'Carousel 7-slide',
  'LinkedIn post',
  'X thread',
  'WhatsApp broadcast',
  'Newsletter section',
  'Quote card',
];

const PLATFORM_PLAN = [
  { platform: 'Instagram Reels', format: 'Reel 30s' },
  { platform: 'LinkedIn', format: 'Text post' },
  { platform: 'WhatsApp', format: 'Broadcast' },
];

const DEFAULT_CTA = {
  leads: 'DM the word SYSTEM for the full plan.',
  sales: 'Link in bio — the full system is ₹1,999.',
  reach: 'Save this and send it to one person.',
  authority: 'Follow for the next teardown.',
};

function assert(condition, message) {
  if (!condition) throw new Error(message);
}

function countMatches(text, regex, cap) {
  const matches = text.match(regex);
  return matches ? Math.min(matches.length, cap) : 0;
}

function scoreText(text, positionSec, totalSec) {
  let score = 10;
  score += Math.min(countMatches(text, NUMBERS, 4) * 3, 12);
  score += text.includes('?') ? 4 : 0;
  score += Math.min(countMatches(text, CONTRAST, 4) * 3, 12);
  score += Math.min(countMatches(text, MONEY, 3) * 3, 9);
  score += Math.min(countMatches(text, STORY, 4) * 2, 8);
  score += Math.min(countMatches(text, LIST, 3) * 2, 6);
  score -= Math.min(countMatches(text, FILLER, 4) * 2, 8);
  if (positionSec < 20 || positionSec > totalSec - 20) score -= 5;
  return Math.round(score * 10) / 10;
}

function buildWindows(segments) {
  const windows = [];
  let current = null;

  const close = () => {
    if (!current) return;
    const duration = current.end - current.start;
    if (duration >= MIN_CLIP_SEC) windows.push(current);
    current = null;
  };

  segments.forEach((segment) => {
    if (!current) {
      current = { start: segment.start, end: segment.end, text: segment.text.trim() };
      return;
    }
    const nextDuration = segment.end - current.start;
    if (nextDuration > MAX_CLIP_SEC || current.end - current.start >= MAX_CLIP_SEC) {
      close();
      current = { start: segment.start, end: segment.end, text: segment.text.trim() };
      return;
    }
    current.end = segment.end;
    current.text = `${current.text} ${segment.text.trim()}`.trim();
  });
  close();

  if (!windows.length) {
    const joined = segments.map((s) => s.text.trim()).join(' ');
    windows.push({ start: segments[0].start, end: segments[segments.length - 1].end, text: joined });
  }
  return windows;
}

function cleanSentence(text) {
  return text.replace(/\s+/g, ' ').replace(/^[\s,.;:-]+/, '').trim();
}

function makeTitle(text) {
  const first = cleanSentence(text.split(/(?<=[.!?])\s/)[0] ?? text);
  const words = first.split(' ').slice(0, 12);
  let out = '';
  for (const word of words) {
    const next = out ? `${out} ${word}` : word;
    if (next.length > 70) break;
    out = next;
  }
  if (out.length < first.length) return `${out.replace(/[,;:]$/, '')}...`;
  return out;
}

function makeHookSeed(text) {
  const sentences = text.split(/(?<=[.!?])\s/).map(cleanSentence).filter(Boolean);
  const scored = sentences.map((sentence) => ({
    sentence,
    score: countMatches(sentence, NUMBERS, 2) * 3 + (sentence.includes('?') ? 2 : 0) + countMatches(sentence, CONTRAST, 2) * 2,
  }));
  scored.sort((a, b) => b.score - a.score || a.sentence.length - b.sentence.length);
  const best = (scored[0]?.sentence || cleanSentence(text)).slice(0, 120).trim();
  return best;
}

function parseISODate(value) {
  assert(/^\d{4}-\d{2}-\d{2}$/.test(value), `startDate must be YYYY-MM-DD, got "${value}"`);
  const [y, m, d] = value.split('-').map(Number);
  const date = new Date(Date.UTC(y, m - 1, d));
  assert(date.getUTCFullYear() === y && date.getUTCMonth() === m - 1 && date.getUTCDate() === d, `Invalid date "${value}"`);
  return date;
}

function iso(date) {
  return date.toISOString().slice(0, 10);
}

function weekdayName(index) {
  return ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'][index];
}

export function planRepurpose(transcript) {
  assert(transcript && typeof transcript === 'object', 'transcript must be an object');
  assert(Array.isArray(transcript.segments) && transcript.segments.length > 0, 'transcript.segments must be a non-empty array');

  let previousEnd = -1;
  transcript.segments.forEach((segment, index) => {
    assert(Number.isFinite(segment.start) && Number.isFinite(segment.end), `segment ${index} needs numeric start and end`);
    assert(segment.end > segment.start, `segment ${index} ends before it starts`);
    assert(segment.start >= previousEnd - 0.001, `segment ${index} overlaps the previous segment`);
    assert(typeof segment.text === 'string' && segment.text.trim().length > 0, `segment ${index} has no text`);
    previousEnd = segment.end;
  });

  const totalSec = transcript.durationSec ?? transcript.segments[transcript.segments.length - 1].end;
  const windows = buildWindows(transcript.segments);

  const scored = windows.map((window, index) => ({
    id: `clip-${index + 1}`,
    start: Math.round(window.start * 10) / 10,
    end: Math.round(window.end * 10) / 10,
    duration_sec: Math.round((window.end - window.start) * 10) / 10,
    score: scoreText(window.text, window.start, totalSec),
    title: makeTitle(window.text),
    hook_seed: makeHookSeed(window.text),
    derivatives: DERIVATIVES.join('; '),
    text: window.text,
  }));

  const clips = scored
    .slice()
    .sort((a, b) => b.score - a.score || a.start - b.start)
    .slice(0, MAX_CLIPS)
    .sort((a, b) => a.start - b.start)
    .map((clip, index) => ({ ...clip, clip: index + 1 }));

  const startDate = parseISODate(transcript.startDate ?? '2026-12-08');
  const goal = DEFAULT_CTA[transcript.goal] ? transcript.goal : 'leads';
  const posts = [];
  const cursor = new Date(startDate.getTime());
  let clipIndex = 0;
  let slot = 0;

  while (posts.length < clips.length * POSTS_PER_CLIP) {
    const weekday = cursor.getUTCDay();
    if (weekday === 1 || weekday === 3 || weekday === 5) {
      const clip = clips[clipIndex % clips.length];
      const plan = PLATFORM_PLAN[slot % PLATFORM_PLAN.length];
      posts.push({
        date: iso(cursor),
        weekday: weekdayName(weekday),
        week: Math.floor((cursor.getTime() - startDate.getTime()) / DAY_MS / 7) + 1,
        clip: clip.clip,
        platform: plan.platform,
        format: plan.format,
        hook_seed: clip.hook_seed,
        cta: DEFAULT_CTA[goal],
      });
      slot += 1;
      if (slot % PLATFORM_PLAN.length === 0) clipIndex += 1;
    }
    cursor.setUTCDate(cursor.getUTCDate() + 1);
  }

  return {
    clips,
    posts,
    meta: { title: transcript.title ?? 'Untitled', source: transcript.source ?? 'unknown', windows: windows.length },
  };
}

function escapeCell(value) {
  return `"${String(value ?? '').replaceAll('"', '""')}"`;
}

export function toClipsCSV(clips) {
  const headers = ['clip', 'start', 'end', 'duration_sec', 'score', 'title', 'hook_seed', 'derivatives'];
  const lines = [headers.join(',')];
  clips.forEach((clip) => lines.push(headers.map((key) => escapeCell(clip[key])).join(',')));
  return `${lines.join('\n')}\n`;
}

export function toPostsCSV(posts) {
  const headers = ['date', 'weekday', 'week', 'clip', 'platform', 'format', 'hook_seed', 'cta'];
  const lines = [headers.join(',')];
  posts.forEach((post) => lines.push(headers.map((key) => escapeCell(post[key])).join(',')));
  return `${lines.join('\n')}\n`;
}

function main() {
  const [inputPath, outPath = 'repurpose-plan.csv'] = process.argv.slice(2);
  if (!inputPath) {
    console.error('Usage: node scripts/plan-repurpose.mjs <transcript.json> [out.csv]');
    process.exit(1);
  }
  const transcript = JSON.parse(fs.readFileSync(path.resolve(inputPath), 'utf8'));
  const { clips, posts, meta } = planRepurpose(transcript);
  const clipsPath = path.resolve(outPath);
  const postsPath = clipsPath.replace(/\.csv$/i, '') + '-posts.csv';
  fs.writeFileSync(clipsPath, toClipsCSV(clips), 'utf8');
  fs.writeFileSync(postsPath, toPostsCSV(posts), 'utf8');
  console.log(`Scored ${meta.windows} windows → ${clips.length} clips → ${posts.length} scheduled posts`);
  console.log(`Written: ${outPath}`);
  console.log(`Written: ${path.relative(process.cwd(), postsPath)}`);
}

if (process.argv[1] && path.resolve(process.argv[1]) === path.resolve(fileURLToPath(import.meta.url))) {
  main();
}
