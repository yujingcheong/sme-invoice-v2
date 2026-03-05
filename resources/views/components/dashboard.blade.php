<x-layouts::app :title="__('Dashboard Overview')">
    <div class="space-y-8">
        <!-- Stats Grid -->
        <div class="grid gap-6 md:grid-cols-4">
            <!-- Total Invoices -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 transition-all hover:shadow-md">
                <div class="flex items-center justify-between">
                    <div class="bg-indigo-50 p-3 rounded-xl">
                        <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    </div>
                </div>
                <div class="mt-4">
                    <p class="text-sm font-semibold text-gray-500 uppercase tracking-wider">Total Invoices</p>
                    <h3 class="text-3xl font-extrabold text-gray-900 mt-1 tracking-tight">{{ $totalInvoices }}</h3>
                </div>
            </div>
            
            <!-- Total Revenue -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 transition-all hover:shadow-md">
                <div class="flex items-center justify-between">
                    <div class="bg-emerald-50 p-3 rounded-xl">
                        <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M12 16V15m0 1v-8"></path></svg>
                    </div>
                </div>
                <div class="mt-4">
                    <p class="text-sm font-semibold text-gray-500 uppercase tracking-wider">Total Revenue</p>
                    <h3 class="text-3xl font-extrabold text-gray-900 mt-1 tracking-tight">$ {{ number_format($totalRevenue, 2, '.', ',') }}</h3>
                </div>
            </div>
            
            <!-- Total Quotations -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 transition-all hover:shadow-md">
                <div class="flex items-center justify-between">
                    <div class="bg-amber-50 p-3 rounded-xl">
                        <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    </div>
                </div>
                <div class="mt-4">
                    <p class="text-sm font-semibold text-gray-500 uppercase tracking-wider">Total Quotations</p>
                    <h3 class="text-3xl font-extrabold text-gray-900 mt-1 tracking-tight">{{ $totalQuotations }}</h3>
                </div>
            </div>
            
            <!-- Conversion Rate -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 transition-all hover:shadow-md">
                <div class="flex items-center justify-between">
                    <div class="bg-indigo-50 p-3 rounded-xl">
                        <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                    </div>
                </div>
                <div class="mt-4">
                    <p class="text-sm font-semibold text-gray-500 uppercase tracking-wider">Conversion Rate</p>
                    <h3 class="text-3xl font-extrabold text-gray-900 mt-1 tracking-tight">{{ $conversionRate }}%</h3>
                </div>
            </div>
        </div>

        <!-- Recent Items Grid -->
        <div class="grid gap-8 md:grid-cols-2">
            <!-- Recent Invoices -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-6 border-b border-gray-100 flex items-center justify-between bg-gray-50/50">
                    <h2 class="text-lg font-bold text-gray-900">Recent Invoices</h2>
                    <a href="{{ route('invoices.index') }}" class="text-sm font-bold text-indigo-600 hover:text-indigo-800 transition-colors">View all &rarr;</a>
                </div>
                
                <div class="p-6">
                    @if($recentInvoices->isEmpty())
                        <div class="text-center py-12">
                            <svg class="w-12 h-12 text-gray-200 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            <p class="text-gray-500 font-medium">No invoices yet.</p>
                        </div>
                    @else
                        <div class="space-y-4">
                            @foreach($recentInvoices as $invoice)
                                <div class="flex items-center justify-between group">
                                    <div class="flex items-center space-x-4">
                                        <div class="bg-indigo-50 p-2 rounded-lg text-indigo-600 font-bold text-xs">
                                            INV
                                        </div>
                                        <div>
                                            <div class="font-bold text-gray-900 group-hover:text-indigo-600 transition-colors">{{ $invoice->invoice_number }}</div>
                                            <div class="text-sm text-gray-500 font-medium">{{ $invoice->customer->name ?? 'N/A' }}</div>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <div class="font-bold text-gray-900">$ {{ number_format($invoice->total, 2, '.', ',') }}</div>
                                        <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-bold ring-1 ring-inset
                                            @if($invoice->status === 'paid') bg-emerald-50 text-emerald-700 ring-emerald-600/20
                                            @elseif($invoice->status === 'sent') bg-blue-50 text-blue-700 ring-blue-600/20
                                            @else bg-gray-50 text-gray-600 ring-gray-600/20
                                            @endif">
                                            {{ ucfirst($invoice->status) }}
                                        </span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <!-- Recent Customers -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-6 border-b border-gray-100 flex items-center justify-between bg-gray-50/50">
                    <h2 class="text-lg font-bold text-gray-900">Recent Customers</h2>
                    <a href="{{ route('customers.index') }}" class="text-sm font-bold text-indigo-600 hover:text-indigo-800 transition-colors">View all &rarr;</a>
                </div>
                
                <div class="p-6">
                    @if($recentCustomers->isEmpty())
                        <div class="text-center py-12">
                            <svg class="w-12 h-12 text-gray-200 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                            <p class="text-gray-500 font-medium">No customers yet.</p>
                        </div>
                    @else
                        <div class="space-y-4">
                            @foreach($recentCustomers as $customer)
                                <div class="flex items-center justify-between group">
                                    <div class="flex items-center space-x-4">
                                        <div class="h-10 w-10 rounded-full bg-indigo-50 flex items-center justify-center text-indigo-700 font-bold text-sm uppercase">
                                            {{ substr($customer->name, 0, 2) }}
                                        </div>
                                        <div>
                                            <div class="font-bold text-gray-900 group-hover:text-indigo-600 transition-colors">{{ $customer->name }}</div>
                                            <div class="text-sm text-gray-500 font-medium">{{ $customer->email }}</div>
                                        </div>
                                    </div>
                                    <div class="text-right text-xs font-bold text-gray-400 uppercase tracking-widest">
                                        <div>{{ $customer->invoices_count }} invoices</div>
                                        <div>{{ $customer->quotations_count }} quotes</div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-layouts::app>