<!-- ==================== ORDER DETAILS & KOT MODAL ==================== -->
<div id="order-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
    <div class="bg-white rounded-2xl max-w-lg w-full shadow-2xl border border-slate-200 overflow-hidden animate-in fade-in zoom-in-95 duration-150">
        <div class="px-6 py-4 bg-slate-50 border-b border-slate-200 flex items-center justify-between">
            <div>
                <div class="flex items-center gap-2.5">
                    <h3 id="modal-order-id" class="text-base font-extrabold font-mono text-slate-900">#ORD-8942</h3>
                    <span id="modal-order-status" class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">Pending</span>
                </div>
                <p id="modal-order-time" class="text-xs text-slate-500 mt-0.5">Placed 4 mins ago</p>
            </div>
            <button onclick="closeOrderModal()" class="p-2 text-slate-400 hover:text-slate-700 rounded-xl hover:bg-slate-200/50">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <div class="p-6 space-y-5 max-h-[75vh] overflow-y-auto">
            <!-- Customer & Delivery Address -->
            <div class="bg-slate-50 p-3.5 rounded-xl border border-slate-200/70 space-y-1.5">
                <div class="flex items-center justify-between">
                    <span id="modal-customer-name" class="text-sm font-bold text-slate-900">Aarav Sharma</span>
                    <span id="modal-customer-phone" class="text-xs font-mono text-slate-600">+91 98450 11223</span>
                </div>
                <p id="modal-customer-address" class="text-xs text-slate-600 leading-relaxed">
                    <i class="fa-solid fa-location-dot text-orange-500 mr-1"></i> Flat 402, Palm Meadows Apt, 12th Main Indiranagar, Bengaluru
                </p>
            </div>

            <!-- Itemized Breakdown -->
            <div>
                <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-2.5">Order Items</h4>
                <div id="modal-order-items" class="divide-y divide-slate-100 border-y border-slate-100"></div>
            </div>

            <!-- Bill & Payment Info -->
            <div class="space-y-1.5 text-xs">
                <div class="flex justify-between text-slate-500">
                    <span>Item Subtotal</span>
                    <span id="modal-subtotal" class="font-mono">₹0</span>
                </div>
                <div class="flex justify-between text-slate-500">
                    <span>GST (5%) & Packaging</span>
                    <span id="modal-taxes" class="font-mono">₹45</span>
                </div>
                <div class="flex justify-between text-sm font-bold text-slate-900 pt-2 border-t border-slate-100">
                    <span>Grand Total</span>
                    <span id="modal-total" class="font-mono text-base">₹0</span>
                </div>
                <div class="pt-2 flex items-center justify-between">
                    <span class="text-slate-500">Payment Gateway</span>
                    <span id="modal-payment-badge" class="px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-700 font-semibold">UPI • Paid</span>
                </div>
            </div>

            <!-- KOT Thermal Preview Box (Toggleable) -->
            <div id="kot-preview-box" class="hidden bg-amber-50/70 border border-dashed border-amber-400 rounded-xl p-4 font-mono text-xs text-slate-800 space-y-2">
                <div class="text-center border-b border-dashed border-amber-400 pb-2">
                    <p class="font-bold">*** KITCHEN ORDER TICKET ***</p>
                    <p id="kot-order-ref">ORDER #ORD-8942 | DINE-OUT</p>
                </div>
                <div id="kot-items-list" class="space-y-1"></div>
                <div class="border-t border-dashed border-amber-400 pt-2 text-[11px] text-slate-600">
                    Note: Medium spicy, pack extra mint chutney & raita.
                </div>
            </div>
        </div>

        <div class="px-6 py-4 bg-slate-50 border-t border-slate-200 flex flex-wrap items-center justify-between gap-3">
            <button onclick="toggleKotPreview()" class="px-3.5 py-2 rounded-xl border border-slate-300 bg-white hover:bg-slate-100 text-xs font-semibold text-slate-700 flex items-center gap-2">
                <i class="fa-solid fa-print"></i> Print KOT Preview
            </button>
            <div id="modal-action-container"></div>
        </div>
    </div>
</div>

<!-- ==================== ADD NEW DISH MODAL ==================== -->
<div id="add-dish-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
    <div class="bg-white rounded-2xl max-w-md w-full shadow-2xl border border-slate-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-base font-bold text-slate-900">Add New Menu Dish</h3>
            <button onclick="closeAddDishModal()" class="p-1.5 text-slate-400 hover:text-slate-700 rounded-lg">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <form onsubmit="handleAddDish(event)" class="p-6 space-y-4">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Dish Name *</label>
                <input type="text" id="new-dish-name" required placeholder="e.g., Hyderabadi Chicken Dum Biryani" class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm focus:border-orange-500 outline-none">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Category *</label>
                    <select id="new-dish-category" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-sm focus:border-orange-500 outline-none">
                        <option value="Biryani & Rice">Biryani & Rice</option>
                        <option value="Starters & Kebabs">Starters & Kebabs</option>
                        <option value="Curries & Mains">Curries & Mains</option>
                        <option value="Breads & Naan">Breads & Naan</option>
                        <option value="Beverages & Desserts">Beverages & Desserts</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Dietary Type *</label>
                    <select id="new-dish-veg" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-sm focus:border-orange-500 outline-none">
                        <option value="veg">Pure Veg</option>
                        <option value="non-veg">Non-Veg</option>
                    </select>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Price (₹) *</label>
                    <input type="number" id="new-dish-price" required min="20" placeholder="320" class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm focus:border-orange-500 outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Prep Time (mins) *</label>
                    <input type="number" id="new-dish-prep" required min="5" value="18" class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm focus:border-orange-500 outline-none">
                </div>
            </div>
            <div class="pt-3 flex justify-end gap-2">
                <button type="button" onclick="closeAddDishModal()" class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100">Cancel</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-orange-600 hover:bg-orange-700 text-white text-xs font-semibold">Add to Menu</button>
            </div>
        </form>
    </div>
</div>

<!-- ==================== ADD PROMO CODE MODAL ==================== -->
<div id="add-promo-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
    <div class="bg-white rounded-2xl max-w-md w-full shadow-2xl border border-slate-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-base font-bold text-slate-900">Create New Promo Code</h3>
            <button onclick="closeAddPromoModal()" class="p-1.5 text-slate-400 hover:text-slate-700 rounded-lg">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <form onsubmit="handleAddPromo(event)" class="p-6 space-y-4">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Coupon Code *</label>
                <input type="text" id="new-promo-code" required placeholder="e.g., BIRYANI150" class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm font-mono uppercase focus:border-orange-500 outline-none">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Discount Label *</label>
                    <input type="text" id="new-promo-discount" required placeholder="₹150 OFF or 20% OFF" class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm focus:border-orange-500 outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Min Order Value (₹) *</label>
                    <input type="number" id="new-promo-min" required value="499" class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm focus:border-orange-500 outline-none">
                </div>
            </div>
            <div class="pt-3 flex justify-end gap-2">
                <button type="button" onclick="closeAddPromoModal()" class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100">Cancel</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-orange-600 hover:bg-orange-700 text-white text-xs font-semibold">Publish Coupon</button>
            </div>
        </form>
    </div>
</div>

<!-- ==================== ADD RIDER MODAL ==================== -->
<div id="add-rider-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
    <div class="bg-white rounded-2xl max-w-md w-full shadow-2xl border border-slate-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-base font-bold text-slate-900">Onboard Delivery Partner</h3>
            <button onclick="closeAddRiderModal()" class="p-1.5 text-slate-400 hover:text-slate-700 rounded-lg">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <form onsubmit="handleAddRider(event)" class="p-6 space-y-4">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Rider Full Name *</label>
                <input type="text" id="new-rider-name" required placeholder="e.g., Karthik Nair" class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm focus:border-orange-500 outline-none">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Phone Number *</label>
                    <input type="text" id="new-rider-phone" required placeholder="+91 98765 43210" class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm focus:border-orange-500 outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Vehicle Number *</label>
                    <input type="text" id="new-rider-vehicle" required placeholder="KA-03-EQ-4512" class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm font-mono uppercase focus:border-orange-500 outline-none">
                </div>
            </div>
            <div class="pt-3 flex justify-end gap-2">
                <button type="button" onclick="closeAddRiderModal()" class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100">Cancel</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold">Add Rider</button>
            </div>
        </form>
    </div>
</div>
