<?php
namespace App\Policies;


use App\Models\Media\Media;
use App\Models\User\User;

class MediaPolicy
{
    public function view(User $u, Media $m): bool {
        return $u->hasRole('superadmin') || $u->company_id === $m->company_id;
    }

    public function upload(User $u): bool {
        return $u->hasAnyRole(['superadmin','admin','operator']);
    }

    public function delete(User $u, Media $m): bool {
        return $u->hasAnyRole(['superadmin','admin']) && $u->company_id === $m->company_id;
    }
}
