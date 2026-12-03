@php
    $cObj = $coaching ?? null;
    $inpCls = $inputClass ?? 'form-control bg-dark border-secondary text-white';
    $lblCls = $labelClass ?? 'form-label text-white small fw-bold';
    $existingMetrics = old('overview_metrics', ($cObj && is_array($cObj->overview_metrics)) ? $cObj->overview_metrics : []);
@endphp

<div class="col-12 mt-3 pt-3 border-top border-secondary border-opacity-25">
    <h6 class="text-warning small text-uppercase fw-bold mb-1">
        <i class="fas fa-layer-group me-1"></i> Institutional Overview &amp; Highlight Metric Cards
    </h6>
    <p class="text-muted small mb-0">Customize the overview heading and up to 4 highlight stat cards shown on the public coaching page. Leave any card blank to hide it.</p>
</div>

<div class="col-12">
    <label class="{{ $lblCls }}">Overview Headline</label>
    <input type="text" name="overview_title" class="{{ $inpCls }}" placeholder="e.g. Master Your Body, Calm Your Mind" value="{{ old('overview_title', $cObj->overview_title ?? '') }}">
</div>

@for($i = 0; $i < 4; $i++)
    @php
        $m = $existingMetrics[$i] ?? [];
    @endphp
    <div class="col-md-6">
        <div class="p-3 rounded-3 border border-secondary border-opacity-50" style="background: rgba(15, 23, 42, 0.45);">
            <div class="small fw-bold text-info mb-2">Highlight Card #{{ $i + 1 }}</div>
            <div class="row g-2">
                <div class="col-sm-4">
                    <label class="form-label text-muted mb-1" style="font-size: 11px;">Big Value</label>
                    <input type="text" name="overview_metrics[{{ $i }}][value]" class="{{ $inpCls }} form-control-sm" placeholder="e.g. 15+" value="{{ $m['value'] ?? '' }}">
                </div>
                <div class="col-sm-8">
                    <label class="form-label text-muted mb-1" style="font-size: 11px;">Title / Label</label>
                    <input type="text" name="overview_metrics[{{ $i }}][label]" class="{{ $inpCls }} form-control-sm" placeholder="e.g. BLACK BELT INSTRUCTORS" value="{{ $m['label'] ?? '' }}">
                </div>
                <div class="col-12">
                    <label class="form-label text-muted mb-1" style="font-size: 11px;">Subtitle / Note</label>
                    <input type="text" name="overview_metrics[{{ $i }}][subtitle]" class="{{ $inpCls }} form-control-sm" placeholder="e.g. Kodokan &amp; WKF Certified" value="{{ $m['subtitle'] ?? '' }}">
                </div>
            </div>
        </div>
    </div>
@endfor

<div class="col-12 mt-3 pt-3 border-top border-secondary border-opacity-25">
    <h6 class="text-warning small text-uppercase fw-bold mb-1">
        <i class="fas fa-calendar-check me-1"></i> Book Free Trial Widget Settings
    </h6>
</div>

<div class="col-md-5">
    <label class="{{ $lblCls }}">Trial Widget Subtitle</label>
    <input type="text" name="trial_description" class="{{ $inpCls }}" placeholder="e.g. Experience a full 60-minute session with zero commitment." value="{{ old('trial_description', $cObj->trial_description ?? '') }}">
</div>

<div class="col-md-3">
    <label class="{{ $lblCls }}">Weekly Capacity (%)</label>
    <input type="number" name="trial_capacity_percent" min="0" max="100" class="{{ $inpCls }}" placeholder="e.g. 85 (blank to hide)" value="{{ old('trial_capacity_percent', $cObj->trial_capacity_percent ?? '') }}">
</div>

<div class="col-md-4">
    <label class="{{ $lblCls }}">Trial Slots Note</label>
    <input type="text" name="trial_slots_note" class="{{ $inpCls }}" placeholder="e.g. Only 3 trial slots left for this batch" value="{{ old('trial_slots_note', $cObj->trial_slots_note ?? '') }}">
</div>
