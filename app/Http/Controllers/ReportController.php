<?php
namespace App\Http\Controllers\Reports;

use App\Http\Controllers\Controller;
use App\Http\Requests\Reports\ReportIndexRequest;
use App\Http\Requests\Reports\StoreReportRequest;
use App\Http\Resources\Reports\ReportResource;
use App\Models\Report;
use App\Services\Reports\ReportService;

class ReportController extends Controller
{
    public function __construct(private readonly ReportService $service) {}

    // GET /api/reports
    public function index(ReportIndexRequest $request)
    {
        return ReportResource::collection(
            $this->service->paginate($request->user(), $request->validated())
        );
    }

    // GET /api/reports/{report}
    public function show(Report $report)
    {
        // подгружаем нужное расширение по типу
        $report->load(match ($report->type) {
            'goqi'     => ['goqi'],
            'eyecsite' => ['eyecsite'],
            'ldar'     => ['ldar'],
            default    => [],
        });

        return new ReportResource($report);
    }

    // POST /api/reports
    public function store(StoreReportRequest $request)
    {
        $report = $this->service->create($request->user(), $request->validated());

        // вернуть с расширением
        $report->load(match ($report->type) {
            'goqi'     => ['goqi'],
            'eyecsite' => ['eyecsite'],
            'ldar'     => ['ldar'],
            default    => [],
        });

        return new ReportResource($report);
    }
}
