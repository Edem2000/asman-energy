<?php
namespace App\Models\Traits;

use App\Models\MediaLink\MediaLink;

trait HasMedia
{
    public function mediaLinks() {
        return $this->morphMany(MediaLink::class, 'linkable')->orderBy('position');
    }

    public function mediaByRole(string $role) {
        return $this->mediaLinks()->where('role', $role);
    }
}
