@extends('layouts.app')

@section('title', 'Customers — SpiceCraft Kitchen OS')

@section('content')
<section id="view-customers" class="space-y-5">
    <div>
        <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Customer Directory</h1>
        <p class="text-sm text-slate-500">Repeat diners, order frequency, and lifetime value.</p>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                        <th class="py-3.5 px-4">Customer</th>
                        <th class="py-3.5 px-4">Phone</th>
                        <th class="py-3.5 px-4">Total Orders</th>
                        <th class="py-3.5 px-4">Total Spent</th>
                        <th class="py-3.5 px-4">Favorite Dish</th>
                        <th class="py-3.5 px-4">Tier</th>
                    </tr>
                </thead>
                <tbody id="customers-tbody" class="divide-y divide-slate-100 text-sm"></tbody>
            </table>
        </div>
    </div>
</section>
@endsection
