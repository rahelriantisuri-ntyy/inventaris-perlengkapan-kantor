<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ItemFormRequest;
use App\Http\Resources\ItemResource;
use App\Models\Item;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function index(Request $request)
    {
        $items = Item::query()
            ->with(['category', 'location'])
            ->when($request->filled('q'), function ($query) use ($request) {
                $keyword = '%'.$request->string('q').'%';

                $query->where(fn ($builder) => $builder
                    ->where('name', 'like', $keyword)
                    ->orWhere('code', 'like', $keyword));
            })
            ->when($request->filled('category_id'), fn ($query) => $query->where('category_id', $request->integer('category_id')))
            ->when($request->filled('location_id'), fn ($query) => $query->where('location_id', $request->integer('location_id')))
            ->when($request->boolean('low_stock'), fn ($query) => $query->lowStock())
            ->orderBy('name')
            ->paginate(15);

        return ItemResource::collection($items);
    }

    public function store(ItemFormRequest $request)
    {
        $data = $request->validated();
        $data['stock'] = 0;
        $data['is_active'] = $request->boolean('is_active');

        $item = Item::create($data);

        return (new ItemResource($item->load(['category', 'location'])))->response()->setStatusCode(201);
    }

    public function show(Item $item)
    {
        return new ItemResource($item->load(['category', 'location']));
    }

    public function update(ItemFormRequest $request, Item $item)
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');

        $item->update($data);

        return new ItemResource($item->load(['category', 'location']));
    }

    public function destroy(Item $item)
    {
        if ($item->stock > 0 || $item->stockMovements()->exists() || $item->requests()->exists()) {
            abort(409, 'Barang masih memiliki stok atau riwayat mutasi.');
        }

        $item->delete();

        return response()->noContent();
    }
}
