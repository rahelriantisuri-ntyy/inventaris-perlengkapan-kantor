<?php

namespace App\Http\Controllers;

use App\Http\Requests\ItemFormRequest;
use App\Models\Category;
use App\Models\Item;
use App\Models\Location;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ItemController extends Controller
{
    public function index(Request $request): View
    {
        $items = Item::query()
            ->with(['category', 'location'])
            ->when($request->filled('q'), function ($query) use ($request) {
                $keyword = $request->string('q')->toString();

                $query->where(fn ($builder) => $builder
                    ->where('name', 'like', '%'.$keyword.'%')
                    ->orWhere('code', 'like', '%'.$keyword.'%'));
            })
            ->when($request->filled('category_id'), fn ($query) => $query->where('category_id', $request->integer('category_id')))
            ->when($request->filled('location_id'), fn ($query) => $query->where('location_id', $request->integer('location_id')))
            ->when($request->boolean('low_stock'), fn ($query) => $query->lowStock())
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('items.index', [
            'items' => $items,
            'categories' => Category::orderBy('name')->get(),
            'locations' => Location::orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('items.form', [
            'item' => null,
            'categories' => Category::orderBy('name')->get(),
            'locations' => Location::orderBy('name')->get(),
        ]);
    }

    public function store(ItemFormRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['stock'] = 0;
        $data['is_active'] = $request->boolean('is_active');

        $item = Item::create($data);

        return redirect()->route('items.show', $item)->with('success', 'Barang berhasil ditambahkan. Stok awal 0, gunakan mutasi stok untuk pengisian.');
    }

    public function show(Item $item): View
    {
        $item->load(['category', 'location']);

        $movements = $item->stockMovements()
            ->with(['user', 'supplier'])
            ->latest('moved_at')
            ->paginate(10, ['*'], 'movement_page');

        return view('items.show', compact('item', 'movements'));
    }

    public function edit(Item $item): View
    {
        return view('items.form', [
            'item' => $item,
            'categories' => Category::orderBy('name')->get(),
            'locations' => Location::orderBy('name')->get(),
        ]);
    }

    public function update(ItemFormRequest $request, Item $item): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');

        $item->update($data);

        return redirect()->route('items.show', $item)->with('success', 'Barang berhasil diperbarui.');
    }

    public function destroy(Item $item): RedirectResponse
    {
        if ($item->stock > 0 || $item->stockMovements()->exists() || $item->requests()->exists()) {
            return back()->with('error', 'Barang tidak dapat dihapus karena masih memiliki stok atau riwayat mutasi.');
        }

        $item->delete();

        return redirect()->route('items.index')->with('success', 'Barang berhasil dihapus.');
    }
}
