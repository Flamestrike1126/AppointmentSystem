<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ config('app.name', 'Dr. Charina Optical Clinic') }}</title>

  <link rel="preconnect" href="https://fonts.bunny.net">
  <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700,800|inter:300,400,500,600" rel="stylesheet" />
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

  <style>
    body { font-family: "Instrument Sans", system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif; }
    .subfont { font-family: "Inter", system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif; }
  </style>
</head>

@php
  $images = [
    'exam'      => asset('clinic-exam.jpg'),
    'poster1'   => asset('principal-sight-defects.jpg'),
    'poster2'   => asset('anatomy-human-eye.jpg'),
    'tech'      => asset('1.jpg'),
    'shop'      => asset('2.jpg'),
    'machine'   => asset('3.jpg'),
    'wall'      => asset('4.jpg'),
  ];

  $serviceNames = collect($services ?? [])->pluck('service_name')->filter()->unique()->values();
@endphp

<body class="min-h-dvh bg-slate-100 text-slate-900">
  @include('partials.chatbot')

  <header class="sticky top-0 z-40 bg-white/90 backdrop-blur border-b border-slate-200">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 py-4 flex items-center justify-between gap-4">
      <a href="{{ url('/') }}" class="flex items-center gap-3 min-w-0">
        <img src="{{ asset('charina-logo.jpg') }}" alt="Clinic Logo" class="h-11 w-11 rounded-xl object-cover border border-slate-200 shadow-sm">
        <div class="min-w-0">
          <div class="font-extrabold text-lg leading-none truncate">Dr. Charina Optical Clinic</div>
          <div class="text-[10px] uppercase tracking-[0.18em] text-emerald-700 font-bold subfont">Eye and Vision Care</div>
        </div>
      </a>

      <nav class="hidden md:flex items-center gap-5 text-sm font-semibold text-slate-600">
        <details class="relative">
          <summary class="list-none cursor-pointer hover:text-slate-900">Services <i class="fa-solid fa-chevron-down text-[10px] ml-1"></i></summary>
          <div class="absolute right-0 mt-2 w-72 rounded-xl border border-slate-200 bg-white p-2 shadow-lg">
            @forelse($serviceNames as $serviceName)
              <a href="#services" class="block rounded-lg px-3 py-2 text-slate-700 hover:bg-slate-50">{{ $serviceName }}</a>
            @empty
              <span class="block rounded-lg px-3 py-2 text-slate-500">Services updating...</span>
            @endforelse
          </div>
        </details>
        <a href="{{ route('user.about') }}" class="hover:text-slate-900">About Us</a>
        @auth
          <a href="{{ route('appointments.index') }}" class="hover:text-slate-900">Book</a>
          <a href="{{ route('dashboard') }}" class="rounded-xl bg-slate-900 text-white px-4 py-2.5">Dashboard</a>
        @else
          <a href="{{ route('login') }}" class="hover:text-slate-900">Log in</a>
          <a href="{{ route('register') }}" class="rounded-xl bg-emerald-700 text-white px-4 py-2.5 hover:bg-emerald-800 transition">Book Appointment</a>
        @endauth
      </nav>
    </div>
  </header>

  <section class="relative overflow-hidden">
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_15%_15%,rgba(5,150,105,.14),transparent_32%),radial-gradient(circle_at_90%_8%,rgba(16,185,129,.10),transparent_30%)]"></div>
    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 py-8 sm:py-10 grid lg:grid-cols-12 gap-6 lg:gap-7 items-center">
      <div class="lg:col-span-5">
        <div class="inline-flex items-center gap-2 rounded-full bg-white border border-emerald-100 px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-emerald-700 mb-5">
          Trusted Local Vision Care
        </div>

        <h1 class="text-4xl sm:text-[3.2rem] font-extrabold leading-tight tracking-tight text-slate-900">
          Better Vision.
          <span class="text-emerald-700">Better Everyday Life.</span>
        </h1>

        <p class="mt-4 text-slate-600 text-base sm:text-lg leading-relaxed subfont max-w-xl">
          Comprehensive eye consultations, computerized exams, and quality eyewear for patients of all ages.
        </p>

        <div class="mt-7 flex flex-col sm:flex-row gap-3">
          @auth
            <a href="{{ route('appointments.index') }}" class="text-center rounded-xl bg-emerald-700 text-white px-6 py-3.5 text-sm font-bold hover:bg-emerald-800 transition shadow-lg shadow-emerald-200/40">
              Book an Eye Exam
            </a>
            <a href="{{ route('my_appointments') }}" class="text-center rounded-xl border border-slate-300 bg-white px-6 py-3.5 text-sm font-bold hover:bg-slate-50 transition">
              My Appointments
            </a>
          @else
            <a href="{{ route('register') }}" class="text-center rounded-xl bg-emerald-700 text-white px-6 py-3.5 text-sm font-bold hover:bg-emerald-800 transition shadow-lg shadow-emerald-200/40">
              Book an Eye Exam
            </a>
            <a href="{{ route('user.about') }}" class="text-center rounded-xl border border-slate-300 bg-white px-6 py-3.5 text-sm font-bold hover:bg-slate-50 transition">
              About Us
            </a>
          @endauth
        </div>

        <div class="mt-6 grid grid-cols-3 gap-3">
          <div class="rounded-2xl border border-slate-200 bg-white p-3">
            <div class="text-sm font-bold">Accurate</div>
            <div class="text-xs text-slate-500 subfont">Modern exam tools</div>
          </div>
          <div class="rounded-2xl border border-slate-200 bg-white p-3">
            <div class="text-sm font-bold">Friendly</div>
            <div class="text-xs text-slate-500 subfont">Patient-focused care</div>
          </div>
          <div class="rounded-2xl border border-slate-200 bg-white p-3">
            <div class="text-sm font-bold">Reliable</div>
            <div class="text-xs text-slate-500 subfont">Clear guidance</div>
          </div>
        </div>
      </div>

      <div class="lg:col-span-7 relative">
        <div class="rounded-[28px] border border-slate-200 bg-white p-4 sm:p-5 shadow-[0_20px_40px_rgba(15,23,42,0.14)]">
          <div class="relative mx-auto max-w-[880px] rounded-2xl overflow-hidden bg-gradient-to-br from-slate-50 via-white to-emerald-50">
            <img
              src="{{ asset('dr-charina-banner.jpg') }}"
              alt="Dr Charina Banner"
              class="w-full h-[270px] sm:h-[360px] lg:h-[390px] object-cover object-center"
            >
          </div>
        </div>

        <div class="mt-3 bg-white/96 backdrop-blur border border-slate-200 rounded-2xl p-3 shadow-lg w-full max-w-sm">
          <div class="flex items-center gap-3">
            <div class="h-9 w-9 rounded-xl bg-emerald-700 text-white grid place-items-center">
              <i class="fa-solid fa-stethoscope"></i>
            </div>
            <div>
              <div class="font-bold text-sm leading-tight">Dr. Charina Bulatao-Boquiren</div>
              <div class="text-xs text-slate-500 subfont">Optometrist / Contactologist</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section id="services" class="py-16 bg-white border-y border-slate-200">
    <div class="mx-auto max-w-7xl px-4 sm:px-6">
      <div class="max-w-2xl">
        <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight">Clinic Services</h2>
        <p class="mt-3 text-slate-600 subfont">Professional vision care designed for everyday comfort and clarity.</p>
      </div>

      <div class="mt-9 grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
        @forelse($serviceNames->take(8) as $serviceName)
          <article class="rounded-3xl border border-slate-200 bg-slate-50 p-6">
            <div class="h-11 w-11 rounded-2xl bg-emerald-700/10 text-emerald-700 grid place-items-center mb-4"><i class="fa-solid fa-eye"></i></div>
            <h3 class="font-bold">{{ $serviceName }}</h3>
            <p class="mt-2 text-sm text-slate-600 subfont">Available at the clinic.</p>
          </article>
        @empty
          <article class="rounded-3xl border border-slate-200 bg-slate-50 p-6">
            <div class="h-11 w-11 rounded-2xl bg-emerald-700/10 text-emerald-700 grid place-items-center mb-4"><i class="fa-solid fa-eye"></i></div>
            <h3 class="font-bold">Computerized Eye Exam</h3>
            <p class="mt-2 text-sm text-slate-600 subfont">Fast and precise prescription checks.</p>
          </article>
        @endforelse
      </div>
    </div>
  </section>

  <section id="gallery" class="py-16 bg-slate-100">
    <div class="mx-auto max-w-7xl px-4 sm:px-6">
      <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight">Clinic Gallery</h2>
      <p class="mt-3 text-slate-600 subfont">A look at our clinic space, equipment, and eye-care guides.</p>

      <div class="mt-8 grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
        <img src="{{ $images['shop'] }}" alt="Clinic Interior" class="rounded-3xl h-40 sm:h-56 w-full object-cover border border-slate-200">
        <img src="{{ $images['tech'] }}" alt="Equipment" class="rounded-3xl h-40 sm:h-56 w-full object-cover border border-slate-200">
        <img src="{{ $images['exam'] }}" alt="Eye Exam" class="rounded-3xl h-40 sm:h-56 w-full object-cover border border-slate-200">
        <img src="{{ $images['wall'] }}" alt="Clinic Wall" class="rounded-3xl h-40 sm:h-56 w-full object-cover border border-slate-200">
      </div>

      <div class="mt-5 grid sm:grid-cols-2 gap-4">
        <img src="{{ $images['poster1'] }}" alt="Sight Defects" class="rounded-3xl border border-slate-200 bg-white h-[460px] w-full object-contain">
        <img src="{{ $images['poster2'] }}" alt="Eye Anatomy" class="rounded-3xl border border-slate-200 bg-white h-[460px] w-full object-contain">
      </div>
    </div>
  </section>

  <section id="about" class="py-16 bg-slate-900 text-white">
    <div class="mx-auto max-w-7xl px-4 sm:px-6">
      <div class="rounded-[30px] border border-white/15 bg-white/5 p-8 sm:p-10 flex flex-col lg:flex-row items-start lg:items-center justify-between gap-6">
        <div class="max-w-2xl">
          <h3 class="text-2xl sm:text-3xl font-extrabold">Ready to book your appointment?</h3>
          <p class="mt-2 text-white/75 subfont">Visit us at Magsaysay St., Poblacion, Malasiqui, Pangasinan.</p>
        </div>
        <div class="flex flex-col sm:flex-row gap-3 w-full lg:w-auto">
          <a href="{{ route('user.about') }}" class="w-full sm:w-auto text-center rounded-xl border border-white/30 px-6 py-3.5 font-bold hover:bg-white/10 transition">About Us</a>
          @auth
            <a href="{{ route('appointments.index') }}" class="w-full sm:w-auto text-center rounded-xl bg-emerald-700 px-6 py-3.5 font-bold hover:bg-emerald-800 transition">Book Appointment</a>
          @else
            <a href="{{ route('register') }}" class="w-full sm:w-auto text-center rounded-xl bg-emerald-700 px-6 py-3.5 font-bold hover:bg-emerald-800 transition">Book Appointment</a>
            <a href="{{ route('login') }}" class="w-full sm:w-auto text-center rounded-xl border border-white/30 px-6 py-3.5 font-bold hover:bg-white/10 transition">Log in</a>
          @endauth
        </div>
      </div>
    </div>
  </section>

  <footer class="bg-white py-8 border-t border-slate-200">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 text-sm text-slate-500 subfont">
      <p>&copy; {{ date('Y') }} Dr. Charina Optical Clinic</p>
      <div class="flex gap-6">
        <a href="https://www.facebook.com/profile.php?id=100065021649750" class="hover:text-emerald-700 transition">Facebook</a>
        @auth
          <a href="{{ route('dashboard') }}" class="hover:text-emerald-700 transition">Portal</a>
        @else
          <a href="{{ route('login') }}" class="hover:text-emerald-700 transition">Portal</a>
        @endauth
      </div>
    </div>
  </footer>
</body>
</html>
