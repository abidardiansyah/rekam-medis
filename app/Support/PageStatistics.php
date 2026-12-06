<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Builder;

final class PageStatistics
{
    /** Count the entire catalogue independently of table filters and pagination. */
    public static function byStatus(Builder $query, string $totalLabel, array $labels): array
    {
        $counts = $query->selectRaw('status, count(*) as total')
            ->groupBy('status')->pluck('total', 'status');

        $stats = [$totalLabel => $counts->sum()];
        foreach ($labels as $status => $label) {
            $stats[$label] = $counts->get($status, 0);
        }

        return $stats;
    }
}
