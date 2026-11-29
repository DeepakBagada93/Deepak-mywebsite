@extends('layouts.app')

@section('content')
<article class="section" style="padding-top: 7rem; padding-bottom: 4.5rem;">
    <div class="container" style="max-width: 900px;">
        <nav aria-label="Breadcrumb" style="font-size: 0.85rem; opacity: 0.75; margin-bottom: 1rem;">
            <a href="{{ url('/') }}">Home</a> / <a href="{{ route('research.index') }}">Research &amp; Benchmarks</a> / <span>{{ $benchmark['short_title'] }}</span>
        </nav>

        <header style="margin-bottom: 2rem;">
            <div style="font-size: 0.82rem; opacity: 0.78; margin-bottom: 0.5rem;">
                {{ $benchmark['category'] }} · Updated {{ $benchmark['updated_at'] }} · {{ $benchmark['sample_size'] }} · {{ $benchmark['region'] }}
            </div>
            <h1 style="font-size: clamp(1.9rem, 3.8vw, 2.6rem); line-height: 1.2; margin-bottom: 1rem;">{{ $benchmark['title'] }}</h1>
            <p style="font-size: 1.05rem; line-height: 1.6; opacity: 0.88;">{{ $benchmark['description'] }}</p>
        </header>

        <section style="border-left: 3px solid currentColor; padding: 1rem 1.25rem; background: rgba(255,255,255,0.03); border-radius: 0 10px 10px 0; margin-bottom: 2rem;">
            <h2 style="font-size: 1rem; margin-bottom: 0.45rem; text-transform: uppercase; letter-spacing: 0.05em;">Direct Summary</h2>
            <p style="margin: 0; line-height: 1.65;">{{ $benchmark['direct_answer'] }}</p>
        </section>

        <section style="margin-bottom: 2.25rem;">
            <h2 style="font-size: 1.35rem; margin-bottom: 0.75rem;">Benchmark Results</h2>
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse; font-size: 0.94rem;">
                    <thead>
                        <tr>
                            @foreach ($benchmark['columns'] as $col)
                                <th style="text-align: left; padding: 0.7rem 0.75rem; border-bottom: 1px solid rgba(255,255,255,0.2);">{{ $col }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($benchmark['rows'] as $row)
                            <tr>
                                @foreach ($row as $cell)
                                    <td style="padding: 0.65rem 0.75rem; border-bottom: 1px solid rgba(255,255,255,0.08);">{{ $cell }}</td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <p style="margin-top: 0.85rem; font-size: 0.88rem; opacity: 0.8;">
                Raw Dataset (CC-BY-4.0): <a href="{{ $datasetUrl }}">{{ $datasetUrl }}</a>
            </p>
        </section>

        <section style="margin-bottom: 2.25rem;">
            <h2 style="font-size: 1.35rem; margin-bottom: 0.65rem;">Methodology &amp; Test Environment</h2>
            <p style="line-height: 1.65; opacity: 0.9;">{{ $benchmark['methodology'] }}</p>
        </section>

        <section style="margin-bottom: 2.25rem;">
            <h2 style="font-size: 1.35rem; margin-bottom: 0.65rem;">Key Empirical Findings</h2>
            <ul style="line-height: 1.7; padding-left: 1.25rem;">
                @foreach ($benchmark['key_findings'] as $finding)
                    <li style="margin-bottom: 0.45rem;">{{ $finding }}</li>
                @endforeach
            </ul>
        </section>

        <section style="margin-bottom: 2.25rem;">
            <h2 style="font-size: 1.35rem; margin-bottom: 0.75rem;">Frequently Asked Questions</h2>
            @foreach ($benchmark['faqs'] as $faq)
                <div style="margin-bottom: 1.15rem;">
                    <h3 style="font-size: 1.05rem; margin-bottom: 0.35rem;">{{ $faq['q'] }}</h3>
                    <p style="margin: 0; line-height: 1.6; opacity: 0.88;">{{ $faq['a'] }}</p>
                </div>
            @endforeach
        </section>

        <section style="margin-bottom: 2.25rem;">
            <h2 style="font-size: 1.2rem; margin-bottom: 0.55rem;">Primary External Citations</h2>
            <ul style="line-height: 1.65; padding-left: 1.25rem;">
                @foreach ($benchmark['citations'] as $cite)
                    <li><a href="{{ $cite['url'] }}" rel="noopener noreferrer" target="_blank">{{ $cite['label'] }}</a></li>
                @endforeach
            </ul>
        </section>

        <aside style="border: 1px solid rgba(255,255,255,0.12); border-radius: 12px; padding: 1.25rem; background: rgba(255,255,255,0.02); font-size: 0.93rem;">
            <strong>Implementation Resources:</strong>
            Explore the full <a href="{{ url($benchmark['related_journal']) }}">engineering walkthrough</a>,
            validate payloads with our <a href="{{ url($benchmark['related_tool']) }}">free developer utility</a>,
            or review production toolkits at <a href="{{ url('/products') }}">/products</a>.
        </aside>
    </div>
</article>
@endsection
