@php
    $startVal = old('start_date', isset($model) && $model?->start_date ? $model->start_date->format('Y-m-d') : '');
    $endVal = old('end_date', isset($model) && $model?->end_date ? $model->end_date->format('Y-m-d') : '');
@endphp

<div class="col-md-6">
    <label class="form-label text-white small fw-bold">
        <i class="fas fa-calendar-day text-info me-1"></i> Start Date <span class="fw-normal" style="color: #94a3b8;">(Optional)</span>
    </label>
    <input type="date" name="start_date" value="{{ $startVal }}" class="form-control bg-dark border-secondary text-white">
    <small style="font-size: 11px; color: #94a3b8;">Leave blank to start showing immediately.</small>
</div>

<div class="col-md-6">
    <label class="form-label text-white small fw-bold">
        <i class="fas fa-calendar-check text-warning me-1"></i> End Date <span class="fw-normal" style="color: #94a3b8;">(Optional)</span>
    </label>
    <input type="date" name="end_date" value="{{ $endVal }}" class="form-control bg-dark border-secondary text-white">
    <small style="font-size: 11px; color: #94a3b8;">Leave blank for no expiry date.</small>
</div>
