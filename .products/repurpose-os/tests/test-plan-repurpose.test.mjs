import { test } from 'node:test';
import assert from 'node:assert/strict';
import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import { planRepurpose, toClipsCSV, toPostsCSV } from '../scripts/plan-repurpose.mjs';

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const root = path.resolve(__dirname, '..');

function loadTranscript() {
  return JSON.parse(fs.readFileSync(path.join(root, 'examples/sample-transcript.json'), 'utf8'));
}

function parseCSV(csv) {
  return csv
    .trim()
    .split('\n')
    .map((line) => {
      const cells = [];
      let cell = '';
      let quoted = false;
      for (let i = 0; i < line.length; i += 1) {
        const char = line[i];
        if (quoted) {
          if (char === '"') {
            if (line[i + 1] === '"') {
              cell += '"';
              i += 1;
            } else {
              quoted = false;
            }
          } else {
            cell += char;
          }
        } else if (char === '"') {
          quoted = true;
        } else if (char === ',') {
          cells.push(cell);
          cell = '';
        } else {
          cell += char;
        }
      }
      cells.push(cell);
      return cells;
    });
}

test('selects at most 8 clips from the sample transcript', () => {
  const { clips } = planRepurpose(loadTranscript());
  assert.equal(clips.length, 8);
  clips.forEach((clip, index) => assert.equal(clip.clip, index + 1));
});

test('every clip is 20-60 seconds and inside the recording', () => {
  const transcript = loadTranscript();
  const { clips } = planRepurpose(transcript);
  const lastEnd = transcript.segments[transcript.segments.length - 1].end;
  clips.forEach((clip) => {
    assert.ok(clip.duration_sec >= 20, `clip ${clip.clip} is ${clip.duration_sec}s`);
    assert.ok(clip.duration_sec <= 60, `clip ${clip.clip} is ${clip.duration_sec}s`);
    assert.ok(clip.start >= 0);
    assert.ok(clip.end <= lastEnd);
    assert.ok(clip.end > clip.start);
  });
});

test('clips are returned in chronological order and do not overlap', () => {
  const { clips } = planRepurpose(loadTranscript());
  for (let i = 1; i < clips.length; i += 1) {
    assert.ok(clips[i].start >= clips[i - 1].end, `clip ${i + 1} starts inside clip ${i}`);
  }
});

test('clip titles and hook seeds are present and bounded', () => {
  const { clips } = planRepurpose(loadTranscript());
  clips.forEach((clip) => {
    assert.ok(clip.title.length > 0);
    assert.ok(clip.title.length <= 73, `title too long: ${clip.title.length}`);
    assert.ok(clip.hook_seed.length > 0);
    assert.ok(clip.hook_seed.length <= 120);
    assert.equal(clip.derivatives.split('; ').length, 8);
  });
});

test('scores are finite, bounded and prefer stronger windows', () => {
  const { clips } = planRepurpose(loadTranscript());
  clips.forEach((clip) => {
    assert.ok(Number.isFinite(clip.score));
    assert.ok(clip.score > 0 && clip.score <= 60, `score out of range: ${clip.score}`);
  });
  const top = clips.reduce((best, clip) => (clip.score > best.score ? clip : best), clips[0]);
  const bottom = clips.reduce((worst, clip) => (clip.score < worst.score ? clip : worst), clips[0]);
  assert.ok(top.score >= bottom.score);
});

test('schedule has 3 posts per clip on Monday, Wednesday and Friday', () => {
  const { clips, posts } = planRepurpose(loadTranscript());
  assert.equal(posts.length, clips.length * 3);
  posts.forEach((post) => {
    assert.ok(['Mon', 'Wed', 'Fri'].includes(post.weekday), `unexpected weekday ${post.weekday}`);
    const day = new Date(`${post.date}T00:00:00Z`).getUTCDay();
    assert.ok([1, 3, 5].includes(day), `date ${post.date} is not a posting day`);
  });
});

test('platforms rotate Instagram -> LinkedIn -> WhatsApp', () => {
  const { posts } = planRepurpose(loadTranscript());
  const expected = ['Instagram Reels', 'LinkedIn', 'WhatsApp'];
  posts.forEach((post, index) => assert.equal(post.platform, expected[index % 3]));
});

test('each clip supplies exactly three posts before the next clip starts', () => {
  const { clips, posts } = planRepurpose(loadTranscript());
  posts.forEach((post, index) => {
    assert.equal(post.clip, clips[Math.floor(index / 3)].clip);
  });
});

test('the schedule uses the requested start date and goal CTA', () => {
  const transcript = loadTranscript();
  const first = planRepurpose(transcript).posts[0];
  assert.ok(first.date >= transcript.startDate);
  assert.equal(first.cta, 'DM the word SYSTEM for the full plan.');

  const sales = planRepurpose({ ...transcript, goal: 'sales' });
  assert.equal(sales.posts[0].cta, 'Link in bio — the full system is ₹1,999.');
});

test('output is deterministic', () => {
  const transcript = loadTranscript();
  const first = planRepurpose(transcript);
  const second = planRepurpose(transcript);
  assert.equal(toClipsCSV(first.clips), toClipsCSV(second.clips));
  assert.equal(toPostsCSV(first.posts), toPostsCSV(second.posts));
});

test('CSV files have stable headers and consistent widths', () => {
  const { clips, posts } = planRepurpose(loadTranscript());

  const clipTable = parseCSV(toClipsCSV(clips));
  assert.deepEqual(clipTable[0], ['clip', 'start', 'end', 'duration_sec', 'score', 'title', 'hook_seed', 'derivatives']);
  assert.equal(clipTable.length, 9);
  clipTable.slice(1).forEach((row, index) => assert.equal(row.length, 8, `clip row ${index + 2}`));

  const postTable = parseCSV(toPostsCSV(posts));
  assert.deepEqual(postTable[0], ['date', 'weekday', 'week', 'clip', 'platform', 'format', 'hook_seed', 'cta']);
  assert.equal(postTable.length, 25);
  postTable.slice(1).forEach((row, index) => assert.equal(row.length, 8, `post row ${index + 2}`));

  assert.ok(toClipsCSV(clips).endsWith('\n'));
  assert.ok(toPostsCSV(posts).endsWith('\n'));
});

test('rejects empty or malformed transcripts', () => {
  assert.throws(() => planRepurpose({}), /segments/);
  assert.throws(() => planRepurpose({ segments: [] }), /segments/);
  assert.throws(
    () => planRepurpose({ segments: [{ start: 0, end: 10, text: '' }] }),
    /no text|overlaps|ends before/,
  );
});

test('rejects overlapping segments and reversed timestamps', () => {
  const base = { startDate: '2026-12-08' };
  assert.throws(
    () => planRepurpose({ ...base, segments: [
      { start: 0, end: 30, text: 'One.' },
      { start: 20, end: 50, text: 'Two.' },
    ] }),
    /overlaps/,
  );
  assert.throws(
    () => planRepurpose({ ...base, segments: [{ start: 30, end: 10, text: 'Bad.' }] }),
    /ends before it starts/,
  );
  assert.throws(
    () => planRepurpose({ ...base, segments: [{ start: 0, end: 'x', text: 'Bad.' }] }),
    /numeric start and end/,
  );
});

test('short transcripts still produce a usable clip', () => {
  const { clips, posts } = planRepurpose({
    startDate: '2026-12-08',
    segments: [
      { start: 0, end: 6, text: 'Maine ek client ko ₹40,000 ka discount diya.' },
      { start: 6, end: 12, text: 'Woh galti thi.' },
    ],
  });
  assert.equal(clips.length, 1);
  assert.equal(posts.length, 3);
  assert.ok(clips[0].duration_sec < 20);
});

test('the generated example files are in sync with the script', () => {
  const transcript = loadTranscript();
  const { clips, posts } = planRepurpose(transcript);
  const clipsFile = fs.readFileSync(path.join(root, 'examples/sample-repurpose-plan.csv'), 'utf8');
  const postsFile = fs.readFileSync(path.join(root, 'examples/sample-repurpose-plan-posts.csv'), 'utf8');
  assert.equal(clipsFile, toClipsCSV(clips));
  assert.equal(postsFile, toPostsCSV(posts));
});
