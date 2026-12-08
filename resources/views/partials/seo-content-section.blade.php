@php
    $resolvedSeo = $seo ?? null;
    if (empty($resolvedSeo)) {
        $reqPath = '/' . ltrim(request()->path(), '/');
        $pathOverride = \App\Services\SeoService::findOverride(null, null, null, $reqPath);
        if ($pathOverride) {
            $resolvedSeo = \App\Services\SeoService::resolve(
                $pathOverride->page_key,
                $pathOverride->entity_type,
                $pathOverride->entity_id,
                [
                    'internal_links' => [
                        ['label' => 'Explore All Study Libraries', 'url' => route('libraries.all')],
                        ['label' => 'Find Home & Online Tutors', 'url' => route('tutors.all')],
                        ['label' => 'Coaching & Hobby Academies', 'url' => route('sports-hobby')],
                        ['label' => 'Read Study Tips & Blogs', 'url' => route('blogs.index')],
                    ],
                ],
                $reqPath
            );
        }
    }

    $blocks = $resolvedSeo['content_blocks'] ?? [];
    $customContent = $resolvedSeo['custom_content'] ?? null;
    $faqs = $resolvedSeo['faqs'] ?? [];
    $links = $resolvedSeo['internal_links'] ?? [];

    // Parse markdown-lite "## Heading" sections when admin/seeder stores structured static seo_content
    $parsedCustomSections = [];
    if (!empty($customContent)) {
        $lines = preg_split("/\r\n|\n|\r/", trim((string) $customContent));
        $currentHeading = null;
        $buffer = [];
        foreach ($lines as $line) {
            $trim = trim($line);
            if (str_starts_with($trim, '## ')) {
                if ($currentHeading !== null || !empty($buffer)) {
                    $parsedCustomSections[] = [
                        'heading' => $currentHeading,
                        'body' => trim(implode("\n", $buffer)),
                    ];
                }
                $currentHeading = trim(substr($trim, 3));
                $buffer = [];
            } else {
                $buffer[] = $line;
            }
        }
        if ($currentHeading !== null || !empty($buffer)) {
            $parsedCustomSections[] = [
                'heading' => $currentHeading,
                'body' => trim(implode("\n", $buffer)),
            ];
        }
    }
@endphp

@if(!empty($customContent) || !empty($blocks) || !empty($faqs) || !empty($links))
<section aria-label="Study Guide and Frequently Asked Questions" class="bg-slate-50 border-t border-slate-200/80 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto space-y-8">
        @if(!empty($parsedCustomSections))
            @php
                $headingSections = array_values(array_filter($parsedCustomSections, fn ($s) => !empty($s['heading'])));
            @endphp
            <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm space-y-6">
                @if(count($headingSections) >= 2 && count($headingSections) === count($parsedCustomSections))
                    <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-{{ min(3, count($headingSections)) }}">
                        @foreach($headingSections as $sec)
                            <div class="space-y-2.5">
                                <h2 class="font-display text-lg sm:text-xl font-bold text-slate-900 leading-snug">
                                    {{ $sec['heading'] }}
                                </h2>
                                @foreach(array_filter(preg_split("/\n\s*\n/", $sec['body'])) as $para)
                                    <p class="text-sm text-slate-600 leading-relaxed">{{ trim($para) }}</p>
                                @endforeach
                            </div>
                        @endforeach
                    </div>
                @else
                    @foreach($parsedCustomSections as $sec)
                        <div class="space-y-2.5">
                            @if(!empty($sec['heading']))
                                <h2 class="font-display text-lg sm:text-xl font-bold text-slate-900 leading-snug">
                                    {{ $sec['heading'] }}
                                </h2>
                            @endif
                            @foreach(array_filter(preg_split("/\n\s*\n/", $sec['body'])) as $para)
                                @php $pTrim = trim($para); @endphp
                                @if(str_starts_with($pTrim, '### '))
                                    <h3 class="text-base font-bold text-slate-800 pt-1">{{ trim(substr($pTrim, 4)) }}</h3>
                                @else
                                    <p class="text-sm text-slate-600 leading-relaxed">{{ $pTrim }}</p>
                                @endif
                            @endforeach
                        </div>
                    @endforeach
                @endif
            </div>
        @elseif(!empty($blocks))
            <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm space-y-6">
                <div class="grid gap-6 {{ count($blocks) >= 2 ? 'md:grid-cols-2 lg:grid-cols-' . min(3, count($blocks)) : 'grid-cols-1' }}">
                    @foreach($blocks as $block)
                        <div class="space-y-2.5">
                            <h2 class="font-display text-lg sm:text-xl font-bold text-slate-900 leading-snug">
                                {{ $block['heading'] }}
                            </h2>
                            <p class="text-sm text-slate-600 leading-relaxed">
                                {{ $block['text'] }}
                            </p>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        @if(!empty($faqs))
            <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm">
                <h2 class="font-display text-xl sm:text-2xl font-bold text-slate-900 mb-5">
                    Frequently Asked Questions
                </h2>
                <div class="divide-y divide-slate-200">
                    @foreach($faqs as $faq)
                        <details class="py-4 group" {{ $loop->first ? 'open' : '' }}>
                            <summary class="flex cursor-pointer list-none items-center justify-between gap-4 font-semibold text-slate-900 text-sm sm:text-base">
                                <span>{{ $faq['question'] }}</span>
                                <span class="text-teal-600 transition-transform group-open:rotate-180">▾</span>
                            </summary>
                            <p class="mt-2.5 text-sm text-slate-600 leading-relaxed">
                                {{ $faq['answer'] }}
                            </p>
                        </details>
                    @endforeach
                </div>
            </div>
        @endif

        @if(!empty($links))
            <div class="bg-white rounded-2xl border border-slate-200 p-5 sm:p-6 shadow-sm">
                <h3 class="text-xs font-extrabold uppercase tracking-wider text-slate-500 mb-3">
                    Explore Related Study Spaces &amp; Resources
                </h3>
                <div class="flex flex-wrap gap-2">
                    @foreach($links as $link)
                        <a href="{{ $link['url'] }}" class="inline-flex items-center gap-1.5 rounded-full border border-slate-200 bg-slate-50 hover:bg-teal-50 hover:border-teal-300 hover:text-teal-700 px-3.5 py-1.5 text-xs font-semibold text-slate-700 transition">
                            <span>{{ $link['label'] }}</span>
                            <span aria-hidden="true">→</span>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>
@endif
