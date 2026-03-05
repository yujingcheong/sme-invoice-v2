<x-layouts::app :title="__('Invoices')">
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border border-gray-200">
        <div class="p-8">
            <div class="sm:flex sm:items-center justify-between mb-8">
                <div class="sm:flex-auto">
                    <h2 class="text-2xl font-bold text-gray-900 tracking-tight">Invoices</h2>
                    <p class="mt-2 text-sm text-gray-600 font-medium">A list of all invoices including number, customer, and payment status.</p>
                </div>
                <div class="mt-4 sm:ml-16 sm:mt-0 sm:flex-none">
                    <a 
                        href="{{ route('invoices.create') }}" 
                        class="inline-flex items-center justify-center px-5 py-2.5 bg-indigo-600 text-white text-sm font-semibold rounded-lg hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-all shadow-sm"
                    >
                        <svg class="w-5 h-5 mr-2 -ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                        Create Invoice
                    </a>
                </div>
            </div>

            @if (session('success'))
                <div class="mb-6 p-4 bg-green-50 border-l-4 border-green-400 text-green-700 rounded-md text-sm font-medium">
                    {{ session('success') }}
                </div>
            @endif

            <div class="overflow-x-auto -mx-8">
                <table class="w-full text-sm text-left border-collapse min-w-full">
                    <thead class="bg-gray-50 border-y border-gray-200">
                        <tr>
                            <th class="px-8 py-4 font-semibold text-gray-900 uppercase tracking-wider text-xs">Invoice #</th>
                            <th class="px-8 py-4 font-semibold text-gray-900 uppercase tracking-wider text-xs">Customer</th>
                            <th class="px-8 py-4 font-semibold text-gray-900 uppercase tracking-wider text-xs">Total</th>
                            <th class="px-8 py-4 font-semibold text-gray-900 uppercase tracking-wider text-xs text-center">Status</th>
                            <th class="px-8 py-4 font-semibold text-gray-900 uppercase tracking-wider text-xs text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($invoices as $invoice)
                            <tr class="hover:bg-gray-50 transition-colors group">
                                <td class="px-8 py-5 font-bold text-gray-900">{{ $invoice->invoice_number }}</td>
                                <td class="px-8 py-5 text-gray-600 font-medium">{{ $invoice->customer->name }}</td>
                                <td class="px-8 py-5 font-bold text-gray-900">$ {{ number_format($invoice->total, 2) }}</td>
                                <td class="px-8 py-5 text-center">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold ring-1 ring-inset
                                        {{ $invoice->status === 'draft' ? 'bg-amber-50 text-amber-700 ring-amber-600/20' : '' }}
                                        {{ $invoice->status === 'sent' ? 'bg-blue-50 text-blue-700 ring-blue-600/20' : '' }}
                                        {{ $invoice->status === 'paid' ? 'bg-emerald-50 text-emerald-700 ring-emerald-600/20' : '' }}
                                    ">
                                        {{ ucfirst($invoice->status) }}
                                    </span>
                                </td>
                                <td class="px-8 py-5 text-right space-x-4">
                                    <a href="#" class="text-indigo-600 hover:text-indigo-900 font-semibold text-sm transition-colors">View</a>
                                    <a href="#" class="text-gray-400 hover:text-gray-600 transition-colors">
                                        <svg class="w-5 h-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-8 py-12 text-center text-gray-500">
                                    <div class="flex flex-col items-center">
                                        <svg class="w-12 h-12 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                        <p class="text-lg font-medium text-gray-900">No invoices found</p>
                                        <p class="mt-1 text-sm text-gray-500">Get started by creating your first invoice.</p>
                                        <a href="{{ route('invoices.create') }}" class="mt-6 inline-flex items-center text-indigo-600 hover:text-indigo-700 font-semibold">
                                            Create one now &rarr;
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layouts::app>