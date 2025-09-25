<?php

namespace App\Http\Controllers;

use App\Http\Requests\FacilityRequests\StoreFacilityRequest;
use App\Http\Requests\FacilityRequests\UpdateFacilityRequest;
use App\Http\Resources\FacilityResource;
use App\Models\Facility\Facility;
use App\Services\FacilityService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

class FacilityController extends Controller
{
    use AuthorizesRequests;

    public function __construct(private FacilityService $facilityService)
    {}

    public function index(Request $request)
    {
        return FacilityResource::collection($this->facilityService->getAllForCurrentUser($request));
    }

    public function store(StoreFacilityRequest $request)
    {
        if($request->user()->cannot('create', Facility::class)){
            abort(403);
        }
        return response()->json(
            new FacilityResource($this->facilityService->create($request->validated(), $request->user())),
            201
        );
    }

    public function show(Request $request, Facility $facility)
    {
        if($request->user()->cannot('view', Facility::class)){
            abort(403);
        }
        return new FacilityResource($this->facilityService->getById($facility->id));
    }

    public function update(UpdateFacilityRequest $request, Facility $facility)
    {
        if($request->user()->cannot('update', Facility::class)){
            abort(403);
        }

        return response()->json(
            new FacilityResource($this->facilityService->update($facility, $request->validated()))
        );
    }

    public function destroy(Request $request, Facility $facility)
    {
        if($request->user()->cannot('delete', Facility::class)){
            abort(403);
        }
        $this->facilityService->delete($facility);
        return response()->json(['message' => 'Facility deleted']);
    }
}
