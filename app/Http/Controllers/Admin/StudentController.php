<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\DeleteAllStudentsRequest;
use App\Http\Requests\Admin\DeleteStudentRequest;
use App\Http\Requests\Admin\StoreStudentRequest;
use App\Http\Requests\Admin\StudentIndexRequest;
use App\Http\Requests\Admin\UpdateStudentRequest;
use App\Models\College;
use App\Models\Department;
use App\Models\Semester;
use App\Models\Student;
use App\Services\AdminRosterService;
use App\Services\AuditLogger;
use App\Services\StudentAdminService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudentController extends Controller
{
    public function __construct(
        protected AuditLogger $auditLogger,
        protected AdminRosterService $roster,
        protected StudentAdminService $students,
    ) {}

    public function index(StudentIndexRequest $request): View
    {
        $items = $this->students->listForAdmin();
        $pendingDelete = $this->students->pendingDeleteConfirmation($request->confirmDeleteId());

        if ($pendingDelete !== null && ! $request->user()?->can('delete', $pendingDelete['student'])) {
            abort(403);
        }

        return view('admin.students.index', compact('items', 'pendingDelete'));
    }

    public function create(): View
    {
        return view('admin.students.form', [
            'item' => new Student,
            'colleges' => College::query()->orderBy('name_en')->get(),
            'departments' => Department::query()->orderBy('name_en')->get(),
            'semesters' => Semester::query()->orderBy('name_en')->get(),
        ]);
    }

    public function store(StoreStudentRequest $request): RedirectResponse
    {
        [, $restored] = $this->students->createOrRestore($request->validated(), $request->user());

        return redirect()->route('admin.students.index')->with(
            'ok',
            $restored ? __('admin.student_restored_on_create') : __('messages.saved')
        );
    }

    public function edit(Student $student): View
    {
        return view('admin.students.form', [
            'item' => $student,
            'colleges' => College::query()->orderBy('name_en')->get(),
            'departments' => Department::query()->orderBy('name_en')->get(),
            'semesters' => Semester::query()->orderBy('name_en')->get(),
        ]);
    }

    public function update(UpdateStudentRequest $request, Student $student): RedirectResponse
    {
        $this->students->update($student, $request->validated(), $request->user());

        return redirect()->route('admin.students.index')->with('ok', __('messages.saved'));
    }

    public function destroy(DeleteStudentRequest $request, Student $student): RedirectResponse
    {
        if (! $request->boolean('confirmed')) {
            return redirect()->route('admin.students.index', [
                'confirm_delete' => $student->id,
            ]);
        }

        $this->students->delete($student, $request->user());

        return redirect()->route('admin.students.index')->with('ok', __('messages.deleted'));
    }

    public function destroyAll(DeleteAllStudentsRequest $request): RedirectResponse
    {
        $count = $this->roster->softDeleteAllStudents();
        $this->auditLogger->log($request->user(), 'students.delete_all', null, ['count' => $count]);

        return redirect()->route('admin.students.index')->with('ok', __('admin.delete_all_students_done', ['count' => $count]));
    }

    public function restore(Request $request, int $id): RedirectResponse
    {
        $student = Student::onlyTrashed()->findOrFail($id);
        $this->authorize('restore', $student);
        $student->restore();
        $this->auditLogger->log($request->user(), 'student.restored', $student);

        return redirect()->route('admin.students.index')->with('ok', __('messages.restored'));
    }
}
