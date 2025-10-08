<?php

namespace App\Http\Controllers;

use App\Http\Requests\UnitRequests\StoreUnitRequest;
use App\Http\Requests\UnitRequests\UpdateUnitRequest;
use App\Http\Resources\UnitResource;
use App\Models\Unit\Unit;
use App\Services\UnitService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

class UnitController extends Controller
{
    use AuthorizesRequests;

    public function __construct(private UnitService $unitService)
    {}

    public function index(Request $request)
    {
        return UnitResource::collection($this->unitService->getAllForCurrentUser($request));
    }

    public function store(StoreUnitRequest $request)
    {
        if($request->user()->cannot('create', Unit::class)){
            abort(403);
        }
        return response()->json(
            new UnitResource($this->unitService->create($request->validated(), $request->user())),
            201
        );
    }

    public function show(Request $request, Unit $unit)
    {
        $this->authorize('view', $unit);
        return new UnitResource($this->unitService->getById($unit->id));
    }

    public function update(UpdateUnitRequest $request, Unit $unit)
    {
        $this->authorize('update', $unit);

        return response()->json(
            new UnitResource($this->unitService->update($unit, $request->validated()))
        );
    }

    public function destroy(Request $request, Unit $unit)
    {
        $this->authorize('delete', $unit);
        $this->unitService->delete($unit);
        return response()->json(['message' => 'Unit deleted']);
    }
}
