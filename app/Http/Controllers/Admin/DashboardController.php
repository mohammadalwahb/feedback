<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\DeleteAllFeedbackSubmissionsRequest;
use App\Repositories\ReportRepository;
use App\Services\FeedbackMaintenanceService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        protected ReportRepository $reports,
        protected FeedbackMaintenanceService $maintenance,
    ) {}

    public function __invoke(): View
    {
        $participation = $this->reports->participationRatio();
        $staffProgress = $this->reports->staffEvaluationProgress();
        $totalSubmissions = $this->maintenance->totalSubmissions();
        $totalDrafts = $this->maintenance->totalDrafts();
        $totalStudents = $this->maintenance->totalStudents();

        return view('admin.dashboard', compact(
            'participation',
            'staffProgress',
            'totalSubmissions',
            'totalDrafts',
            'totalStudents',
        ));
    }

    public function destroyAllSubmissions(DeleteAllFeedbackSubmissionsRequest $request): RedirectResponse
    {
        $deleted = $this->maintenance->deleteAllSubmissions($request->user());

        return redirect()
            ->route('admin.dashboard')
            ->with('ok', __('admin.delete_all_feedback_done', ['count' => $deleted]));
    }
}
