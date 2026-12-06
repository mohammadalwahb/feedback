@extends('layouts.app')

@section('title', __('nav.dashboard'))

@section('content')
    <div class="mb-8 flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
        <div>
            <h1 class="flex items-center gap-3 text-2xl font-bold tracking-tight text-slate-900 md:text-3xl">
                <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-gradient-to-br from-violet-500 to-indigo-600 text-white shadow-lg shadow-indigo-300/40">
                    <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" /></svg>
                </span>
                {{ __('nav.dashboard') }}
            </h1>
            <p class="mt-2 text-sm text-slate-600">{{ __('reports.participation_title') }}</p>
        </div>
    </div>

    <div class="grid gap-6 md:grid-cols-4">
        <div class="admin-stat-tile">
            <p class="flex items-center gap-2 text-sm font-medium text-slate-500">
                <svg class="h-5 w-5 text-violet-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" /></svg>
                {{ __('reports.total_feedback_submissions') }}
            </p>
            <p class="mt-3 text-3xl font-bold tabular-nums text-violet-700">{{ $totalSubmissions }}</p>
            @if($totalDrafts > 0)
                <p class="mt-1 text-xs text-slate-500">{{ __('reports.total_feedback_drafts', ['count' => $totalDrafts]) }}</p>
            @endif
        </div>
        <div class="admin-stat-tile">
            <p class="flex items-center gap-2 text-sm font-medium text-slate-500">
                <svg class="h-5 w-5 text-indigo-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.813-2.387M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" /></svg>
                {{ __('reports.eligible_students') }}
            </p>
            <p class="mt-3 text-3xl font-bold tabular-nums text-indigo-700">{{ $participation['eligible'] }}</p>
        </div>
        <div class="admin-stat-tile">
            <p class="flex items-center gap-2 text-sm font-medium text-slate-500">
                <svg class="h-5 w-5 text-emerald-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                {{ __('reports.submitted_students') }}
            </p>
            <p class="mt-3 text-3xl font-bold tabular-nums text-emerald-700">{{ $participation['submitted'] }}</p>
        </div>
        <div class="admin-stat-tile">
            <p class="flex items-center gap-2 text-sm font-medium text-slate-500">
                <svg class="h-5 w-5 text-amber-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" /></svg>
                {{ __('reports.participation_ratio') }}
            </p>
            <p class="mt-3 text-3xl font-bold tabular-nums text-amber-700">{{ number_format($participation['ratio'] * 100, 1) }}%</p>
        </div>
    </div>

    <div class="mt-6 grid gap-6 md:grid-cols-2">
        <div class="admin-stat-tile">
            <p class="flex items-center gap-2 text-sm font-medium text-slate-500">
                <svg class="h-5 w-5 text-indigo-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.75a6 6 0 100 12 6 6 0 000-12zm0-3a9 9 0 100 18 9 9 0 000-18z" /></svg>
                {{ __('reports.staff_to_evaluate') }}
            </p>
            <p class="mt-3 text-3xl font-bold tabular-nums text-indigo-700">{{ $staffProgress['total'] }}</p>
        </div>
        <div class="admin-stat-tile">
            <p class="flex items-center gap-2 text-sm font-medium text-slate-500">
                <svg class="h-5 w-5 text-emerald-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m6 2.25a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                {{ __('reports.staff_evaluated') }}
            </p>
            <p class="mt-3 text-3xl font-bold tabular-nums text-emerald-700">{{ $staffProgress['evaluated'] }}</p>
        </div>
    </div>

    <div class="mt-10 rounded-2xl border border-rose-200 bg-rose-50/60 p-6 shadow-sm">
        <h2 class="text-lg font-semibold text-rose-900">{{ __('admin.new_academic_year_title') }}</h2>
        <p class="mt-2 max-w-3xl text-sm text-rose-800/90">{{ __('admin.new_academic_year_help') }}</p>

        <div class="mt-5 grid gap-4 sm:grid-cols-2">
            <div class="rounded-xl border border-white/80 bg-white/80 p-4">
                <p class="text-sm font-medium text-slate-600">{{ __('reports.total_feedback_submissions') }}</p>
                <p class="mt-1 text-2xl font-bold tabular-nums text-slate-900">{{ $totalSubmissions }}</p>
                <form id="delete-all-feedback-form" action="{{ route('admin.feedback.submissions.delete-all') }}" method="post" class="mt-4">
                    @csrf
                    <input type="hidden" name="confirmation" id="delete-all-feedback-confirmation" value="">
                    <button type="button"
                        class="inline-flex items-center gap-1 rounded-2xl border-2 border-rose-300 bg-rose-100 px-4 py-2 text-sm font-semibold text-rose-900 shadow-sm transition hover:bg-rose-200"
                        onclick="window.submitAdminDeleteAll('delete-all-feedback-form','delete-all-feedback-confirmation','DELETE RESPONSES')">
                        {{ __('admin.delete_all_feedback') }}
                    </button>
                </form>
                <p class="mt-2 text-xs text-slate-500">{{ __('admin.delete_all_feedback_keeps_staff') }}</p>
            </div>

            <div class="rounded-xl border border-white/80 bg-white/80 p-4">
                <p class="text-sm font-medium text-slate-600">{{ __('admin.registered_students') }}</p>
                <p class="mt-1 text-2xl font-bold tabular-nums text-slate-900">{{ $totalStudents }}</p>
                <form id="delete-all-students-form" action="{{ route('admin.students.delete-all') }}" method="post" class="mt-4">
                    @csrf
                    <input type="hidden" name="confirmation" id="delete-all-students-confirmation" value="">
                    <button type="button"
                        class="inline-flex items-center gap-1 rounded-2xl border-2 border-rose-300 bg-rose-100 px-4 py-2 text-sm font-semibold text-rose-900 shadow-sm transition hover:bg-rose-200"
                        onclick="window.submitAdminDeleteAll('delete-all-students-form','delete-all-students-confirmation','DELETE ALL')">
                        {{ __('admin.delete_all_students') }}
                    </button>
                </form>
                <p class="mt-2 text-xs text-slate-500">{{ __('admin.delete_all_students_year_help') }}</p>
            </div>
        </div>
    </div>

    <div class="mt-10 flex flex-wrap items-center gap-4">
        <a href="{{ route('admin.reports.participation') }}" class="admin-btn-primary">
            <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" /></svg>
            {{ __('reports.detail_filters') }}
        </a>
        <a href="{{ route('admin.import.students') }}" class="inline-flex items-center gap-2 rounded-2xl border border-indigo-200 bg-white px-4 py-2 text-sm font-semibold text-indigo-800 shadow-sm transition hover:bg-indigo-50">
            {{ __('nav.import_students') }}
        </a>
    </div>

    @push('scripts')
        <script>
            window.submitAdminDeleteAll ??= function (formId, inputId, phrase) {
                const prompts = {
                    'DELETE ALL': @json(__('admin.delete_all_prompt')),
                    'DELETE RESPONSES': @json(__('admin.delete_all_feedback_prompt')),
                };
                const typed = prompt(prompts[phrase] || @json(__('admin.delete_all_prompt')));
                if (typed !== phrase) {
                    if (typed !== null) alert(@json(__('admin.delete_all_mismatch')));
                    return;
                }
                document.getElementById(inputId).value = typed;
                document.getElementById(formId).submit();
            };
        </script>
    @endpush
@endsection
