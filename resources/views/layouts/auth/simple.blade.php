<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'SME Invoice' }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 text-gray-900 antialiased">
    <div class="min-h-screen flex flex-col items-center justify-center p-6 sm:p-12">
        <div class="w-full max-w-md">
            <div class="flex flex-col items-center mb-10">
                <div class="bg-indigo-600 p-3 rounded-2xl shadow-lg mb-4">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                </div>
                <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">SME Invoice</h2>
            </div>
            
            <div class="bg-white rounded-3xl shadow-xl border border-gray-100 p-8 sm:p-10 transition-all">
                {{ $slot }}
            </div>
            
            <p class="mt-8 text-center text-sm text-gray-500 font-medium tracking-tight">
                &copy; {{ date('Y') }} SME Invoice. All rights reserved.
            </p>
        </div>
    </div>
</body>
</html>

