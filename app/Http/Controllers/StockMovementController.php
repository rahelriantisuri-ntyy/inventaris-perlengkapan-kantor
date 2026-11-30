<?php

namespace App\Http\Controllers;

use App\Http\Requests\StockMovementRequest;
use App\Models\Item;
use App\Models\StockMovement;
use App\Models\Supplier;
use App\Services\StockService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StockMovementController extends Controller
{
    public function index(Request $request): View
    {
        $movements = StockMovement::query()
            ->with(['item', 'user', 'supplier'])
            ->when($request->filled('item_id'), fn ($query) => $query->where('item_id', $request->integer('item_id')))
            ->when($request->filled('type'), fn ($query) => $query->where('type', $request->string('type')->toString()))
            ->latest('moved_at')
            ->paginate(15)
            ->withQueryString();

        return view('stock-movements.index', [
            'movements' => $movements,
            'items' => Item::orderBy('name')->get(),
        ]);
    }

    public function create(Request $request): View
    {
        return view('stock-movements.create', [
            'items' => Item::where('is_active', true)->orderBy('name')->get(),
            'suppliers' => Supplier::orderBy('name')->get(),
            'selectedItem' => $request->integer('item_id'),
        ]);
    }

    public function store(StockMovementRequest $request, StockService $stockService): RedirectResponse
    {
        $item = Item::findOrFail($request->integer('item_id'));

        $stockService->record($item, $request->validated(), $request->user());

        return redirect()->route('stock-movements.index')->with('success', 'Mutasi stok berhasil dicatat.');
    }
}
