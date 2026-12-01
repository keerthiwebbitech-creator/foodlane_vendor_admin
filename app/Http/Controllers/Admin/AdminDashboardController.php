<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function landing(): View
    {
        return view('landing');
    }

    public function login(): View
    {
        return view('admin.login');
    }

    public function authenticate(Request $request): RedirectResponse
    {
        return redirect()->route('admin.dashboard');
    }

    public function index(): View
    {
        return view('admin.pages.index', ['seedData' => $this->seedData()]);
    }

    public function orders(): View
    {
        return view('admin.pages.orders', ['seedData' => $this->seedData()]);
    }

    public function menu(): View
    {
        return view('admin.pages.menu', ['seedData' => $this->seedData()]);
    }

    public function categories(): View
    {
        return view('admin.pages.categories', ['seedData' => $this->seedData()]);
    }

    public function riders(): View
    {
        return view('admin.pages.riders', ['seedData' => $this->seedData()]);
    }

    public function customers(): View
    {
        return view('admin.pages.customers', ['seedData' => $this->seedData()]);
    }

    public function promos(): View
    {
        return view('admin.pages.promos', ['seedData' => $this->seedData()]);
    }

    public function analytics(): View
    {
        return view('admin.pages.analytics', ['seedData' => $this->seedData()]);
    }

    public function settings(): View
    {
        return view('admin.pages.settings', ['seedData' => $this->seedData()]);
    }

    private function seedData(): array
    {
        return [
            'todayRevenue' => 48920,
            'menuItems' => [
                ['id' => 101, 'name' => 'Hyderabadi Chicken Dum Biryani', 'category' => 'Biryani & Rice', 'veg' => false, 'price' => 349, 'prepTime' => 20, 'inStock' => true, 'soldToday' => 84, 'img' => 'https://images.unsplash.com/photo-1563379091339-03b21ab4a4f8?auto=format&fit=crop&w=300&q=80'],
                ['id' => 102, 'name' => 'Smoky Paneer Tikka Platter', 'category' => 'Starters & Kebabs', 'veg' => true, 'price' => 279, 'prepTime' => 15, 'inStock' => true, 'soldToday' => 62, 'img' => 'https://images.unsplash.com/photo-1567188040759-fb8a883dc6d8?auto=format&fit=crop&w=300&q=80'],
                ['id' => 103, 'name' => 'Old Delhi Butter Chicken', 'category' => 'Curries & Mains', 'veg' => false, 'price' => 379, 'prepTime' => 18, 'inStock' => true, 'soldToday' => 57, 'img' => 'https://images.unsplash.com/photo-1603894584373-5ac82b2ae398?auto=format&fit=crop&w=300&q=80'],
                ['id' => 104, 'name' => 'Garlic Butter Naan (2 Pcs)', 'category' => 'Breads & Naan', 'veg' => true, 'price' => 95, 'prepTime' => 8, 'inStock' => true, 'soldToday' => 112, 'img' => 'https://images.unsplash.com/photo-1626074353765-517a681e40be?auto=format&fit=crop&w=300&q=80'],
                ['id' => 105, 'name' => 'Paneer Lababdar Masala', 'category' => 'Curries & Mains', 'veg' => true, 'price' => 319, 'prepTime' => 16, 'inStock' => true, 'soldToday' => 45, 'img' => 'https://images.unsplash.com/photo-1631452180519-c014fe946bc7?auto=format&fit=crop&w=300&q=80'],
                ['id' => 106, 'name' => 'Belgian Hazelnut Cold Coffee', 'category' => 'Beverages & Desserts', 'veg' => true, 'price' => 159, 'prepTime' => 5, 'inStock' => true, 'soldToday' => 73, 'img' => 'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?auto=format&fit=crop&w=300&q=80'],
                ['id' => 107, 'name' => 'Mutton Galouti Kebab', 'category' => 'Starters & Kebabs', 'veg' => false, 'price' => 429, 'prepTime' => 22, 'inStock' => false, 'soldToday' => 29, 'img' => 'https://images.unsplash.com/photo-1599487488170-d11ec9c172f0?auto=format&fit=crop&w=300&q=80'],
                ['id' => 108, 'name' => 'Subz Nizami Handi Biryani', 'category' => 'Biryani & Rice', 'veg' => true, 'price' => 289, 'prepTime' => 18, 'inStock' => true, 'soldToday' => 41, 'img' => 'https://images.unsplash.com/photo-1589302168068-964664d93dc0?auto=format&fit=crop&w=300&q=80'],
            ],
            'orders' => [
                [
                    'id' => 'ORD-8945',
                    'customer' => 'Aarav Sharma',
                    'phone' => '+91 98450 11223',
                    'address' => 'Flat 402, Palm Meadows Apt, 12th Main Indiranagar, Bengaluru',
                    'items' => [
                        ['name' => 'Hyderabadi Chicken Dum Biryani', 'qty' => 2, 'price' => 349, 'veg' => false],
                        ['name' => 'Garlic Butter Naan (2 Pcs)', 'qty' => 1, 'price' => 95, 'veg' => true],
                    ],
                    'total' => 838,
                    'paymentMethod' => 'UPI (GPay)',
                    'paymentStatus' => 'Paid',
                    'status' => 'Pending',
                    'timeAgo' => '2 mins ago',
                    'timestamp' => 1700000500,
                    'rider' => null,
                ],
                [
                    'id' => 'ORD-8944',
                    'customer' => 'Priya Menon',
                    'phone' => '+91 99001 44556',
                    'address' => 'No. 18, 4th Cross, Koramangala 4th Block, Bengaluru',
                    'items' => [
                        ['name' => 'Smoky Paneer Tikka Platter', 'qty' => 1, 'price' => 279, 'veg' => true],
                        ['name' => 'Paneer Lababdar Masala', 'qty' => 1, 'price' => 319, 'veg' => true],
                        ['name' => 'Garlic Butter Naan (2 Pcs)', 'qty' => 2, 'price' => 95, 'veg' => true],
                    ],
                    'total' => 833,
                    'paymentMethod' => 'Razorpay Card',
                    'paymentStatus' => 'Paid',
                    'status' => 'Pending',
                    'timeAgo' => '5 mins ago',
                    'timestamp' => 1700000400,
                    'rider' => null,
                ],
                [
                    'id' => 'ORD-8943',
                    'customer' => 'Rohan Deshmukh',
                    'phone' => '+91 97412 88990',
                    'address' => 'B-704, Prestige Shantiniketan, Whitefield Main Rd',
                    'items' => [
                        ['name' => 'Old Delhi Butter Chicken', 'qty' => 1, 'price' => 379, 'veg' => false],
                        ['name' => 'Belgian Hazelnut Cold Coffee', 'qty' => 2, 'price' => 159, 'veg' => true],
                    ],
                    'total' => 742,
                    'paymentMethod' => 'UPI (PhonePe)',
                    'paymentStatus' => 'Paid',
                    'status' => 'Preparing',
                    'timeAgo' => '11 mins ago',
                    'timestamp' => 1700000300,
                    'rider' => null,
                ],
                [
                    'id' => 'ORD-8942',
                    'customer' => 'Ananya Iyer',
                    'phone' => '+91 98860 33221',
                    'address' => 'Villa 9, Diamond District, Old Airport Road',
                    'items' => [
                        ['name' => 'Subz Nizami Handi Biryani', 'qty' => 2, 'price' => 289, 'veg' => true],
                        ['name' => 'Belgian Hazelnut Cold Coffee', 'qty' => 1, 'price' => 159, 'veg' => true],
                    ],
                    'total' => 782,
                    'paymentMethod' => 'COD',
                    'paymentStatus' => 'Collect ₹782',
                    'status' => 'Preparing',
                    'timeAgo' => '15 mins ago',
                    'timestamp' => 1700000200,
                    'rider' => null,
                ],
                [
                    'id' => 'ORD-8941',
                    'customer' => 'Siddharth Verma',
                    'phone' => '+91 96111 77665',
                    'address' => '3rd Floor, TechPark Residency, Domlur Layout',
                    'items' => [
                        ['name' => 'Hyderabadi Chicken Dum Biryani', 'qty' => 1, 'price' => 349, 'veg' => false],
                        ['name' => 'Smoky Paneer Tikka Platter', 'qty' => 1, 'price' => 279, 'veg' => true],
                    ],
                    'total' => 673,
                    'paymentMethod' => 'UPI (Paytm)',
                    'paymentStatus' => 'Paid',
                    'status' => 'Out for Delivery',
                    'timeAgo' => '24 mins ago',
                    'timestamp' => 1700000100,
                    'rider' => 'Ramesh Kumar',
                ],
                [
                    'id' => 'ORD-8940',
                    'customer' => 'Neha Kulkarni',
                    'phone' => '+91 95388 12098',
                    'address' => '102, Greenview Enclave, HSR Layout Sector 2',
                    'items' => [
                        ['name' => 'Old Delhi Butter Chicken', 'qty' => 2, 'price' => 379, 'veg' => false],
                        ['name' => 'Garlic Butter Naan (2 Pcs)', 'qty' => 3, 'price' => 95, 'veg' => true],
                    ],
                    'total' => 1088,
                    'paymentMethod' => 'Razorpay UPI',
                    'paymentStatus' => 'Paid',
                    'status' => 'Delivered',
                    'timeAgo' => '42 mins ago',
                    'timestamp' => 1700000000,
                    'rider' => 'Suresh Gowda',
                ],
            ],
            'riders' => [
                ['id' => 'RDR-01', 'name' => 'Ramesh Kumar', 'phone' => '+91 98451 22334', 'vehicle' => 'KA-03-HK-9021', 'status' => 'On Delivery', 'activeOrder' => 'ORD-8941', 'deliveriesToday' => 14, 'rating' => 4.9, 'online' => true],
                ['id' => 'RDR-02', 'name' => 'Suresh Gowda', 'phone' => '+91 98452 55667', 'vehicle' => 'KA-01-EM-3310', 'status' => 'Available', 'activeOrder' => null, 'deliveriesToday' => 18, 'rating' => 4.8, 'online' => true],
                ['id' => 'RDR-03', 'name' => 'Imran Pasha', 'phone' => '+91 98453 88991', 'vehicle' => 'KA-05-JN-7742', 'status' => 'Available', 'activeOrder' => null, 'deliveriesToday' => 11, 'rating' => 4.7, 'online' => true],
                ['id' => 'RDR-04', 'name' => 'Manjunath S', 'phone' => '+91 98454 11002', 'vehicle' => 'KA-53-AB-1920', 'status' => 'Offline', 'activeOrder' => null, 'deliveriesToday' => 6, 'rating' => 4.6, 'online' => false],
            ],
            'promos' => [
                ['code' => 'FEAST200', 'discount' => '₹200 OFF', 'desc' => 'Flat ₹200 off on family biryani orders above ₹799', 'minCart' => 799, 'usedCount' => 142, 'active' => true],
                ['code' => 'SPICECRAFT20', 'discount' => '20% OFF', 'desc' => '20% instant discount up to ₹150 via UPI', 'minCart' => 399, 'usedCount' => 318, 'active' => true],
                ['code' => 'WELCOME100', 'discount' => '₹100 OFF', 'desc' => 'First order welcome treat for new diners', 'minCart' => 299, 'usedCount' => 89, 'active' => true],
                ['code' => 'MIDNIGHT50', 'discount' => '50% OFF', 'desc' => 'Late night cravings special (11 PM - 2 AM)', 'minCart' => 499, 'usedCount' => 64, 'active' => false],
            ],
            'customers' => [
                ['name' => 'Neha Kulkarni', 'phone' => '+91 95388 12098', 'orders' => 24, 'spent' => 18450, 'fav' => 'Old Delhi Butter Chicken', 'tier' => 'Gold VIP'],
                ['name' => 'Aarav Sharma', 'phone' => '+91 98450 11223', 'orders' => 19, 'spent' => 14290, 'fav' => 'Hyderabadi Chicken Dum Biryani', 'tier' => 'Gold VIP'],
                ['name' => 'Priya Menon', 'phone' => '+91 99001 44556', 'orders' => 12, 'spent' => 8940, 'fav' => 'Smoky Paneer Tikka Platter', 'tier' => 'Regular'],
                ['name' => 'Siddharth Verma', 'phone' => '+91 96111 77665', 'orders' => 9, 'spent' => 6410, 'fav' => 'Belgian Hazelnut Cold Coffee', 'tier' => 'Regular'],
                ['name' => 'Ananya Iyer', 'phone' => '+91 98860 33221', 'orders' => 6, 'spent' => 4320, 'fav' => 'Subz Nizami Handi Biryani', 'tier' => 'New'],
            ],
            'notifications' => [
                ['id' => 1, 'title' => 'New Order #ORD-8945', 'desc' => '₹838 • 2x Chicken Dum Biryani (UPI Paid)', 'time' => '2m ago', 'unread' => true],
                ['id' => 2, 'title' => 'Low Stock Alert', 'desc' => 'Mutton Galouti Kebab marked Out of Stock', 'time' => '18m ago', 'unread' => true],
                ['id' => 3, 'title' => 'Order #ORD-8940 Delivered', 'desc' => 'Delivered by Suresh Gowda in 26 mins', 'time' => '42m ago', 'unread' => false],
            ],
        ];
    }
}
