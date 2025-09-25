<?php

namespace App\Services;

use App\Http\Requests\MediaRequests\MediaIndexRequest;
use App\Models\Media\Media;
use App\Models\User\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MediaService
{
    public function paginateForIndex(MediaIndexRequest $request): LengthAwarePaginator
    {
        $user       = $request->user();
        $v          = $request->validated();

        $reportId   = $v['report_id']   ?? null;
        $facilityId = $v['facility_id'] ?? null;
        $companyId  = $v['company_id']  ?? null;
        $mime       = $v['mime']        ?? null;

        $sortBy     = $v['sort_by']     ?? 'created_at';
        $sortDir    = $v['sort_dir']    ?? 'desc';
        $perPage    = $v['per_page']    ?? 25;

        $q = Media::query();

        // --- приоритетные фильтры ---
        if ($reportId) {
            $q->where('report_id', (int)$reportId);
        } elseif ($facilityId) {
            $q->where('facility_id', (int)$facilityId);
        } elseif ($companyId) {
            if($user->hasRole('superadmin') || in_array($companyId, $user->companyIds())){
                $q->where('company_id', (int)$companyId);
            }
            else {
                $q->whereIn('company_id', $user->companyIds());
            }
        } else {
            // без параметров — ограничиваем по своей компании (кроме супер-админа)
            if (!$user->hasRole('superadmin')) {
                $q->whereIn('company_id', $user->companyIds());
            }
        }

        // --- фильтр по MIME ---
        if ($mime) {
            $mime = trim($mime);
            if (str_ends_with($mime, '/*')) {
                $prefix = substr($mime, 0, -1); // 'image/'
                $q->where('mime', 'like', $prefix.'%');
            } elseif (str_ends_with($mime, '/')) {
                $q->where('mime', 'like', $mime.'%');
            } else {
                $q->where('mime', $mime);
            }
        }

        // --- сортировка ---
        if (!in_array($sortBy, ['created_at', 'size'], true)) {
            $sortBy = 'created_at';
        }
        if (!in_array($sortDir, ['asc', 'desc'], true)) {
            $sortDir = 'desc';
        }

        if ($sortBy === 'size') {
            $q->orderBy('size', $sortDir)->orderBy('id', 'desc');
        } else {
            $q->orderBy('created_at', $sortDir)->orderBy('id', 'desc');
        }

        return $q->paginate((int)$perPage);
    }

    public function uploadTemporary(UploadedFile $file, User $user, string $disk='public'): Media {
        $ext  = $file->getClientOriginalExtension() ?: $file->extension();
        $ym   = now()->format('Y/m');
        $name = (string) Str::uuid();
        $path = "media/temp/user-{$user->id}/{$ym}/{$name}".($ext ? ".{$ext}" : '');
        Storage::disk($disk)->put($path, file_get_contents($file->getRealPath()));

        return Media::create([
            'user_id'        => $user->id,
            'company_id'     => null,
            'report_id'      => null,
            'facility_id'    => null,
            'disk'           => $disk,
            'path'           => $path,
            'original_name'  => $file->getClientOriginalName(),
            'mime'           => $file->getClientMimeType(),
            'size'           => $file->getSize(),
            'checksum'       => @hash_file('sha256', $file->getRealPath()) ?: null,
            'meta'           => null,
            'is_attached'    => false,
            'attached_at'    => null,
            'expires_at'     => now()->addHours(48),
        ]);
    }

    public function attachMediaToReport(Report $report, array $mediaIds): void
    {
        $companyId = $report->facility->company_id;

        $medias = Media::query()
            ->whereIn('id', $mediaIds)
            ->whereNull('report_id')
            ->where('is_attached', false)
            ->lockForUpdate()
            ->get();

        if (count($medias) !== count($mediaIds)) {
            throw new \RuntimeException('Some media are not attachable');
        }

        foreach ($medias as $m) {
            // move file
            $ext = pathinfo($m->path, PATHINFO_EXTENSION);
            $ym  = now()->format('Y/m');
            $new = "media/{$companyId}/reports/{$report->id}/{$ym}/".Str::uuid().($ext ? ".{$ext}" : '');

            Storage::disk($m->disk)->move($m->path, $new);

            $m->update([
                'path'         => $new,
                'report_id'    => $report->id,
                'facility_id'  => $report->facility_id,
                'company_id'   => $companyId,
                'is_attached'  => true,
                'attached_at'  => now(),
                'expires_at'   => null,
            ]);
        }
    }

    /**
     * @throws AuthorizationException
     */
    public function show(Media $media, User $user): Media
    {
        if (!$user->hasRole('superadmin') && in_array($media->company_id, $user->companyIds())) {
            throw new AuthorizationException();
        }
        return $media;
    }

    public function delete(Media $media): void
    {
        Storage::disk($media->disk)->delete($media->path);
        $media->delete();
    }
}

