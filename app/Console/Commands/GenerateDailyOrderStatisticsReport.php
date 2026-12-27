<?php

namespace App\Console\Commands;

use App\Services\OrderStatisticsService;
use Carbon\CarbonImmutable;
use Illuminate\Console\Command;

class GenerateDailyOrderStatisticsReport extends Command
{
    protected $signature = 'orders:daily-statistics {--date= : The report date in YYYY-MM-DD format}';

    protected $description = 'Generate the daily order statistics report';

    public function handle(OrderStatisticsService $orderStatisticsService): int
    {
        $dateOption = $this->option('date');
        $date = $dateOption
            ? CarbonImmutable::createFromFormat('!Y-m-d', $dateOption, config('app.timezone'))
            : CarbonImmutable::today();

        if (!$date || ($dateOption && $date->toDateString() !== $dateOption)) {
            $this->components->error('The --date option must be a valid date in YYYY-MM-DD format.');

            return self::FAILURE;
        }

        $statistics = $orderStatisticsService->forDate($date);

        $this->table(
            ['Metric', 'Value'],
            [
                ['Date', $statistics['date']],
                ['Total orders', $statistics['total_orders']],
                ['Pending orders', $statistics['pending_orders']],
                ['Completed orders', $statistics['completed_orders']],
                ['Completed order value', $statistics['completed_value']],
            ]
        );

        return self::SUCCESS;
    }
}
