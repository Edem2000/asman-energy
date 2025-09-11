<?php

namespace App\Http\Controllers;

use App\Http\Requests\Media\MediaIndexRequest;
use App\Http\Requests\Media\MediaStoreRequest;
use App\Http\Resources\MediaResource;
use App\Models\Media\Media;
use App\Services\MediaService;
use Illuminate\Http\Request;

class MediaController extends Controller
{
    public function __construct(private readonly MediaService $service) {}

    public function index(MediaIndexRequest $request)
    {
        return MediaResource::collection(
            $this->service->paginateForIndex($request)
        );
    }

    public function store(MediaStoreRequest $r)
    {
        $user = $r->user();
        // разрешаем всем ролям с правом загрузки временных файлов (admin/operator/superadmin)
        $this->authorize('upload', Media::class);

        $media = $this->service->uploadTemporary(
            file: $r->file('file'),
            user: $user,
            disk: $r->input('disk','public'),
        );

        return new MediaResource($media);
    }

    public function destroy(Report $report, Media $media)
    {
        // защищаемся: файл должен принадлежать этому отчёту
        abort_unless($media->report_id === $report->id, 404);

        $this->authorize('view', $report);
        $this->authorize('delete', $media);

        $this->service->delete($media);
        return response()->noContent();
    }
}
