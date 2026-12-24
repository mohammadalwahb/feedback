@extends('layouts.app')
@section('title', __('nav.students_without_feedback'))
@section('content')
    <div class="mb-6 flex flex-wrap items-end justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">{{ __('nav.students_without_feedback') }}</h1>
            <p class="mt-2 max-w-3xl text-sm text-slate-600">{{ __('reports.pending_students_intro') }}</p>
        </div>
        <a href="{{ route('admin.reports.pending-students.export', request()->query()) }}" class="admin-btn-primary">
            {{ __('reports.download_pending_students_excel') }}
        </a>
    </div>

    <form method="get" class="admin-filter-bar">
        <select id="pending-students-college" name="college_id" class="admin-input min-w-[10rem] !mt-0">
            <option value="">{{ __('fields.college') }}</option>
            @foreach($colleges as $c)
                <option value="{{ $c->id }}" @selected(($filters['college_id'] ?? null) == $c->id)>{{ $c->name_en }}</option>
            @endforeach
        </select>
        <select id="pending-students-department" name="department_id" class="admin-input min-w-[10rem] !mt-0">
            <option value="">{{ __('fields.department') }}</option>
            @foreach($departments as $d)
                <option value="{{ $d->id }}" @selected(($filters['department_id'] ?? null) == $d->id)>{{ $d->name_en }}</option>
            @endforeach
        </select>
        <select name="semester_id" class="admin-input min-w-[10rem] !mt-0">
            <option value="">{{ __('fields.semester') }}</option>
            @foreach($semesters as $s)
                <option value="{{ $s->id }}" @selected(($filters['semester_id'] ?? null) == $s->id)>{{ $s->name_en }}</option>
            @endforeach
        </select>
        <select name="form_version_id" class="admin-input min-w-[12rem] !mt-0">
            <option value="">{{ __('reports.pending_any_form') }}</option>
            @foreach($versions as $v)
                <option value="{{ $v->id }}" @selected(($filters['form_version_id'] ?? null) == $v->id)>
                    {{ $v->form?->title_en ?? ('Form #'.$v->feedback_form_id) }} v{{ $v->version_number }}
                </option>
            @endforeach
        </select>
        <input type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="{{ __('reports.pending_search') }}" class="admin-input min-w-[12rem] !mt-0">
        <button type="submit" class="admin-btn-primary shrink-0">{{ __('reports.apply_filter') }}</button>
    </form>

    <p class="mb-3 text-sm text-slate-600">{{ __('reports.pending_students_count', ['count' => $students->total()]) }}</p>

    <div class="overflow-x-auto admin-card">
        <table class="w-full text-left text-sm">
            <thead class="admin-table-head">
                <tr>
                    <th class="p-3">{{ __('fields.college') }}</th>
                    <th class="p-3">{{ __('fields.department') }}</th>
                    <th class="p-3">{{ __('fields.semester') }}</th>
                    <th class="p-3">{{ __('fields.english_name') }}</th>
                    <th class="p-3">{{ __('fields.email') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($students as $student)
                    <tr class="border-b">
                        <td class="p-3">{{ $student->college?->name_en }}</td>
                        <td class="p-3">{{ $student->department?->name_en }}</td>
                        <td class="p-3">{{ $student->semester?->name_en }}</td>
                        <td class="p-3">{{ $student->english_name }}</td>
                        <td class="p-3">{{ $student->email }}</td>
                    </tr>
                @empty
                    <tr>
                        <td class="p-4 text-slate-500" colspan="5">{{ __('reports.pending_students_empty') }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $students->links() }}</div>

    @push('scripts')
        @include('partials.admin-college-department-filter', [
            'departments' => $departments,
            'collegeElementId' => 'pending-students-college',
            'departmentElementId' => 'pending-students-department',
            'selectedDepartmentId' => $filters['department_id'] ?? null,
        ])
    @endpush
@endsection
