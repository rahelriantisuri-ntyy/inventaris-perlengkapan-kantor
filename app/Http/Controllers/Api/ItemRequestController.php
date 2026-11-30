<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ItemRequestRejectRequest;
use App\Http\Requests\ItemRequestStoreRequest;
use App\Http\Resources\ItemRequestResource;
use App\Models\ItemRequest;
use App\Services\StockService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ItemRequestController extends Controller
{
    public function index(Request $request)
    {
        $itemRequests = ItemRequest::query()
            ->with(['requester', 'location'])
            ->withCount('details')
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')->toString()))
            ->latest()
            ->paginate(15);

        return ItemRequestResource::collection($itemRequests);
    }

    public function store(ItemRequestStoreRequest $request)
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

        return (new ItemRequestResource($itemRequest->load(['requester', 'location', 'details.item'])))
            ->response()
            ->setStatusCode(201);
    }

    public function show(ItemRequest $itemRequest)
    {
        return new ItemRequestResource($itemRequest->load([
            'requester',
            'location',
            'approvedBy',
            'details.item',
        ]));
    }

    public function approve(ItemRequest $itemRequest, StockService $stockService, Request $request)
    {
        $stockService->approve($itemRequest, $request->user());

        return (new ItemRequestResource($itemRequest->load([
            'requester',
            'location',
            'approvedBy',
            'details.item',
        ])))->additional(['message' => 'Permintaan disetujui dan stok dikurangi.']);
    }

    public function reject(ItemRequestRejectRequest $request, ItemRequest $itemRequest, StockService $stockService)
    {
        $stockService->reject($itemRequest, $request->user(), $request->validated('rejection_reason'));

        return (new ItemRequestResource($itemRequest->load([
            'requester',
            'location',
            'approvedBy',
            'details.item',
        ])))->additional(['message' => 'Permintaan ditolak.']);
    }
}
