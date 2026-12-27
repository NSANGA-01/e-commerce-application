<?php

namespace App\Data\Order;

use Carbon\CarbonImmutable;
use Kakaprodo\CustomData\CustomData;

class DailyOrderStatisticsData extends CustomData
{
    public function expectedProperties(): array
    {
        return [
            'date' => $this->property(CarbonImmutable::class),
        ];
    }
}
