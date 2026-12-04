<?php

declare(strict_types=1);

namespace LaravelExamples\CollectionAggregation;

use Illuminate\Support\Collection;

final class OrderTotals
{
    public function byCurrency(iterable $orders): array
    {
        return collect($orders)
            ->groupBy('currency')
            ->map(static fn (Collection $group): int => $group->sum('amount_minor'))
            ->sortKeys()
            ->all();
    }
}
