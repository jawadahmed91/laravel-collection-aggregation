<?php

declare(strict_types=1);

namespace LaravelExamples\CollectionAggregation\Tests;

use LaravelExamples\CollectionAggregation\OrderTotals;
use Illuminate\Support\Collection;
use PHPUnit\Framework\TestCase;

final class OrderTotalsTest extends TestCase
{
    public function test_sums_each_currency_separately(): void
    {
        $orders = [
            ['currency' => 'USD', 'amount_minor' => 500],
            ['currency' => 'EUR', 'amount_minor' => 200],
            ['currency' => 'USD', 'amount_minor' => 230],
        ];
        self::assertSame(['EUR' => 200, 'USD' => 730], (new OrderTotals())->byCurrency($orders));
    }
}
