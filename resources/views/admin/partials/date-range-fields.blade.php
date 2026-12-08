@php
    $startRaw = old('start_date', isset($model) && $model?->start_date ? \Carbon\Carbon::parse($model->start_date)->format('Y-m-d') : '');
    $endRaw = old('end_date', isset($model) && $model?->end_date ? \Carbon\Carbon::parse($model->end_date)->format('Y-m-d') : '');
    $fieldInputClass = $inputClass ?? 'form-control bg-dark border-secondary text-white';
    $fieldLabelClass = $labelClass ?? 'form-label text-white small fw-bold';
@endphp

<div class="col-md-6">
    <label class="{{ $fieldLabelClass }}">
        <i class="fas fa-calendar-day text-info me-1"></i> Start Date <span class="fw-normal" style="color: #94a3b8;">(Optional — Leave blank for Immediate)</span>
    </label>
    <div class="input-group">
        <input type="date" name="start_date" value="{{ $startRaw }}" class="{{ $fieldInputClass }}">
        <button type="button" class="btn btn-outline-secondary" onclick="const inp = this.previousElementSibling; if (inp) inp.value = '';" title="Clear Start Date (set null)">
            <i class="fas fa-times"></i>
        </button>
    </div>
    <small style="font-size: 11px; color: #94a3b8;">Clear or leave empty to set null and show immediately.</small>
</div>

<div class="col-md-6">
    <label class="{{ $fieldLabelClass }}">
        <i class="fas fa-calendar-check text-warning me-1"></i> End Date <span class="fw-normal" style="color: #94a3b8;">(Optional — Leave blank for No Expiry)</span>
    </label>
    <div class="input-group">
        <input type="date" name="end_date" value="{{ $endRaw }}" class="{{ $fieldInputClass }}">
        <button type="button" class="btn btn-outline-secondary" onclick="const inp = this.previousElementSibling; if (inp) inp.value = '';" title="Clear End Date (set null)">
            <i class="fas fa-times"></i>
        </button>
    </div>
    <small style="font-size: 11px; color: #94a3b8;">Clear or leave empty to set null with no expiry date.</small>
</div>
