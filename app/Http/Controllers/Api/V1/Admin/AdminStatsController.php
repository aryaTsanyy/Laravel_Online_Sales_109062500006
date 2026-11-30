<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\JsonResponse;

class AdminStatsController extends Controller
{
    public function __invoke(): JsonResponse
    {
        $byStatus = Order::selectRaw('status, COUNT(*) as jumlah')
            ->groupBy('status')
            ->pluck('jumlah', 'status');

        $totalSales = Order::where('status', '!=', 'cancelled')->sum('grand_total');

        return response()->json([
            'data' => [
                'total_orders'     => Order::count(),
                'orders_by_status' => $byStatus,
                'total_sales'      => (float) $totalSales,
            ],
        ]);
    }
}
