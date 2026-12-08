<?php

namespace App\Traits;

trait HasDateRangeScope
{
    /**
     * Restrict records to those valid for the given date (inclusive).
     * Null start_date means open from the beginning; null end_date means no expiry.
     */
    public function scopeWithinDateRange($query, ?string $date = null)
    {
        $today = $date ?? now()->toDateString();

        return $query->where(function ($q) use ($today) {
            $q->whereNull('start_date')->orWhereDate('start_date', '<=', $today);
        })->where(function ($q) use ($today) {
            $q->whereNull('end_date')->orWhereDate('end_date', '>=', $today);
        });
    }
}
