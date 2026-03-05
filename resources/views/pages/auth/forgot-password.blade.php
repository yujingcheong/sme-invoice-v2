<x-layouts.auth.simple :title="__('Forgot password')">
    <div class="flex flex-col gap-8">
        <div class="space-y-2">
            <h1 class="text-2xl font-bold tracking-tight text-gray-900">{{ __('Forgot password') }}</h1>
            <p class="text-sm text-gray-500">{{ __('Enter your email to receive a password reset link') }}</p>
        </div>

        <!-- Session Status -->
        @if (session('status'))
            <div class="p-4 rounded-xl bg-green-50 border border-green-200 text-sm font-medium text-green-800 text-center">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}" class="flex flex-col gap-6">
            @csrf

            <!-- Email Address -->
            <div class="space-y-2">
                <label for="email" class="block text-sm font-semibold text-gray-700 leading-none">
                    {{ __('Email address') }}
                </label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    placeholder="name@example.com"
                    class="flex h-12 w-full rounded-xl border border-gray-200 bg-white px-4 py-2 text-sm ring-offset-white file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-gray-400 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-indigo-600 focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 transition-all shadow-sm"
                />
                @error('email')
                    <p class="mt-1 text-sm text-red-600 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-4 py-3 text-sm font-bold text-white shadow-lg hover:bg-indigo-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-indigo-600 focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 transition-all active:scale-[0.98]">
                {{ __('Email password reset link') }}
            </button>
        </form>

        <div class="text-center text-sm font-medium text-gray-500">
            {{ __('Or, return to') }}
            <a href="{{ route('login') }}" class="font-bold text-indigo-600 hover:text-indigo-500 transition-colors ml-1">
                {{ __('Log in') }}
            </a>
        </div>
    </div>
</x-layouts.auth.simple>
