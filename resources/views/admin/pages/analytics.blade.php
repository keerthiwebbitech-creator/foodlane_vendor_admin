@extends('layouts.app')

@section('title', 'Analytics — SpiceCraft Kitchen OS')

@section('content')
<section id="view-analytics" class="space-y-5">
    <div>
        <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Sales & Kitchen Analytics</h1>
        <p class="text-sm text-slate-500">Payment channel split, category contribution, and peak hour breakdown.</p>
    </div>
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs">
            <h3 class="text-base font-bold text-slate-900 mb-1">Revenue by Category</h3>
            <p class="text-xs text-slate-500 mb-4">Share of gross merchandise value (GMV)</p>
            <div class="h-64">
                <canvas id="categoryDoughnutChart"></canvas>
            </div>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs space-y-4">
            <h3 class="text-base font-bold text-slate-900">Payment Mode Split</h3>
            <p class="text-xs text-slate-500">Today's settled transactions across gateways</p>
            <div class="space-y-4 pt-2">
                <div>
                    <div class="flex justify-between text-xs font-semibold mb-1.5">
                        <span class="text-slate-700">UPI (GPay / PhonePe / Paytm)</span>
                        <span class="font-mono text-slate-900">64% (₹31,308)</span>
                    </div>
                    <div class="w-full bg-slate-100 rounded-full h-2.5">
                        <div class="bg-emerald-500 h-2.5 rounded-full" style="width: 64%"></div>
                    </div>
                </div>
                <div>
                    <div class="flex justify-between text-xs font-semibold mb-1.5">
                        <span class="text-slate-700">Razorpay Cards & Netbanking</span>
                        <span class="font-mono text-slate-900">24% (₹11,740)</span>
                    </div>
                    <div class="w-full bg-slate-100 rounded-full h-2.5">
                        <div class="bg-orange-500 h-2.5 rounded-full" style="width: 24%"></div>
                    </div>
                </div>
                <div>
                    <div class="flex justify-between text-xs font-semibold mb-1.5">
                        <span class="text-slate-700">Cash on Delivery (COD)</span>
                        <span class="font-mono text-slate-900">12% (₹5,872)</span>
                    </div>
                    <div class="w-full bg-slate-100 rounded-full h-2.5">
                        <div class="bg-slate-600 h-2.5 rounded-full" style="width: 12%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
