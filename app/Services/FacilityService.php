<?php

namespace App\Services;

use App\Models\Facility\Facility;
use App\Models\Facility\FacilityState;
use App\Models\User\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FacilityService
{
    private function scopedQueryForUser(User $user): Builder
    {
        $q = Facility::with('company')->where('state', '!=', FacilityState::Deleted);

        // суперадмин — видит всё
        if ($user->hasRole('superadmin')) {
            return $q;
        }

        // админ/оператор — только свою компанию
        if ($user->company_id) {
            $q->where('company_id', $user->company_id);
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

    public function delete(Facility $company): void
    {
        $company->state = FacilityState::Deleted;
        $company->save();
    }
}

