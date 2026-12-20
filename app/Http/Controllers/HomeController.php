<?php

namespace App\Http\Controllers;

class HomeController extends Controller
{
    public function index()
    {
        $site = config('site');
        $url = rtrim($site['url'], '/');

        $urls = [
            'saasnext' => 'https://saasnext.in',
            'signup' => 'https://saasnext.in/sign-up',
            'signin' => 'https://saasnext.in/sign-in',
            'docs' => 'https://saasnext.in/docs',
            'quickstart' => 'https://saasnext.in/docs#quickstart',
            'mcp' => 'https://mcp.saasnext.in/mcp',
            'curro' => 'https://curro.in/',
            'triqflow' => 'https://triqflow.com/',
        ];

        $faqs = [
            [
                'question' => 'What is SaaSNext?',
                'answer' => 'SaaSNext is the infrastructure and operations layer for AI-built software. It sits between the coding agent you already use and your production stack, then plans, isolates, gates, meters, and audits every operation — from builds and databases to backups and monitoring.',
            ],
            [
                'question' => 'Which coding agents work with SaaSNext?',
                'answer' => 'Claude, Codex, and Antigravity all connect through the same MCP link. Add one workspace endpoint, sign in once in your browser, and bring your own agent and model keys with zero markup.',
            ],
            [
                'question' => 'Does customer code run in the SaaSNext control plane?',
                'answer' => 'No. Customer code never runs in the control plane. Every build gets an isolated, ephemeral container with capped CPU, memory, and time — and no platform credentials.',
            ],
            [
                'question' => 'How does SaaSNext handle risky agent actions?',
                'answer' => 'Destructive, paid, or production-impacting actions stop at an approval gate for an explicit human yes. An agent can propose anything, but it cannot quietly ship it. Every action is metered, scoped, and written to an immutable ledger.',
            ],
            [
                'question' => 'How much does SaaSNext cost?',
                'answer' => 'SaaSNext starts free for life with unlimited MCP operations and one live project on *.saasnext.in. Paid plans are ₹499/month for Developer, ₹1,999/month for Builder, and ₹5,999/month for Agency, priced in INR with UPI, RuPay, and card payments.',
            ],
            [
                'question' => 'Can I export my code, data, and domains?',
                'answer' => 'Yes. Your code, data, and domains stay exportable, and provider costs are passed through transparently and itemised before they are billed.',
            ],
        ];

        $faqEntities = array_map(static fn (array $faq) => [
            '@type' => 'Question',
            'name' => $faq['question'],
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => $faq['answer'],
            ],
        ], $faqs);

        $offers = [
            ['@type' => 'Offer', 'name' => 'Free', 'price' => '0', 'priceCurrency' => 'INR', 'url' => $urls['signup'], 'description' => '1 live project, unlimited MCP operations, 100 MB Managed SQL, 1 GB Object Storage.'],
            ['@type' => 'Offer', 'name' => 'Developer', 'price' => '499', 'priceCurrency' => 'INR', 'url' => $urls['signup'].'?plan=developer', 'description' => '5 live projects, Frontend & SEO Skills, 1 custom domain, 500 MB Managed SQL, 10 GB Storage.'],
            ['@type' => 'Offer', 'name' => 'Builder', 'price' => '1999', 'priceCurrency' => 'INR', 'url' => $urls['signup'].'?plan=builder', 'description' => '20 live projects, all 4 Skills, unlimited custom domains, daily backups, 2 GB Managed SQL, 50 GB Storage.'],
            ['@type' => 'Offer', 'name' => 'Agency', 'price' => '5999', 'priceCurrency' => 'INR', 'url' => $urls['signup'].'?plan=agency', 'description' => '100 projects across client workspaces, all 4 Skills plus custom brand overrides, 10 GB Managed SQL, 250 GB Storage.'],
        ];

        $ogImage = $url.'/images/saasnext-og.jpg';
        $logoUrl = $url.'/images/saasnext-logo.png';
        $canonical = $url.'/saasnext';

        $head = [
            'title' => 'SaaSNext — MCP-Native Infrastructure for AI-Built Software',
            'description' => 'Connect Claude, Codex or Antigravity to one MCP endpoint. SaaSNext plans, builds, deploys, and monitors websites, apps, and AI agents on the edge.',
            'canonical' => $canonical,
            'og_title' => 'SaaSNext — Build. Deploy. Monitor. Maintain.',
            'og_image' => '/images/saasnext-og.jpg',
            'og_image_width' => 1200,
            'og_image_height' => 630,
            'og_image_alt' => 'SaaSNext — the MCP-native infrastructure and operations layer for AI-built software.',
            'json_ld' => json_encode([
                '@context' => 'https://schema.org',
                '@graph' => [
                    [
                        '@type' => 'WebSite',
                        '@id' => $url.'/#website',
                        'url' => $url.'/',
                        'name' => 'SaaSNext',
                        'alternateName' => 'SaaSNext Cloud',
                        'description' => 'The infrastructure and operations layer for AI-built software. Build. Deploy. Monitor. Maintain.',
                        'inLanguage' => 'en-IN',
                        'publisher' => ['@id' => $url.'/#organization'],
                    ],
                    [
                        '@type' => 'Organization',
                        '@id' => $url.'/#organization',
                        'name' => 'SaaSNext',
                        'url' => $urls['saasnext'],
                        'logo' => [
                            '@type' => 'ImageObject',
                            'url' => $logoUrl,
                            'width' => 264,
                            'height' => 68,
                        ],
                        'email' => 'hello@saasnext.in',
                        'founder' => [
                            '@type' => 'Person',
                            'name' => 'Deepak Bagada',
                            'url' => $url.'/about',
                            'sameAs' => array_values($site['socials']),
                        ],
                        'sameAs' => [
                            $urls['saasnext'],
                            $urls['curro'],
                            $urls['triqflow'],
                            'https://github.com/DeepakBagada93',
                        ],
                        'contactPoint' => [
                            '@type' => 'ContactPoint',
                            'contactType' => 'customer support',
                            'email' => 'hello@saasnext.in',
                            'availableLanguage' => ['English', 'Hindi'],
                            'areaServed' => 'IN',
                        ],
                    ],
                    [
                        '@type' => 'SoftwareApplication',
                        '@id' => $url.'/#software',
                        'name' => 'SaaSNext',
                        'applicationCategory' => 'DeveloperApplication',
                        'operatingSystem' => 'Web',
                        'url' => $urls['saasnext'],
                        'description' => 'MCP-native infrastructure and operations layer for websites, web apps, AI agents, and micro AI apps. Connect Claude, Codex, or Antigravity to one MCP endpoint.',
                        'image' => $ogImage,
                        'publisher' => ['@id' => $url.'/#organization'],
                        'featureList' => [
                            'One MCP endpoint per workspace',
                            'Isolated ephemeral builds',
                            'Edge Compute, Containers, Managed SQL, Object Storage, Edge KV, Queues, and Stateful Actors',
                            'Approval gates for destructive, paid, or production-impacting actions',
                            'Checksum-verified backups with restore drills',
                            'Immutable usage ledger with separated provider cost and SaaSNext charges',
                            'Plan-unlocked Frontend, SEO, Backend, and AEO/GEO enhancement skills',
                        ],
                        'offers' => $offers,
                    ],
                    [
                        '@type' => 'WebPage',
                        '@id' => $canonical.'/#webpage',
                        'url' => $canonical,
                        'name' => 'SaaSNext — MCP-Native Infrastructure for AI-Built Software',
                        'isPartOf' => ['@id' => $url.'/#website'],
                        'about' => ['@id' => $url.'/#software'],
                        'primaryImageOfPage' => [
                            '@type' => 'ImageObject',
                            'url' => $ogImage,
                            'width' => 1200,
                            'height' => 630,
                        ],
                        'inLanguage' => 'en-IN',
                        'speakable' => [
                            '@type' => 'SpeakableSpecification',
                            'cssSelector' => ['.sn-hero__title', '.sn-hero__lede', '.sn-answer__text'],
                        ],
                    ],
                    [
                        '@type' => 'FAQPage',
                        '@id' => $url.'/#faq',
                        'mainEntity' => $faqEntities,
                    ],
                ],
            ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
        ];

        return view('home.index', compact('site', 'url', 'urls', 'faqs', 'head'));
    }
}
