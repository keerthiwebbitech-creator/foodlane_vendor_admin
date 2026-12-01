<!-- Sidebar Navigation -->
<aside id="sidebar" class="fixed lg:sticky top-0 left-0 z-40 h-screen w-64 bg-white border-r border-slate-200 flex flex-col transition-transform duration-300 -translate-x-full lg:translate-x-0 shrink-0">
    <!-- Brand Header -->
    <div class="h-16 px-5 flex items-center justify-between border-b border-slate-100">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-orange-500 to-amber-600 flex items-center justify-center text-white shadow-sm shadow-orange-500/30">
                <i class="fa-solid fa-fire-burner text-base"></i>
            </div>
            <div>
                <span class="font-bold text-base tracking-tight text-slate-900 block leading-none">SpiceCraft</span>
                <span class="text-[11px] font-medium text-slate-400 tracking-wide uppercase">Kitchen OS</span>
            </div>
        </a>
        <button onclick="toggleSidebar()" class="lg:hidden p-2 text-slate-400 hover:text-slate-600 rounded-lg">
            <i class="fa-solid fa-xmark text-lg"></i>
        </button>
    </div>

    <!-- Navigation Links -->
    <nav class="flex-1 overflow-y-auto py-4 px-3 space-y-1" id="sidebar-nav">
        <a href="{{ route('admin.dashboard') }}"
           class="nav-btn w-full flex items-center justify-between px-3 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('admin.dashboard') ? 'bg-orange-50 text-orange-600' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
            <span class="flex items-center gap-3">
                <i class="fa-solid fa-chart-pie w-4 text-center"></i>
                Dashboard
            </span>
        </a>

        <a href="{{ route('admin.orders') }}"
           class="nav-btn w-full flex items-center justify-between px-3 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('admin.orders') ? 'bg-orange-50 text-orange-600' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
            <span class="flex items-center gap-3">
                <i class="fa-solid fa-bell-concierge w-4 text-center"></i>
                Live Orders
            </span>
            <span id="sidebar-live-badge" class="px-2 py-0.5 text-xs font-bold rounded-full bg-orange-500 text-white">5</span>
        </a>

        <a href="{{ route('admin.menu') }}"
           class="nav-btn w-full flex items-center justify-between px-3 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('admin.menu') ? 'bg-orange-50 text-orange-600' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
            <span class="flex items-center gap-3">
                <i class="fa-solid fa-utensils w-4 text-center"></i>
                Menu Management
            </span>
        </a>

        <a href="{{ route('admin.categories') }}"
           class="nav-btn w-full flex items-center justify-between px-3 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('admin.categories') ? 'bg-orange-50 text-orange-600' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
            <span class="flex items-center gap-3">
                <i class="fa-solid fa-layer-group w-4 text-center"></i>
                Categories
            </span>
        </a>

        <a href="{{ route('admin.riders') }}"
           class="nav-btn w-full flex items-center justify-between px-3 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('admin.riders') ? 'bg-orange-50 text-orange-600' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
            <span class="flex items-center gap-3">
                <i class="fa-solid fa-motorcycle w-4 text-center"></i>
                Delivery & Riders
            </span>
        </a>

        <a href="{{ route('admin.customers') }}"
           class="nav-btn w-full flex items-center justify-between px-3 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('admin.customers') ? 'bg-orange-50 text-orange-600' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
            <span class="flex items-center gap-3">
                <i class="fa-solid fa-users w-4 text-center"></i>
                Customers
            </span>
        </a>

        <a href="{{ route('admin.promos') }}"
           class="nav-btn w-full flex items-center justify-between px-3 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('admin.promos') ? 'bg-orange-50 text-orange-600' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
            <span class="flex items-center gap-3">
                <i class="fa-solid fa-ticket w-4 text-center"></i>
                Promo Codes
            </span>
        </a>

        <a href="{{ route('admin.analytics') }}"
           class="nav-btn w-full flex items-center justify-between px-3 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('admin.analytics') ? 'bg-orange-50 text-orange-600' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
            <span class="flex items-center gap-3">
                <i class="fa-solid fa-chart-line w-4 text-center"></i>
                Analytics
            </span>
        </a>

        <a href="{{ route('admin.settings') }}"
           class="nav-btn w-full flex items-center justify-between px-3 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('admin.settings') ? 'bg-orange-50 text-orange-600' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
            <span class="flex items-center gap-3">
                <i class="fa-solid fa-sliders w-4 text-center"></i>
                Settings
            </span>
        </a>

        <a href="{{ route('admin.trash') }}"
           class="nav-btn w-full flex items-center justify-between px-3 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('admin.trash*') ? 'bg-orange-50 text-orange-600' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
            <span class="flex items-center gap-3">
                <i class="fa-solid fa-trash-can-arrow-up w-4 text-center"></i>
                Trash &amp; Recovery
            </span>
        </a>
    </nav>

    <!-- Outlet Card -->
    <div class="p-4 border-t border-slate-100 space-y-2.5">
        <div class="bg-slate-50 rounded-xl p-3 border border-slate-200/70">
            <div class="flex items-center gap-2.5">
                <div class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse" id="outlet-dot"></div>
                <p class="text-xs font-semibold text-slate-800 truncate">Indiranagar Cloud Hub</p>
            </div>
            <p class="text-[11px] text-slate-500 mt-1">FSSAI: 11223344000891</p>
        </div>
        <a href="{{ route('admin.login') }}" class="flex items-center justify-center gap-2 w-full py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50 hover:text-rose-600 transition-colors">
            <i class="fa-solid fa-right-from-bracket"></i> Switch / Sign Out
        </a>
    </div>
</aside>
