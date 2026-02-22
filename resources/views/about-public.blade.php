<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>About Us | {{ config('app.name', 'Dr. Charina Optical Clinic') }}</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body { font-family: "Manrope", system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif; }
    </style>
</head>
<body class="min-h-screen bg-slate-50 text-slate-900">
    @include('partials.chatbot')

    <header class="sticky top-0 z-40 border-b border-slate-200 bg-white/90 backdrop-blur">
        <div class="mx-auto flex w-full max-w-6xl items-center justify-between gap-4 px-4 py-3 sm:px-6">
            <a href="{{ url('/') }}" class="flex items-center gap-3">
                <img src="{{ asset('charina-logo.jpg') }}" alt="Clinic Logo" class="h-10 w-10 rounded-xl object-cover ring-1 ring-slate-200">
                <div>
                    <p class="text-sm font-extrabold leading-none sm:text-base">Dr. Charina Optical Clinic</p>
                    <p class="text-[11px] font-semibold uppercase tracking-widest text-sky-700">Eye and Vision Care</p>
                </div>
            </a>

            <nav class="hidden items-center gap-2 text-sm font-semibold text-slate-600 md:flex">
                <a href="{{ url('/') }}" class="rounded-lg px-3 py-2 hover:bg-slate-100">Home</a>
                <a href="{{ route('register') }}" class="rounded-xl bg-sky-700 px-4 py-2 text-white hover:bg-sky-800">Book Appointment</a>
            </nav>
        </div>
    </header>

    <main class="mx-auto w-full max-w-6xl px-4 py-10 sm:px-6">
        <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <span class="inline-flex items-center gap-2 rounded-full border border-sky-100 bg-sky-50 px-3 py-1 text-xs font-bold text-sky-700">
                <i class="fa-solid fa-circle-info"></i> About Us
            </span>
            <h1 class="mt-4 text-3xl font-extrabold tracking-tight sm:text-4xl">Better Vision Starts Here</h1>
            <p class="mt-4 max-w-3xl text-slate-600">
                Dra. Charina's Eye Care combines practical diagnostics, patient-first service, and clear treatment guidance.
                We are committed to reliable, compassionate care that helps every patient make confident eye-health decisions.
            </p>
        </section>

        <section class="mt-8 grid gap-4 md:grid-cols-3">
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="text-lg font-extrabold">Our Mission</h2>
                <p class="mt-2 text-sm text-slate-600">To provide reliable and compassionate eye care that supports healthier daily life in our community.</p>
            </article>
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="text-lg font-extrabold">Our Approach</h2>
                <p class="mt-2 text-sm text-slate-600">Clear explanation, practical recommendations, and patient-first follow-up from start to finish.</p>
            </article>
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="text-lg font-extrabold">Clinic Values</h2>
                <p class="mt-2 text-sm text-slate-600">Clarity, comfort, and quality in every consultation.</p>
            </article>
        </section>

        <section class="mt-8 grid gap-4 md:grid-cols-2">
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="text-lg font-extrabold">Clinic Location</h2>
                <p class="mt-2 text-sm text-slate-600"><strong>Address:</strong> Bonifacio St, Malasiqui, Pangasinan</p>
                <p class="mt-1 text-sm text-slate-600"><strong>Landmark:</strong> Plus Code WC96+PHQ, Malasiqui</p>
                <p class="mt-1 text-sm text-slate-600"><strong>Clinic Hours:</strong> 8:00 AM to 5:30 PM (Open Daily)</p>
                <a href="https://maps.google.com/?q=WC96%2BPHQ%2C%20Bonifacio%20St%2C%20Malasiqui%2C%20Pangasinan" class="mt-3 inline-flex items-center gap-2 rounded-lg bg-slate-900 px-4 py-2 text-sm font-bold text-white hover:bg-slate-800">
                    <i class="fa-solid fa-location-dot"></i> Find Us on Maps
                </a>
            </article>
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="text-lg font-extrabold">Contact Details</h2>
                <p class="mt-2 text-sm text-slate-600"><strong>Hotline:</strong> 0946 198 8662 / 0946 198 8664</p>
                <p class="mt-1 text-sm text-slate-600"><strong>Facebook:</strong> Dr. Charina Optical Clinic</p>
                <div class="mt-3 flex flex-wrap gap-2">
                    <a href="https://www.facebook.com/profile.php?id=100065021649750" class="inline-flex items-center gap-2 rounded-lg border border-slate-300 px-4 py-2 text-sm font-bold text-slate-700 hover:bg-slate-50">
                        <i class="fa-brands fa-facebook"></i> Follow Our Community
                    </a>
                    <a href="{{ route('register') }}" class="inline-flex items-center gap-2 rounded-lg bg-sky-700 px-4 py-2 text-sm font-bold text-white hover:bg-sky-800">
                        <i class="fa-solid fa-calendar-check"></i> Book Appointment
                    </a>
                </div>
            </article>
        </section>

        <section class="mt-8 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <h2 class="text-2xl font-extrabold tracking-tight">Our Services</h2>
            <p class="mt-2 text-slate-600">Available services at the clinic.</p>

            <div class="mt-6 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                @forelse($services as $service)
                    <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-semibold text-slate-800">
                        {{ $service->service_name }}
                    </div>
                @empty
                    <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-semibold text-slate-800">Eye Checkup</div>
                    <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-semibold text-slate-800">Frames and Lenses</div>
                    <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-semibold text-slate-800">Vision Consultation</div>
                @endforelse
            </div>
        </section>

        <section class="mt-8 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <h2 class="text-2xl font-extrabold tracking-tight">Latest Clinic Updates</h2>
            <p class="mt-2 text-slate-600">Recent clinic announcements and notices.</p>

            <div class="mt-6 grid gap-3">
                @forelse($updates as $update)
                    <article class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                        <h3 class="font-bold text-slate-900">{{ $update->title }}</h3>
                        <p class="mt-1 text-sm text-slate-600">{{ \Illuminate\Support\Str::limit($update->content, 180) }}</p>
                        <p class="mt-2 text-xs font-semibold text-slate-500">{{ $update->created_at->format('M d, Y') }}</p>
                    </article>
                @empty
                    <p class="text-sm text-slate-500">No updates yet.</p>
                @endforelse
            </div>
        </section>
    </main>
</body>
</html>
