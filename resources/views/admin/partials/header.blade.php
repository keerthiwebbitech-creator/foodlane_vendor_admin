<!-- Top Header -->
<header class="sticky top-0 z-20 h-16 bg-white/95 backdrop-blur-md border-b border-slate-200 px-4 sm:px-6 flex items-center justify-between gap-4">
    <div class="flex items-center gap-3 flex-1 max-w-md">
        <button onclick="toggleSidebar()" class="lg:hidden p-2 rounded-xl text-slate-600 hover:bg-slate-100">
            <i class="fa-solid fa-bars text-lg"></i>
        </button>
        <!-- Global Search -->
        <div class="relative w-full">
            <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
            <input type="text" id="global-search" onkeydown="if(event.key==='Enter') handleGlobalSearch(this.value)" placeholder="Search order ID, customer, or dish..." class="w-full pl-9 pr-4 py-2 bg-slate-100/80 border border-transparent focus:border-orange-500 focus:bg-white rounded-xl text-sm outline-none transition-all placeholder:text-slate-400">
        </div>
    </div>

    <div class="flex items-center gap-3 sm:gap-4">
        <!-- Restaurant Accepting Orders Toggle -->
        <div class="flex items-center gap-2.5 bg-slate-50 border border-slate-200 px-3 py-1.5 rounded-xl">
            <span id="store-status-label" class="text-xs font-semibold text-emerald-700 hidden sm:inline">Accepting Orders</span>
            <label class="relative inline-flex items-center cursor-pointer">
                <input type="checkbox" id="store-status-toggle" checked onchange="toggleStoreStatus(this.checked)" class="sr-only peer">
                <div class="w-9 h-5 bg-slate-300 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-emerald-500"></div>
            </label>
        </div>

        <!-- Simulate Incoming Order Quick Button -->
        <button onclick="simulateNewOrder()" title="Simulate incoming customer order" class="hidden md:flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-orange-50 text-orange-600 hover:bg-orange-100 border border-orange-200/70 text-xs font-semibold transition-all">
            <i class="fa-solid fa-plus"></i>
            <span>New Order</span>
        </button>

        <!-- Notification Bell Dropdown -->
        <div class="relative">
            <button onclick="toggleNotifications()" class="relative p-2.5 rounded-xl text-slate-600 hover:bg-slate-100 transition-colors">
                <i class="fa-regular fa-bell text-lg"></i>
                <span id="notif-dot" class="absolute top-2 right-2 w-2 h-2 bg-orange-500 rounded-full ring-2 ring-white"></span>
            </button>
            <div id="notif-dropdown" class="hidden absolute right-0 mt-2 w-80 bg-white rounded-2xl shadow-xl border border-slate-200 py-2 z-50">
                <div class="px-4 py-2 border-b border-slate-100 flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Kitchen Alerts</span>
                    <button onclick="clearNotifications()" class="text-xs text-orange-600 font-medium hover:underline">Mark all read</button>
                </div>
                <div id="notif-list" class="max-h-64 overflow-y-auto divide-y divide-slate-100">
                    <!-- Populated via JS -->
                </div>
            </div>
        </div>

        <!-- Admin Profile Avatar -->
        <div class="flex items-center gap-2.5 pl-2 border-l border-slate-200">
            <img src="https://ui-avatars.com/api/?name=Vikram+Rao&background=f97316&color=fff&bold=true" onerror="this.src='https://placehold.co/40x40/f97316/ffffff?text=VR'" alt="Admin" class="w-8 h-8 rounded-xl object-cover">
            <div class="hidden md:block text-left">
                <p class="text-xs font-semibold text-slate-800 leading-tight">Vikram Rao</p>
                <p class="text-[11px] text-slate-400">Kitchen Manager</p>
            </div>
        </div>
    </div>
</header>
