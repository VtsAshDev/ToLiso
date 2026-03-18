<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Toliso Dashboard</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #0d0d0d; color: #ffffff; }
        .sidebar-bg { background-color: #09090b; }
        .border-subtle { border-color: #27272a; }
        .card-bg { background-color: #18181b; }
        .input-bg { background-color: #0d0d0d; }
        .text-muted { color: #a1a1aa; }
        .text-green-amount { color: #22c55e; }
        .text-red-amount { color: #ef4444; }
        .bg-purple-btn { background: linear-gradient(135deg, #a855f7, #d8b4fe); }
        .bg-promo-card { background: linear-gradient(135deg, #d946ef, #f97316); }
        .hover-item:hover { background-color: rgba(255, 255, 255, 0.05); }
        
        /* Custom scrollbar */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #3f3f46; border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: #52525b; }
    </style>
</head>
<body class="antialiased flex h-screen overflow-hidden text-sm">

    <!-- Sidebar -->
    <aside class="w-[260px] sidebar-bg border-r border-subtle flex flex-col justify-between py-6 px-4 shrink-0">
        <div>
            <!-- Logo -->
            <div class="flex items-center gap-3 px-3 mb-10">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-pink-500 to-orange-400 flex items-center justify-center shadow-lg">
                    <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div>
                    <h1 class="text-xl font-bold tracking-tight">Toliso</h1>
                    <p class="text-xs text-muted">Finance Pro</p>
                </div>
            </div>

            <!-- Navigation -->
            <nav class="space-y-2">
                <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-[#1e1b4b] text-[#c084fc] font-medium border border-[#312e81]">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                    </svg>
                    Dashboard
                </a>
                <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-xl text-muted hover-item transition-colors">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                    </svg>
                    Transactions
                </a>
                <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-xl text-muted hover-item transition-colors">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                    Reports
                </a>
                <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-xl text-muted hover-item transition-colors">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    Settings
                </a>
            </nav>
        </div>

        <!-- User Profile -->
        <div class="card-bg p-3 rounded-xl border border-subtle flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-full bg-[#27272a] flex items-center justify-center text-muted">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div>
                    <p class="font-semibold text-xs">Toliso User</p>
                    <p class="text-[10px] text-muted">USER@TOLISO.COM</p>
                </div>
            </div>
            <button class="text-muted hover:text-white transition-colors">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
            </button>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 overflow-y-auto px-10 pb-10">
        
        <!-- Header -->
        <header class="flex items-center justify-between py-10 border-b border-subtle pb-6 mb-8">
            <div>
                <h2 class="text-3xl font-bold mb-1">Welcome back, Toliso</h2>
                <div class="flex items-center gap-2 text-muted text-sm">
                    <span class="w-2 h-2 rounded-full bg-green-500"></span>
                    Your financial health is stable today.
                </div>
            </div>

            <div class="flex items-center gap-8">
                <div class="flex items-center bg-[#18181b] border border-subtle rounded-full px-4 py-2 gap-3">
                    <span class="font-medium text-sm">October 2023</span>
                    <svg class="w-4 h-4 text-muted" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>

                <div class="text-right flex items-center gap-4">
                    <div>
                        <p class="text-[10px] font-bold tracking-widest text-muted uppercase mb-1 text-right">Saldo Atual</p>
                        <div class="flex items-center gap-3">
                            <span class="text-3xl font-bold">R$ 12.450,00</span>
                            <button class="w-8 h-8 rounded-full bg-[#18181b] border border-subtle flex items-center justify-center text-muted hover:text-white transition-colors">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <button class="w-12 h-12 rounded-full border border-subtle flex items-center justify-center relative hover:bg-[#18181b] transition-colors">
                    <svg class="w-6 h-6 text-muted" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                    </svg>
                    <span class="absolute top-3 right-3 w-2 h-2 rounded-full bg-white"></span>
                </button>
            </div>
        </header>

        <!-- Dashboard Content Grid -->
        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
            
            <!-- Left Column (Wider) -->
            <div class="xl:col-span-2 flex flex-col gap-6">
                
                <!-- Register Transaction Card -->
                <section class="card-bg rounded-2xl p-6 border border-subtle">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-7 h-7 rounded-full bg-[#c084fc] flex items-center justify-center text-white">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold">Register Transaction</h3>
                    </div>

                    <!-- Toggle Income/Expense -->
                    <div class="flex p-1 bg-[#101010] rounded-xl w-72 mb-8 border border-subtle">
                        <button class="flex-1 py-2 text-center text-[#c084fc] font-medium text-sm bg-[#1e1b4b] rounded-lg">Income</button>
                        <button class="flex-1 py-2 text-center text-muted font-medium text-sm rounded-lg hover:text-white transition-colors">Expense</button>
                    </div>

                    <div class="flex items-end gap-6 mb-8">
                        <!-- Amount -->
                        <div class="flex-1">
                            <label class="block text-xs font-bold tracking-widest text-muted uppercase mb-3">Amount</label>
                            <div class="bg-[#101010] border border-subtle rounded-2xl p-4 flex items-center h-20">
                                <span class="text-3xl font-bold text-muted mr-3">R$</span>
                                <input type="text" placeholder="0,00" class="bg-transparent text-4xl font-bold w-full focus:outline-none placeholder-zinc-700">
                            </div>
                        </div>

                        <!-- Category -->
                        <div class="flex-1">
                            <label class="block text-xs font-bold tracking-widest text-muted uppercase mb-3">Category</label>
                            <div class="flex gap-4">
                                <!-- Food (Selected) -->
                                <button class="flex flex-col items-center gap-2 group">
                                    <div class="w-14 h-14 rounded-full border border-[#4c1d95] bg-[#3b0764] flex items-center justify-center shadow-[0_0_15px_rgba(168,85,247,0.3)]">
                                        <svg class="w-6 h-6 text-[#c084fc]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 15.546c-.523 0-1.046.151-1.5.454a2.704 2.704 0 01-3 0 2.704 2.704 0 00-3 0 2.704 2.704 0 01-3 0 2.704 2.704 0 00-3 0 2.704 2.704 0 01-3 0 2.701 2.701 0 00-1.5-.454M9 6v2m3-2v2m3-2v2M9 3h.01M12 3h.01M15 3h.01M21 21v-7a2 2 0 00-2-2H5a2 2 0 00-2 2v7h18zm-3-9v-2a2 2 0 00-2-2H8a2 2 0 00-2 2v2h12z" />
                                        </svg>
                                    </div>
                                    <span class="text-[11px] font-bold text-[#c084fc]">Food</span>
                                </button>
                                <!-- Transport -->
                                <button class="flex flex-col items-center gap-2 group">
                                    <div class="w-14 h-14 rounded-full bg-[#101010] flex items-center justify-center border border-subtle group-hover:border-zinc-500 transition-colors">
                                        <svg class="w-6 h-6 text-muted group-hover:text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                                        </svg>
                                    </div>
                                    <span class="text-[11px] font-bold text-muted group-hover:text-white transition-colors">Transp</span>
                                </button>
                                <!-- Leisure -->
                                <button class="flex flex-col items-center gap-2 group">
                                    <div class="w-14 h-14 rounded-full bg-[#101010] flex items-center justify-center border border-subtle group-hover:border-zinc-500 transition-colors">
                                        <svg class="w-6 h-6 text-muted group-hover:text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </div>
                                    <span class="text-[11px] font-bold text-muted group-hover:text-white transition-colors">Leisure</span>
                                </button>
                                <!-- Other -->
                                <button class="flex flex-col items-center gap-2 group">
                                    <div class="w-14 h-14 rounded-full bg-[#101010] flex items-center justify-center border border-subtle group-hover:border-zinc-500 transition-colors">
                                        <svg class="w-6 h-6 text-muted group-hover:text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h.01M12 12h.01M19 12h.01M6 12a1 1 0 11-2 0 1 1 0 012 0zm7 0a1 1 0 11-2 0 1 1 0 012 0zm7 0a1 1 0 11-2 0 1 1 0 012 0z" />
                                        </svg>
                                    </div>
                                    <span class="text-[11px] font-bold text-muted group-hover:text-white transition-colors">Other</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="flex gap-4">
                        <input type="text" placeholder="Add a description (optional)" class="flex-1 bg-[#101010] border border-subtle rounded-xl px-5 py-4 focus:outline-none focus:border-[#c084fc] transition-colors text-sm">
                        <button class="bg-gradient-to-r from-[#a855f7] to-[#d8b4fe] text-white font-bold py-4 px-8 rounded-xl hover:opacity-90 transition-opacity shadow-[0_4px_20px_rgba(168,85,247,0.4)]">
                            Save Transaction
                        </button>
                    </div>
                </section>

                <!-- Recent Activity -->
                <section class="card-bg rounded-2xl p-6 border border-subtle">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-xl font-bold">Recent Activity</h3>
                        <div class="flex items-center gap-2 bg-[#101010] p-1 rounded-xl border border-subtle">
                            <button class="px-4 py-1.5 text-xs font-medium bg-[#27272a] text-white rounded-lg">All</button>
                            <button class="px-4 py-1.5 text-xs font-medium text-muted hover:text-white transition-colors">Income</button>
                            <button class="px-4 py-1.5 text-xs font-medium text-muted hover:text-white transition-colors">Expense</button>
                            <button class="px-4 py-1.5 text-xs font-semibold text-[#c084fc] ml-2">View all</button>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="text-[10px] font-bold tracking-wider text-muted uppercase border-b border-subtle">
                                    <th class="pb-3 pl-2">Transaction & Category</th>
                                    <th class="pb-3 text-center">Status</th>
                                    <th class="pb-3">Date</th>
                                    <th class="pb-3 text-right pr-2">Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Item 1 -->
                                <tr class="border-b border-subtle hover:bg-[#1f1f22] transition-colors group">
                                    <td class="py-4 pl-2">
                                        <div class="flex items-center gap-4">
                                            <div class="w-12 h-12 rounded-full bg-[#101010] border border-subtle flex items-center justify-center">
                                                <svg class="w-5 h-5 text-muted" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                                                </svg>
                                            </div>
                                            <div>
                                                <p class="font-bold text-white mb-0.5 group-hover:text-[#c084fc] transition-colors">Supermarket Store</p>
                                                <div class="flex items-center gap-1.5 text-xs text-muted font-medium uppercase tracking-wider">
                                                    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                                                    </svg>
                                                    Food
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-4 text-center">
                                        <span class="inline-block px-3 py-1 bg-[#101010] border border-subtle rounded-full text-[10px] font-bold uppercase tracking-wider text-muted">Cleared</span>
                                    </td>
                                    <td class="py-4 text-sm text-muted">12/10/2023</td>
                                    <td class="py-4 text-right pr-2">
                                        <span class="font-bold text-red-amount">- R$ 250,00</span>
                                    </td>
                                </tr>
                                
                                <!-- Item 2 -->
                                <tr class="border-b border-subtle hover:bg-[#1f1f22] transition-colors group">
                                    <td class="py-4 pl-2">
                                        <div class="flex items-center gap-4">
                                            <div class="w-12 h-12 rounded-full border border-[#166534] bg-[#052e16] flex items-center justify-center">
                                                <svg class="w-5 h-5 text-green-amount" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                            </div>
                                            <div>
                                                <p class="font-bold text-white mb-0.5 group-hover:text-[#c084fc] transition-colors">Monthly Salary</p>
                                                <div class="flex items-center gap-1.5 text-xs text-muted font-medium uppercase tracking-wider">
                                                    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                                    </svg>
                                                    Salary
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-4 text-center">
                                        <span class="inline-block px-3 py-1 border border-[#166534] bg-[#052e16] rounded-full text-[10px] font-bold uppercase tracking-wider text-green-amount">Received</span>
                                    </td>
                                    <td class="py-4 text-sm text-muted">10/10/2023</td>
                                    <td class="py-4 text-right pr-2">
                                        <span class="font-bold text-green-amount">+ R$ 4.500,00</span>
                                    </td>
                                </tr>

                                <!-- Item 3 -->
                                <tr class="hover:bg-[#1f1f22] transition-colors group">
                                    <td class="py-4 pl-2">
                                        <div class="flex items-center gap-4">
                                            <div class="w-12 h-12 rounded-full bg-[#101010] border border-subtle flex items-center justify-center">
                                                <svg class="w-5 h-5 text-muted" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                                                </svg>
                                            </div>
                                            <div>
                                                <p class="font-bold text-white mb-0.5 group-hover:text-[#c084fc] transition-colors">Uber Ride</p>
                                                <div class="flex items-center gap-1.5 text-xs text-muted font-medium uppercase tracking-wider">
                                                    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                                                    </svg>
                                                    Transport
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-4 text-center">
                                        <span class="inline-block px-3 py-1 bg-[#101010] border border-subtle rounded-full text-[10px] font-bold uppercase tracking-wider text-muted">Pending</span>
                                    </td>
                                    <td class="py-4 text-sm text-muted">09/10/2023</td>
                                    <td class="py-4 text-right pr-2">
                                        <span class="font-bold text-red-amount">- R$ 45,00</span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </section>
                
                <footer class="flex items-center justify-between text-xs font-bold tracking-widest text-muted uppercase mt-4">
                    <p>&copy; 2023 TOLISO FINANCE. 256-BIT AES ENCRYPTED.</p>
                    <div class="flex gap-6">
                        <a href="#" class="hover:text-white transition-colors">Privacy Policy</a>
                        <a href="#" class="hover:text-white transition-colors">Terms of Service</a>
                        <a href="#" class="hover:text-white transition-colors">Support</a>
                    </div>
                </footer>
            </div>

            <!-- Right Column (Sidebar-ish) -->
            <div class="flex flex-col gap-6">
                
                <!-- This Month's Summary -->
                <section class="card-bg rounded-2xl p-6 border border-subtle">
                    <h3 class="text-[11px] font-bold tracking-widest text-muted uppercase mb-8">This Month's Summary</h3>
                    
                    <div class="space-y-6 mb-8">
                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-sm font-medium text-muted">Total Income</span>
                                <span class="text-lg font-bold text-green-amount">R$ 5.200,00</span>
                            </div>
                            <div class="w-full h-2.5 bg-[#101010] rounded-full overflow-hidden border border-subtle">
                                <div class="h-full bg-green-500 rounded-full" style="width: 75%"></div>
                            </div>
                        </div>

                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-sm font-medium text-muted">Total Expenses</span>
                                <span class="text-lg font-bold text-red-amount">R$ 3.450,00</span>
                            </div>
                            <div class="w-full h-2.5 bg-[#101010] rounded-full overflow-hidden border border-subtle">
                                <div class="h-full bg-red-500 rounded-full" style="width: 45%"></div>
                            </div>
                        </div>
                    </div>

                    <div class="border-t border-subtle pt-6 flex items-center justify-between">
                        <span class="font-bold">Net Savings</span>
                        <span class="px-3 py-1 rounded-full border border-[#166534] bg-[#052e16] text-xs font-bold text-green-amount">
                            +24% vs last month
                        </span>
                    </div>
                </section>

                <!-- Promo Card -->
                <section class="bg-promo-card rounded-2xl p-8 relative overflow-hidden shadow-xl text-white">
                    <!-- Subtle background pattern/star -->
                    <div class="absolute -bottom-8 -right-8 opacity-20 transform rotate-12">
                        <svg width="150" height="150" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z" />
                        </svg>
                    </div>

                    <div class="relative z-10">
                        <h3 class="text-xl font-bold mb-3 leading-tight">Master your savings with<br>Toliso Pro</h3>
                        <p class="text-sm text-pink-100 mb-6 opacity-90 leading-relaxed max-w-[200px]">Get custom insights and unlimited accounts tracking.</p>
                        <button class="bg-white text-purple-700 font-bold py-2.5 px-6 rounded-full hover:bg-zinc-100 transition-colors shadow-lg">
                            Upgrade Now
                        </button>
                    </div>
                </section>

            </div>

        </div>
    </main>
</body>
</html>
