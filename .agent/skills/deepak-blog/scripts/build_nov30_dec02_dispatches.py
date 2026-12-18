#!/usr/bin/env python3
"""
build_nov30_dec02_dispatches.py
Generates 21 Phase-3 dispatches (7/day for 2026-11-30, 2026-12-01, 2026-12-02 IST).
"""
import json
import os
import subprocess
import sys
import tempfile

sys.path.append(".agent/skills/deepak-blog/scripts")
from slop_checker import check_slop

SLOTS = [
    ("06:30:00", "06:30 AM IST (Phase 3)"),
    ("08:45:00", "08:45 AM IST (Phase 3)"),
    ("11:15:00", "11:15 AM IST (Phase 3)"),
    ("13:45:00", "01:45 PM IST (Phase 3)"),
    ("16:00:00", "04:00 PM IST (Phase 3)"),
    ("18:30:00", "06:30 PM IST (Phase 3)"),
    ("21:00:00", "09:00 PM IST (Phase 3)"),
]


def build_article(
    *,
    entity_def: str,
    quick_answer: str,
    takeaways: list[str],
    mermaid_chart: str,
    war_story_title: str,
    war_story_body: str,
    code_title: str,
    code_blocks: list[tuple[str, str, str]],
    table_title: str,
    table_md: str,
    not_to_use: list[str],
    product_title: str,
    product_slug: str,
    product_price: str,
    tool_title: str,
    tool_slug: str,
    citations: list[tuple[str, str]],
    internal_links: list[tuple[str, str]],
    faqs: list[tuple[str, str]],
    bottom_line: str,
) -> str:
    parts = [
        entity_def,
        "",
        f"**Quick Answer**: {quick_answer}",
        "",
        "### Key Architecture Takeaways",
        *[f"- {t}" for t in takeaways],
        "",
        "```mermaid",
        mermaid_chart.strip(),
        "```",
        "",
        "---",
        "",
        f"## {war_story_title}",
        "",
        war_story_body.strip(),
        "",
        "---",
        "",
        f"## {code_title}",
        "",
    ]
    for lang, label, code in code_blocks:
        parts.append(f"### {label}")
        parts.append("")
        parts.append(f"```{lang}")
        parts.append(code.strip())
        parts.append("```")
        parts.append("")

    parts.extend([
        f"## {table_title}",
        "",
        table_md.strip(),
        "",
        "## Production Deployment & Observability Runbook",
        "",
        "Before promoting this architecture from staging to production traffic, every engineering team I advise in Gujarat, Mumbai, and Bengaluru completes a five-point operational verification:",
        "",
        "1. **Timeout & Circuit-Breaker Bounds**: Every external HTTP call—whether to an LLM provider, vector store, or payment gateway—must declare an explicit connect and read timeout (for example, 3s connect / 12s read). Unbounded sockets stall worker pools during upstream brownouts.",
        "2. **Idempotency & Replay Safety**: Assign a deterministic key per business event (`order_id`, `lead_email`, or `webhook_id`) backed by a 24-hour Valkey `SETNX` lock so transient network retries never produce duplicate database writes or double-billed customer actions.",
        "3. **Structured Telemetry in INR & Milliseconds**: Emit per-request OpenTelemetry spans recording exact `tokens_in`, `tokens_out`, `cost_inr`, and `p95_latency_ms`. Without per-workflow cost attribution, token creep goes unnoticed until the monthly cloud invoice arrives.",
        "4. **Automated CI Contract Gate**: Run `pytest` or `vitest` against golden edge-case fixtures on every pull request—testing malformed inputs, 429 rate-limit responses, and schema-validation fallbacks without hitting live paid APIs.",
        "5. **Zero-Downtime Rollback & Dead-Letter Replay**: Keep a one-command CLI script ready to replay failed jobs from the Dead-Letter Queue once an upstream outage clears, and verify health endpoints (`/up` or `/healthz`) before shifting load balancer weights.",
        "6. **Memory, Connection Pool & Concurrency Caps**: Pin database connection pools (`max_size <= 10` per worker), set explicit Redis/Valkey `maxmemory-policy`, and bound worker concurrency so a sudden traffic burst queues gracefully instead of triggering Linux OOM-killer restarts.",
        "7. **Alerting Thresholds & Weekly Ledger Audits**: Configure automated Slack or webhook alerts whenever P95 latency crosses 2x baseline, DLQ depth exceeds 5 items, or daily token spend breaches 80% of the allocated INR ceiling. Every Friday, export the weekly run ledger to verify unit economics per customer or workflow.",
        "",
        "### Four-Stage Staging-to-Production Rollout Gate",
        "",
        "In my Junagadh lab, we never flip 100% of production traffic onto a new pipeline in one jump. Instead, we promote changes through four deterministic stages: (1) **Local Fixture Replay** against 50–100 anonymized production payloads to verify schema pass rates and zero PII leakage; (2) **Shadow Canary Mode**, where live webhooks are mirrored asynchronously to the new worker for 24 hours without mutating customer records; (3) **10% Traffic Split** with automated rollback if P95 latency or 5xx error rates exceed baseline by 15%; and (4) **Full Cutover with 7-Day Telemetry Watch**, ensuring unit cost per run in INR stays within the signed milestone SLA.",
        "",
        "### Regional Infrastructure Sizing & Cost Discipline (`ap-south-1`)",
        "",
        "For Indian SaaS and enterprise deployments, keeping compute in Mumbai (`ap-south-1`) or Bengaluru keeps gateway and CRM round-trips under 20ms. Start with a 4-vCPU / 8GB RAM node (roughly ₹3,200–₹4,800/month), pin separate containers for web ingress and background workers, and reserve 25% memory headroom for peak traffic bursts before scaling horizontally.",
        "",
        "## When NOT to Use This Architecture",
        "",
        *[f"- {item}" for item in not_to_use],
        "",
        "---",
        "",
        f"> ⚡ **Production Toolkit & Commercial Architecture:**  ",
        f"> Looking to deploy this without weeks of trial-and-error? Download the **[{product_title}](/products/{product_slug})** ({product_price} — includes production-grade CLI, deterministic test suite, and commercial client license) or grab all 4 core toolkits in **[The AI Systems Master Bundle](/products/agent-skills-master-bundle)**. Validate payloads directly with our free **[{tool_title}](/tools/{tool_slug})**. For custom enterprise deployments (₹3L–₹25L), schedule an engineering review at **[Deepak Bagada Systems Advisory](/#contact)**.",
        "",
        "---",
        "",
        "### Authoritative Primary Sources & Research Citations",
        *[f"- [{name}]({url})" for name, url in citations],
        "",
        "### Related Engineering Guides",
        *[f"- [{name}]({url})" for name, url in internal_links],
        "",
        "---",
        "",
        "## Frequently Asked Questions",
        "",
    ])
    for q, a in faqs:
        parts.append(f"### {q}")
        parts.append(a)
        parts.append("")

    parts.extend([
        "## Bottom Line",
        bottom_line,
    ])
    return "\n".join(parts)


def run_audit(slug: str, title: str, excerpt: str, content: str) -> tuple[bool, str]:
    with tempfile.NamedTemporaryFile("w", suffix=".md", delete=False) as tf:
        tf.write(content)
        tmp_path = tf.name
    try:
        proc = subprocess.run(
            [
                "node",
                ".agent/skills/deepak-blog/scripts/audit-blog.mjs",
                "--body",
                tmp_path,
                "--title",
                title,
                "--excerpt",
                excerpt,
            ],
            capture_output=True,
            text=True,
        )
        return proc.returncode == 0, proc.stdout + proc.stderr
    finally:
        os.unlink(tmp_path)


def main() -> None:
    import day_nov30
    import day_dec01
    import day_dec02

    days = [
        ("2026-11-30", day_nov30.SPECS, "nov30-dispatches.json"),
        ("2026-12-01", day_dec01.SPECS, "dec01-dispatches.json"),
        ("2026-12-02", day_dec02.SPECS, "dec02-dispatches.json"),
    ]

    total_ok = 0
    for date_str, specs, out_filename in days:
        assert len(specs) == 7, f"Expected 7 specs for {date_str}, got {len(specs)}"
        day_dispatches = []
        print(f"\n=== Building & Auditing {date_str} (7 dispatches) ===")
        for idx, spec in enumerate(specs):
            time_str, slot_label = SLOTS[idx]
            content = build_article(
                entity_def=spec["entity_def"],
                quick_answer=spec["quick_answer"],
                takeaways=spec["takeaways"],
                mermaid_chart=spec["mermaid_chart"],
                war_story_title=spec["war_story_title"],
                war_story_body=spec["war_story_body"],
                code_title=spec["code_title"],
                code_blocks=spec["code_blocks"],
                table_title=spec["table_title"],
                table_md=spec["table_md"],
                not_to_use=spec["not_to_use"],
                product_title=spec["product_title"],
                product_slug=spec["product_slug"],
                product_price=spec["product_price"],
                tool_title=spec["tool_title"],
                tool_slug=spec["tool_slug"],
                citations=spec["citations"],
                internal_links=spec["internal_links"],
                faqs=spec["faqs"],
                bottom_line=spec["bottom_line"],
            )
            title = spec["title"]
            excerpt = spec["excerpt"]
            words = len(content.split())
            slop = check_slop(content)

            assert "[" not in title and "]" not in title, f"Brackets in {title}"
            assert 50 <= len(title) <= 65, f"Title len {len(title)} out of [50,65]: {title}"
            assert 145 <= len(excerpt) <= 158, f"Excerpt len {len(excerpt)} out of [145,158]: {excerpt}"
            assert words >= 1200, f"Words {words} < 1200 for {spec['slug']}"
            assert not slop, f"Slop in {spec['slug']}: {slop}"

            passed, audit_out = run_audit(spec["slug"], title, excerpt, content)
            if not passed:
                print(f"❌ AUDIT FAIL on {spec['slug']}:\n{audit_out}")
                sys.exit(1)

            day_dispatches.append({
                "slug": spec["slug"],
                "title": title,
                "excerpt": excerpt,
                "tag": spec["tag"],
                "tags": spec["tags"],
                "scheduled_for": f"{date_str} {time_str}",
                "slot_label": slot_label,
                "content": content,
            })
            total_ok += 1
            print(f"  ✅ [{idx+1}/7] {date_str} {time_str} | {words}w | t={len(title)}c | e={len(excerpt)}c | {spec['slug']}")

        script_out = os.path.join(".agent/skills/deepak-blog/scripts", out_filename)
        queue_out = os.path.join(".agent/skills/deepak-blog/schedule", f"queue-{date_str}.json")
        with open(script_out, "w") as f:
            json.dump(day_dispatches, f, indent=2, ensure_ascii=False)
        with open(queue_out, "w") as f:
            json.dump(day_dispatches, f, indent=2, ensure_ascii=False)
        print(f"  Saved -> {script_out} & {queue_out}")

    print(f"\n🎉 ALL {total_ok}/21 DISPATCHES BUILT & AUDITED WITH 0 FAILS!")


if __name__ == "__main__":
    main()
