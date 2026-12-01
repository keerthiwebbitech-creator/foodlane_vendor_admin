@extends('layouts.app')

@section('title', 'Trash & Recovery — SpiceCraft Kitchen OS')

@section('content')
<section class="space-y-5">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Trash &amp; Soft-Deleted Records</h1>
            <p class="text-sm text-slate-500">Restore accidentally deleted records or permanently purge them from the database.</p>
        </div>
    </div>

    @if (session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl text-xs font-semibold">
            {{ session('success') }}
        </div>
    @endif

    <div class="flex flex-wrap gap-2">
        @foreach ($types as $t)
            <a href="{{ route('admin.trash', $t) }}"
               class="px-3.5 py-1.5 rounded-xl text-xs font-semibold transition-all {{ $type === $t ? 'bg-slate-900 text-white' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-100' }}">
                {{ ucwords(str_replace('-', ' ', $t)) }}
            </a>
        @endforeach
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                        <th class="py-3.5 px-4">ID</th>
                        <th class="py-3.5 px-4">Record</th>
                        <th class="py-3.5 px-4">Deleted At</th>
                        <th class="py-3.5 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse ($records as $record)
                        <tr class="hover:bg-slate-50">
                            <td class="py-3.5 px-4 font-mono text-xs font-bold text-slate-700">#{{ $record->id }}</td>
                            <td class="py-3.5 px-4 font-semibold text-slate-900">
                                {{ $record->name ?? $record->order_code ?? $record->code ?? $record->email ?? 'Record' }}
                            </td>
                            <td class="py-3.5 px-4 text-xs text-slate-500">{{ $record->deleted_at }}</td>
                            <td class="py-3.5 px-4 text-right space-x-2">
                                <form action="{{ route('admin.trash.restore', [$type, $record->id]) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold">Restore</button>
                                </form>
                                <form action="{{ route('admin.trash.force-delete', [$type, $record->id]) }}" method="POST" class="inline" onsubmit="return confirm('Permanently delete this record?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold">Permanent Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-10 text-center text-xs text-slate-400">
                                No soft-deleted {{ str_replace('-', ' ', $type) }} in trash.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</section>
@endsection
