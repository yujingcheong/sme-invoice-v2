<x-layouts::app :title="__('Customer Management')">
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border border-gray-200">
        <div class="p-8">
            <div class="sm:flex sm:items-center justify-between mb-8">
                <div class="sm:flex-auto">
                    <h2 class="text-2xl font-bold text-gray-900 tracking-tight">Customers</h2>
                    <p class="mt-2 text-sm text-gray-600 font-medium">Manage your business contacts, including their contact information and transaction history.</p>
                </div>
                <div class="mt-4 sm:ml-16 sm:mt-0 sm:flex-none">
                    <a href="{{ route('customers.create') }}" 
                       class="inline-flex items-center justify-center px-5 py-2.5 bg-indigo-600 text-white text-sm font-semibold rounded-lg hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-all shadow-sm">
                        <svg class="w-5 h-5 mr-2 -ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        Add Customer
                    </a>
                </div>
            </div>

            @if (session('success'))
                <div class="mb-6 p-4 bg-green-50 border-l-4 border-green-400 text-green-700 rounded-md text-sm font-medium">
                    {{ session('success') }}
                </div>
            @endif

            <div class="overflow-x-auto -mx-8">
                @if($customers->isEmpty())
                    <div class="text-center py-20 px-4">
                        <div class="bg-gray-50 h-20 w-20 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                        </div>
                        <h3 class="mt-2 text-sm font-semibold text-gray-900">No customers</h3>
                        <p class="mt-1 text-sm text-gray-500">Get started by creating a new customer profile.</p>
                        <div class="mt-6">
                            <a href="{{ route('customers.create') }}" 
                               class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                <svg class="-ml-1 mr-2 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" />
                                </svg>
                                Add Your First Customer
                            </a>
                        </div>
                    </div>
                @else
                    <table class="w-full text-sm text-left border-collapse min-w-full">
                        <thead class="bg-gray-50 border-y border-gray-200">
                            <tr>
                                <th class="px-8 py-4 font-semibold text-gray-900 uppercase tracking-wider text-xs">Customer Details</th>
                                <th class="px-8 py-4 font-semibold text-gray-900 uppercase tracking-wider text-xs">Company</th>
                                <th class="px-8 py-4 font-semibold text-gray-900 uppercase tracking-wider text-xs text-center">Activity</th>
                                <th class="px-8 py-4 font-semibold text-gray-900 uppercase tracking-wider text-xs text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($customers as $customer)
                                <tr class="hover:bg-gray-50 transition-colors group">
                                    <td class="px-8 py-5">
                                        <div class="flex items-center">
                                            <div class="h-10 w-10 flex-shrink-0 rounded-full bg-indigo-50 flex items-center justify-center text-indigo-700 font-bold text-sm uppercase">
                                                {{ substr($customer->name, 0, 2) }}
                                            </div>
                                            <div class="ml-4">
                                                <a href="{{ route('customers.show', $customer) }}" class="text-sm font-bold text-gray-900 group-hover:text-indigo-600 transition-colors">
                                                    {{ $customer->name }}
                                                </a>
                                                <div class="text-xs text-gray-500 font-medium">{{ $customer->email }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-8 py-5 text-gray-600 font-medium">
                                        {{ $customer->company_name ?? 'Individual' }}
                                    </td>
                                    <td class="px-8 py-5 text-center">
                                        <div class="flex flex-col items-center">
                                            <span class="text-xs font-bold text-gray-900 uppercase tracking-widest">{{ $customer->invoices_count }} Invoices</span>
                                            <span class="text-[10px] text-gray-400 font-bold uppercase tracking-widest mt-0.5">{{ $customer->quotations_count }} Quotes</span>
                                        </div>
                                    </td>
                                    <td class="px-8 py-5 text-right space-x-4">
                                        <a href="{{ route('customers.edit', $customer) }}" class="text-indigo-600 hover:text-indigo-900 font-semibold text-sm transition-colors">Edit</a>
                                        <form action="{{ route('customers.destroy', $customer) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this customer?')">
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
                @endif
            </div>
        </div>
    </div>
</x-layouts::app>