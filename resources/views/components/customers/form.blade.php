<x-layouts.app :title="$customer ? __('Edit Customer') : __('Add Customer')">
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border border-gray-200">
        <div class="p-8">
            <div class="sm:flex sm:items-center justify-between mb-8">
                <div class="sm:flex-auto">
                    <h2 class="text-2xl font-bold text-gray-900 tracking-tight">{{ $customer ? 'Edit Customer' : 'Add Customer' }}</h2>
                    <p class="mt-2 text-sm text-gray-600 font-medium">Update or create a new customer profile for your records.</p>
                </div>
                <div class="mt-4 sm:ml-16 sm:mt-0 sm:flex-none">
                    <a href="{{ route('customers.index') }}" class="inline-flex items-center text-sm font-semibold text-indigo-600 hover:text-indigo-700 transition-colors">
                        &larr; Back to Customers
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

            <form action="{{ $customer ? route('customers.update', $customer) : route('customers.store') }}" method="POST" class="space-y-8 max-w-2xl">
                @csrf
                @if($customer)
                    @method('PUT')
                @endif

                <div class="space-y-6">
                    <!-- Name -->
                    <div class="space-y-2">
                        <label for="name" class="block text-sm font-bold text-gray-700 uppercase tracking-wider">
                            Full Name <span class="text-red-500">*</span>
                        </label>
                        <input 
                            type="text" 
                            id="name"
                            name="name"
                            value="{{ old('name', $customer->name ?? '') }}"
                            class="block w-full rounded-lg border-gray-300 bg-gray-50 px-4 py-3 text-sm font-medium text-gray-900 focus:border-indigo-500 focus:ring-indigo-500 transition-all shadow-sm"
                            placeholder="John Doe"
                            required
                        />
                        @error('name') <span class="text-red-500 text-xs font-bold">{{ $message }}</span> @enderror
                    </div>

                    <!-- Email -->
                    <div class="space-y-2">
                        <label for="email" class="block text-sm font-bold text-gray-700 uppercase tracking-wider">
                            Email Address <span class="text-red-500">*</span>
                        </label>
                        <input 
                            type="email" 
                            id="email"
                            name="email"
                            value="{{ old('email', $customer->email ?? '') }}"
                            class="block w-full rounded-lg border-gray-300 bg-gray-50 px-4 py-3 text-sm font-medium text-gray-900 focus:border-indigo-500 focus:ring-indigo-500 transition-all shadow-sm"
                            placeholder="john@example.com"
                            required
                        />
                        @error('email') <span class="text-red-500 text-xs font-bold">{{ $message }}</span> @enderror
                    </div>

                    <!-- Phone -->
                    <div class="space-y-2">
                        <label for="phone" class="block text-sm font-bold text-gray-700 uppercase tracking-wider">
                            Phone Number
                        </label>
                        <input 
                            type="text" 
                            id="phone"
                            name="phone"
                            value="{{ old('phone', $customer->phone ?? '') }}"
                            class="block w-full rounded-lg border-gray-300 bg-gray-50 px-4 py-3 text-sm font-medium text-gray-900 focus:border-indigo-500 focus:ring-indigo-500 transition-all shadow-sm"
                            placeholder="+65 1234 5678"
                        />
                        @error('phone') <span class="text-red-500 text-xs font-bold">{{ $message }}</span> @enderror
                    </div>

                    <!-- Company Name -->
                    <div class="space-y-2">
                        <label for="company_name" class="block text-sm font-bold text-gray-700 uppercase tracking-wider">
                            Company Name
                        </label>
                        <input 
                            type="text" 
                            id="company_name"
                            name="company_name"
                            value="{{ old('company_name', $customer->company_name ?? '') }}"
                            class="block w-full rounded-lg border-gray-300 bg-gray-50 px-4 py-3 text-sm font-medium text-gray-900 focus:border-indigo-500 focus:ring-indigo-500 transition-all shadow-sm"
                            placeholder="Acme Corporation"
                        />
                        @error('company_name') <span class="text-red-500 text-xs font-bold">{{ $message }}</span> @enderror
                    </div>

                    <!-- Address -->
                    <div class="space-y-2">
                        <label for="address" class="block text-sm font-bold text-gray-700 uppercase tracking-wider">
                            Billing Address
                        </label>
                        <textarea 
                            id="address"
                            name="address"
                            rows="4"
                            class="block w-full rounded-lg border-gray-300 bg-gray-50 px-4 py-3 text-sm font-medium text-gray-900 focus:border-indigo-500 focus:ring-indigo-500 transition-all shadow-sm"
                            placeholder="123 Main Street, Singapore 123456"
                        >{{ old('address', $customer->address ?? '') }}</textarea>
                        @error('address') <span class="text-red-500 text-xs font-bold">{{ $message }}</span> @enderror
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="flex items-center justify-end space-x-4 pt-8 border-t border-gray-100">
                    <a href="{{ route('customers.index') }}" 
                       class="px-6 py-3 text-sm font-bold text-gray-600 hover:text-gray-900 transition-colors">
                        Cancel
                    </a>
                    <button 
                        type="submit"
                        class="px-8 py-3 bg-indigo-600 text-white text-sm font-bold rounded-lg hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-all shadow-md active:scale-[0.98]">
                        {{ $customer ? 'Update Profile' : 'Create Profile' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>