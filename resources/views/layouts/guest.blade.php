<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Charina Optical Clinic') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700|inter:300,400,600" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body { font-family: "Instrument Sans", sans-serif; }
        .subfont { font-family: "Inter", sans-serif; }

        @media (min-width: 1024px) {
            .register-scale {
                zoom: 0.85;
            }
        }

        @supports not (zoom: 1) {
            @media (min-width: 1024px) {
                .register-scale {
                    transform: scale(0.85);
                    transform-origin: top center;
                    width: 117.65%;
                    margin-left: -8.825%;
                }
            }
        }
    </style>
</head>

<body class="bg-slate-100 min-h-screen text-slate-900">
    <div class="fixed inset-0 -z-10 bg-[radial-gradient(circle_at_12%_8%,rgba(37,99,235,.12),transparent_32%),radial-gradient(circle_at_88%_0%,rgba(14,165,233,.08),transparent_26%)]"></div>
    
    @unless (request()->is('register') || request()->is('login'))
        <header class="z-40 bg-white/95 backdrop-blur border-b border-slate-200">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 py-4 flex items-center justify-between gap-4">
                <a href="{{ url('/') }}" class="flex items-center min-w-0">
                    <div class="min-w-0">
                        <div class="font-extrabold text-lg leading-none truncate">Dr. Charina Optical Clinic</div>
                        <div class="text-[10px] uppercase tracking-[0.18em] text-blue-700 font-bold subfont">Eye and Vision Care</div>
                    </div>
                </a>

                <nav class="flex items-center gap-2 sm:gap-3 text-sm font-semibold">
                    <a href="{{ url('/') }}" class="rounded-xl border border-slate-300 bg-white px-4 py-2 hover:bg-slate-50 transition">Back to Home</a>
                    @if (!request()->is('login'))
                        <a href="{{ route('login') }}" class="rounded-xl bg-slate-900 text-white px-4 py-2 hover:bg-slate-800 transition">Log in</a>
                    @endif
                    @if (!request()->is('register'))
                        <a href="{{ route('register') }}" class="rounded-xl bg-blue-700 text-white px-4 py-2 hover:bg-blue-800 transition">Register</a>
                    @endif
                </nav>
            </div>
        </header>
    @endunless

    <main class="py-8 px-4">
        @if (request()->is('register'))
            <div class="register-scale w-full max-w-5xl mx-auto bg-white rounded-[32px] shadow-2xl overflow-hidden grid grid-cols-1 md:grid-cols-2 border border-slate-100">
                <div class="bg-emerald-600 text-white flex flex-col justify-center p-12 relative overflow-hidden">
                    <div class="absolute -top-24 -left-24 w-64 h-64 bg-emerald-500 rounded-full opacity-50"></div>

                    <div class="relative z-10">
                        <h2 class="text-4xl font-bold mb-4 tracking-tight">Join our <br>vision family.</h2>
                        <p class="text-emerald-50 text-lg subfont leading-relaxed opacity-90">
                            Create an account to book appointments and view prescriptions.
                        </p>
                    </div>

                    <div class="absolute -bottom-10 -right-10 w-32 h-32 bg-emerald-700 rounded-full opacity-50"></div>
                </div>

                <div class="p-10 lg:p-16 bg-white">
                    <div class="mb-6">
                        <h1 class="text-2xl font-bold text-slate-900">Create Account</h1>
                        <p class="text-slate-500 subfont mt-1">Fill in your details to get started.</p>
                    </div>
                    {{ $slot }}
                </div>
            </div>
        @elseif (request()->is('login'))
            <div class="w-full max-w-5xl mx-auto bg-white rounded-[32px] shadow-2xl overflow-hidden grid grid-cols-1 md:grid-cols-2 border border-slate-100">
                <div class="bg-emerald-600 text-white flex flex-col justify-center p-12 relative overflow-hidden">
                    <div class="absolute -top-24 -left-24 w-64 h-64 bg-emerald-500 rounded-full opacity-50"></div>

                    <div class="relative z-10">
                        <h2 class="text-4xl font-bold mb-4 tracking-tight">Welcome <br>Back.</h2>
                        <p class="text-emerald-50 text-lg subfont leading-relaxed opacity-90">
                            Log in to manage appointments, check updates, and stay connected with your eye care.
                        </p>
                        <a href="{{ url('/') }}" class="mt-6 inline-flex rounded-xl border border-white/35 px-4 py-2 text-sm font-semibold hover:bg-white/10 transition">
                            Back to Home
                        </a>
                    </div>

                    <div class="absolute -bottom-10 -right-10 w-32 h-32 bg-emerald-700 rounded-full opacity-50"></div>
                </div>

                <div class="p-10 lg:p-16 bg-white">
                    <div class="mb-6">
                        <h1 class="text-2xl font-bold text-slate-900">Sign In</h1>
                        <p class="text-slate-500 subfont mt-1">Enter your account details to continue.</p>
                    </div>
                    {{ $slot }}
                </div>
            </div>
        @else
            <div class="w-full max-w-md mx-auto">
                <div class="bg-white shadow-2xl rounded-[32px] p-8 border border-slate-100">
                    <div class="flex flex-col items-center mb-6">
                        <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Welcome Back</h1>
                        <p class="text-slate-500 text-sm subfont mt-1 text-center">Log in to manage your appointments and eye health.</p>
                    </div>
                    {{ $slot }}
                </div>

                <p class="text-center mt-6 text-slate-400 text-xs subfont uppercase tracking-widest font-semibold">
                    &copy; {{ date('Y') }} Charina Optical Clinic
                </p>
            </div>
        @endif

        @if (request()->is('register') || request()->is('login'))
            <p class="text-center mt-6 text-slate-400 text-xs subfont uppercase tracking-widest font-semibold">
                &copy; {{ date('Y') }} Charina Optical Clinic
            </p>
        @endif
    </main>
</body>
</html>
