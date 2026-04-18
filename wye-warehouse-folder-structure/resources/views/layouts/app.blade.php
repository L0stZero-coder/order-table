<!DOCTYPE html>

        <title>{{ config('app.name', 'WYE Warehouse') }}</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-slate-50 text-slate-800 antialiased">
        <div class="min-h-screen lg:flex">
            <aside class="w-full border-b border-slate-200 bg-white lg:min-h-screen lg:w-72 lg:border-b-0 lg:border-r">
                <div class="flex items-center justify-between border-b border-slate-200 px-6 py-5">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-blue-600">WYE</p>
                        <h1 class="text-xl font-bold text-slate-900">Warehouse System</h1>
                    </div>
                </div>

                <nav class="space-y-1 px-4 py-4">
                    <a href="{{ route('dashboard') }}"
                       class="block rounded-xl px-4 py-3 text-sm font-medium transition {{ request()->routeIs('dashboard') ? 'bg-blue-600 text-white shadow-sm' : 'text-slate-700 hover:bg-slate-100' }}">
                        Dashboard
                    </a>

                    <div class="pt-4">
                        <p class="px-4 pb-2 text-xs font-semibold uppercase tracking-[0.2em] text-slate-400">Operations</p>
                        <div class="space-y-1">
                            <span class="block rounded-xl px-4 py-3 text-sm text-slate-400">Orders</span>
                            <span class="block rounded-xl px-4 py-3 text-sm text-slate-400">Processing Orders</span>
                            <span class="block rounded-xl px-4 py-3 text-sm text-slate-400">Completed Orders</span>
                            <span class="block rounded-xl px-4 py-3 text-sm text-slate-400">Paused Orders</span>
                            <span class="block rounded-xl px-4 py-3 text-sm text-slate-400">Cancelled Orders</span>
                            <span class="block rounded-xl px-4 py-3 text-sm text-slate-400">Shipments</span>
                            <span class="block rounded-xl px-4 py-3 text-sm text-slate-400">Dispatch Performance</span>
                        </div>
                    </div>

                    <div class="pt-4">
                        <p class="px-4 pb-2 text-xs font-semibold uppercase tracking-[0.2em] text-slate-400">Setup</p>
                        <div class="space-y-1">
                            <span class="block rounded-xl px-4 py-3 text-sm text-slate-400">Managers</span>
                            <span class="block rounded-xl px-4 py-3 text-sm text-slate-400">Units</span>
                            <span class="block rounded-xl px-4 py-3 text-sm text-slate-400">Settings</span>
                        </div>
                    </div>
                </nav>
            </aside>

            <div class="flex-1">
                <header class="border-b border-slate-200 bg-white">
                    <div class="flex flex-col gap-4 px-6 py-4 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <h2 class="text-2xl font-bold text-slate-900">{{ $header ?? 'Dashboard' }}</h2>
                            <p class="text-sm text-slate-500">Professional warehouse workflow management.</p>
                        </div>

                        <div class="flex items-center gap-3">
                            <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-2 text-sm">
                                <span class="font-medium text-slate-900">{{ auth()->user()->name }}</span>
                                <span class="ml-2 rounded-full bg-blue-100 px-2 py-1 text-xs font-semibold uppercase text-blue-700">
                                    {{ auth()->user()->role }}
                                </span>
                            </div>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="rounded-xl bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-700">
                                    Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </header>

                <main class="p-6">
                    {{ $slot }}
                </main>
            </div>
        </div>
    </body>
</html>
