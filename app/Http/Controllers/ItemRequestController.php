<?php

namespace App\Http\Controllers;

use App\Http\Requests\ItemRequestRejectRequest;
use App\Http\Requests\ItemRequestStoreRequest;
use App\Models\Item;
use App\Models\ItemRequest;
use App\Models\Location;
use App\Services\StockService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ItemRequestController extends Controller
{
    public function index(Request $request): View
    {
        $itemRequests = ItemRequest::query()
            ->with(['requester', 'location'])
            ->withCount('details')
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')->toString()))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('item-requests.index', compact('itemRequests'));
    }

    public function create(): View
    {
        return view('item-requests.create', [
            'locations' => Location::orderBy('name')->get(),
            'items' => Item::where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function store(ItemRequestStoreRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $itemRequest = DB::transaction(function () use ($data, $request) {
            $itemRequest = ItemRequest::create([
                'requester_id' => $request->user()->id,
                'location_id' => $data['location_id'],
                'status' => 'pending',
                'note' => $data['note'] ?? null,
            ]);

            $itemRequest->details()->createMany($data['items']);

            return $itemRequest;
        });

        return redirect()->route('item-requests.show', $itemRequest)->with('success', 'Permintaan berhasil diajukan dan menunggu persetujuan admin.');
    }

    public function show(ItemRequest $itemRequest): View
    {
        $itemRequest->load(['requester', 'location', 'approvedBy', 'details.item']);

        return view('item-requests.show', compact('itemRequest'));
    }

    public function approve(ItemRequest $itemRequest, StockService $stockService, Request $request): RedirectResponse
    {
        $stockService->approve($itemRequest, $request->user());

        return back()->with('success', 'Permintaan disetujui dan stok barang telah diperbarui.');
    }

    public function reject(ItemRequestRejectRequest $request, ItemRequest $itemRequest, StockService $stockService): RedirectResponse
    {
        $stockService->reject($itemRequest, $request->user(), $request->validated('rejection_reason'));

        return back()->with('success', 'Permintaan ditolak.');
    }
}
