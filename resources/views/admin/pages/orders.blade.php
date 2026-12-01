@extends('layouts.app')

@section('title', 'Live Orders — SpiceCraft Kitchen OS')

@section('content')
<section id="view-orders" class="space-y-5">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Live Orders Management</h1>
            <p class="text-sm text-slate-500">Manage incoming orders, assign delivery partners, and print KOTs.</p>
        </div>
        <button onclick="simulateNewOrder()" class="self-start sm:self-auto px-4 py-2.5 rounded-xl bg-orange-600 hover:bg-orange-700 text-white text-xs font-semibold shadow-sm shadow-orange-600/20 transition-all flex items-center gap-2">
            <i class="fa-solid fa-plus"></i> Simulate Incoming Order
        </button>
    </div>

    <!-- Filter Tabs & Controls -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs space-y-4">
        <div class="flex flex-wrap items-center gap-2" id="order-status-tabs"></div>
        <div class="flex flex-col sm:flex-row gap-3 pt-2 border-t border-slate-100">
            <div class="relative flex-1">
                <i class="fa-solid fa-search absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                <input type="text" id="order-search-input" value="{{ request('q', '') }}" oninput="renderLiveOrders()" placeholder="Filter by Order ID (#ORD-...), customer name, or dish..." class="w-full pl-9 pr-4 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:border-orange-500 focus:bg-white outline-none">
            </div>
            <select id="order-sort-select" onchange="renderLiveOrders()" class="px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium text-slate-700 outline-none focus:border-orange-500">
                <option value="newest">Sort: Newest First</option>
                <option value="highest">Sort: Highest Amount (₹)</option>
                <option value="oldest">Sort: Oldest First</option>
            </select>
        </div>
    </div>

    <!-- Order Cards Grid -->
    <div id="live-orders-grid" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4"></div>
</section>
@endsection
