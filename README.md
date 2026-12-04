# Group and sum order totals in minor units with collections

This Laravel 13 example includes a focused implementation and a standalone PHPUnit suite.

~~~sh
composer install
composer test
~~~

## Add this to an existing Laravel project

1. Use a Laravel 13 application on PHP 8.3 or newer.
2. Copy `OrderTotals.php` to `app/Services/OrderTotals.php`. Change its namespace to `App\Services` and import `App\Services\OrderTotals` wherever you use it.
3. Inject OrderTotals into a reporting service. It accepts arrays and Laravel collections.
4. Select `currency` and `amount_minor` from the permitted orders. Amounts must be integers in each currency's minor unit.
5. Use the example below in the application location described above. Replace model variables with records from your application.

   ~~~php
   $totals = app(OrderTotals::class)->byCurrency([
       ['currency' => 'USD', 'amount_minor' => 450],
   ]);
   ~~~

6. Compare the report with a fixture containing two currencies. Large datasets should aggregate in the database. Copy `OrderTotalsTest.php` to `tests/Unit/OrderTotalsTest.php`, adapt its namespace and implementation import, and run `php artisan test --filter=OrderTotalsTest`.

[Laravel documentation](https://laravel.com/docs/13.x/collections)
