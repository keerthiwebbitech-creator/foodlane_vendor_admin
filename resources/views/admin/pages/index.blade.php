@extends('layouts.app')

@section('title', 'Dashboard — SpiceCraft Kitchen OS')

@section('content')
<section id="view-dashboard" class="space-y-6">
    <!-- Welcome Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Kitchen Command Center</h1>
            <p class="text-sm text-slate-500 mt-0.5">Real-time operational metrics, order velocity, and menu availability.</p>
        </div>
        <div class="flex items-center gap-2">
            <span class="text-xs font-medium text-slate-500 bg-white border border-slate-200 px-3 py-1.5 rounded-xl flex items-center gap-2">
                <i class="fa-regular fa-clock text-orange-500"></i>
                Peak Dinner Surge: 7:30 PM – 10:00 PM
            </span>
        </div>
    </div>

    <!-- 4 KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <!-- KPI 1: Revenue -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-xs hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">Today's Revenue</span>
                <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <i class="fa-solid fa-indian-rupee-sign"></i>
                </div>
            </div>
            <div class="mt-3 flex items-baseline gap-2.5">
                <h2 id="kpi-revenue" class="text-2xl font-extrabold text-slate-900 font-mono">₹48,920</h2>
                <span class="inline-flex items-center gap-1 text-xs font-semibold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-full">
                    <i class="fa-solid fa-arrow-trend-up text-[10px]"></i> +14.2%
                </span>
            </div>
            <p class="text-xs text-slate-400 mt-1.5">vs ₹42,830 yesterday</p>
        </div>

        <!-- KPI 2: Active Orders -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-xs hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">Active Orders</span>
                <div class="w-9 h-9 rounded-xl bg-orange-50 text-orange-600 flex items-center justify-center">
                    <i class="fa-solid fa-fire"></i>
                </div>
            </div>
            <div class="mt-3 flex items-baseline gap-2.5">
                <h2 id="kpi-active-orders" class="text-2xl font-extrabold text-slate-900 font-mono">5</h2>
                <span class="inline-flex items-center gap-1 text-xs font-semibold text-orange-600 bg-orange-50 px-2 py-0.5 rounded-full">
                    Live Queue
                </span>
            </div>
            <p id="kpi-orders-breakdown" class="text-xs text-slate-400 mt-1.5">2 Pending • 2 Preparing • 1 Dispatch</p>
        </div>

        <!-- KPI 3: Avg Prep Time -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-xs hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">Avg Prep Time</span>
                <div class="w-9 h-9 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                    <i class="fa-solid fa-stopwatch"></i>
                </div>
            </div>
            <div class="mt-3 flex items-baseline gap-2.5">
                <h2 class="text-2xl font-extrabold text-slate-900 font-mono">16m 40s</h2>
                <span class="inline-flex items-center gap-1 text-xs font-semibold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-full">
                    <i class="fa-solid fa-arrow-down text-[10px]"></i> -2m 10s
                </span>
            </div>
            <p class="text-xs text-slate-400 mt-1.5">Target SLA: Under 20 mins</p>
        </div>

        <!-- KPI 4: Customer Rating -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-xs hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">Customer Rating</span>
                <div class="w-9 h-9 rounded-xl bg-amber-50 text-amber-500 flex items-center justify-center">
                    <i class="fa-solid fa-star"></i>
                </div>
            </div>
            <div class="mt-3 flex items-baseline gap-2.5">
                <h2 class="text-2xl font-extrabold text-slate-900 font-mono">4.8</h2>
                <span class="inline-flex items-center gap-1 text-xs font-semibold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-full">
                    +0.2 ★
                </span>
            </div>
            <p class="text-xs text-slate-400 mt-1.5">Based on 1,420 verified ratings</p>
        </div>
    </div>

    <!-- Chart + Top Selling Items Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Revenue & Orders Chart -->
        <div class="lg:col-span-2 bg-white rounded-2xl p-5 border border-slate-200/80 shadow-xs flex flex-col">
            <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                <div>
                    <h3 class="text-base font-bold text-slate-900">Revenue & Order Volume</h3>
                    <p class="text-xs text-slate-500">Gross sales (₹) vs completed orders</p>
                </div>
                <div class="inline-flex rounded-xl bg-slate-100 p-1">
                    <button onclick="updateChartRange('daily')" id="chart-btn-daily" class="px-3 py-1 rounded-lg text-xs font-semibold bg-white text-slate-900 shadow-xs transition-all">Daily</button>
                    <button onclick="updateChartRange('weekly')" id="chart-btn-weekly" class="px-3 py-1 rounded-lg text-xs font-semibold text-slate-600 hover:text-slate-900 transition-all">Weekly</button>
                </div>
            </div>
            <div class="relative flex-1 min-h-[260px] w-full">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>

        <!-- Top Selling Items with Quick Stock Toggle -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-xs flex flex-col">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-base font-bold text-slate-900">Top Selling Dishes</h3>
                    <p class="text-xs text-slate-500">Instant kitchen stock toggle</p>
                </div>
                <a href="{{ route('admin.menu') }}" class="text-xs font-semibold text-orange-600 hover:underline">Full Menu</a>
            </div>
            <div id="dashboard-top-items" class="space-y-3 flex-1 overflow-y-auto"></div>
        </div>
    </div>

    <!-- Recent Live Orders Table -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h3 class="text-base font-bold text-slate-900">Live Kitchen Queue</h3>
                <p class="text-xs text-slate-500">Advance order stages or inspect Kitchen Order Tickets (KOT)</p>
            </div>
            <a href="{{ route('admin.orders') }}" class="px-3.5 py-2 rounded-xl bg-slate-900 text-white text-xs font-semibold hover:bg-slate-800 transition-colors">
                Open Order Board <i class="fa-solid fa-arrow-right ml-1"></i>
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-200/70 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                        <th class="py-3 px-4">Order ID</th>
                        <th class="py-3 px-4">Customer</th>
                        <th class="py-3 px-4">Items</th>
                        <th class="py-3 px-4">Amount & Payment</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4 text-right">Quick Action</th>
                    </tr>
                </thead>
                <tbody id="dashboard-orders-tbody" class="divide-y divide-slate-100 text-sm"></tbody>
            </table>
        </div>
    </div>
</section>
@endsection
