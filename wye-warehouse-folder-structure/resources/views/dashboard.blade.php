<x-app-layout>
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-slate-500">Ready to Dispatch</p>
                <p class="mt-3 text-3xl font-bold text-indigo-600">{{ $counts['ready_to_dispatch'] }}</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-slate-500">Completed Today</p>
                <p class="mt-3 text-3xl font-bold text-emerald-600">{{ $counts['completed_today'] }}</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-slate-500">Paused Orders</p>
                <p class="mt-3 text-3xl font-bold text-orange-600">{{ $counts['paused_orders'] }}</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-slate-500">Cancelled Orders</p>
                <p class="mt-3 text-3xl font-bold text-rose-600">{{ $counts['cancelled_orders'] }}</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-slate-500">Dispatch Value Today</p>
                <p class="mt-3 text-3xl font-bold text-slate-900">£{{ number_format($counts['dispatch_value_today'], 2) }}</p>
            </div>
        </section>

        <section class="grid gap-6 xl:grid-cols-3">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm xl:col-span-1">
                <h3 class="text-lg font-semibold text-slate-900">Orders by Status</h3>
                <div class="mt-4 space-y-3">
                    @foreach ($statusSummary as $item)
                        <div class="flex items-center justify-between rounded-xl bg-slate-50 px-4 py-3">
                            <span class="text-sm font-medium text-slate-700">{{ $item['name'] }}</span>
                            <span class="rounded-full bg-blue-100 px-3 py-1 text-xs font-semibold text-blue-700">{{ $item['count'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm xl:col-span-2">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-slate-900">Recent Orders</h3>
                    <span class="text-sm text-slate-500">Latest 8 records</span>
                </div>

                <div class="mt-4 overflow-hidden rounded-2xl border border-slate-200">
                    <table class="min-w-full divide-y divide-slate-200 text-sm">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-4 py-3 text-left font-semibold text-slate-600">Order ID</th>
                                <th class="px-4 py-3 text-left font-semibold text-slate-600">Unit</th>
                                <th class="px-4 py-3 text-left font-semibold text-slate-600">Manager</th>
                                <th class="px-4 py-3 text-left font-semibold text-slate-600">Assigned</th>
                                <th class="px-4 py-3 text-left font-semibold text-slate-600">Status</th>
                                <th class="px-4 py-3 text-left font-semibold text-slate-600">Value</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @forelse ($recentOrders as $order)
                                <tr>
                                    <td class="px-4 py-3 font-medium text-slate-900">{{ $order->order_id }}</td>
                                    <td class="px-4 py-3 text-slate-600">{{ $order->unit?->name ?? '-' }}</td>
                                    <td class="px-4 py-3 text-slate-600">{{ $order->manager?->name ?? '-' }}</td>
                                    <td class="px-4 py-3 text-slate-600">{{ $order->assignedTo?->name ?? 'Unassigned' }}</td>
                                    <td class="px-4 py-3 text-slate-600">{{ $order->status?->name ?? '-' }}</td>
                                    <td class="px-4 py-3 text-slate-600">£{{ number_format($order->order_value, 2) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-6 text-center text-slate-500">No orders yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </div>
</x-app-layout>
