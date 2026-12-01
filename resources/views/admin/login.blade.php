<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In — SpiceCraft Kitchen OS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>
<body class="bg-slate-50 min-h-screen flex items-center justify-center p-4 font-['Inter']">
    <div class="w-full max-w-md bg-white rounded-2xl border border-slate-200 shadow-xl p-8 space-y-6">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-orange-500 to-amber-600 flex items-center justify-center text-white shadow-sm shadow-orange-500/30">
                <i class="fa-solid fa-fire-burner text-lg"></i>
            </div>
            <div>
                <h1 class="font-bold text-lg text-slate-900 leading-none">SpiceCraft</h1>
                <p class="text-xs text-slate-400 uppercase tracking-wider mt-1">Kitchen OS Admin</p>
            </div>
        </div>

        <div>
            <h2 class="text-xl font-bold text-slate-900">Sign in to Command Center</h2>
            <p class="text-xs text-slate-500 mt-1">Indiranagar Cloud Hub • FSSAI 11223344000891</p>
        </div>

        <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Manager Email</label>
                <input type="email" name="email" value="vikram@spicecraft.in" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-orange-500 outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Password</label>
                <input type="password" name="password" value="password123" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-orange-500 outline-none">
            </div>
            <button type="submit" class="w-full py-2.5 rounded-xl bg-orange-600 hover:bg-orange-700 text-white text-sm font-semibold shadow-sm shadow-orange-600/20 transition-all">
                Enter Kitchen OS
            </button>
        </form>

        <div class="text-center">
            <a href="{{ route('landing') }}" class="text-xs text-slate-500 hover:text-orange-600 font-medium">
                &larr; Back to Storefront
            </a>
        </div>
    </div>
</body>
</html>
