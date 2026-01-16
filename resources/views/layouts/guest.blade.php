<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 min-h-screen flex items-center justify-center font-sans">

    @if (request()->is('register'))
        {{-- ✅ Registration Layout (Two-Column) --}}
        <div class="w-full max-w-6xl bg-white rounded-2xl shadow-2xl overflow-hidden grid grid-cols-1 md:grid-cols-2">
            
            {{-- Left Side - Info / Image --}}
            <div class="bg-gradient-to-br from-indigo-500 to-purple-600 text-white flex flex-col justify-center items-center p-10">
                <x-application-logo class="w-24 h-24 text-white mb-6" />
                <h2 class="text-3xl font-extrabold mb-3">Join Us Today!</h2>
                <p class="text-center text-lg text-white/90 max-w-sm">
                    Create an account to experience seamless access to our services.
                </p>
            </div>

            {{-- Right Side - Form Slot --}}
            <div class="p-10 bg-white">
                <div class="text-center mb-8">
                    <h1 class="text-2xl font-bold text-gray-800">Create Your Account</h1>
                    <p class="text-gray-500 mt-1">Please fill in your details below</p>
                </div>
                {{ $slot }}
            </div>
        </div>

    @else
        {{-- ✅ Login Layout (Centered Card) --}}
        <div class="bg-white shadow-2xl rounded-2xl p-10 w-full max-w-md">
            <div class="flex flex-col items-center mb-6">
                <x-application-logo class="w-16 h-16 text-gray-700 mb-3" />
                <h1 class="text-3xl font-extrabold text-gray-800 tracking-tight">Welcome Back</h1>
            </div>
            {{ $slot }}
        </div>
    @endif
    

</body>
</html>
<!-- ✅ Google Font (Poppins) -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

<!-- ✅ Apply font globally -->
<style>
    body {
        font-family: 'Poppins', 'Helvetica Neue', Helvetica, Arial, sans-serif;
    }
</style>
