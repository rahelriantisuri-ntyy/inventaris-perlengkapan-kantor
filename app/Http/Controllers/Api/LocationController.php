<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LocationRequest;
use App\Http\Resources\LocationResource;
use App\Models\Location;
use Illuminate\Http\Request;

class LocationController extends Controller
{
    public function index(Request $request)
    {
        $locations = Location::query()
            ->withCount('items')
            ->when($request->filled('q'), function ($query) use ($request) {
                $keyword = '%'.$request->string('q').'%';

                $query->where(fn ($builder) => $builder
                    ->where('name', 'like', $keyword)
                    ->orWhere('code', 'like', $keyword)
                    ->orWhere('building', 'like', $keyword));
            })
            ->orderBy('name')
            ->paginate(15);

        return LocationResource::collection($locations);
    }

    public function store(LocationRequest $request)
    {
        $location = Location::create($request->validated());

        return (new LocationResource($location))->response()->setStatusCode(201);
    }

    public function show(Location $location)
    {
        return new LocationResource($location->loadCount('items'));
    }

    public function update(LocationRequest $request, Location $location)
    {
        $location->update($request->validated());

        return new LocationResource($location);
    }

    public function destroy(Location $location)
    {
        if ($location->items()->exists() || $location->itemRequests()->exists()) {
            abort(409, 'Lokasi masih digunakan oleh barang atau permintaan.');
        }

        $location->delete();

        return response()->noContent();
    }
}
