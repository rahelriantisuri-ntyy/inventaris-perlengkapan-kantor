<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\ItemRequest;
use App\Models\StockMovement;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $stats = [
            'items' => Item::count(),
            'low_stock' => Item::lowStock()->count(),
            'pending_requests' => ItemRequest::where('status', 'pending')->count(),
            'inventory_value' => (float) Item::query()
                ->selectRaw('COALESCE(SUM(stock * price), 0) as total')
                ->value('total'),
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
