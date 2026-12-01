@extends('layouts.app')

@section('title', 'Delivery & Riders — SpiceCraft Kitchen OS')

@section('content')
<section id="view-riders" class="space-y-5">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Delivery Fleet & Riders</h1>
            <p class="text-sm text-slate-500">Live rider availability, active assignments, and shift toggles.</p>
        </div>
        <button onclick="openAddRiderModal()" class="self-start sm:self-auto px-4 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold transition-all flex items-center gap-2">
            <i class="fa-solid fa-user-plus"></i> Onboard Rider
        </button>
    </div>
    <div id="riders-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4"></div>
</section>
@endsection
