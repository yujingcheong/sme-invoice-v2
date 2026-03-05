<x-layouts.app :title="$quotation ? __('Edit Quotation') : __('Create Quotation')">
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border border-gray-200">
        <div class="p-8">
            <div class="sm:flex sm:items-center justify-between mb-8">
                <div class="sm:flex-auto">
                    <h2 class="text-2xl font-bold text-gray-900 tracking-tight">{{ $quotation ? 'Edit Quotation' : 'Create Quotation' }}</h2>
                    <p class="mt-2 text-sm text-gray-600 font-medium">Prepare a price estimation for your customer. You can convert this to an invoice later.</p>
                </div>
                <div class="mt-4 sm:ml-16 sm:mt-0 sm:flex-none">
                    <a href="{{ route('quotations.index') }}" class="inline-flex items-center text-sm font-semibold text-indigo-600 hover:text-indigo-700 transition-colors">
                        &larr; Back to Quotations
                    </a>
                </div>
            </div>

            @if ($errors->any())
                <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-400 text-red-700 rounded-md text-sm font-medium">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ $quotation ? route('quotations.update', $quotation) : route('quotations.store') }}" method="POST" class="space-y-8" id="quotation-form">
                @csrf
                @if($quotation) @method('PUT') @endif

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Customer Selection -->
                    <div class="space-y-2">
                        <label for="customer_id" class="block text-sm font-bold text-gray-700 uppercase tracking-wider">
                            Customer <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <select
                                id="customer_id"
                                name="customer_id"
                                class="block w-full rounded-lg border-gray-300 bg-gray-50 px-4 py-3 text-sm font-medium text-gray-900 focus:border-indigo-500 focus:ring-indigo-500 transition-all shadow-sm appearance-none"
                                required
                            >
                                <option value="">Select a customer</option>
                                @foreach ($customers as $customer)
                                    <option value="{{ $customer->id }}" {{ old('customer_id', $quotation?->customer_id) == $customer->id ? 'selected' : '' }}>
                                        {{ $customer->name }} {{ $customer->company_name ? '(' . $customer->company_name . ')' : '' }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-500">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </div>
                        </div>
                    </div>

                    <!-- Status -->
                    <div class="space-y-2">
                        <label for="status" class="block text-sm font-bold text-gray-700 uppercase tracking-wider">
                            Status
                        </label>
                        <div class="relative">
                            <select
                                id="status"
                                name="status"
                                class="block w-full rounded-lg border-gray-300 bg-gray-50 px-4 py-3 text-sm font-medium text-gray-900 focus:border-indigo-500 focus:ring-indigo-500 transition-all shadow-sm appearance-none"
                            >
                                <option value="draft" {{ old('status', $quotation?->status ?? 'draft') === 'draft' ? 'selected' : '' }}>Draft</option>
                                <option value="sent" {{ old('status', $quotation?->status) === 'sent' ? 'selected' : '' }}>Sent</option>
                                <option value="accepted" {{ old('status', $quotation?->status) === 'accepted' ? 'selected' : '' }}>Accepted</option>
                                <option value="rejected" {{ old('status', $quotation?->status) === 'rejected' ? 'selected' : '' }}>Rejected</option>
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-500">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Line Items -->
                <div class="pt-8 border-t border-gray-100">
                    <h3 class="text-lg font-bold text-gray-900 mb-6 tracking-tight">Line Items</h3>
                    <div id="line-items-container" class="space-y-4">
                        @if($quotation && $quotation->items->count() > 0)
                            @foreach($quotation->items as $idx => $item)
                                <div class="bg-white border border-gray-200 p-6 rounded-xl shadow-sm transition-all hover:border-indigo-200" id="line-item-{{ $idx }}">
                                    <div class="grid grid-cols-12 gap-6">
                                        <div class="col-span-12 md:col-span-5">
                                            <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Description</label>
                                            <input type="text" name="items[{{ $idx }}][description]" value="{{ $item->description }}"
                                                   class="block w-full rounded-lg border-gray-300 bg-gray-50 px-4 py-2 text-sm font-medium text-gray-900 focus:border-indigo-500 focus:ring-indigo-500 transition-all"
                                                   required />
                                        </div>
                                        <div class="col-span-4 md:col-span-2">
                                            <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Qty</label>
                                            <input type="number" name="items[{{ $idx }}][quantity]" value="{{ $item->quantity }}"
                                                   class="block w-full rounded-lg border-gray-300 bg-gray-50 px-4 py-2 text-sm font-medium text-gray-900 focus:border-indigo-500 focus:ring-indigo-500 transition-all line-qty"
                                                   min="0.01" step="0.01" data-idx="{{ $idx }}" oninput="recalc()" required />
                                        </div>
                                        <div class="col-span-4 md:col-span-2">
                                            <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Price ($)</label>
                                            <input type="number" name="items[{{ $idx }}][unit_price]" value="{{ $item->unit_price }}"
                                                   class="block w-full rounded-lg border-gray-300 bg-gray-50 px-4 py-2 text-sm font-medium text-gray-900 focus:border-indigo-500 focus:ring-indigo-500 transition-all line-price"
                                                   min="0" step="0.01" data-idx="{{ $idx }}" oninput="recalc()" required />
                                        </div>
                                        <div class="col-span-4 md:col-span-2">
                                            <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Amount</label>
                                            <div class="h-10 flex items-center px-4 bg-gray-50 border border-gray-100 rounded-lg text-sm font-bold text-gray-900" id="line-amount-{{ $idx }}">$ {{ number_format($item->amount, 2) }}</div>
                                        </div>
                                        <div class="col-span-12 md:col-span-1 flex items-end">
                                            <button type="button" onclick="removeLineItem({{ $idx }})"
                                                    class="p-2 text-gray-400 hover:text-red-600 transition-colors">
                                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @endif
                    </div>
                    <button
                        type="button"
                        onclick="addLineItem()"
                        class="mt-6 inline-flex items-center px-4 py-2 border border-indigo-600 text-indigo-600 text-sm font-bold rounded-lg hover:bg-indigo-50 transition-all shadow-sm"
                    >
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                        Add Item
                    </button>
                </div>

                <!-- Calculations -->
                <div class="flex justify-end pt-8">
                    <div class="w-full md:w-80 bg-gray-50 p-6 rounded-xl border border-gray-200 space-y-4">
                        <div class="flex justify-between items-center text-sm">
                            <span class="font-bold text-gray-500 uppercase tracking-wider">Subtotal</span>
                            <span class="font-bold text-gray-900" id="display-subtotal">$ {{ number_format($quotation?->subtotal ?? 0, 2) }}</span>
                        </div>
                        <div class="flex justify-between items-center text-sm pt-4 border-t border-gray-200">
                            <span class="font-bold text-gray-500 uppercase tracking-wider">GST (9%)</span>
                            <span class="font-bold text-gray-900" id="display-gst">$ {{ number_format($quotation?->gst_amount ?? 0, 2) }}</span>
                        </div>
                        <div class="flex justify-between items-center pt-4 border-t border-gray-200">
                            <span class="font-extrabold text-gray-900 text-lg">Total</span>
                            <span class="font-extrabold text-indigo-600 text-2xl" id="display-total">$ {{ number_format($quotation?->total ?? 0, 2) }}</span>
                        </div>
                    </div>
                </div>

                <!-- Buttons -->
                <div class="flex items-center justify-end space-x-4 pt-8 border-t border-gray-100">
                    <a
                        href="{{ route('quotations.index') }}"
                        class="px-6 py-3 text-sm font-bold text-gray-600 hover:text-gray-900 transition-colors"
                    >
                        Cancel
                    </a>
                    <button
                        type="submit"
                        class="px-8 py-3 bg-indigo-600 text-white text-sm font-bold rounded-lg hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-all shadow-md active:scale-[0.98]"
                    >
                        {{ $quotation ? 'Update Quotation' : 'Create Quotation' }}
                    </button>
                </div>
            </form>
        </div>
    </div>

<script>
    let lineItemIndex = {{ $quotation ? $quotation->items->count() : 0 }};

    function addLineItem() {
        const container = document.getElementById('line-items-container');
        const idx = lineItemIndex++;
        const div = document.createElement('div');
        div.className = 'bg-white border border-gray-200 p-6 rounded-xl shadow-sm transition-all hover:border-indigo-200';
        div.id = 'line-item-' + idx;
        div.innerHTML = `
            <div class="grid grid-cols-12 gap-6">
                <div class="col-span-12 md:col-span-5">
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Description</label>
                    <input type="text" name="items[${idx}][description]"
                           class="block w-full rounded-lg border-gray-300 bg-gray-50 px-4 py-2 text-sm font-medium text-gray-900 focus:border-indigo-500 focus:ring-indigo-500 transition-all"
                           placeholder="e.g., Web Development Services" required />
                </div>
                <div class="col-span-4 md:col-span-2">
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Qty</label>
                    <input type="number" name="items[${idx}][quantity]"
                           class="block w-full rounded-lg border-gray-300 bg-gray-50 px-4 py-2 text-sm font-medium text-gray-900 focus:border-indigo-500 focus:ring-indigo-500 transition-all line-qty"
                           min="0.01" step="0.01" value="1" data-idx="${idx}" oninput="recalc()" required />
                </div>
                <div class="col-span-4 md:col-span-2">
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Price ($)</label>
                    <input type="number" name="items[${idx}][unit_price]"
                           class="block w-full rounded-lg border-gray-300 bg-gray-50 px-4 py-2 text-sm font-medium text-gray-900 focus:border-indigo-500 focus:ring-indigo-500 transition-all line-price"
                           min="0" step="0.01" value="0" data-idx="${idx}" oninput="recalc()" required />
                </div>
                <div class="col-span-4 md:col-span-2">
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Amount</label>
                    <div class="h-10 flex items-center px-4 bg-gray-50 border border-gray-100 rounded-lg text-sm font-bold text-gray-900" id="line-amount-${idx}">$ 0.00</div>
                </div>
                <div class="col-span-12 md:col-span-1 flex items-end">
                    <button type="button" onclick="removeLineItem(${idx})"
                            class="p-2 text-gray-400 hover:text-red-600 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                    </button>
                </div>
            </div>
        `;
        container.appendChild(div);
        recalc();
    }

    function removeLineItem(idx) {
        const el = document.getElementById('line-item-' + idx);
        if (el) el.remove();
        if (document.querySelectorAll('#line-items-container > div').length === 0) {
            addLineItem();
        }
        recalc();
    }

    function recalc() {
        let subtotal = 0;
        const items = document.querySelectorAll('#line-items-container > div');
        items.forEach(function(item) {
            const qtyInput = item.querySelector('.line-qty');
            const priceInput = item.querySelector('.line-price');
            const qty = parseFloat(qtyInput?.value) || 0;
            const price = parseFloat(priceInput?.value) || 0;
            const amount = qty * price;
            subtotal += amount;
            const idx = qtyInput?.dataset.idx;
            if (idx !== undefined) {
                const amtEl = document.getElementById('line-amount-' + idx);
                if (amtEl) amtEl.textContent = '$ ' + amount.toFixed(2);
            }
        });
        const gst = Math.round(subtotal * 0.09 * 100) / 100;
        const total = subtotal + gst;
        document.getElementById('display-subtotal').textContent = '$ ' + subtotal.toFixed(2);
        document.getElementById('display-gst').textContent = '$ ' + gst.toFixed(2);
        document.getElementById('display-total').textContent = '$ ' + total.toFixed(2);
    }

    @if(!$quotation)
    document.addEventListener('DOMContentLoaded', function() {
        addLineItem();
    });
    @endif
</script>
</x-layouts.app>
