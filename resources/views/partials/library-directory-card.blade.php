@php
    $badgeMode = $badge ?? 'verified';
    $isGridCard = $isListable ?? false;
    $imgSrc = (!empty($lib->images) && is_array($lib->images) && count($lib->images) > 0)
        ? asset('storage/app/public/' . $lib->images[0])
        : \App\Services\ImageService::getLibraryImage();
    $cityText = collect([$lib->location, $lib->district->name ?? ($lib->state->name ?? '')])
        ->map(fn ($v) => trim((string) $v))
        ->filter()
        ->implode(', ');
    $facList = is_array($lib->facilities) ? array_values(array_filter($lib->facilities)) : [];
    $validPhone = !empty($lib->phone) && !in_array(strtolower(trim((string) $lib->phone)), ['n/a', 'na', 'null'], true);
@endphp
<article class="lib-dir-card bg-surface-card border border-outline rounded-lg overflow-hidden shadow-sm hover:shadow-md hover:border-outline-strong transition-all duration-state-change flex flex-col h-full">
    <a href="{{ route('library.details', $lib->slug) }}" class="lib-dir-media relative block h-32 bg-surface-subtle overflow-hidden shrink-0">
        <img src="{{ $imgSrc }}"
             onerror="this.onerror=null;this.src='{{ \App\Services\ImageService::getLibraryImage() }}';"
             alt="{{ $lib->name }} study library"
             class="w-full h-full object-cover"
             loading="lazy">
        @if($badgeMode === 'new')
            <span class="absolute top-2 left-2 inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-primary text-on-primary font-label text-[11px] font-semibold">
                <span>New</span>
            </span>
        @elseif($lib->is_verified)
            <span class="absolute top-2 left-2 inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label text-[11px] font-semibold">
                <span class="material-symbols-outlined text-[13px]" style="font-variation-settings: 'FILL' 1;" aria-hidden="true">verified</span>
                <span>Verified</span>
            </span>
        @endif
        <div class="absolute top-2 right-2 inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-warning-container text-on-warning-container">
            <span class="material-symbols-outlined text-[13px] text-warning" style="font-variation-settings: 'FILL' 1;" aria-hidden="true">star</span>
            <span class="font-label text-[11px] font-semibold tabular-nums">{{ number_format((float) ($lib->rating ?: 4.6), 1) }}</span>
        </div>
    </a>

    <div class="p-3 flex flex-col flex-1 gap-1.5 min-w-0">
        <header>
            <a href="{{ route('library.details', $lib->slug) }}" class="block hover:text-primary transition-colors">
                <h3 class="font-headline text-sm font-semibold text-on-surface-card truncate">{{ $lib->name }}</h3>
            </a>
            <p class="font-body text-xs text-on-surface-muted flex items-center gap-1 mt-0.5 truncate">
                <span class="material-symbols-outlined text-sm text-primary shrink-0" aria-hidden="true">location_on</span>
                <span class="truncate">{{ $cityText ?: 'India' }}</span>
            </p>
        </header>

        @if(count($facList) > 0)
        <div class="flex items-center gap-1 pt-0.5 overflow-hidden">
            @foreach(array_slice($facList, 0, 2) as $facItem)
                <span class="px-2 py-0.5 rounded bg-surface-subtle text-on-surface font-body text-[11px] truncate max-w-[100px]">{{ $facItem }}</span>
            @endforeach
            @if(count($facList) > 2)
                <span class="px-1.5 py-0.5 rounded bg-surface-subtle text-on-surface-muted font-body text-[11px] shrink-0">+{{ count($facList) - 2 }}</span>
            @endif
        </div>
        @endif

        <footer class="mt-auto pt-2 border-t border-outline flex items-center justify-between gap-2">
            <div class="truncate">
                @if(!empty($lib->price))
                    <span class="font-headline text-base font-bold text-on-surface-card tabular-nums">₹{{ number_format((int) $lib->price) }}</span>
                    <span class="font-body text-[11px] text-on-surface-muted">/mo</span>
                @else
                    <span class="font-body text-xs text-on-surface-muted">Enquire</span>
                @endif
            </div>
            <div class="flex items-center gap-1 shrink-0">
                @if($validPhone && empty($hideCall))
                    <button type="button"
                            data-phone="{{ $lib->phone }}"
                            data-name="{{ $lib->name }}"
                            data-id="{{ $lib->id }}"
                            onclick="openLibraryCallModal(this.dataset.phone, this.dataset.name, this.dataset.id)"
                            aria-label="Call {{ $lib->name }}"
                            class="inline-flex items-center justify-center p-1.5 rounded-md border border-outline text-primary hover:bg-primary-soft transition-colors cursor-pointer">
                        <span class="material-symbols-outlined text-base" aria-hidden="true">call</span>
                    </button>
                @endif
                <a href="{{ route('library.details', $lib->slug) }}" class="inline-flex items-center justify-center px-2.5 py-1.5 rounded-md bg-primary text-on-primary font-label text-xs font-semibold hover:opacity-95 transition-colors whitespace-nowrap">
                    View Details
                </a>
            </div>
        </footer>
    </div>
</article>
