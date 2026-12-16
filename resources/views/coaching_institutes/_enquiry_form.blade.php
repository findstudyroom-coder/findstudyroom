@php
    $cfg = $institute->enquiry_config;
    $isModal = ($context ?? 'sidebar') === 'modal';
    $formId = $isModal ? 'modal-enquiry-form' : 'desktop-enquiry-form';
    $selectId = $isModal ? 'modal-course-select' : 'desktop-course-select';
@endphp

<form id="{{ $formId }}" class="flex flex-col gap-4 {{ $isModal ? 'p-6' : '' }}">
    @if($isModal)
        <p class="text-body-sm text-on-surface-variant">{{ $cfg['subtitle'] }}</p>
    @endif

    <div class="{{ $isModal ? 'grid grid-cols-1 sm:grid-cols-2 gap-4' : 'flex flex-col gap-4' }}">
        <label class="flex flex-col gap-1.5">
            <span class="font-label text-label-md text-on-surface">Student Name *</span>
            <input type="text" name="student_name" required placeholder="Enter your full name" class="w-full rounded-md border border-outline-variant bg-surface-container-lowest px-3.5 py-2.5 text-body-md text-on-surface placeholder:text-outline focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none">
        </label>

        <label class="flex flex-col gap-1.5">
            <span class="font-label text-label-md text-on-surface">Mobile Number *</span>
            <div class="relative flex items-center">
                <span class="absolute left-3.5 text-on-surface-variant font-label text-label-md" aria-hidden="true">+91</span>
                <input type="tel" name="phone" required inputmode="numeric" placeholder="98765 43210" class="w-full rounded-md border border-outline-variant bg-surface-container-lowest pl-12 pr-3.5 py-2.5 text-body-md text-on-surface placeholder:text-outline focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none tabular-nums">
            </div>
        </label>
    </div>

    <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-md text-on-surface">Interested Course</span>
        <select id="{{ $selectId }}" name="interested_course" class="w-full rounded-md border border-outline-variant bg-surface-container-lowest px-3.5 py-2.5 text-body-md text-on-surface focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none">
            @forelse($courses as $cItem)
                <option value="{{ $cItem['title'] ?? '' }}">{{ $cItem['title'] ?? '' }}</option>
            @empty
                <option value="General Academic Counselling">General Academic Counselling</option>
            @endforelse
        </select>
    </label>

    @if(!empty($cfg['learning_modes']))
    <div class="flex flex-col gap-1.5">
        <span class="font-label text-label-md text-on-surface">Preferred Learning Mode</span>
        <div class="grid gap-2" style="grid-template-columns: repeat({{ min(3, count($cfg['learning_modes'])) }}, minmax(0, 1fr));">
            @foreach($cfg['learning_modes'] as $modeOpt)
            <label class="cursor-pointer">
                <input type="radio" name="learning_mode" value="{{ $modeOpt }}" {{ $loop->first ? 'checked' : '' }} class="peer sr-only">
                <span class="block text-center py-2 px-2 rounded-md border border-outline-variant text-label-md text-on-surface-variant peer-checked:bg-primary-container peer-checked:text-on-primary-container peer-checked:border-primary">{{ $modeOpt }}</span>
            </label>
            @endforeach
        </div>
    </div>
    @endif

    @foreach($cfg['custom_fields'] as $cf)
    @php
        $cfName = $cf['name'] ?? \Illuminate\Support\Str::slug($cf['label'] ?? 'extra', '_');
        $cfType = $cf['type'] ?? 'text';
        $cfReq = !empty($cf['required']);
        $cfOpts = array_values(array_filter(array_map('trim', explode(',', (string) ($cf['options'] ?? '')))));
    @endphp
    <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-md text-on-surface">{{ $cf['label'] }}{{ $cfReq ? ' *' : '' }}</span>
        @if($cfType === 'select' && !empty($cfOpts))
            <select name="custom_{{ $cfName }}" data-custom-key="{{ $cf['label'] }}" {{ $cfReq ? 'required' : '' }} class="custom-enquiry-field w-full rounded-md border border-outline-variant bg-surface-container-lowest px-3.5 py-2.5 text-body-md text-on-surface focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none">
                @foreach($cfOpts as $opt)
                    <option value="{{ $opt }}">{{ $opt }}</option>
                @endforeach
            </select>
        @else
            <input type="{{ $cfType }}" name="custom_{{ $cfName }}" data-custom-key="{{ $cf['label'] }}" {{ $cfReq ? 'required' : '' }} placeholder="{{ $cf['placeholder'] ?? ('Enter ' . strtolower($cf['label'])) }}" class="custom-enquiry-field w-full rounded-md border border-outline-variant bg-surface-container-lowest px-3.5 py-2.5 text-body-md text-on-surface placeholder:text-outline focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none">
        @endif
    </label>
    @endforeach

    @if(!empty($cfg['show_message']))
    <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-md text-on-surface">Message (Optional)</span>
        <textarea name="message" rows="2" placeholder="Ask about batch timings, demo class, or scholarship test..." class="w-full rounded-md border border-outline-variant bg-surface-container-lowest px-3.5 py-2 text-body-md text-on-surface placeholder:text-outline focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none"></textarea>
    </label>
    @endif

    <button type="submit" class="w-full py-3 px-5 rounded-md bg-primary text-on-primary font-label text-label-lg hover:opacity-95 transition-colors">
        {{ $cfg['button_text'] }}
    </button>
</form>
