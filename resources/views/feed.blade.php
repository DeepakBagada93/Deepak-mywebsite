{!! '<?xml version="1.0" encoding="UTF-8"?>' !!}
<rss version="2.0" xmlns:atom="http://www.w3.org/2005/Atom" xmlns:dc="http://purl.org/dc/elements/1.1/">
    <channel>
        <title>{{ $site['name'] }} — Engineering Journal &amp; AI Research</title>
        <link>{{ $url }}/journal</link>
        <atom:link href="{{ $url }}/feed.xml" rel="self" type="application/rss+xml" />
        <description>Production AI agent architectures, MCP servers, reproducible benchmarks, and web engineering field notes by {{ $site['name'] }}.</description>
        <language>en-in</language>
        <lastBuildDate>{{ ($posts->first()?->date ?? now())->toRfc2822String() }}</lastBuildDate>
        @foreach ($posts as $post)
        <item>
            <title><![CDATA[{{ $post->title }}]]></title>
            <link>{{ $url }}/journal/{{ $post->slug }}</link>
            <guid isPermaLink="true">{{ $url }}/journal/{{ $post->slug }}</guid>
            <pubDate>{{ ($post->date ?? $post->created_at ?? now())->toRfc2822String() }}</pubDate>
            <dc:creator>{{ $site['name'] }}</dc:creator>
            @if (!empty($post->category))
            <category><![CDATA[{{ $post->category }}]]></category>
            @endif
            <description><![CDATA[{{ $post->excerpt }}]]></description>
        </item>
        @endforeach
    </channel>
</rss>
