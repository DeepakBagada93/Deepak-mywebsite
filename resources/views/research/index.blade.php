@extends('layouts.app')

@section('content')
<section class="section" style="padding-top: 7rem; padding-bottom: 4rem;">
    <div class="container">
        <div style="max-width: 820px; margin-bottom: 2.5rem;">
            <span class="badge" style="display:inline-block; margin-bottom:0.75rem; font-size:0.78rem; letter-spacing:0.08em; text-transform:uppercase; opacity:0.8;">Open Research &amp; Empirical Datasets</span>
            <h1 style="font-size: clamp(2rem, 4vw, 2.8rem); line-height: 1.15; margin-bottom: 1rem;">AI Engineering Benchmarks &amp; Research Datasets (2026)</h1>
            <p style="font-size: 1.08rem; line-height: 1.65; opacity: 0.88;">
                Reproducible latency, throughput, vector recall, and Indian AI engineering cost datasets. Every benchmark publishes sample size, hardware environment, primary citations, and raw CC-BY-4.0 JSON exports.
            </p>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem;">
            @foreach ($benchmarks as $b)
                <article style="border: 1px solid rgba(255,255,255,0.12); border-radius: 14px; padding: 1.5rem; background: rgba(255,255,255,0.02); display: flex; flex-direction: column; justify-content: space-between;">
                    <div>
                        <div style="font-size: 0.78rem; opacity: 0.75; margin-bottom: 0.5rem;">
                            {{ $b['category'] }} · Updated {{ $b['updated_at'] }}
                        </div>
                        <h2 style="font-size: 1.25rem; line-height: 1.35; margin-bottom: 0.75rem;">
                            <a href="{{ route('research.show', $b['slug']) }}" style="text-decoration: none; color: inherit;">{{ $b['title'] }}</a>
                        </h2>
                        <p style="font-size: 0.95rem; line-height: 1.55; opacity: 0.85; margin-bottom: 1rem;">
                            {{ $b['description'] }}
                        </p>
                    </div>
                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 0.75rem; padding-top: 0.75rem; border-top: 1px solid rgba(255,255,255,0.08); font-size: 0.85rem;">
                        <span style="opacity: 0.75;">{{ $b['sample_size'] }}</span>
                        <a href="{{ route('research.show', $b['slug']) }}" style="font-weight: 600; text-decoration: none;">View Benchmark →</a>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endsection
