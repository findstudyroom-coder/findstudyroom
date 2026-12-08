<?php

namespace App\Traits;

use Illuminate\Support\Facades\Schema;

trait HasDateRangeScope
{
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
