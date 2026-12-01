<footer class="border-t border-slate-200/80 bg-white/70 px-4 sm:px-6 py-4 mt-auto">
    <div class="max-w-[1440px] mx-auto flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-slate-500">
        <p>&copy; {{ date('Y') }} <span class="font-semibold text-slate-700">SpiceCraft Kitchen OS</span> • Indiranagar Cloud Hub</p>
        <div class="flex items-center gap-4">
            <span>Laravel v{{ app()->version() }}</span>
            <a href="{{ route('landing') }}" class="text-orange-600 hover:underline font-medium">Public Storefront</a>
        </div>
    </div>
</footer>
