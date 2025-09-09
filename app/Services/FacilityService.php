<?php

namespace App\Services;

use App\Models\Company\Company;
use App\Models\Facility\Facility;
use App\Models\Facility\FacilityState;
use App\Models\User\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\UploadedFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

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
        if (!$creator->hasRole('superadmin')) {
            $data['company_id'] = $creator->company_id;
        }
        $data['created_by'] = $creator->id;

        /** @var Company $company */
        $company = Company::findOrFail($data['company_id']);
        $data['code'] = $this->generateUniqueCode($company->name, $data['name']);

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

    private function getFirstLetters(string $text): string
    {
        $slug = Str::slug($text, ' ');
        $parts = array_values(array_filter(explode(' ', strtoupper($slug))));
        if (count($parts) >= 2) {
            return substr($parts[0], 0, 1) . substr($parts[1], 0, 1);
        }

        $first = $parts[0] ?? 'X'; // подстраховка, если пустая строка
        return str_repeat(substr($first, 0, 1), 2);
    }

    private function generateFacilityCode(string $companyName, string $facilityName): string
    {
        $companyLetters  = $this->getFirstLetters($companyName);
        $facilityLetters = $this->getFirstLetters($facilityName);
        $random = random_int(100, 999);
        $month  = now()->format('m');
        $year   = now()->format('Y');

        return "{$companyLetters}-{$facilityLetters}-{$random}-{$month}-{$year}";
    }

    private function generateUniqueCode(string $companyName, string $facilityName): string
    {
        for ($i = 0; $i < 5; $i++) {
            $code = $this->generateFacilityCode($companyName, $facilityName);
            if (!Facility::where('code', $code)->exists()) {
                return $code;
            }
        }
        // если прям очень не повезло — добавим ещё 2 цифры
        $base = $this->generateFacilityCode($companyName, $facilityName);
        $suffix = random_int(10, 99);
        return "{$base}{$suffix}";
    }
}

