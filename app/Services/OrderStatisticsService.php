<?php

namespace App\Services;

use App\Actions\Order\GenerateDailyOrderStatisticsAction;
use Carbon\CarbonImmutable;

class OrderStatisticsService
{
    public function forDate(CarbonImmutable $date): array
    {
        return GenerateDailyOrderStatisticsAction::process([
            'date' => $date,
        ]);
    }
}
