@extends('layouts.app')
@section('title', __('nav.students'))
@section('content')
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-2xl font-bold tracking-tight text-slate-900">{{ __('nav.students') }}</h1>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.students.create') }}" class="admin-btn-primary">{{ __('admin.add') }}</a>
        </div>
    </div>
    @if(!empty($pendingDelete))
        <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-red-900">
            <p>{{ $pendingDelete['message'] }}</p>
            <p class="mt-1 font-medium">{{ $pendingDelete['student']->email }}</p>
            <div class="mt-3 flex flex-wrap items-center gap-2">
                <form action="{{ route('admin.students.destroy', $pendingDelete['student']) }}" method="post">
                    @csrf
                    @method('DELETE')
                    <input type="hidden" name="confirmed" value="1">
                    <button type="submit" class="rounded-lg bg-red-600 px-3 py-2 text-sm font-medium text-white hover:bg-red-700">{{ __('admin.confirm_deletion') }}</button>
                </form>
                <a href="{{ route('admin.students.index') }}" class="admin-btn-secondary py-2 text-sm">{{ __('admin.cancel') }}</a>
            </div>
        </div>
    @endif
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
                            <a href="{{ route('admin.students.index', ['confirm_delete' => $s->id]) }}" class="text-red-600">{{ __('admin.delete') }}</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', () => { window.initAdminDataTable('#tbl'); });
        </script>
    @endpush
@endsection
