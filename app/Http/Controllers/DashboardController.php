<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\ItemRequest;
use App\Models\StockMovement;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $itemStats = Item::query()
            ->selectRaw('COUNT(*) as total_items')
            ->selectRaw('SUM(CASE WHEN stock <= min_stock THEN 1 ELSE 0 END) as low_stock_items')
            ->selectRaw('COALESCE(SUM(stock * price), 0) as inventory_value')
            ->first();

        $stats = [
            'items' => (int) $itemStats->total_items,
            'low_stock' => (int) $itemStats->low_stock_items,
            'pending_requests' => ItemRequest::where('status', 'pending')->count(),
            'inventory_value' => (float) $itemStats->inventory_value,
        ];

        $lowStockItems = Item::with(['category', 'location'])
            ->lowStock()
            ->orderBy('stock')
            ->limit(5)
            ->get();

        $recentMovements = StockMovement::with(['item', 'user'])
            ->latest('moved_at')
            ->limit(5)
            ->get();

        $pendingRequests = ItemRequest::with(['requester', 'location'])
            ->where('status', 'pending')
            ->latest()
            ->limit(5)
            ->get();

        return view('dashboard', compact('stats', 'lowStockItems', 'recentMovements', 'pendingRequests'));
    }
}
