@extends('layouts.app')

@section('title', 'Categories — SpiceCraft Kitchen OS')

@section('content')
<section id="view-categories" class="space-y-5">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Menu Categories</h1>
            <p class="text-sm text-slate-500">Organize menu sections and visibility across storefront apps.</p>
        </div>
    </div>
    <div id="categories-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4"></div>
</section>
@endsection
