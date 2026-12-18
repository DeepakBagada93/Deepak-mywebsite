import { writeFileSync, unlinkSync } from "node:fs";
import { resolve } from "node:path";
import { spawnSync } from "node:child_process";

const BRAND = "═".repeat(68);
console.log(`\n${BRAND}\n  🚀 Generating, Auditing & Scheduling 7 Dispatches for Nov 19, 2026\n${BRAND}\n`);

const auditScript = resolve(process.cwd(), ".agent/skills/deepak-blog/scripts/audit-blog.mjs");
const saveScript = resolve(process.cwd(), ".agent/skills/deepak-blog/scripts/save-scheduled-posts.php");
const queueOutPath = resolve(process.cwd(), ".agent/skills/deepak-blog/schedule/queue-2026-11-19.json");
const jsonOutPath = resolve(process.cwd(), ".agent/skills/deepak-blog/scripts/nov19-dispatches.json");

// Helper to audit and save single dispatch
function auditAndSave(item, index, total) {
  const scheduledFor = `${item.date} ${item.slot_time}`;
  console.log(`\n[${index + 1}/${total}] Processing: "${item.title}"`);
  console.log(`      Slug: ${item.slug}`);
  console.log(`      Slot: ${scheduledFor} | ${item.slot_label}`);

  const words = item.content.split(/\s+/).filter(Boolean).length;
  console.log(`      Word count: ${words}`);

  const tmpDraft = `/tmp/audit-nov19-${item.slug}.md`;
  writeFileSync(tmpDraft, item.content, "utf8");

  const auditRes = spawnSync("node", [
    auditScript,
    "--body", tmpDraft,
    "--title", item.title,
    "--excerpt", item.excerpt,
    "--tag", item.tag,
    "--slug", item.slug
  ], { encoding: "utf8" });

  try { unlinkSync(tmpDraft); } catch (e) {}

  if (auditRes.status !== 0) {
    console.error(`  ❌ Audit FAIL for ${item.slug}:`);
    console.log(auditRes.stdout);
    process.exit(1);
  } else {
    console.log(`  ✅ Audit 100% PASS`);
  }

  const tmpPayload = `/tmp/payload-nov19-${item.slug}.json`;
  writeFileSync(tmpPayload, JSON.stringify({
    title: item.title,
    slug: item.slug,
    excerpt: item.excerpt,
    content: item.content,
    tag: item.tag,
    scheduled_for: scheduledFor,
    slot_label: item.slot_label
  }, null, 2), "utf8");

  const dbRes = spawnSync("php", [saveScript, tmpPayload], { encoding: "utf8" });
  try { unlinkSync(tmpPayload); } catch (e) {}

  if (dbRes.status === 0 && dbRes.stdout.includes("DB_SAVED")) {
    console.log(`  ✓ Scheduled in MySQL scheduled_posts table!`);
    return true;
  } else {
    console.error(`  ❌ Failed DB insert for ${item.slug}:`, dbRes.stderr || dbRes.stdout);
    process.exit(1);
  }
}

export { auditAndSave, auditScript, saveScript, queueOutPath, jsonOutPath, BRAND };
