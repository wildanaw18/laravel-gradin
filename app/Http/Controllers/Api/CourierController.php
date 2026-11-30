<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\IndexCourierRequest;
use App\Http\Requests\StoreCourierRequest;
use App\Http\Requests\UpdateCourierRequest;
use App\Http\Resources\CourierResource;
use App\Models\Courier;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CourierController extends Controller
{
    /**
     * Display a paginated listing of couriers.
     *
     * Supports:
     * - Default sorting by name (asc), or override by registered_at/created_at
     * - Multi-word search (?search=budi+agung -> matches "Budiono Hadi Agung")
     * - Level filtering (?level=2,3 or ?level[]=2&level[]=3)
     * - Configurable pagination (?per_page=15)
     */
    public function index(IndexCourierRequest $request): AnonymousResourceCollection
    {
        $validated = $request->validated();

        $sortField = $validated['sort'] ?? 'name';
        $defaultDirection = $sortField === 'name' ? 'asc' : 'desc';
        $direction = $validated['direction'] ?? $defaultDirection;
        $perPage = (int) ($validated['per_page'] ?? 15);

        $levels = array_map('intval', $validated['level'] ?? []);

        $couriers = Courier::query()
            ->search($validated['search'] ?? null)
            ->filterByLevels($levels)
            ->orderBy($sortField, $direction)
            ->orderBy('id', 'asc')
            ->paginate($perPage)
            ->withQueryString();

        return CourierResource::collection($couriers);
    }

    /**
     * Store a newly created courier in storage.
     */
    public function store(StoreCourierRequest $request): JsonResponse
    {
        $courier = Courier::create($request->validated());

        return (new CourierResource($courier))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Display all attributes of the specified courier.
     */
    public function show(Courier $courier): CourierResource
    {
        return new CourierResource($courier);
    }

    /**
     * Update the specified courier in storage.
     */
    public function update(UpdateCourierRequest $request, Courier $courier): CourierResource
    {
        $courier->update($request->validated());

        return new CourierResource($courier->fresh());
    }

    /**
     * Remove the specified courier from storage.
     */
    public function destroy(Courier $courier): JsonResponse
    {
        $courier->delete();

        return response()->json([
            'message' => 'Courier deleted successfully.',
        ]);
    }
}
