@extends('layouts.app')
@section('title', __('nav.students'))
@section('content')
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-2xl font-bold tracking-tight text-slate-900">{{ __('nav.students') }}</h1>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.students.create') }}" class="admin-btn-primary">{{ __('admin.add') }}</a>
            <button type="button"
                class="inline-flex items-center gap-1 rounded-2xl border-2 border-rose-200 bg-rose-50 px-4 py-2 text-sm font-semibold text-rose-800 shadow-sm transition hover:bg-rose-100"
                onclick="window.submitAdminDeleteAll('delete-all-students-form','delete-all-students-confirmation','DELETE ALL')">{{ __('admin.delete_all_students') }}</button>
        </div>
    </div>
    <form id="delete-all-students-form" action="{{ route('admin.students.delete-all') }}" method="post" class="hidden">
        @csrf
        <input type="hidden" name="confirmation" id="delete-all-students-confirmation" value="">
    </form>
    <div class="overflow-x-auto admin-card">
        <table class="w-full text-left text-sm" id="tbl">
            <thead class="admin-table-head">
                <tr><th class="p-3">{{ __('fields.email') }}</th><th class="p-3">{{ __('fields.name_en') }}</th><th class="p-3">{{ __('fields.college') }}</th><th class="p-3">{{ __('fields.department') }}</th><th class="p-3">{{ __('fields.semester') }}</th><th class="p-3"></th></tr>
            </thead>
            <tbody>
                @foreach($items as $s)
                    <tr class="border-b">
                        <td class="p-3">{{ $s->email }}</td>
                        <td class="p-3">{{ $s->english_name }}</td>
                        <td class="p-3">{{ $s->college?->name_en }}</td>
                        <td class="p-3">{{ $s->department?->name_en }}</td>
                        <td class="p-3">{{ $s->semester?->name_en }}</td>
                        <td class="p-3 text-right whitespace-nowrap">
                            <a href="{{ route('admin.students.edit', $s) }}" class="text-indigo-600">{{ __('admin.edit') }}</a>
                            <form action="{{ route('admin.students.destroy', $s) }}" method="post" class="inline" onsubmit="return window.confirmStudentDelete(this, {{ (int) $s->feedback_submissions_count }}, @json(implode(', ', $s->unique_submission_dates ?? [])))">
                                @csrf @method('DELETE')
                                <input type="hidden" name="confirmed" value="0">
                                <button type="submit" class="text-red-600">{{ __('admin.delete') }}</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @push('scripts')
        <script>
            window.confirmStudentDelete ??= function (form, submissionCount, submissionDates) {
                const message = submissionCount > 0
                    ? @json(__('admin.student_has_feedback_prompt'))
                        .replace(':count', String(submissionCount))
                        .replace(':dates', submissionDates)
                    : @json(__('admin.student_permanent_delete_prompt'));

                if (! confirm(message)) {
                    return false;
                }

                form.querySelector('input[name="confirmed"]').value = '1';
                return true;
            };
            window.submitAdminDeleteAll ??= function (formId, inputId, phrase) {
                const typed = prompt(@json(__('admin.delete_all_prompt')));
                if (typed !== phrase) {
                    if (typed !== null) alert(@json(__('admin.delete_all_mismatch')));
                    return;
                }
                document.getElementById(inputId).value = typed;
                document.getElementById(formId).submit();
            };
            document.addEventListener('DOMContentLoaded', () => { window.initAdminDataTable('#tbl'); });
        </script>
    @endpush
@endsection
