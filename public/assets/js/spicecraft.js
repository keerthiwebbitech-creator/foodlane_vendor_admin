// ==================== STATE & LOCALSTORAGE SYNC ====================
const STORAGE_KEY = 'spicecraft_kitchen_state_v1';
const seed = window.SPICECRAFT_SEED || {};

function loadState() {
    try {
        const saved = localStorage.getItem(STORAGE_KEY);
        if (saved) return JSON.parse(saved);
    } catch (e) {
        // Fallback to seed data
    }
    return {
        todayRevenue: seed.todayRevenue || 48920,
        menuItems: seed.menuItems || [],
        orders: seed.orders || [],
        riders: seed.riders || [],
        promos: seed.promos || [],
        customers: seed.customers || [],
        notifications: seed.notifications || [],
        storeOpen: true
    };
}

let state = loadState();

function saveState() {
    try {
        localStorage.setItem(STORAGE_KEY, JSON.stringify(state));
    } catch (e) {
        // Ignore storage quota errors
    }
}

let selectedOrderFilter = 'All';
let selectedMenuCategory = new URLSearchParams(window.location.search).get('category') || 'All';
let activeModalOrderId = null;
let revenueChartInstance = null;
let categoryChartInstance = null;

// ==================== INITIALIZATION ====================
document.addEventListener('DOMContentLoaded', () => {
    syncStoreToggleUI();
    renderAll();
    initCharts();
});

function renderAll() {
    updateBadgesAndKPIs();
    renderDashboardTopItems();
    renderDashboardOrdersTable();
    renderOrderStatusTabs();
    renderLiveOrders();
    renderMenuCategoryPills();
    renderMenuGrid();
    renderCategoriesView();
    renderRidersGrid();
    renderCustomersTable();
    renderPromosGrid();
    renderNotifications();
}

// ==================== NAVIGATION & UI CONTROLS ====================
function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebar-overlay');
    if (!sidebar || !overlay) return;
    sidebar.classList.toggle('-translate-x-full');
    overlay.classList.toggle('hidden');
}

function syncStoreToggleUI() {
    const toggle = document.getElementById('store-status-toggle');
    const label = document.getElementById('store-status-label');
    const dot = document.getElementById('outlet-dot');
    if (!toggle || !label || !dot) return;

    toggle.checked = state.storeOpen !== false;
    if (toggle.checked) {
        label.textContent = 'Accepting Orders';
        label.className = 'text-xs font-semibold text-emerald-700 hidden sm:inline';
        dot.className = 'w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse';
    } else {
        label.textContent = 'Kitchen Paused';
        label.className = 'text-xs font-semibold text-rose-600 hidden sm:inline';
        dot.className = 'w-2.5 h-2.5 rounded-full bg-rose-500';
    }
}

function toggleStoreStatus(isOpen) {
    state.storeOpen = isOpen;
    saveState();
    syncStoreToggleUI();
    if (isOpen) {
        showToast('Kitchen is now LIVE and accepting online orders.', 'success');
    } else {
        showToast('Kitchen paused. Incoming orders temporarily disabled.', 'warning');
    }
}

function handleGlobalSearch(query) {
    const q = query.trim();
    if (!q) return;
    const routes = window.SPICECRAFT_ROUTES || {};
    if (q.toLowerCase().startsWith('ord') || q.startsWith('#')) {
        const orderInput = document.getElementById('order-search-input');
        if (orderInput) {
            orderInput.value = q;
            renderLiveOrders();
        } else if (routes.orders) {
            window.location.href = `${routes.orders}?q=${encodeURIComponent(q)}`;
        }
    } else {
        const menuInput = document.getElementById('menu-search-input');
        if (menuInput) {
            menuInput.value = q;
            renderMenuGrid();
        } else if (routes.menu) {
            window.location.href = `${routes.menu}?q=${encodeURIComponent(q)}`;
        }
    }
}

// ==================== NOTIFICATIONS & TOASTS ====================
function toggleNotifications() {
    const el = document.getElementById('notif-dropdown');
    if (el) el.classList.toggle('hidden');
}

function renderNotifications() {
    const list = document.getElementById('notif-list');
    const dot = document.getElementById('notif-dot');
    if (!list || !dot) return;

    const unreadCount = state.notifications.filter(n => n.unread).length;
    dot.style.display = unreadCount > 0 ? 'block' : 'none';

    list.innerHTML = state.notifications.map(n => `
        <div class="px-4 py-3 hover:bg-slate-50 transition-colors ${n.unread ? 'bg-orange-50/40' : ''}">
            <div class="flex justify-between items-start gap-2">
                <p class="text-xs font-semibold text-slate-900">${n.title}</p>
                <span class="text-[10px] text-slate-400 shrink-0">${n.time}</span>
            </div>
            <p class="text-xs text-slate-500 mt-0.5">${n.desc}</p>
        </div>
    `).join('');
}

function clearNotifications() {
    state.notifications.forEach(n => n.unread = false);
    saveState();
    renderNotifications();
}

function showToast(message, type = 'success') {
    const container = document.getElementById('toast-container');
    if (!container) return;

    const toast = document.createElement('div');
    const colors = {
        success: 'bg-slate-900 text-white border-emerald-500',
        warning: 'bg-slate-900 text-white border-amber-500',
        info: 'bg-slate-900 text-white border-orange-500'
    };
    const icons = {
        success: '<i class="fa-solid fa-circle-check text-emerald-400"></i>',
        warning: '<i class="fa-solid fa-triangle-exclamation text-amber-400"></i>',
        info: '<i class="fa-solid fa-bell text-orange-400"></i>'
    };

    toast.className = `pointer-events-auto flex items-center gap-3 px-4 py-3 rounded-xl shadow-xl border-l-4 ${colors[type] || colors.info} text-xs font-medium transition-all duration-300 transform translate-y-2 opacity-0`;
    toast.innerHTML = `${icons[type] || icons.info} <span class="flex-1">${message}</span>`;
    container.appendChild(toast);

    requestAnimationFrame(() => {
        toast.classList.remove('translate-y-2', 'opacity-0');
    });

    setTimeout(() => {
        toast.classList.add('opacity-0', 'translate-y-2');
        setTimeout(() => toast.remove(), 300);
    }, 3200);
}

// ==================== ORDER WORKFLOW ENGINE ====================
function getStatusBadgeHTML(status) {
    const styles = {
        'Pending': 'bg-amber-50 text-amber-700 border-amber-200',
        'Preparing': 'bg-blue-50 text-blue-700 border-blue-200',
        'Out for Delivery': 'bg-purple-50 text-purple-700 border-purple-200',
        'Delivered': 'bg-emerald-50 text-emerald-700 border-emerald-200',
        'Cancelled': 'bg-rose-50 text-rose-700 border-rose-200'
    };
    const dots = {
        'Pending': 'bg-amber-500',
        'Preparing': 'bg-blue-500',
        'Out for Delivery': 'bg-purple-500',
        'Delivered': 'bg-emerald-500',
        'Cancelled': 'bg-rose-500'
    };
    return `<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold border ${styles[status] || styles['Pending']}">
        <span class="w-1.5 h-1.5 rounded-full ${dots[status] || 'bg-slate-400'}"></span>
        ${status}
    </span>`;
}

function getNextActionConfig(status) {
    switch (status) {
        case 'Pending':
            return { label: 'Accept Order', nextStatus: 'Preparing', btnClass: 'bg-orange-600 hover:bg-orange-700 text-white', icon: 'fa-check' };
        case 'Preparing':
            return { label: 'Mark Ready & Dispatch', nextStatus: 'Out for Delivery', btnClass: 'bg-blue-600 hover:bg-blue-700 text-white', icon: 'fa-motorcycle' };
        case 'Out for Delivery':
            return { label: 'Complete Delivery', nextStatus: 'Delivered', btnClass: 'bg-emerald-600 hover:bg-emerald-700 text-white', icon: 'fa-flag-checkered' };
        default:
            return null;
    }
}

function advanceOrderStatus(orderId, targetStatus = null) {
    const order = state.orders.find(o => o.id === orderId);
    if (!order) return;

    const action = getNextActionConfig(order.status);
    const next = targetStatus || (action ? action.nextStatus : null);
    if (!next) return;

    order.status = next;

    if (next === 'Out for Delivery' && !order.rider) {
        const freeRider = state.riders.find(r => r.status === 'Available' && r.online) || state.riders[0];
        if (freeRider) {
            order.rider = freeRider.name;
            freeRider.status = 'On Delivery';
            freeRider.activeOrder = order.id;
        }
    }

    if (next === 'Delivered' && order.rider) {
        const assigned = state.riders.find(r => r.name === order.rider);
        if (assigned) {
            assigned.status = 'Available';
            assigned.activeOrder = null;
            assigned.deliveriesToday += 1;
        }
    }

    saveState();
    showToast(`Order #${order.id} updated to "${next}"`, 'success');
    renderAll();

    if (activeModalOrderId === orderId) {
        openOrderModal(orderId);
    }
}

function simulateNewOrder() {
    const sampleNames = ['Kabir Malhotra', 'Divya Nair', 'Aditya Kulkarni', 'Meera Krishnan'];
    const sampleAddresses = [
        'Flat 12B, Embassy Golf Links, Domlur',
        '45, 8th Main, Jayanagar 3rd Block',
        '901, Brigade Gateway, Rajajinagar'
    ];
    const newId = 'ORD-' + (8946 + state.orders.length);
    const randomDish = state.menuItems[Math.floor(Math.random() * Math.min(4, state.menuItems.length))] || state.menuItems[0];
    const naan = state.menuItems[3] || randomDish;
    const total = randomDish.price + naan.price + 40;

    const newOrder = {
        id: newId,
        customer: sampleNames[Math.floor(Math.random() * sampleNames.length)],
        phone: '+91 98450 ' + Math.floor(10000 + Math.random() * 89999),
        address: sampleAddresses[Math.floor(Math.random() * sampleAddresses.length)],
        items: [
            { name: randomDish.name, qty: 1, price: randomDish.price, veg: randomDish.veg },
            { name: naan.name, qty: 1, price: naan.price, veg: true }
        ],
        total: total,
        paymentMethod: 'UPI (GPay)',
        paymentStatus: 'Paid',
        status: 'Pending',
        timeAgo: 'Just now',
        timestamp: Date.now(),
        rider: null
    };

    state.orders.unshift(newOrder);
    state.todayRevenue += total;
    state.notifications.unshift({
        id: Date.now(),
        title: `New Order #${newId}`,
        desc: `₹${total} • ${randomDish.name}`,
        time: 'Just now',
        unread: true
    });

    saveState();
    showToast(`New incoming order #${newId} (₹${total})!`, 'info');
    renderAll();
}

function updateBadgesAndKPIs() {
    const pendingCount = state.orders.filter(o => o.status === 'Pending').length;
    const prepCount = state.orders.filter(o => o.status === 'Preparing').length;
    const dispatchCount = state.orders.filter(o => o.status === 'Out for Delivery').length;
    const activeCount = pendingCount + prepCount + dispatchCount;

    const badge = document.getElementById('sidebar-live-badge');
    if (badge) badge.textContent = activeCount;

    const kpiActive = document.getElementById('kpi-active-orders');
    if (kpiActive) kpiActive.textContent = activeCount;

    const kpiBreakdown = document.getElementById('kpi-orders-breakdown');
    if (kpiBreakdown) kpiBreakdown.textContent = `${pendingCount} Pending • ${prepCount} Preparing • ${dispatchCount} Dispatch`;

    const kpiRevenue = document.getElementById('kpi-revenue');
    if (kpiRevenue) kpiRevenue.textContent = '₹' + state.todayRevenue.toLocaleString('en-IN');
}

// ==================== DASHBOARD RENDERERS ====================
function renderDashboardTopItems() {
    const container = document.getElementById('dashboard-top-items');
    if (!container) return;

    const top5 = [...state.menuItems].sort((a, b) => b.soldToday - a.soldToday).slice(0, 5);
    container.innerHTML = top5.map(item => `
        <div class="flex items-center justify-between gap-3 p-2.5 rounded-xl bg-slate-50/80 border border-slate-100">
            <div class="flex items-center gap-3 min-w-0">
                <img src="${item.img}" onerror="this.src='https://placehold.co/48x48/f97316/ffffff?text=Dish'" alt="${item.name}" class="w-10 h-10 rounded-lg object-cover shrink-0">
                <div class="min-w-0">
                    <div class="flex items-center gap-1.5">
                        <span class="w-2.5 h-2.5 rounded-xs border flex items-center justify-center shrink-0 ${item.veg ? 'border-emerald-600' : 'border-rose-600'}">
                            <span class="w-1.5 h-1.5 rounded-full ${item.veg ? 'bg-emerald-600' : 'bg-rose-600'}"></span>
                        </span>
                        <p class="text-xs font-semibold text-slate-900 truncate">${item.name}</p>
                    </div>
                    <p class="text-[11px] text-slate-500 mt-0.5">₹${item.price} • <span class="font-medium text-slate-700">${item.soldToday} sold</span></p>
                </div>
            </div>
            <label class="relative inline-flex items-center cursor-pointer shrink-0" title="Toggle In-Stock">
                <input type="checkbox" ${item.inStock ? 'checked' : ''} onchange="toggleDishStock(${item.id})" class="sr-only peer">
                <div class="w-8 h-4 bg-slate-300 rounded-full peer peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-3 after:w-3 after:transition-all peer-checked:bg-emerald-500"></div>
            </label>
        </div>
    `).join('');
}

function renderDashboardOrdersTable() {
    const tbody = document.getElementById('dashboard-orders-tbody');
    if (!tbody) return;

    const recent = state.orders.slice(0, 5);
    tbody.innerHTML = recent.map(order => {
        const action = getNextActionConfig(order.status);
        const itemsSummary = order.items.map(i => `${i.qty}× ${i.name}`).join(', ');
        return `
            <tr class="hover:bg-slate-50/90 transition-colors">
                <td class="py-3.5 px-4 font-mono text-xs font-bold text-slate-900">
                    <button onclick="openOrderModal('${order.id}')" class="hover:text-orange-600 underline decoration-slate-300 underline-offset-2">#${order.id}</button>
                    <span class="block text-[10px] font-sans font-normal text-slate-400">${order.timeAgo}</span>
                </td>
                <td class="py-3.5 px-4">
                    <p class="text-xs font-semibold text-slate-800">${order.customer}</p>
                    <p class="text-[11px] text-slate-400 truncate max-w-[160px]">${order.address}</p>
                </td>
                <td class="py-3.5 px-4">
                    <p class="text-xs text-slate-700 truncate max-w-[220px]" title="${itemsSummary}">${itemsSummary}</p>
                </td>
                <td class="py-3.5 px-4">
                    <p class="text-xs font-bold font-mono text-slate-900">₹${order.total}</p>
                    <span class="text-[10px] font-medium text-emerald-600">${order.paymentMethod}</span>
                </td>
                <td class="py-3.5 px-4">${getStatusBadgeHTML(order.status)}</td>
                <td class="py-3.5 px-4 text-right">
                    <div class="inline-flex items-center gap-2">
                        <button onclick="openOrderModal('${order.id}')" class="p-1.5 rounded-lg text-slate-500 hover:bg-slate-100 hover:text-slate-900" title="View Details & KOT">
                            <i class="fa-regular fa-eye text-xs"></i>
                        </button>
                        ${action ? `
                            <button onclick="advanceOrderStatus('${order.id}')" class="px-3 py-1.5 rounded-lg text-xs font-semibold ${action.btnClass} transition-colors shadow-2xs">
                                ${action.label}
                            </button>
                        ` : `<span class="text-[11px] font-medium text-slate-400">Completed</span>`}
                    </div>
                </td>
            </tr>
        `;
    }).join('');
}

// ==================== LIVE ORDERS BOARD RENDERER ====================
function renderOrderStatusTabs() {
    const container = document.getElementById('order-status-tabs');
    if (!container) return;

    const statuses = ['All', 'Pending', 'Preparing', 'Out for Delivery', 'Delivered', 'Cancelled'];
    container.innerHTML = statuses.map(st => {
        const count = st === 'All' ? state.orders.length : state.orders.filter(o => o.status === st).length;
        const active = selectedOrderFilter === st;
        return `
            <button onclick="setOrderFilter('${st}')" class="px-3.5 py-1.5 rounded-xl text-xs font-semibold transition-all flex items-center gap-2 ${active ? 'bg-slate-900 text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200/70'}">
                <span>${st}</span>
                <span class="px-1.5 py-0.2 rounded-full text-[10px] ${active ? 'bg-orange-500 text-white' : 'bg-white text-slate-700'}">${count}</span>
            </button>
        `;
    }).join('');
}

function setOrderFilter(status) {
    selectedOrderFilter = status;
    renderOrderStatusTabs();
    renderLiveOrders();
}

function renderLiveOrders() {
    const grid = document.getElementById('live-orders-grid');
    if (!grid) return;

    const query = (document.getElementById('order-search-input')?.value || '').toLowerCase();
    const sortBy = document.getElementById('order-sort-select')?.value || 'newest';

    let filtered = state.orders.filter(o => {
        const matchesStatus = selectedOrderFilter === 'All' || o.status === selectedOrderFilter;
        const matchesQuery = !query ||
            o.id.toLowerCase().includes(query) ||
            o.customer.toLowerCase().includes(query) ||
            o.items.some(i => i.name.toLowerCase().includes(query));
        return matchesStatus && matchesQuery;
    });

    if (sortBy === 'highest') filtered.sort((a, b) => b.total - a.total);
    if (sortBy === 'oldest') filtered.sort((a, b) => a.timestamp - b.timestamp);

    if (filtered.length === 0) {
        grid.innerHTML = `
            <div class="col-span-full bg-white rounded-2xl p-10 text-center border border-slate-200">
                <i class="fa-solid fa-receipt text-3xl text-slate-300 mb-2"></i>
                <p class="text-sm font-semibold text-slate-700">No orders match this filter</p>
                <p class="text-xs text-slate-400 mt-1">Try switching status tabs or clearing the search box.</p>
            </div>
        `;
        return;
    }

    grid.innerHTML = filtered.map(order => {
        const action = getNextActionConfig(order.status);
        return `
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs hover:shadow-md transition-all flex flex-col justify-between overflow-hidden">
                <div class="p-4 space-y-3">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="font-mono text-sm font-extrabold text-slate-900">#${order.id}</span>
                                <span class="text-[11px] text-slate-400">• ${order.timeAgo}</span>
                            </div>
                            <p class="text-xs font-semibold text-slate-700 mt-0.5">${order.customer}</p>
                        </div>
                        ${getStatusBadgeHTML(order.status)}
                    </div>

                    <div class="bg-slate-50 rounded-xl p-3 space-y-1.5 border border-slate-100">
                        ${order.items.map(item => `
                            <div class="flex items-center justify-between text-xs">
                                <span class="flex items-center gap-1.5 text-slate-800 font-medium">
                                    <span class="w-2.5 h-2.5 rounded-xs border flex items-center justify-center ${item.veg ? 'border-emerald-600' : 'border-rose-600'}">
                                        <span class="w-1.5 h-1.5 rounded-full ${item.veg ? 'bg-emerald-600' : 'bg-rose-600'}"></span>
                                    </span>
                                    <strong class="font-mono">${item.qty}×</strong> ${item.name}
                                </span>
                                <span class="font-mono text-slate-500">₹${item.qty * item.price}</span>
                            </div>
                        `).join('')}
                    </div>

                    <div class="flex items-center justify-between text-xs pt-1">
                        <span class="text-slate-500">
                            <i class="fa-solid fa-wallet text-slate-400 mr-1"></i> ${order.paymentMethod}
                        </span>
                        <span class="font-mono font-extrabold text-sm text-slate-900">₹${order.total}</span>
                    </div>
                    ${order.rider ? `
                        <div class="text-[11px] bg-purple-50 text-purple-700 px-2.5 py-1.5 rounded-lg flex items-center justify-between font-medium">
                            <span><i class="fa-solid fa-motorcycle mr-1.5"></i> Rider: ${order.rider}</span>
                            <span>Assigned</span>
                        </div>
                    ` : ''}
                </div>

                <div class="px-4 py-3 bg-slate-50/80 border-t border-slate-100 flex items-center justify-between gap-2">
                    <button onclick="openOrderModal('${order.id}')" class="px-3 py-1.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-100 text-xs font-semibold text-slate-700">
                        Details / KOT
                    </button>
                    ${action ? `
                        <button onclick="advanceOrderStatus('${order.id}')" class="flex-1 py-1.5 px-3 rounded-xl text-xs font-semibold ${action.btnClass} transition-colors flex items-center justify-center gap-1.5">
                            <i class="fa-solid ${action.icon}"></i> ${action.label}
                        </button>
                    ` : `
                        <span class="text-xs font-semibold text-emerald-600"><i class="fa-solid fa-check-double mr-1"></i> Settled</span>
                    `}
                </div>
            </div>
        `;
    }).join('');
}

// ==================== ORDER MODAL & KOT PREVIEW ====================
function openOrderModal(orderId) {
    const order = state.orders.find(o => o.id === orderId);
    if (!order) return;
    activeModalOrderId = orderId;

    document.getElementById('modal-order-id').textContent = '#' + order.id;
    document.getElementById('modal-order-status').outerHTML = `<span id="modal-order-status">${getStatusBadgeHTML(order.status)}</span>`;
    document.getElementById('modal-order-time').textContent = `Placed ${order.timeAgo} • ${order.rider ? 'Rider: ' + order.rider : 'Unassigned'}`;
    document.getElementById('modal-customer-name').textContent = order.customer;
    document.getElementById('modal-customer-phone').textContent = order.phone;
    document.getElementById('modal-customer-address').innerHTML = `<i class="fa-solid fa-location-dot text-orange-500 mr-1"></i> ${order.address}`;

    const subtotal = order.items.reduce((acc, i) => acc + i.qty * i.price, 0);
    const taxes = order.total - subtotal;

    document.getElementById('modal-order-items').innerHTML = order.items.map(i => `
        <div class="py-2.5 flex items-center justify-between text-xs">
            <div class="flex items-center gap-2">
                <span class="w-3 h-3 rounded-xs border flex items-center justify-center ${i.veg ? 'border-emerald-600' : 'border-rose-600'}">
                    <span class="w-1.5 h-1.5 rounded-full ${i.veg ? 'bg-emerald-600' : 'bg-rose-600'}"></span>
                </span>
                <span class="font-semibold text-slate-800">${i.qty} × ${i.name}</span>
            </div>
            <span class="font-mono font-semibold text-slate-900">₹${i.qty * i.price}</span>
        </div>
    `).join('');

    document.getElementById('modal-subtotal').textContent = '₹' + subtotal;
    document.getElementById('modal-taxes').textContent = '₹' + Math.max(0, taxes);
    document.getElementById('modal-total').textContent = '₹' + order.total;
    document.getElementById('modal-payment-badge').textContent = `${order.paymentMethod} • ${order.paymentStatus}`;

    document.getElementById('kot-order-ref').textContent = `ORDER #${order.id} | ${order.timeAgo.toUpperCase()}`;
    document.getElementById('kot-items-list').innerHTML = order.items.map(i => `
        <div class="flex justify-between">
            <span>[ ] ${i.qty}x ${i.name}</span>
            <span>${i.veg ? 'VEG' : 'NON-VEG'}</span>
        </div>
    `).join('');
    document.getElementById('kot-preview-box').classList.add('hidden');

    const action = getNextActionConfig(order.status);
    const actionContainer = document.getElementById('modal-action-container');
    if (action) {
        actionContainer.innerHTML = `
            <button onclick="advanceOrderStatus('${order.id}')" class="px-4 py-2 rounded-xl text-xs font-semibold ${action.btnClass} transition-colors flex items-center gap-2">
                <i class="fa-solid ${action.icon}"></i> ${action.label}
            </button>
        `;
    } else {
        actionContainer.innerHTML = `<span class="text-xs font-bold text-emerald-600">Order Completed</span>`;
    }

    const modal = document.getElementById('order-modal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeOrderModal() {
    activeModalOrderId = null;
    const modal = document.getElementById('order-modal');
    if (!modal) return;
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

function toggleKotPreview() {
    const box = document.getElementById('kot-preview-box');
    if (!box) return;
    box.classList.toggle('hidden');
    if (!box.classList.contains('hidden')) {
        showToast('KOT Thermal Ticket generated below.', 'info');
    }
}

// ==================== MENU MANAGEMENT ====================
function renderMenuCategoryPills() {
    const container = document.getElementById('menu-category-pills');
    if (!container) return;

    const categories = ['All', ...new Set(state.menuItems.map(m => m.category))];
    container.innerHTML = categories.map(cat => {
        const active = selectedMenuCategory === cat;
        return `
            <button onclick="setMenuCategory('${cat}')" class="px-3.5 py-1.5 rounded-xl text-xs font-semibold transition-all ${active ? 'bg-orange-600 text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200/70'}">
                ${cat}
            </button>
        `;
    }).join('');
}

function setMenuCategory(cat) {
    selectedMenuCategory = cat;
    renderMenuCategoryPills();
    renderMenuGrid();
}

function toggleDishStock(dishId) {
    const dish = state.menuItems.find(m => m.id === dishId);
    if (!dish) return;
    dish.inStock = !dish.inStock;
    saveState();
    showToast(`${dish.name} marked as ${dish.inStock ? 'In Stock' : 'Out of Stock'}`, dish.inStock ? 'success' : 'warning');
    renderDashboardTopItems();
    renderMenuGrid();
}

function renderMenuGrid() {
    const grid = document.getElementById('menu-items-grid');
    if (!grid) return;

    const query = (document.getElementById('menu-search-input')?.value || '').toLowerCase();
    const filtered = state.menuItems.filter(item => {
        const matchesCat = selectedMenuCategory === 'All' || item.category === selectedMenuCategory;
        const matchesQuery = !query || item.name.toLowerCase().includes(query);
        return matchesCat && matchesQuery;
    });

    grid.innerHTML = filtered.map(item => `
        <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs overflow-hidden flex flex-col justify-between transition-all ${!item.inStock ? 'opacity-75' : 'hover:shadow-md'}">
            <div>
                <div class="relative h-36 bg-slate-100">
                    <img src="${item.img}" onerror="this.src='https://placehold.co/400x240/f97316/ffffff?text=${encodeURIComponent(item.name)}'" alt="${item.name}" class="w-full h-full object-cover ${!item.inStock ? 'grayscale' : ''}">
                    <span class="absolute top-2.5 left-2.5 px-2 py-0.5 rounded-lg bg-white/95 backdrop-blur-xs text-[10px] font-bold text-slate-700 shadow-2xs">
                        ${item.category}
                    </span>
                    <span class="absolute top-2.5 right-2.5 w-5 h-5 rounded-md bg-white/95 flex items-center justify-center shadow-2xs">
                        <span class="w-3 h-3 rounded-xs border flex items-center justify-center ${item.veg ? 'border-emerald-600' : 'border-rose-600'}">
                            <span class="w-1.5 h-1.5 rounded-full ${item.veg ? 'bg-emerald-600' : 'bg-rose-600'}"></span>
                        </span>
                    </span>
                </div>
                <div class="p-4">
                    <h4 class="text-sm font-bold text-slate-900 leading-snug">${item.name}</h4>
                    <div class="flex items-center justify-between mt-2">
                        <span class="font-mono text-base font-extrabold text-slate-900">₹${item.price}</span>
                        <span class="text-xs text-slate-500"><i class="fa-regular fa-clock mr-1"></i>${item.prepTime} mins</span>
                    </div>
                </div>
            </div>

            <div class="px-4 py-3 bg-slate-50 border-t border-slate-100 flex items-center justify-between">
                <span class="text-xs font-semibold ${item.inStock ? 'text-emerald-600' : 'text-rose-600'}">
                    ${item.inStock ? 'In Stock' : 'Out of Stock'}
                </span>
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" ${item.inStock ? 'checked' : ''} onchange="toggleDishStock(${item.id})" class="sr-only peer">
                    <div class="w-9 h-5 bg-slate-300 rounded-full peer peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-emerald-500"></div>
                </label>
            </div>
        </div>
    `).join('');
}

function openAddDishModal() {
    const modal = document.getElementById('add-dish-modal');
    if (!modal) return;
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeAddDishModal() {
    const modal = document.getElementById('add-dish-modal');
    if (!modal) return;
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

function handleAddDish(e) {
    e.preventDefault();
    const name = document.getElementById('new-dish-name').value.trim();
    const category = document.getElementById('new-dish-category').value;
    const veg = document.getElementById('new-dish-veg').value === 'veg';
    const price = parseInt(document.getElementById('new-dish-price').value, 10);
    const prepTime = parseInt(document.getElementById('new-dish-prep').value, 10);

    state.menuItems.unshift({
        id: Date.now(),
        name,
        category,
        veg,
        price,
        prepTime,
        inStock: true,
        soldToday: 0,
        img: 'https://images.unsplash.com/photo-1585937421612-70a008356fbe?auto=format&fit=crop&w=300&q=80'
    });

    saveState();
    e.target.reset();
    closeAddDishModal();
    renderMenuCategoryPills();
    renderMenuGrid();
    renderCategoriesView();
    showToast(`"${name}" added to menu!`, 'success');
}

// ==================== CATEGORIES, RIDERS, CUSTOMERS, PROMOS ====================
function renderCategoriesView() {
    const grid = document.getElementById('categories-grid');
    if (!grid) return;

    const menuRoute = window.SPICECRAFT_ROUTES?.menu || '/admin/menu';
    const cats = [...new Set(state.menuItems.map(m => m.category))];
    grid.innerHTML = cats.map(c => {
        const count = state.menuItems.filter(m => m.category === c).length;
        const activeCount = state.menuItems.filter(m => m.category === c && m.inStock).length;
        return `
            <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-xs flex items-center justify-between">
                <div>
                    <h3 class="text-base font-bold text-slate-900">${c}</h3>
                    <p class="text-xs text-slate-500 mt-1">${activeCount} of ${count} dishes available</p>
                </div>
                <a href="${menuRoute}?category=${encodeURIComponent(c)}" class="px-3 py-1.5 rounded-xl bg-orange-50 text-orange-600 hover:bg-orange-100 text-xs font-semibold">
                    View Items
                </a>
            </div>
        `;
    }).join('');
}

function renderRidersGrid() {
    const grid = document.getElementById('riders-grid');
    if (!grid) return;

    grid.innerHTML = state.riders.map((rider, idx) => {
        const statusColors = {
            'Available': 'bg-emerald-50 text-emerald-700 border-emerald-200',
            'On Delivery': 'bg-purple-50 text-purple-700 border-purple-200',
            'Offline': 'bg-slate-100 text-slate-500 border-slate-200'
        };
        return `
            <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-xs space-y-4">
                <div class="flex items-start justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-slate-900 text-white flex items-center justify-center font-bold text-sm">
                            ${rider.name.split(' ').map(n => n[0]).join('')}
                        </div>
                        <div>
                            <h4 class="text-sm font-bold text-slate-900">${rider.name}</h4>
                            <p class="text-xs font-mono text-slate-500">${rider.vehicle}</p>
                        </div>
                    </div>
                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold border ${statusColors[rider.status]}">
                        ${rider.status}
                    </span>
                </div>
                <div class="grid grid-cols-2 gap-2 bg-slate-50 p-3 rounded-xl text-xs">
                    <div>
                        <span class="text-slate-400 block">Deliveries Today</span>
                        <strong class="font-mono text-slate-900 text-sm">${rider.deliveriesToday}</strong>
                    </div>
                    <div>
                        <span class="text-slate-400 block">Rider Rating</span>
                        <strong class="font-mono text-slate-900 text-sm">${rider.rating} ★</strong>
                    </div>
                </div>
                <div class="flex items-center justify-between pt-2 border-t border-slate-100">
                    <span class="text-xs text-slate-500">${rider.phone}</span>
                    <label class="inline-flex items-center gap-2 cursor-pointer">
                        <span class="text-xs font-semibold text-slate-600">Shift Active</span>
                        <input type="checkbox" ${rider.online ? 'checked' : ''} onchange="toggleRiderShift(${idx})" class="w-4 h-4 accent-emerald-600 rounded">
                    </label>
                </div>
            </div>
        `;
    }).join('');
}

function toggleRiderShift(idx) {
    const rider = state.riders[idx];
    rider.online = !rider.online;
    rider.status = rider.online ? 'Available' : 'Offline';
    saveState();
    showToast(`${rider.name} is now ${rider.status}`, 'info');
    renderRidersGrid();
}

function openAddRiderModal() {
    const m = document.getElementById('add-rider-modal');
    if (!m) return;
    m.classList.remove('hidden');
    m.classList.add('flex');
}

function closeAddRiderModal() {
    const m = document.getElementById('add-rider-modal');
    if (!m) return;
    m.classList.add('hidden');
    m.classList.remove('flex');
}

function handleAddRider(e) {
    e.preventDefault();
    const name = document.getElementById('new-rider-name').value.trim();
    const phone = document.getElementById('new-rider-phone').value.trim();
    const vehicle = document.getElementById('new-rider-vehicle').value.trim().toUpperCase();

    state.riders.unshift({
        id: 'RDR-' + (state.riders.length + 1),
        name,
        phone,
        vehicle,
        status: 'Available',
        activeOrder: null,
        deliveriesToday: 0,
        rating: 5.0,
        online: true
    });
    saveState();
    e.target.reset();
    closeAddRiderModal();
    renderRidersGrid();
    showToast(`Rider ${name} onboarded!`, 'success');
}

function renderCustomersTable() {
    const tbody = document.getElementById('customers-tbody');
    if (!tbody) return;

    tbody.innerHTML = state.customers.map(c => `
        <tr class="hover:bg-slate-50">
            <td class="py-3.5 px-4 font-semibold text-slate-900">${c.name}</td>
            <td class="py-3.5 px-4 font-mono text-xs text-slate-600">${c.phone}</td>
            <td class="py-3.5 px-4 font-mono font-bold">${c.orders}</td>
            <td class="py-3.5 px-4 font-mono font-bold text-emerald-700">₹${c.spent.toLocaleString('en-IN')}</td>
            <td class="py-3.5 px-4 text-xs text-slate-600">${c.fav}</td>
            <td class="py-3.5 px-4">
                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold ${c.tier === 'Gold VIP' ? 'bg-amber-100 text-amber-800' : 'bg-slate-100 text-slate-700'}">${c.tier}</span>
            </td>
        </tr>
    `).join('');
}

function renderPromosGrid() {
    const grid = document.getElementById('promos-grid');
    if (!grid) return;

    grid.innerHTML = state.promos.map((p, idx) => `
        <div class="bg-white rounded-2xl p-5 border border-slate-200/90 shadow-xs flex flex-col justify-between space-y-4">
            <div>
                <div class="flex items-center justify-between">
                    <span class="px-3 py-1 rounded-lg bg-orange-50 border border-dashed border-orange-400 font-mono text-sm font-extrabold text-orange-700">
                        ${p.code}
                    </span>
                    <span class="text-sm font-extrabold text-emerald-600">${p.discount}</span>
                </div>
                <p class="text-xs text-slate-600 mt-3 leading-relaxed">${p.desc}</p>
            </div>
            <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                <span class="text-slate-500">Min Cart: <strong class="font-mono text-slate-800">₹${p.minCart}</strong> • ${p.usedCount} uses</span>
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" ${p.active ? 'checked' : ''} onchange="togglePromoStatus(${idx})" class="sr-only peer">
                    <div class="w-9 h-5 bg-slate-300 rounded-full peer peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-emerald-500"></div>
                </label>
            </div>
        </div>
    `).join('');
}

function togglePromoStatus(idx) {
    state.promos[idx].active = !state.promos[idx].active;
    saveState();
    showToast(`Coupon ${state.promos[idx].code} is now ${state.promos[idx].active ? 'Active' : 'Disabled'}`, 'info');
    renderPromosGrid();
}

function openAddPromoModal() {
    const m = document.getElementById('add-promo-modal');
    if (!m) return;
    m.classList.remove('hidden');
    m.classList.add('flex');
}

function closeAddPromoModal() {
    const m = document.getElementById('add-promo-modal');
    if (!m) return;
    m.classList.add('hidden');
    m.classList.remove('flex');
}

function handleAddPromo(e) {
    e.preventDefault();
    const code = document.getElementById('new-promo-code').value.trim().toUpperCase();
    const discount = document.getElementById('new-promo-discount').value.trim();
    const minCart = parseInt(document.getElementById('new-promo-min').value, 10);

    state.promos.unshift({
        code,
        discount,
        desc: `Valid on orders above ₹${minCart} across all dishes.`,
        minCart,
        usedCount: 0,
        active: true
    });

    saveState();
    e.target.reset();
    closeAddPromoModal();
    renderPromosGrid();
    showToast(`Promo code ${code} published!`, 'success');
}

// ==================== CHART.JS ANALYTICS ====================
function initCharts() {
    const revCanvas = document.getElementById('revenueChart');
    if (revCanvas && typeof Chart !== 'undefined') {
        const ctx = revCanvas.getContext('2d');
        revenueChartInstance = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['12 PM', '2 PM', '4 PM', '6 PM', '8 PM', '10 PM', '11 PM'],
                datasets: [
                    {
                        label: 'Revenue (₹)',
                        data: [5400, 8900, 4200, 6800, 12400, 8200, 3020],
                        backgroundColor: '#f97316',
                        borderRadius: 8,
                        barThickness: 22,
                        yAxisID: 'y'
                    },
                    {
                        label: 'Orders',
                        data: [14, 24, 11, 19, 34, 22, 8],
                        type: 'line',
                        borderColor: '#10b981',
                        backgroundColor: '#10b981',
                        borderWidth: 2.5,
                        tension: 0.35,
                        pointRadius: 4,
                        yAxisID: 'y1'
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                plugins: {
                    legend: { position: 'top', labels: { usePointStyle: true, boxWidth: 8, font: { family: 'Inter', size: 11 } } }
                },
                scales: {
                    x: { grid: { display: false }, ticks: { font: { family: 'Inter', size: 11 } } },
                    y: {
                        type: 'linear',
                        position: 'left',
                        grid: { color: '#f1f5f9' },
                        ticks: {
                            font: { family: 'JetBrains Mono', size: 10 },
                            callback: val => '₹' + (val / 1000) + 'k'
                        }
                    },
                    y1: {
                        type: 'linear',
                        position: 'right',
                        grid: { drawOnChartArea: false },
                        ticks: { font: { family: 'JetBrains Mono', size: 10 } }
                    }
                }
            }
        });
    }

    const catCanvas = document.getElementById('categoryDoughnutChart');
    if (catCanvas && typeof Chart !== 'undefined') {
        const catCtx = catCanvas.getContext('2d');
        categoryChartInstance = new Chart(catCtx, {
            type: 'doughnut',
            data: {
                labels: ['Biryani & Rice', 'Curries & Mains', 'Starters & Kebabs', 'Breads & Naan', 'Beverages'],
                datasets: [{
                    data: [42, 26, 17, 9, 6],
                    backgroundColor: ['#f97316', '#10b981', '#3b82f6', '#f59e0b', '#8b5cf6'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '68%',
                plugins: {
                    legend: { position: 'right', labels: { usePointStyle: true, font: { family: 'Inter', size: 12 } } }
                }
            }
        });
    }
}

function updateChartRange(range) {
    if (!revenueChartInstance) return;
    const btnDaily = document.getElementById('chart-btn-daily');
    const btnWeekly = document.getElementById('chart-btn-weekly');

    if (range === 'daily') {
        btnDaily.className = 'px-3 py-1 rounded-lg text-xs font-semibold bg-white text-slate-900 shadow-xs transition-all';
        btnWeekly.className = 'px-3 py-1 rounded-lg text-xs font-semibold text-slate-600 hover:text-slate-900 transition-all';
        revenueChartInstance.data.labels = ['12 PM', '2 PM', '4 PM', '6 PM', '8 PM', '10 PM', '11 PM'];
        revenueChartInstance.data.datasets[0].data = [5400, 8900, 4200, 6800, 12400, 8200, 3020];
        revenueChartInstance.data.datasets[1].data = [14, 24, 11, 19, 34, 22, 8];
    } else {
        btnWeekly.className = 'px-3 py-1 rounded-lg text-xs font-semibold bg-white text-slate-900 shadow-xs transition-all';
        btnDaily.className = 'px-3 py-1 rounded-lg text-xs font-semibold text-slate-600 hover:text-slate-900 transition-all';
        revenueChartInstance.data.labels = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
        revenueChartInstance.data.datasets[0].data = [34200, 38900, 41500, 44100, 58900, 72400, 68900];
        revenueChartInstance.data.datasets[1].data = [92, 104, 112, 118, 156, 194, 182];
    }
    revenueChartInstance.update();
}
