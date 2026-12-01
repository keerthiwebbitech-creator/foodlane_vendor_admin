@extends('layouts.app')

@section('title', 'Settings — SpiceCraft Kitchen OS')

@section('content')
<section id="view-settings" class="space-y-5">
    <div>
        <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Outlet & Kitchen Settings</h1>
        <p class="text-sm text-slate-500">Configure packaging charges, delivery radius, and auto-accept rules.</p>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-6 max-w-2xl space-y-5">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Restaurant Name</label>
                <input type="text" value="SpiceCraft Cloud Kitchen" class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm focus:border-orange-500 outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Default Prep SLA (Mins)</label>
                <input type="number" value="20" class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm focus:border-orange-500 outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Packaging Fee (₹)</label>
                <input type="number" value="25" class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm focus:border-orange-500 outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Max Delivery Radius (km)</label>
                <input type="number" value="8" class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm focus:border-orange-500 outline-none">
            </div>
        </div>
        <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
            <div>
                <p class="text-sm font-semibold text-slate-800">Auto-Print KOT on Order Accept</p>
                <p class="text-xs text-slate-500">Automatically send ticket to thermal kitchen printer</p>
            </div>
            <input type="checkbox" checked class="w-4 h-4 accent-orange-600 rounded">
        </div>
        <div class="pt-2">
            <button onclick="showToast('Kitchen configuration saved successfully!', 'success')" class="px-5 py-2.5 rounded-xl bg-orange-600 hover:bg-orange-700 text-white text-xs font-semibold transition-colors">
                Save Changes
            </button>
        </div>
    </div>
</section>
@endsection
