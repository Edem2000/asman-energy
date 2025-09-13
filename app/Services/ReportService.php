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

class ReportService
{
    public function __construct(private readonly MediaService $mediaService) {}

    public function generateCode(int $companyId, int $facilityId): string
    {
        $ym = now()->format('Ym');
        $seq = (int) Report::query()
                ->where('company_id',$companyId)
                ->where('facility_id',$facilityId)
                ->where('code','like', "%-$ym-%")
                ->count() + 1;

        return sprintf('RPT-%d-%s-%03d', $facilityId, $ym, $seq);
    }

    public function paginate(User $user, array $params): LengthAwarePaginator
    {
        $q = Report::query();

        if (!$user->hasRole('superadmin')) {
            $q->ofCompany($user->company_id);
        } elseif (!empty($params['company_id'])) {
            $q->ofCompany((int)$params['company_id']);
        }

        if (!empty($params['facility_id'])) $q->where('facility_id',(int)$params['facility_id']);
        if (!empty($params['type']))        $q->where('type',$params['type']);
        if (!empty($params['state']))       $q->where('state',$params['state']);
        if (!empty($params['date_from']))   $q->where('reported_at','>=',$params['date_from']);
        if (!empty($params['date_to']))     $q->where('reported_at','<=',$params['date_to']);
        if (!empty($params['search'])) {
            $s = trim($params['search']);
            $q->where(fn($w)=>$w->where('code','like',"%$s%")->orWhere('title','like',"%$s%"));
        }

        $sortBy  = in_array($params['sort_by'] ?? '', ['reported_at','created_at','media_count']) ? $params['sort_by'] : 'reported_at';
        $sortDir = in_array($params['sort_dir'] ?? '', ['asc','desc']) ? $params['sort_dir'] : 'desc';
        $q->orderBy($sortBy,$sortDir)->orderBy('id','desc');

        return $q->paginate((int)($params['per_page'] ?? 25));
    }

    public function create(User $author, array $data): Report
    {
        return DB::transaction(function () use ($author, $data) {
            $facility  = Facility::query()->findOrFail((int)$data['facility_id']);
            $companyId = $facility->company_id;

            if (!$author->hasRole('superadmin') && $author->company_id !== $companyId) {
                abort(403, 'Forbidden: other company');
            }

            // 1) создаём базу отчёта
            $report = Report::query()->create([
                'company_id'   => $companyId,
                'facility_id'  => $facility->id,
                'author_id'    => $author->id,
                'reviewer_id'  => null,
                'code'         => $this->generateCode($companyId, $facility->id),
                'type'         => $data['type'],
                'state'        => 'draft',
                'reported_at'  => $data['reported_at'],
                'title'        => $data['title'] ?? null,
                'summary'      => $data['summary'] ?? null,
                'payload'      => $data['payload'] ?? null,
                'media_count'  => 0,
            ]);

            // 2) привяжем "прочие" вложения (если прислали)
            if (!empty($data['media_ids'])) {
                $this->mediaService->attachMediaToReport($report, $data['media_ids']);
                $report->update(['media_count' => $report->media()->count()]);
            }

            // 3) типовые обязательные роли
            $roles = $data['media_roles'] ?? [];

            switch ($report->type) {
                case 'goqi':
                    $ids = [
                        $roles['image_media_id'],
                        $roles['video1_media_id'],
                        $roles['video2_media_id'],
                        $roles['csv_media_id'],
                    ];
                    // убедимся, что эти media принадлежат той же компании и ещё не были привязаны
                    $this->mediaService->attachMediaToReport($report, $ids);
                    $goqi = GoqiReport::query()->create([
                        'report_id'       => $report->id,
                        'image_media_id'  => $roles['image_media_id'],
                        'video1_media_id' => $roles['video1_media_id'],
                        'video2_media_id' => $roles['video2_media_id'],
                        'csv_media_id'    => $roles['csv_media_id'],
                        // output_pdf_media_id добавим после генерации
                        'rows_count'      => 0,
                        'score'           => null,
                    ]);
                    $report->update(['media_count' => $report->media()->count()]);
                    break;

                case 'eyecsite':
                    $ids = [
                        $roles['photo_media_id'],
                        $roles['video_media_id'],
                        $roles['docx_media_id'],
                        $roles['xlsx_media_id'],
                    ];
                    $this->mediaService->attachMediaToReport($report, $ids);
                    EyecsiteReport::query()->create([
                        'report_id'      => $report->id,
                        'photo_media_id' => $roles['photo_media_id'],
                        'video_media_id' => $roles['video_media_id'],
                        'docx_media_id'  => $roles['docx_media_id'],
                        'xlsx_media_id'  => $roles['xlsx_media_id'],
                        'score'          => null,
                        'metrics'        => null,
                    ]);
                    $report->update(['media_count' => $report->media()->count()]);
                    break;

                case 'ldar':
                    // у LDAR нет обязательных ролей файлов по ТЗ; сохраняем структуру 1:1
                    $ldar = $data['ldar'] ?? [];
                    LdarReport::query()->create([
                        'report_id'            => $report->id,
                        'leaks_found'          => (int)($ldar['leaks_found'] ?? 0),
                        'leaks_fixed'          => (int)($ldar['leaks_fixed'] ?? 0),
                        'total_cost'           => $ldar['total_cost'] ?? null,
                        'work_date'            => $ldar['work_date'] ?? null,
                        'next_inspection_date' => $ldar['next_inspection_date'] ?? null,
                        'contractor'           => $ldar['contractor'] ?? null,
                        'technicians'          => $ldar['technicians'] ?? null,
                        'materials_used'       => $ldar['materials_used'] ?? null,
                        'notes'                => $ldar['notes'] ?? null,
                    ]);
                    break;
            }

            return $report->fresh();
        });
    }
}

