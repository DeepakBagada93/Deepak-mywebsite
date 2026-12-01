<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use App\Models\Post;
use App\Models\Project;
use App\Models\Service;
use App\Support\PostFallback;
use App\Support\SiteCache;

class PortfolioController extends Controller
{
    public function index()
    {
        $site = config('site');
        $url = rtrim($site['url'], '/');

        $posts = SiteCache::remember(
            'home.posts',
            300,
            static fn () => Post::published()->canonical()->take(16)->get()
                ->reject(fn (Post $p) => Post::isVariantSlug($p->slug))
                ->take(6)->values(),
            static fn () => PostFallback::published()->take(6)->values()
        );
        $postsTotal = SiteCache::remember(
            'home.posts_total',
            300,
            static fn () => Post::published()->canonical()->count(),
            static fn () => PostFallback::published()->count()
        );
        $projects = SiteCache::remember(
            'projects.all',
            1800,
            static fn () => Project::orderBy('sort_order')->get(),
            collect()
        );
        $faqs = SiteCache::remember(
            'faqs.all',
            1800,
            static fn () => Faq::orderBy('sort_order')->get(),
            collect()
        );
        $services = SiteCache::remember(
            'services.all',
            1800,
            static fn () => Service::orderBy('id')->get(),
            collect()
        );
        $benchmarks = array_values(config('benchmarks', []));
        $featuredProducts = collect(config('products'))
            ->where('is_featured', true)
            ->sortBy('sort_order')
            ->take(3)
            ->values();

        $faqEntities = $faqs->map(static fn (Faq $faq) => [
            '@type' => 'Question',
            'name' => $faq->question,
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => $faq->answer],
        ])->all();

        $serviceOffers = $services->map(static fn (Service $service) => [
            '@type' => 'Offer',
            'itemOffered' => [
                '@type' => 'Service',
                'name' => $service->title,
                'serviceType' => $service->service_type,
                'url' => $url.'/services/'.$service->slug,
            ],
        ])->all();

        $portraitUrl = $url.'/images/about-portrait.webp';
        $ogCoverUrl = $url.'/images/og-cover.jpg';

        $head = [
            'title' => 'Deepak Bagada — AI Systems Architect & Agent Developer | India',
            'description' => 'Principal AI Systems Architect in Gujarat, India. Custom multi-agent systems, production RAG, MCP servers, empirical LLM benchmarks & high-speed web engineering.',
            'canonical' => $url.'/',
            'og_image' => '/images/og-cover.jpg',
            'og_image_alt' => 'Deepak Bagada — AI Systems Architect, Multi-Agent & Web Engineer in India',
            'json_ld' => json_encode([
                '@context' => 'https://schema.org',
                '@graph' => [
                    [
                        '@type' => 'WebSite',
                        '@id' => $url.'/#website',
                        'url' => $url.'/',
                        'name' => $site['name'],
                        'description' => 'Principal AI Systems Architect, empirical LLM benchmarks, open-source agent skills, and production web engineering.',
                        'inLanguage' => 'en-IN',
                        'publisher' => ['@id' => $url.'/#person'],
                        'potentialAction' => [
                            '@type' => 'SearchAction',
                            'target' => [
                                '@type' => 'EntryPoint',
                                'urlTemplate' => $url.'/journal?q={search_term_string}',
                            ],
                            'query-input' => 'required name=search_term_string',
                        ],
                    ],
                    [
                        '@type' => 'ImageObject',
                        '@id' => $url.'/#portrait',
                        'url' => $portraitUrl,
                        'contentUrl' => $portraitUrl,
                        'caption' => 'Deepak Bagada — Principal AI Systems Architect & Agent Developer in Junagadh, Gujarat, India',
                        'representativeOfPage' => true,
                        'width' => 1122,
                        'height' => 1402,
                        'author' => ['@id' => $url.'/#person'],
                    ],
                    [
                        '@type' => 'ImageObject',
                        '@id' => $url.'/#og-cover',
                        'url' => $ogCoverUrl,
                        'contentUrl' => $ogCoverUrl,
                        'width' => 1200,
                        'height' => 630,
                    ],
                    [
                        '@type' => 'Person',
                        '@id' => $url.'/#person',
                        'name' => $site['name'],
                        'alternateName' => ['Deepak Bagada AI', 'Deepak Bagada Architect'],
                        'jobTitle' => [
                            'Principal AI Systems Architect',
                            'AI Agent & MCP Developer',
                            'Full-Stack Web & AEO/GEO Engineer',
                        ],
                        'image' => ['@id' => $url.'/#portrait'],
                        'url' => $url.'/',
                        'email' => $site['email'],
                        'address' => [
                            '@type' => 'PostalAddress',
                            'addressLocality' => 'Junagadh',
                            'addressRegion' => 'Gujarat',
                            'postalCode' => '362001',
                            'addressCountry' => 'IN',
                        ],
                        'sameAs' => array_values($site['socials']),
                        'knowsAbout' => [
                            'Artificial Intelligence',
                            'AI Agent Development',
                            'Multi-Agent Systems',
                            'Model Context Protocol (MCP)',
                            'Retrieval-Augmented Generation (RAG)',
                            'Enterprise AI Automation',
                            'Generative Engine Optimization (GEO)',
                            'Answer Engine Optimization (AEO)',
                            'Technical SEO & Core Web Vitals',
                            'Laravel & Full-Stack Web Engineering',
                        ],
                        'hasOccupation' => [
                            [
                                '@type' => 'Occupation',
                                'name' => 'Principal AI Systems Architect',
                                'occupationalCategory' => '15-1221.00',
                                'skills' => 'Multi-Agent LLM Orchestration, MCP Servers, RAG Pipelines, Vector Databases (pgvector, Qdrant), Valkey 8',
                            ],
                            [
                                '@type' => 'Occupation',
                                'name' => 'AI Automation Engineer',
                                'occupationalCategory' => '15-1299.08',
                                'skills' => 'Autonomous Workflows, n8n, API Connectors, Intelligent Document Processing',
                            ],
                            [
                                '@type' => 'Occupation',
                                'name' => 'Full-Stack Web Developer',
                                'occupationalCategory' => '15-1254.00',
                                'skills' => 'Laravel, PHP, Next.js, Core Web Vitals, Technical SEO & Structured Data',
                            ],
                        ],
                    ],
                    [
                        '@type' => 'ProfilePage',
                        '@id' => $url.'/#webpage',
                        'url' => $url.'/',
                        'name' => 'Deepak Bagada — AI Systems Architect & Agent Developer | India',
                        'isPartOf' => ['@id' => $url.'/#website'],
                        'mainEntity' => ['@id' => $url.'/#person'],
                        'primaryImageOfPage' => ['@id' => $url.'/#portrait'],
                        'speakable' => [
                            '@type' => 'SpeakableSpecification',
                            'cssSelector' => ['.hero__title', '.hero__lede', '.aeo-brief__answer'],
                        ],
                    ],
                    [
                        '@type' => 'ProfessionalService',
                        '@id' => $url.'/#service',
                        'name' => $site['name'].' — AI Systems & Web Architecture',
                        'founder' => ['@id' => $url.'/#person'],
                        'sameAs' => array_values($site['socials']),
                        'image' => ['@id' => $url.'/#og-cover'],
                        'description' => 'AI systems architecture and web engineering practice led by Deepak Bagada in Junagadh, Gujarat. Building autonomous AI agents, MCP servers, RAG pipelines, and high-ranking web platforms across India and worldwide.',
                        'email' => $site['email'],
                        'url' => $url.'/',
                        'areaServed' => [
                            'Junagadh', 'Rajkot', 'Ahmedabad', 'Surat', 'Vadodara', 'Gandhinagar',
                            'Gujarat', 'Mumbai', 'Bengaluru', 'Delhi NCR', 'India', 'Worldwide',
                        ],
                        'address' => [
                            '@type' => 'PostalAddress',
                            'addressLocality' => 'Junagadh',
                            'addressRegion' => 'Gujarat',
                            'postalCode' => '362001',
                            'addressCountry' => 'IN',
                        ],
                        'geo' => [
                            '@type' => 'GeoCoordinates',
                            'latitude' => 21.5222,
                            'longitude' => 70.4579,
                        ],
                        'hasOfferCatalog' => [
                            '@type' => 'OfferCatalog',
                            'name' => 'AI & Digital Engineering Services',
                            'itemListElement' => $serviceOffers,
                        ],
                    ],
                    [
                        '@type' => 'FAQPage',
                        'mainEntity' => $faqEntities,
                    ],
                ],
            ], JSON_UNESCAPED_SLASHES),
        ];

        return view('portfolio.index', compact(
            'site',
            'url',
            'posts',
            'postsTotal',
            'projects',
            'faqs',
            'services',
            'benchmarks',
            'head',
            'featuredProducts'
        ));
    }
}
