@extends('layouts.app')

@section('title', 'Promo Codes — SpiceCraft Kitchen OS')

@section('content')
<section id="view-promos" class="space-y-5">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Promo Codes & Offers</h1>
            <p class="text-sm text-slate-500">Manage discount coupons, minimum cart values, and active campaigns.</p>
        </div>
        <button onclick="openAddPromoModal()" class="self-start sm:self-auto px-4 py-2.5 rounded-xl bg-orange-600 hover:bg-orange-700 text-white text-xs font-semibold shadow-sm shadow-orange-600/20 transition-all flex items-center gap-2">
            <i class="fa-solid fa-plus"></i> Create Promo Code
        </button>
    </div>
    <div id="promos-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4"></div>
</section>
@endsection
