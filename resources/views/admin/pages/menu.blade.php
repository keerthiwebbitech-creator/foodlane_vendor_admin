@extends('layouts.app')

@section('title', 'Menu & Inventory — SpiceCraft Kitchen OS')

@section('content')
<section id="view-menu" class="space-y-5">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Menu & Inventory</h1>
            <p class="text-sm text-slate-500">Manage dishes, pricing, prep times, and instant out-of-stock toggles.</p>
        </div>
        <button onclick="openAddDishModal()" class="self-start sm:self-auto px-4 py-2.5 rounded-xl bg-orange-600 hover:bg-orange-700 text-white text-xs font-semibold shadow-sm shadow-orange-600/20 transition-all flex items-center gap-2">
            <i class="fa-solid fa-plus"></i> Add New Dish
        </button>
    </div>

    <!-- Category Filter Pills & Search -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="flex flex-wrap items-center gap-2" id="menu-category-pills"></div>
        <div class="relative w-full md:w-64">
            <i class="fa-solid fa-search absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
            <input type="text" id="menu-search-input" value="{{ request('q', '') }}" oninput="renderMenuGrid()" placeholder="Search dish name..." class="w-full pl-9 pr-4 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:border-orange-500 focus:bg-white outline-none">
        </div>
    </div>

    <!-- Menu Items Grid -->
    <div id="menu-items-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4"></div>
</section>
@endsection
