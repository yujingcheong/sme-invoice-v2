<x-layouts::app :title="__('Quotations Overview')">
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border border-gray-200">
        <div class="p-8">
            <div class="sm:flex sm:items-center justify-between mb-8">
                <div class="sm:flex-auto">
                    <h2 class="text-2xl font-bold text-gray-900 tracking-tight">Quotations</h2>
                    <p class="mt-2 text-sm text-gray-600 font-medium">Create and track price quotations for your potential customers before converting them to invoices.</p>
                </div>
                <div class="mt-4 sm:ml-16 sm:mt-0 sm:flex-none">
                    <a href="{{ route('quotations.create') }}" 
                       class="inline-flex items-center justify-center px-5 py-2.5 bg-indigo-600 text-white text-sm font-semibold rounded-lg hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-all shadow-sm">
                        <svg class="w-5 h-5 mr-2 -ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                        Create Quotation
                    </a>
                </div>
            </div>

            @if (session('success'))
                <div class="mb-6 p-4 bg-green-50 border-l-4 border-green-400 text-green-700 rounded-md text-sm font-medium">
                    {{ session('success') }}
                </div>
            @endif

            <div class="overflow-x-auto -mx-8">
                @if($quotations->count() > 0)
                    <table class="w-full text-sm text-left border-collapse min-w-full">
                        <thead class="bg-gray-50 border-y border-gray-200">
                            <tr>
                                <th class="px-8 py-4 font-semibold text-gray-900 uppercase tracking-wider text-xs">Quotation #</th>
                                <th class="px-8 py-4 font-semibold text-gray-900 uppercase tracking-wider text-xs">Customer</th>
                                <th class="px-8 py-4 font-semibold text-gray-900 uppercase tracking-wider text-xs">Total</th>
                                <th class="px-8 py-4 font-semibold text-gray-900 uppercase tracking-wider text-xs text-center">Status</th>
                                <th class="px-8 py-4 font-semibold text-gray-900 uppercase tracking-wider text-xs text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($quotations as $quotation)
                                <tr class="hover:bg-gray-50 transition-colors group">
                                    <td class="px-8 py-5 font-bold text-gray-900">{{ $quotation->quotation_number }}</td>
                                    <td class="px-8 py-5 text-gray-600 font-medium">
                                        {{ $quotation->customer->company_name ?? $quotation->customer->name }}
                                        <div class="text-[10px] text-gray-400 font-bold uppercase tracking-widest mt-0.5">
                                            {{ $quotation->created_at->format('d M Y') }}
                                        </div>
                                    </td>
                                    <td class="px-8 py-5 font-bold text-gray-900">$ {{ number_format($quotation->total, 2) }}</td>
                                    <td class="px-8 py-5 text-center">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold ring-1 ring-inset
                                            {{ $quotation->status === 'draft' ? 'bg-amber-50 text-amber-700 ring-amber-600/20' : '' }}
                                            {{ $quotation->status === 'sent' ? 'bg-blue-50 text-blue-700 ring-blue-600/20' : '' }}
                                            {{ $quotation->status === 'accepted' ? 'bg-emerald-50 text-emerald-700 ring-emerald-600/20' : '' }}
                                            {{ $quotation->status === 'rejected' ? 'bg-rose-50 text-rose-700 ring-rose-600/20' : '' }}
                                        ">
                                            {{ ucfirst($quotation->status) }}
                                        </span>
                                    </td>
                                    <td class="px-8 py-5 text-right space-x-4">
                                        <a href="{{ route('quotations.edit', $quotation) }}" class="text-indigo-600 hover:text-indigo-900 font-semibold text-sm transition-colors">Edit</a>
                                        <form action="{{ route('quotations.destroy', $quotation) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-500 hover:text-red-700 transition-colors">
                                                <svg class="w-5 h-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <div class="text-center py-20 px-4">
                        <div class="bg-gray-50 h-20 w-20 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                        <h3 class="mt-2 text-sm font-semibold text-gray-900">No quotations</h3>
                        <p class="mt-1 text-sm text-gray-500">Create your first quotation to send to a customer.</p>
                        <div class="mt-6">
                            <a href="{{ route('quotations.create') }}" 
                               class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                <svg class="-ml-1 mr-2 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" />
                                </svg>
                                Create Quotation
                            </a>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-layouts::app>
