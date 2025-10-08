<?php

namespace App\Services;

use App\Models\Company\Company;
use App\Models\Facility\Facility;
use App\Models\Unit\Unit;
use App\Models\Unit\UnitState;
use App\Models\User\User;
use App\Utils\CodeGenerator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\UploadedFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class UnitService
{
    public function __construct(private CodeGenerator $codeGenerator){}

    private function scopedQueryForUser(User $user): Builder
    {
        $q = Unit::with('company')->where('status', '!=', UnitState::Deleted);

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
        return Unit::with('users')->get();
    }

    public function getById(int $id): Unit
    {
        return Unit::with('company')->findOrFail($id);
    }

    public function create(array $data, User $creator): Unit
    {
        if (isset($data['photo']) && $data['photo'] instanceof UploadedFile) {
            $data['photo'] = $data['photo']->store('units', 'public');
        }

        $data['created_by'] = $creator->id;
        $data['state'] = UnitState::Active;

        /** @var Company $company */
        $company = Company::findOrFail($data['company_id']);
        /** @var Facility $facility */
        $facility = Facility::findOrFail($data['facility_id']);

        $data['code'] = $this->codeGenerator->generateUniqueCode([$company->name, $facility->name, $data['name']], Unit::class);

        return Unit::create($data);
    }

    public function update(Unit $unit, array $data): Unit
    {
        if (isset($data['photo']) && $data['photo'] instanceof UploadedFile) {
            if ($unit->photo) {
                Storage::disk('public')->delete($unit->photo);
            }
            $data['photo'] = $data['photo']->store('units', 'public');
        }
        unset($data['code']);

        $unit->update($data);
        return $unit;
    }

    public function delete(Unit $unit): void
    {
        $unit->status = UnitState::Deleted;
        $unit->deleted_at = date('Y-m-d H:i:s');
        $unit->save();
    }
}

