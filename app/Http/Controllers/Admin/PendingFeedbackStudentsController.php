<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PendingFeedbackStudentsRequest;
use App\Models\College;
use App\Models\Department;
use App\Models\FeedbackFormVersion;
use App\Models\Semester;
use App\Services\PendingFeedbackStudentsService;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PendingFeedbackStudentsController extends Controller
{
    public function __construct(
        protected PendingFeedbackStudentsService $pendingStudents
    ) {}

    public function index(PendingFeedbackStudentsRequest $request): View
    {
        $filters = $request->filters();
        $students = $this->pendingStudents->paginate($filters);

        return view('admin.reports.pending-students', [
            'students' => $students,
            'filters' => $filters,
            'colleges' => College::query()->orderBy('name_en')->get(),
            'departments' => Department::query()->orderBy('name_en')->get(),
            'semesters' => Semester::query()->orderBy('name_en')->get(),
            'versions' => FeedbackFormVersion::query()->with('form')->orderByDesc('id')->limit(50)->get(),
        ]);
    }

    public function export(PendingFeedbackStudentsRequest $request): StreamedResponse
    {
        return $this->pendingStudents->streamExcel($request->filters());
    }
}
