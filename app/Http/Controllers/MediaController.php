<?php

namespace App\Http\Controllers;

use App\Http\Requests\MediaRequests\MediaIndexRequest;
use App\Http\Requests\MediaRequests\MediaStoreRequest;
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

    public function store(MediaStoreRequest $request)
    {
        $user = $request->user();

        $media = $this->service->uploadTemporary(
            file: $request->file('file'),
            user: $user,
            disk: $request->input('disk','public'),
        );

        return new MediaResource($media);
    }

    public function show(Media $media, Request $request)
    {
        $user = $request->user();

        $this->service->show($media, $user);
        return new MediaResource($this->service->show($media, $user));
    }

    public function destroy(Report $report, Media $media)
    {
        $this->service->delete($media);
        return response()->noContent();
    }
}
