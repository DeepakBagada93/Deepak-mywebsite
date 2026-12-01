<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Support\PostFallback;
use App\Support\SiteCache;
use App\Support\WordCount;

class FeedController extends Controller
{
    public function show()
    {
        $site = config('site');
        $url = rtrim($site['url'], '/');

        $posts = SiteCache::remember(
            'feed.posts',
            300,
            static fn () => Post::published()->canonical()
                ->latest('date')
                ->take(60)
                ->get()
                ->reject(fn (Post $p) => Post::isVariantSlug($p->slug))
                ->reject(fn (Post $p) => in_array($p->slug, PostController::GONE_SLUGS, true))
                ->reject(fn (Post $p) => WordCount::count($p->content) < 900)
                ->take(30)
                ->values(),
            static fn () => PostFallback::published()
                ->reject(fn (Post $p) => in_array($p->slug, PostController::GONE_SLUGS, true))
                ->reject(fn (Post $p) => WordCount::count($p->content) < 900)
                ->take(30)
                ->values()
        );

        return response()
            ->view('feed', compact('site', 'url', 'posts'))
            ->header('Content-Type', 'application/rss+xml; charset=utf-8');
    }
}
