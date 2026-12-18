<?php

/**
 * Build the Curro launch audience from active newsletter subscribers.
 * India/other segment only (US/global + AU batches excluded).
 *
 * Usage: php scripts/build-curro-leads.php
 */

require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

use App\Models\Subscriber;
use Illuminate\Contracts\Console\Kernel;

$usSources = [
    'us_automation_oct27', 'us_automation_oct27_b2', 'outreach_us_50_2026', 'usdm_10_2026',
    'geo_visibility_agencies_nov10', 'mcpsec_50_2026', 'mcpsec2_50_2026', 'mcp_60_2026',
    'dark3_50_2026', 'outreach_au_geo_2026_11',
];

$freeDomains = ['gmail.com', 'googlemail.com', 'yahoo.com', 'yahoo.co.in', 'hotmail.com', 'outlook.com', 'live.com', 'rediffmail.com', 'icloud.com', 'protonmail.com', 'aol.com', 'mail.com', 'zoho.com'];
$blockedLocal = ['unsubscribe', 'abuse', 'postmaster', 'hostmaster', 'webmaster', 'noreply', 'no-reply', 'mailer-daemon'];
$blockedDomains = ['saasnext.in', 'deepakbagada.in', 'example.com', 'example.org', 'test.com', 'localhost'];

$rows = Subscriber::active()->orderBy('id')->get(['email', 'name', 'source']);
$leads = [];
$seen = [];
$seenDomain = [];

foreach ($rows as $row) {
    $email = strtolower(trim((string) $row->email));
    if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
        continue;
    }
    [$local, $domain] = explode('@', $email, 2);

    if (in_array($row->source, $usSources, true)) {
        continue;
    }
    if (in_array($domain, $blockedDomains, true)) {
        continue;
    }
    // Keep the India-first audience: drop clearly foreign regional TLDs.
    if (preg_match('/\.(au|ae)$/i', $domain)) {
        continue;
    }
    if (in_array($local, $blockedLocal, true)) {
        continue;
    }
    if (isset($seen[$email])) {
        continue;
    }

    $isFree = in_array($domain, $freeDomains, true);

    // One email per company domain, so info@ and founder@ at the same firm are not double-contacted.
    if (! $isFree) {
        if (isset($seenDomain[$domain])) {
            continue;
        }
        $seenDomain[$domain] = true;
    }

    $seen[$email] = true;

    $company = '';
    if (! $isFree) {
        $core = explode('.', $domain)[0];
        $core = preg_replace('/[^a-z0-9-]/i', '', $core);
        if ($core !== '' && ! in_array($core, ['mail', 'email', 'info', 'contact', 'www'], true)) {
            $company = ucfirst($core);
            // Split common suffixes so "ichelonconsulting" reads as "Ichelon Consulting".
            $suffixes = ['consulting', 'services', 'solutions', 'technologies', 'technology', 'systems', 'software', 'studios', 'studio', 'digital', 'media', 'group', 'global', 'ventures', 'agency', 'labs'];
            foreach ($suffixes as $suffix) {
                if (strlen($core) > strlen($suffix) + 3 && str_ends_with(strtolower($core), $suffix)) {
                    $prefix = substr($core, 0, -strlen($suffix));
                    $company = ucfirst($prefix).' '.ucfirst($suffix);
                    break;
                }
            }
        }
    }

    // Only keep a person name if it looks like a person, not a role inbox label.
    $personName = trim((string) $row->name);
    if ($personName === '' || preg_match('/\b(team|support|sales|admin|info|contact|office|help|care)\b/i', $personName) || ! str_contains($personName, ' ')) {
        $personName = null;
    }
    $firstName = $personName ? preg_split('/\s+/', trim($personName))[0] : '';

    if ($company === '') {
        $company = 'your team';
    }

    // A company name is only safe to show in copy when it reads like a brand, not a concatenated domain.
    $cleanCompany = $company !== 'your team'
        && preg_match('/^[A-Z][A-Za-z0-9&-]*( [A-Z][A-Za-z0-9&-]*)?$/', $company)
        && strlen($company) <= 18;

    $leads[] = [
        'email' => $email,
        'name' => $personName,
        'first_name' => $firstName,
        'company' => $company,
        'city' => 'India',
        'research_score' => 70,
        'tier' => 'B',
        'segment' => 'newsletter',
        'personalization_hook' => $cleanCompany
            ? 'For '.$company.', the question is simple: when an Indian buyer asks ChatGPT or Perplexity for the best option in your category, does the answer name you? Your Google rankings will not tell you.'
            : 'Your buyers no longer start with ten blue links. When an Indian buyer asks ChatGPT or Perplexity for the best option in your category, the answer comes from whatever the web already says about you — and most brands have never checked it.',
        'pain_hypothesis' => 'If the answer names a competitor, a Reddit thread or an aggregator listicle instead, the deal is lost before the buyer reaches your site — and your analytics never show it.',
        'product_fit' => 'Curro 2.0',
        'source' => $row->source,
    ];
}

$outDir = __DIR__.'/../research/curro-2026-11-28';
if (! is_dir($outDir)) {
    mkdir($outDir, 0775, true);
}
$out = $outDir.'/leads.json';
file_put_contents($out, json_encode($leads, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

echo 'Leads: '.count($leads)."\n";
echo 'File:  '.$out."\n";
