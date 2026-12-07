<?php

namespace App\Http\Controllers;

use App\Support\Money;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $site = config('site');
        $url = rtrim($site['url'], '/');
        $products = collect(config('products'));

        $categories = $products->groupBy('category');

        $activeCategory = $request->query('category');
        $filtered = ($activeCategory
            ? $products->where('category_slug', $activeCategory)
            : $products)
            ->sort(static function (array $a, array $b): int {
                $aNew = str_starts_with((string) ($a['badge'] ?? ''), 'New') ? 0 : 1;
                $bNew = str_starts_with((string) ($b['badge'] ?? ''), 'New') ? 0 : 1;
                if ($aNew !== $bNew) {
                    return $aNew <=> $bNew;
                }
                $aFeat = ! empty($a['is_featured']) ? 0 : 1;
                $bFeat = ! empty($b['is_featured']) ? 0 : 1;
                if ($aFeat !== $bFeat) {
                    return $aFeat <=> $bFeat;
                }

                return ((int) ($a['sort_order'] ?? 999)) <=> ((int) ($b['sort_order'] ?? 999));
            })
            ->values();

        $featured = $products->where('is_featured', true)->sortBy('sort_order')->values();
        $paid = $products->where('is_free', false);

        $storeFaqs = [
            'How is the product delivered?' => 'After Razorpay confirms payment, the download link is emailed instantly and shown on the order page. No account is required.',
            'What license do I get?' => 'Every paid toolkit includes a commercial license for unlimited personal and client projects. You can use it in paid client work; you cannot resell the source as a competing template.',
            'Do the toolkits work with my stack?' => 'The kits are stack-agnostic Markdown, JSON, Node.js, and workflow files. They work with Claude Code, Cursor, Codex, Gemini CLI, n8n, and standard CI pipelines.',
            'Are updates included?' => 'Yes. You get free major-version updates, and the bundle includes 12 months of priority updates.',
            'What is the refund policy?' => 'There is a 30-day guarantee. If the toolkit does not fit your workflow, email the order number and a short reason for a refund.',
            'Do you offer support or a custom build?' => 'Support is by email for installation and usage questions. For a tailored system, use the contact page to scope a custom build.',
        ];

        $head = [
            'title' => 'AI Toolkits & Digital Products India | Deepak Bagada',
            'description' => 'Buy production AI toolkits and digital products in India. Instant download, commercial license, lifetime updates and a 30-day guarantee. Own the system.',
            'canonical' => $url.'/products',
            'og_type' => 'website',
            'og_image' => '/images/about-portrait.png',
            'json_ld' => json_encode([
                '@context' => 'https://schema.org',
                '@type' => 'ItemList',
                'name' => 'Digital Products by '.$site['name'],
                'description' => 'Buy once, own forever. AI agent toolkits, automation workflows, and business kits with commercial license — instant download after payment.',
                'numberOfItems' => $products->count(),
                'itemListElement' => $products->values()->map(static fn (array $product, int $index) => [
                    '@type' => 'ListItem',
                    'position' => $index + 1,
                    'item' => [
                        '@type' => 'Product',
                        'name' => $product['title'],
                        'description' => $product['tagline'],
                        'url' => $url.'/products/'.$product['slug'],
                        'category' => $product['category'],
                        'brand' => ['@type' => 'Brand', 'name' => $site['name']],
                        'offers' => self::offers($product, $url.'/products/'.$product['slug']),
                    ],
                ])->all(),
            ], JSON_UNESCAPED_SLASHES),
        ];

        $cookieCurrency = $request->cookie(config('store.cookie', 'store_currency'));
        $queryCurrency = $request->query('currency');
        $storeCurrency = strtoupper((string) ($queryCurrency ?: $cookieCurrency ?: Money::default()));
        if (! Money::supports($storeCurrency)) {
            $storeCurrency = Money::default();
        }

        return view('products.index', compact('site', 'head', 'products', 'categories', 'filtered', 'activeCategory', 'featured', 'paid', 'storeCurrency', 'storeFaqs'));
    }

    public function show(Request $request, string $slug)
    {
        $aliases = [
            'ads-creative-hub' => 'ad-creative-lab',
            'ad-creative-hub' => 'ad-creative-lab',
            'ads-creative-lab' => 'ad-creative-lab',
            'ai-systems-master-bundle' => 'agent-skills-master-bundle',
        ];

        if (isset($aliases[$slug])) {
            return redirect()->route('products.show', $aliases[$slug], 301);
        }

        $site = config('site');
        $url = rtrim($site['url'], '/');
        $products = collect(config('products'));

        $product = $products->firstWhere('slug', $slug);

        if (! $product) {
            abort(404);
        }

        $productSeo = config('product-seo.'.$slug, []);
        $seoTitle = $productSeo['title'] ?? $product['seo_title'] ?? ($product['title'].' — '.($product['is_free'] ? 'Free Download' : '₹'.number_format($product['price_inr'])).' | '.$site['name']);
        $seoDescription = $productSeo['description'] ?? $product['seo_description'] ?? ($product['tagline'].' '.$product['description']);

        $related = $products
            ->where('slug', '!=', $slug)
            ->where('is_free', false)
            ->sortBy('sort_order')
            ->take(3)
            ->values();

        $faqJson = collect($product['faq'] ?? [])->map(static fn (string $answer, string $question) => [
            '@type' => 'Question',
            'name' => $question,
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => $answer,
            ],
        ])->values()->all();

        $checkoutUrl = $url.'/products/'.$slug.'/checkout';
        $hasCustomImage = ! empty($product['image']) && file_exists(public_path(ltrim($product['image'], '/')));
        $productImage = $hasCustomImage ? $url.$product['image'] : $url.'/images/about-portrait.png';

        $productEntity = [
            '@type' => 'Product',
            'name' => $product['title'],
            'description' => $product['description'],
            'url' => $url.'/products/'.$slug,
            'category' => $product['category'],
            'image' => [$productImage],
            'brand' => ['@type' => 'Brand', 'name' => $site['name']],
            'sku' => $product['slug'],
            'offers' => self::offers($product, $url.'/products/'.$slug),
            'potentialAction' => [
                '@type' => 'BuyAction',
                'target' => ['@type' => 'EntryPoint', 'url' => $checkoutUrl, 'actionPlatform' => 'http://schema.org/DesktopWebPlatform'],
                'priceSpecification' => self::offers($product, $url.'/products/'.$slug),
            ],
            'mainEntityOfPage' => [
                '@type' => 'WebPage',
                '@id' => $url.'/products/'.$slug,
            ],
        ];

        if (! empty($product['rating'])) {
            $productEntity['aggregateRating'] = [
                '@type' => 'AggregateRating',
                'ratingValue' => (string) $product['rating'],
                'reviewCount' => (string) ($product['rating_count'] ?? 1),
                'bestRating' => '5',
                'worstRating' => '1',
            ];
        }

        if (! empty($product['testimonials']) && is_array($product['testimonials'])) {
            $productEntity['review'] = collect($product['testimonials'])->map(static fn ($t) => [
                '@type' => 'Review',
                'author' => ['@type' => 'Person', 'name' => $t['author']],
                'reviewBody' => $t['quote'],
                'reviewRating' => [
                    '@type' => 'Rating',
                    'ratingValue' => (string) ($t['rating'] ?? 5),
                    'bestRating' => '5',
                    'worstRating' => '1',
                ],
            ])->all();
        }

        $graph = [
            $productEntity,
            [
                '@type' => 'WebPage',
                '@id' => $url.'/products/'.$slug,
                'url' => $url.'/products/'.$slug,
                'name' => $seoTitle,
                'description' => $seoDescription,
                'speakable' => ['@type' => 'SpeakableSpecification', 'cssSelector' => ['.store-detail__head', '.store-detail__body', '.store-detail__aeo']],
            ],
            [
                '@type' => 'FAQPage',
                'mainEntity' => $faqJson,
                'speakable' => ['@type' => 'SpeakableSpecification', 'cssSelector' => ['.store-detail__faq']],
            ],
            [
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $url.'/'],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Products', 'item' => $url.'/products'],
                    ['@type' => 'ListItem', 'position' => 3, 'name' => $product['title'], 'item' => $url.'/products/'.$slug],
                ],
            ],
        ];

        if (! empty($product['how_to_use']) && is_array($product['how_to_use'])) {
            $graph[] = [
                '@type' => 'HowTo',
                'name' => 'How to use '.$product['title'],
                'description' => 'Step-by-step instructions for installing and running '.$product['title'].' with your AI agent or CLI.',
                'step' => collect($product['how_to_use'])->map(static fn (array $s, int $i) => [
                    '@type' => 'HowToStep',
                    'position' => $i + 1,
                    'name' => $s['title'] ?? 'Step '.($i + 1),
                    'text' => $s['desc'] ?? '',
                ])->all(),
            ];
        }

        $head = [
            'title' => $seoTitle,
            'description' => $seoDescription,
            'canonical' => $url.'/products/'.$slug,
            'og_title' => $product['title'].' | '.$site['name'],
            'og_description' => $seoDescription,
            'og_image' => $productImage,
            'json_ld' => json_encode([
                '@context' => 'https://schema.org',
                '@graph' => $graph,
            ], JSON_UNESCAPED_SLASHES),
        ];

        $cookieCurrency = $request->cookie(config('store.cookie', 'store_currency'));
        $queryCurrency = $request->query('currency');
        $storeCurrency = strtoupper((string) ($queryCurrency ?: $cookieCurrency ?: Money::default()));
        if (! Money::supports($storeCurrency)) {
            $storeCurrency = Money::default();
        }

        return view('products.show', compact('site', 'head', 'product', 'related', 'storeCurrency'));
    }

    /**
     * Schema.org offers for a product, one per supported currency.
     *
     * @return list<array<string, string>>
     */
    private static function offers(array $product, string $url): array
    {
        $offers = collect(Money::supported())->map(static fn (string $currency) => [
            '@type' => 'Offer',
            'price' => (string) Money::priceFor($product, $currency),
            'priceCurrency' => $currency,
            'priceValidUntil' => date('Y-12-31', strtotime('+1 year')),
            'availability' => 'https://schema.org/InStock',
            'url' => $url,
            'hasMerchantReturnPolicy' => [
                '@type' => 'MerchantReturnPolicy',
                'applicableCountry' => 'IN',
                'returnPolicyCategory' => 'https://schema.org/MerchantReturnFiniteReturnWindow',
                'merchantReturnDays' => 30,
                'returnMethod' => 'https://schema.org/ReturnOnline',
                'returnFees' => 'https://schema.org/FreeReturn',
            ],
            'shippingDetails' => [
                '@type' => 'OfferShippingDetails',
                'shippingDestination' => [
                    '@type' => 'DefinedRegion',
                    'addressCountry' => 'IN',
                ],
                'deliveryTime' => [
                    '@type' => 'ShippingDeliveryTime',
                    'handlingTime' => [
                        '@type' => 'QuantitativeValue',
                        'minValue' => 0,
                        'maxValue' => 0,
                        'unitCode' => 'DAY',
                    ],
                    'transitTime' => [
                        '@type' => 'QuantitativeValue',
                        'minValue' => 0,
                        'maxValue' => 0,
                        'unitCode' => 'DAY',
                    ],
                ],
                'shippingRate' => [
                    '@type' => 'MonetaryAmount',
                    'value' => '0',
                    'currency' => $currency,
                ],
            ],
        ])->values()->all();

        return count($offers) === 1 ? $offers[0] : $offers;
    }
}
