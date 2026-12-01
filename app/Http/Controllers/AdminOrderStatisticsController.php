<?php

namespace App\Http\Controllers;

use App\Http\Requests\DailyOrderStatisticsRequest;
use App\Services\OrderStatisticsService;
use Inertia\Inertia;
use Inertia\Response;

class AdminOrderStatisticsController extends Controller
{
    public function index(
        DailyOrderStatisticsRequest $request,
        OrderStatisticsService $orderStatisticsService
    ): Response
    {
        $date = $request->selectedDate();

        return Inertia::render('Admin/Reports/DailyOrders', [
            'selectedDate' => $date->toDateString(),
            'statistics' => $orderStatisticsService->forDate($date),
        ]);
    }
}
