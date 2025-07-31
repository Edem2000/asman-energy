<?php

namespace App\Http\Controllers;

use App\Http\Requests\CompanyRequests\StoreCompanyRequest;
use App\Http\Requests\CompanyRequests\UpdateCompanyRequest;
use App\Http\Resources\CompanyResource;
use App\Models\Company\Company;
use App\Services\CompanyService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

class CompanyController extends Controller
{
    use AuthorizesRequests;

    public function __construct(private CompanyService $companyService)
    {}

    public function index(Request $request)
    {
        return CompanyResource::collection($this->companyService->getAllForCurrentUser($request));
    }

    public function store(StoreCompanyRequest $request)
    {
        return response()->json(
            new CompanyResource($this->companyService->create($request->validated(), $request->user())),
            201
        );
    }

    public function show(Company $company)
    {
        return new CompanyResource($this->companyService->getById($company->id));
    }

    public function update(UpdateCompanyRequest $request, Company $company)
    {
        return response()->json(
            new CompanyResource($this->companyService->update($company, $request->validated()))
        );
    }

    public function destroy(Company $company)
    {
        $this->companyService->delete($company);
        return response()->json(['message' => 'Company deleted']);
    }
}
