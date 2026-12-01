<?php

namespace App\Support;

use App\Models\Post;
use Carbon\Carbon;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class PostFallback
{
    /**
     * Load published, canonical posts from data/posts.php when MySQL is unavailable.
     *
     * @return Collection<int, Post>
     */
    public static function published(): Collection
    {
        $path = base_path('data/posts.php');
        if (! is_file($path)) {
            return collect();
        }

        $items = require $path;
        if (! is_array($items)) {
            return collect();
        }

        $now = now();

        return collect($items)
            ->filter(static function (mixed $item) use ($now): bool {
                if (! is_array($item) || empty($item['slug'])) {
                    return false;
                }
                if (Post::isVariantSlug((string) $item['slug'])) {
                    return false;
                }
                $rawDate = $item['published_at'] ?? $item['date'] ?? null;
                if (empty($rawDate)) {
                    return false;
                }

                return Carbon::parse((string) $rawDate)->lte($now);
            })
            ->map(static function (array $item): Post {
                $body = (string) ($item['body'] ?? '');
                $mins = max(1, (int) ceil(WordCount::count($body) / 200));
                $rawDate = (string) ($item['published_at'] ?? $item['date']);
                $tag = $item['tag'] ?? null;

                $post = new Post([
                    'id' => (string) $item['slug'],
                    'title' => (string) ($item['title'] ?? ''),
                    'slug' => (string) $item['slug'],
                    'excerpt' => (string) ($item['excerpt'] ?? ''),
                    'content' => $body,
                    'author' => 'Deepak Bagada',
                    'date' => Carbon::parse($rawDate),
                    'category' => $tag,
                    'read_time' => $mins.' min read',
                    'image' => '',
                    'tags' => $item['tags'] ?? ($tag ? [$tag] : []),
                ]);
                $post->exists = true;

                return $post;
            })
            ->sort(static function (Post $a, Post $b): int {
                $cmp = $b->date->timestamp <=> $a->date->timestamp;

                return $cmp !== 0 ? $cmp : strcmp((string) $a->id, (string) $b->id);
            })
            ->values();
    }

    public static function paginate(int $page, int $perPage, string $path): LengthAwarePaginator
    {
        $all = static::published();
        $slice = $all->forPage($page, $perPage)->values();

        return new LengthAwarePaginator(
            $slice,
            $all->count(),
            $perPage,
            $page,
            ['path' => $path]
        );
    }

    public static function findBySlug(string $slug): ?Post
    {
        return static::published()->firstWhere('slug', $slug);
    }

    /**
     * @return Collection<int, Post>
     */
    public static function related(Post $post, int $limit = 3): Collection
    {
        $all = static::published()->where('id', '!=', $post->id);
        $sameCategory = $all->where('category', $post->category)->take($limit)->values();

        return $sameCategory->count() >= $limit ? $sameCategory : $all->take($limit)->values();
    }
}
