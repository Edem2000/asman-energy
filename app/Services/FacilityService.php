<?php

namespace App\Services;

use App\Models\Company\Company;
use App\Models\Facility\Facility;
use App\Models\Facility\FacilityState;
use App\Models\User\User;
use App\Utils\CodeGenerator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\UploadedFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FacilityService
{
    public function __construct(private CodeGenerator $codeGenerator){}

    private function scopedQueryForUser(User $user): Builder
    {
        $q = Facility::with('company')->where('state', '!=', FacilityState::Deleted);

        // суперадмин — видит всё
        if (!$user->hasRole('superadmin')) {
            $q->whereIn('company_id', $user->companyIds());
        }

        return $q;
    }

    public function getAllForCurrentUser(Request $request)
    {
        $user = $request->user();

        $perPage = $request->query('limit', 10);

        $query = $this->scopedQueryForUser($user);

        return $query->paginate($perPage);
    }

    public function getAll(): \Illuminate\Support\Collection
    {
        return Facility::with('users')->get();
    }

    public function getById(int $id): Facility
    {
        return Facility::with('company')->findOrFail($id);
    }

    public function create(array $data, User $creator): Facility
    {
        if (isset($data['photo']) && $data['photo'] instanceof UploadedFile) {
            $data['photo'] = $data['photo']->store('facilities', 'public');
        }

        $data['created_by'] = $creator->id;

        /** @var Company $company */
        $company = Company::findOrFail($data['company_id']);
        $data['code'] = $this->codeGenerator->generateUniqueCode([$company->name, $data['name']], Facility::class);

        return Facility::create($data);
    }

    public function update(Facility $facility, array $data): Facility
    {
        if (isset($data['photo']) && $data['photo'] instanceof UploadedFile) {
            if ($facility->photo) {
                Storage::disk('public')->delete($facility->photo);
            }
            $data['photo'] = $data['photo']->store('facilities', 'public');
        }

        $facility->update($data);
        return $facility;
    }

    public function delete(Facility $facility): void
    {
        $facility->state = FacilityState::Deleted;
        $facility->save();
    }
}

