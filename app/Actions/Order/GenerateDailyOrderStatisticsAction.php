<?php

namespace App\Actions\Order;

use App\Data\Order\DailyOrderStatisticsData;
use App\Models\Order;
use Kakaprodo\CustomData\Helpers\CustomActionBuilder;

class GenerateDailyOrderStatisticsAction extends CustomActionBuilder
{
    public function handle(DailyOrderStatisticsData $customData): array
    {
        $startOfDay = $customData->date->startOfDay();
        $startOfNextDay = $startOfDay->addDay();

        $statistics = Order::query()
            ->where('created_at', '>=', $startOfDay)
            ->where('created_at', '<', $startOfNextDay)
            ->selectRaw('COUNT(*) AS total_orders')
            ->selectRaw(
                'SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) AS pending_orders',
                [Order::STATUS_PENDING]
            )
            ->selectRaw(
                'SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) AS completed_orders',
                [Order::STATUS_COMPLETED]
            )
            ->selectRaw(
                'SUM(CASE WHEN status = ? THEN total_amount ELSE 0 END) AS completed_value',
                [Order::STATUS_COMPLETED]
            )
            ->first();

        return [
            'date' => $startOfDay->toDateString(),
            'total_orders' => (int) $statistics->total_orders,
            'pending_orders' => (int) $statistics->pending_orders,
            'completed_orders' => (int) $statistics->completed_orders,
            'completed_value' => number_format((float) $statistics->completed_value, 2, '.', ''),
        ];
    }
}
