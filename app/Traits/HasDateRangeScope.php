<?php

namespace App\Traits;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

trait HasDateRangeScope
{
    /**
     * Build nullable start_date / end_date validation rules that allow either date to be omitted or null.
     */
    public static function dateRangeValidationRules(Request $request): array
    {
        return [
            'start_date' => 'nullable|date',
            'end_date'   => array_values(array_filter([
                'nullable',
                'date',
                $request->filled('start_date') ? 'after_or_equal:start_date' : null,
            ])),
        ];
    }

    /**
     * Ensure cleared date inputs explicitly persist as null rather than empty strings or stale values.
     */
    public static function normalizeDateRangeInput(Request $request, array $validated): array
    {
        $validated['start_date'] = $request->filled('start_date') ? $request->input('start_date') : null;
        $validated['end_date']   = $request->filled('end_date') ? $request->input('end_date') : null;

        return $validated;
    }

    /**
     * Restrict records to those valid for the given date (inclusive).
     * Null start_date means open from the beginning; null end_date means no expiry.
     * Safely becomes a no-op if start_date/end_date columns do not exist yet.
     */
    public function scopeWithinDateRange($query, ?string $date = null)
    {
        $table = $this->getTable();
        if (!Schema::hasColumn($table, 'start_date') || !Schema::hasColumn($table, 'end_date')) {
            return $query;
        }
        $today = $date ?? now()->toDateString();

        return $query->where(function ($q) use ($today) {
            $q->whereNull('start_date')->orWhereDate('start_date', '<=', $today);
        })->where(function ($q) use ($today) {
            $q->whereNull('end_date')->orWhereDate('end_date', '>=', $today);
        });
    }
}
