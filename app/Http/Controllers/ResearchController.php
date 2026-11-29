<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;

class ResearchController extends Controller
{
    public function index()
    {
        $site = config('site');
        $url = rtrim($site['url'], '/');
        $benchmarks = array_values(config('benchmarks', []));
        $canonical = $url.'/research';

        $head = [
            'title' => 'AI Engineering Benchmarks & Research Datasets (2026) — '.$site['name'],
            'description' => 'Reproducible empirical benchmarks on LLM tool-calling latency, pgvector vs Qdrant at 10M vectors, Valkey 8 P99 latency, and India AI development cost indexes.',
            'canonical' => $canonical,
            'json_ld' => json_encode([
                '@context' => 'https://schema.org',
                '@graph' => [
                    [
                        '@type' => 'CollectionPage',
                        'name' => 'AI Engineering Benchmarks & Research Datasets',
                        'description' => 'Empirical benchmarks, methodology notes, and downloadable JSON datasets for AI systems engineering.',
                        'url' => $canonical,
                        'author' => ['@id' => $url.'/#person'],
                    ],
                    [
                        '@type' => 'BreadcrumbList',
                        'itemListElement' => [
                            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $url.'/'],
                            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Research & Benchmarks', 'item' => $canonical],
                        ],
                    ],
                ],
            ], JSON_UNESCAPED_SLASHES),
        ];

        return view('research.index', compact('site', 'benchmarks', 'head'));
    }

    public function show(string $slug)
    {
        $benchmarks = config('benchmarks', []);
        if (! isset($benchmarks[$slug])) {
            abort(404);
        }

        $benchmark = $benchmarks[$slug];
        $site = config('site');
        $url = rtrim($site['url'], '/');
        $canonical = $url.'/research/'.$slug;
        $datasetUrl = $url.'/research/'.$slug.'.json';

        $faqNode = [
            '@type' => 'FAQPage',
            'mainEntity' => array_map(static fn (array $faq) => [
                '@type' => 'Question',
                'name' => $faq['q'],
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => $faq['a'],
                ],
            ], $benchmark['faqs']),
        ];

        $head = [
            'title' => $benchmark['title'].' — '.$site['name'],
            'description' => $benchmark['description'],
            'canonical' => $canonical,
            'og_type' => 'article',
            'json_ld' => json_encode([
                '@context' => 'https://schema.org',
                '@graph' => [
                    [
                        '@type' => 'Dataset',
                        'name' => $benchmark['title'],
                        'description' => $benchmark['description'],
                        'url' => $canonical,
                        'dateModified' => $benchmark['updated_at'],
                        'isAccessibleForFree' => true,
                        'license' => 'https://creativecommons.org/licenses/by/4.0/',
                        'creator' => ['@id' => $url.'/#person'],
                        'distribution' => [
                            [
                                '@type' => 'DataDownload',
                                'encodingFormat' => 'application/json',
                                'contentUrl' => $datasetUrl,
                            ],
                        ],
                    ],
                    [
                        '@type' => 'TechArticle',
                        'headline' => $benchmark['title'],
                        'description' => $benchmark['description'],
                        'datePublished' => $benchmark['updated_at'],
                        'dateModified' => $benchmark['updated_at'],
                        'inLanguage' => 'en-IN',
                        'isAccessibleForFree' => true,
                        'author' => ['@id' => $url.'/#person'],
                        'mainEntityOfPage' => $canonical,
                        'citation' => array_column($benchmark['citations'], 'url'),
                    ],
                    $faqNode,
                    [
                        '@type' => 'BreadcrumbList',
                        'itemListElement' => [
                            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $url.'/'],
                            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Research & Benchmarks', 'item' => $url.'/research'],
                            ['@type' => 'ListItem', 'position' => 3, 'name' => $benchmark['short_title'], 'item' => $canonical],
                        ],
                    ],
                ],
            ], JSON_UNESCAPED_SLASHES),
        ];

        return view('research.show', compact('site', 'benchmark', 'datasetUrl', 'head'));
    }

    public function datasetJson(string $slug): JsonResponse
    {
        $benchmarks = config('benchmarks', []);
        if (! isset($benchmarks[$slug])) {
            abort(404);
        }

        $b = $benchmarks[$slug];

        return response()->json([
            'dataset' => $b['title'],
            'canonical_url' => rtrim(config('site.url'), '/').'/research/'.$slug,
            'updated_at' => $b['updated_at'],
            'sample_size' => $b['sample_size'],
            'region' => $b['region'],
            'methodology' => $b['methodology'],
            'columns' => $b['columns'],
            'rows' => $b['rows'],
            'citations' => $b['citations'],
            'license' => 'CC-BY-4.0',
        ], 200, [], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
    }
}
