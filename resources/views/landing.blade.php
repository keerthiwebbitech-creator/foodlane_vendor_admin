<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SpiceCraft Cloud Kitchen — FoodLane</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>
<body class="bg-slate-50 text-slate-900 font-['Inter'] antialiased">
    <header class="bg-white border-b border-slate-200">
        <div class="max-w-6xl mx-auto px-6 h-16 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-orange-500 to-amber-600 flex items-center justify-center text-white shadow-sm">
                    <i class="fa-solid fa-fire-burner"></i>
                </div>
                <span class="font-bold text-lg tracking-tight">SpiceCraft</span>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.login') }}" class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-700 hover:bg-slate-100">Admin Login</a>
                <a href="{{ route('admin.dashboard') }}" class="px-4 py-2 rounded-xl bg-orange-600 hover:bg-orange-700 text-white text-xs font-semibold shadow-sm">Open Kitchen OS</a>
            </div>
        </div>
    </header>

    <main class="max-w-6xl mx-auto px-6 py-16">
        <div class="max-w-2xl space-y-5">
            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-orange-50 text-orange-700 text-xs font-semibold border border-orange-200">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                Indiranagar Cloud Hub • Accepting Orders
            </span>
            <h1 class="text-4xl sm:text-5xl font-extrabold tracking-tight text-slate-900">
                Authentic Cloud Kitchen Operations, Unified.
            </h1>
            <p class="text-base text-slate-600 leading-relaxed">
                Manage live orders, print Kitchen Order Tickets (KOT), toggle dish stock in real time, coordinate delivery riders, and track daily revenue from one command center.
            </p>
            <div class="flex flex-wrap gap-3 pt-2">
                <a href="{{ route('admin.dashboard') }}" class="px-5 py-3 rounded-xl bg-orange-600 hover:bg-orange-700 text-white text-sm font-semibold shadow-md shadow-orange-600/20 flex items-center gap-2">
                    Launch Admin Panel <i class="fa-solid fa-arrow-right"></i>
                </a>
                <a href="{{ route('admin.orders') }}" class="px-5 py-3 rounded-xl bg-white border border-slate-200 hover:bg-slate-100 text-slate-800 text-sm font-semibold">
                    View Live Kitchen Queue
                </a>
            </div>
        </div>
    </main>
</body>
</html>
