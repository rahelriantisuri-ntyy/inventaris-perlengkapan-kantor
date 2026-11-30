<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StockMovementRequest;
use App\Http\Resources\StockMovementResource;
use App\Models\Item;
use App\Models\StockMovement;
use App\Services\StockService;
use Illuminate\Http\Request;

class StockMovementController extends Controller
{
    public function index(Request $request)
    {
        $movements = StockMovement::query()
            ->with(['item', 'user', 'supplier'])
            ->when($request->filled('item_id'), fn ($query) => $query->where('item_id', $request->integer('item_id')))
            ->when($request->filled('type'), fn ($query) => $query->where('type', $request->string('type')->toString()))
            ->latest('moved_at')
            ->paginate(15);

        return StockMovementResource::collection($movements);
    }

    public function store(StockMovementRequest $request, StockService $stockService)
    {
        $item = Item::findOrFail($request->integer('item_id'));

        $movement = $stockService->record($item, $request->validated(), $request->user());

        return (new StockMovementResource($movement->load(['item', 'user', 'supplier'])))
            ->response()
            ->setStatusCode(201);
    }
}
