@extends('layouts.app')

@section('content')
    <div id="reading-progress-bar" class="read-progress-bar" style="background:var(--ep-accent);" aria-hidden="true"></div>

    <article class="ep-journal-page">
        <div class="container">
            {{-- Breadcrumb --}}
            <nav class="mono" aria-label="Breadcrumb" style="margin-bottom:18px;font-size:0.72rem;color:var(--ep-muted);display:flex;gap:8px;flex-wrap:wrap;">
                <a href="/">Home</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('journal.index') }}">Journal</a>
                <span aria-hidden="true">/</span>
                <span style="color:var(--ep-ink);">{{ \Illuminate\Support\Str::limit($post->title, 56) }}</span>
            </nav>

            {{-- Article Header --}}
            <header style="max-width:78ch;margin-bottom:32px;padding-bottom:24px;border-bottom:1px solid var(--ep-border);">
                <div class="ep-journal-card__meta" style="margin-bottom:14px;">
                    <span class="ep-journal-card__cat">{{ ($post->category ?? '') ?: 'AI Engineering' }}</span>
                    @if ($post->date)
                        <time datetime="{{ $post->date->toAtomString() }}">{{ $post->date->format('d M Y') }}</time>
                    @endif
                    @if (!empty($post->read_time))
                        <span>· {{ $post->read_time }}</span>
                    @endif
                    @if (!empty($wordCount))
                        <span>· {{ number_format($wordCount) }} words</span>
                    @endif
                </div>

                <h1 class="article__title" style="font-family:var(--serif);font-size:clamp(2rem,4.5vw,3.35rem);font-weight:600;line-height:1.12;letter-spacing:-0.025em;color:var(--ep-ink);margin:0;">
                    {{ $post->title }}
                </h1>
            </header>

            {{-- 2-Column Editorial Reading Layout --}}
            <div class="ep-article-layout">
                <div class="ep-article-main">
                    {{-- AEO Quick Answer / Key Takeaways Box --}}
                    @if (!empty($post->excerpt))
                    <section class="ep-aeo-summary" aria-label="Executive Summary">
                        <div class="ep-aeo-summary__label">TL;DR · Key Engineering Summary</div>
                        <p class="ep-aeo-summary__text">{{ $post->excerpt }}</p>
                        <div class="ep-aeo-summary__facts">
                            <span>Author: {{ $post->author ?? $site['name'] }}</span>
                            <span>Topic: {{ ($post->category ?? '') ?: 'AI Systems' }}</span>
                            @if ($post->date)
                                <span>Updated: {{ $post->date->format('M Y') }}</span>
                            @endif
                        </div>
                    </section>
                    @endif

                    {{-- Markdown Article Body --}}
                    <div class="article__body">
                        @markdown($post->content)
                    </div>

                    {{-- Developer Tools Callout --}}
                    <div class="ep-aside-card" style="margin-top:40px;display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:16px;">
                        <div>
                            <span class="mono" style="font-size:0.68rem;color:var(--ep-accent);font-weight:600;">// FREE IN-BROWSER UTILITIES</span>
                            <h3 style="font-family:var(--serif);margin:6px 0 4px;font-size:1.3rem;color:var(--ep-ink);">Test schemas, JSON, regex &amp; tokens in real time</h3>
                            <p style="margin:0;font-size:0.9rem;color:var(--ep-body);max-width:54ch;">Use Deepak's 25+ client-side developer utilities — zero ads, zero server uploads.</p>
                        </div>
                        <a href="{{ route('tools.index') }}" class="btn-ep-secondary btn-ep-sm" style="white-space:nowrap;">Open Developer Tools →</a>
                    </div>

                    {{-- E-E-A-T Author Bio --}}
                    <aside class="ep-author-card" aria-label="About the Author">
                        <picture>
                            <source srcset="/images/about-portrait.webp" type="image/webp">
                            <img src="/images/about-portrait.png" alt="Deepak Bagada — Principal AI Systems Architect in Junagadh, Gujarat" width="72" height="88" loading="lazy" decoding="async">
                        </picture>
                        <div>
                            <div class="mono" style="font-size:0.68rem;margin:0 0 4px;color:var(--ep-accent);font-weight:600;">WRITTEN BY THE ARCHITECT</div>
                            <p style="margin:0 0 8px;line-height:1.6;font-size:0.94rem;color:var(--ep-body);">
                                <strong>Deepak Bagada</strong> — Principal AI Systems Architect &amp; Full-Stack Engineer in Junagadh, Gujarat, India. Creator of SaaSNext, Curro, and Daily AI World. 5+ years, 40+ production AI &amp; web builds.
                            </p>
                            <p class="mono" style="margin:0;font-size:0.72rem;display:flex;gap:12px;flex-wrap:wrap;">
                                <a href="{{ route('legal.about') }}" style="color:var(--ep-accent);font-weight:600;">About</a>
                                <a href="{{ $site['socials']['LinkedIn'] }}" style="color:var(--ep-ink);">LinkedIn ↗</a>
                                <a href="{{ $site['socials']['GitHub'] }}" style="color:var(--ep-ink);">GitHub ↗</a>
                                <a href="{{ route('products.index') }}" style="color:var(--ep-ink);">AI Toolkits</a>
                            </p>
                        </div>
                    </aside>

                    {{-- Related Articles --}}
                    @if (!empty($related) && $related->count())
                        <section style="margin-top:44px;" aria-label="Related Engineering Dispatches">
                            <p class="mono" style="font-size:0.7rem;color:var(--ep-muted);font-weight:600;">KEEP READING</p>
                            <div class="ep-related-grid">
                                @foreach ($related as $rel)
                                    <a href="{{ route('journal.show', $rel->slug) }}" class="ep-related-card">
                                        <span class="mono" style="font-size:0.62rem;color:var(--ep-accent);font-weight:600;">{{ strtoupper(($rel->category ?? '') ?: 'AI DEV') }}</span>
                                        <h4>{{ $rel->title }}</h4>
                                    </a>
                                @endforeach
                            </div>
                        </section>
                    @endif

                    {{-- Newsletter --}}
                    <div style="margin-top: 48px;">
                        @include('partials.newsletter', [
                            'theme' => 'light',
                            'source' => 'journal_post',
                            'label' => '// WEEKLY FIELD NOTES',
                            'title' => 'Enjoyed this engineering dispatch?',
                            'description' => 'Join the private subscriber list. Weekly breakdowns on AI architectures, multi-agent systems, and scalable web engineering.',
                        ])
                    </div>

                    <div class="article__foot" style="margin-top:36px;">
                        <a class="btn-ep-secondary btn-ep-sm" href="{{ route('journal.index') }}">← All journal articles</a>
                        <a class="btn-ep-primary btn-ep-sm" href="{{ route('legal.contact') }}">Book Architecture Call →</a>
                    </div>
                </div>

                {{-- Sticky Right Sidebar: Toolkit Cross-Sell & Consultation --}}
                <aside class="ep-article-aside" aria-label="Recommended Toolkits and Services">
                    <div class="ep-aside-card ep-aside-card--dark">
                        <span class="mono" style="font-size:0.64rem;color:#60a5fa;font-weight:600;">PRODUCTION TOOLKITS</span>
                        <h3 style="font-family:var(--serif);font-size:1.3rem;color:#ffffff;margin:8px 0 8px;line-height:1.25;">
                            Ship AI Systems in Days, Not Months.
                        </h3>
                        <p style="font-size:0.86rem;color:#cbd5e1;line-height:1.55;margin:0 0 16px;">
                            Get instant access to 30+ battle-tested agent skills, MCP servers, and n8n packs with a commercial license.
                        </p>
                        <a href="{{ route('products.index') }}" class="btn-ep-accent btn-ep-sm" style="width:100%;">
                            Explore AI Toolkits →
                        </a>
                    </div>

                    <div class="ep-aside-card">
                        <span class="mono" style="font-size:0.64rem;color:var(--ep-muted);font-weight:600;">CUSTOM ARCHITECTURE</span>
                        <h3 style="font-family:var(--serif);font-size:1.15rem;color:var(--ep-ink);margin:8px 0 6px;line-height:1.25;">
                            Need a custom AI build?
                        </h3>
                        <p style="font-size:0.85rem;color:var(--ep-body);line-height:1.55;margin:0 0 14px;">
                            Partner directly with Deepak Bagada for multi-agent pipelines, RAG, or high-ranking web platforms.
                        </p>
                        <a href="{{ route('legal.contact') }}" class="btn-ep-secondary btn-ep-sm" style="width:100%;">
                            Book Architecture Call →
                        </a>
                    </div>
                </aside>
            </div>
        </div>
    </article>

    {{-- Visual Architecture, TOC, Progress Bar & 1-Click Code Copy Script --}}
    <script>
    (function() {
        const articleBody = document.querySelector('.article__body');
        if (!articleBody) return;

        // 1. Reading Progress Bar
        const bar = document.getElementById('reading-progress-bar');
        if (bar) {
            window.addEventListener('scroll', () => {
                const totalHeight = document.documentElement.scrollHeight - window.innerHeight;
                const progress = totalHeight > 0 ? (window.scrollY / totalHeight) * 100 : 0;
                bar.style.width = Math.min(100, Math.max(0, progress)) + '%';
            }, { passive: true });
        }

        // 2. Table of Contents (TOC) Generator
        const headings = Array.from(articleBody.querySelectorAll('h2, h3')).filter(h => {
            const txt = h.textContent.trim().toLowerCase();
            return !txt.includes('frequently asked questions');
        });

        if (headings.length >= 3) {
            const toc = document.createElement('div');
            toc.className = 'article-toc';
            toc.innerHTML = `
                <div class="article-toc__head mono">
                    <span>// TABLE OF CONTENTS</span>
                    <span class="article-toc__toggle" style="cursor:pointer;">[hide]</span>
                </div>
                <ul class="article-toc__list" id="article-toc-list"></ul>
            `;

            const list = toc.querySelector('#article-toc-list');
            headings.forEach((h, idx) => {
                let id = h.getAttribute('id');
                if (!id) {
                    id = 'section-' + (idx + 1) + '-' + h.textContent.trim().toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)/g, '').slice(0, 40);
                    h.setAttribute('id', id);
                }
                const li = document.createElement('li');
                li.className = h.tagName.toLowerCase() === 'h3' ? 'toc-h3' : 'toc-h2';
                li.innerHTML = `<a href="#${id}">${h.textContent.trim()}</a>`;
                list.appendChild(li);
            });

            // Toggle collapse
            const toggleBtn = toc.querySelector('.article-toc__toggle');
            toggleBtn.addEventListener('click', () => {
                const isHidden = list.style.display === 'none';
                list.style.display = isHidden ? 'block' : 'none';
                toggleBtn.textContent = isHidden ? '[hide]' : '[show]';
            });

            // Insert before the first H2 or after the first 2 paragraphs
            const firstH2 = articleBody.querySelector('h2');
            if (firstH2) {
                firstH2.parentNode.insertBefore(toc, firstH2);
            } else {
                articleBody.prepend(toc);
            }
        }

        // 3. 1-Click Code Copy Buttons
        const preBlocks = articleBody.querySelectorAll('pre');
        preBlocks.forEach(pre => {
            if (pre.closest('.mermaid') || pre.classList.contains('mermaid')) return;

            const wrap = document.createElement('div');
            wrap.className = 'code-wrap';
            pre.parentNode.insertBefore(wrap, pre);
            wrap.appendChild(pre);

            const copyBtn = document.createElement('button');
            copyBtn.type = 'button';
            copyBtn.className = 'code-copy-btn';
            copyBtn.textContent = 'Copy';
            copyBtn.setAttribute('aria-label', 'Copy code to clipboard');

            copyBtn.addEventListener('click', async () => {
                const codeText = pre.querySelector('code')?.innerText || pre.innerText;
                try {
                    await navigator.clipboard.writeText(codeText);
                    copyBtn.textContent = 'Copied!';
                    copyBtn.classList.add('copied');
                    setTimeout(() => {
                        copyBtn.textContent = 'Copy';
                        copyBtn.classList.remove('copied');
                    }, 2000);
                } catch (err) {
                    copyBtn.textContent = 'Failed';
                }
            });

            wrap.appendChild(copyBtn);
        });

        // 4. Dynamic Mermaid Architecture Diagrams
        const mermaidCodes = articleBody.querySelectorAll('code.language-mermaid');
        if (mermaidCodes.length > 0) {
            mermaidCodes.forEach(codeEl => {
                const pre = codeEl.closest('pre');
                const diagramCode = codeEl.textContent.trim();
                const container = document.createElement('div');
                container.className = 'mermaid-wrap';
                container.innerHTML = `<pre class="mermaid">${diagramCode}</pre>`;
                if (pre) {
                    pre.parentNode.replaceChild(container, pre);
                }
            });

            // Load Mermaid from CDN
            const script = document.createElement('script');
            script.type = 'module';
            script.src = 'https://cdn.jsdelivr.net/npm/mermaid@10/dist/mermaid.esm.min.mjs';
            script.onload = () => {
                window.mermaid?.initialize({ startOnLoad: true, theme: 'neutral' });
                window.mermaid?.run();
            };
            document.head.appendChild(script);
        }
    })();
    </script>
@endsection
