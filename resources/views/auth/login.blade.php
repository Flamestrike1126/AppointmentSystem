<x-guest-layout>
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <div class="rounded-2xl border border-emerald-100 bg-emerald-50/50 p-4">
            <x-input-label for="email" :value="__('Email Address')" class="text-xs text-slate-700" />
            <x-text-input
                id="email"
                class="block mt-1 w-full rounded-xl border-slate-300 text-sm focus:border-emerald-600 focus:ring-emerald-600"
                type="email"
                name="email"
                :value="old('email')"
                required
                autofocus
                autocomplete="username"
            />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />

            <div class="mt-3">
                <x-input-label for="password" :value="__('Password')" class="text-xs text-slate-700" />
                <x-text-input
                    id="password"
                    class="block mt-1 w-full rounded-xl border-slate-300 text-sm focus:border-emerald-600 focus:ring-emerald-600"
                    type="password"
                    name="password"
                    required
                    autocomplete="current-password"
                />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>
        </div>

        <div class="block pt-1">
            <input type="hidden" name="remember" value="0">
            <label for="remember_me" class="inline-flex items-center">
                <input
                    id="remember_me"
                    type="checkbox"
                    class="rounded border-slate-300 text-emerald-700 shadow-sm focus:ring-emerald-600"
                    name="remember"
                    value="1"
                    {{ old('remember') ? 'checked' : '' }}
                >
                <span class="ms-2 text-sm text-slate-600">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-between pt-2">
            @if (Route::has('password.request'))
                <a class="underline text-sm text-slate-600 hover:text-slate-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-600" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <x-primary-button class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 focus:bg-emerald-700 active:bg-emerald-800 focus:ring-emerald-500 rounded-xl">
                {{ __('Log in') }}
            </x-primary-button>
        </div>

        <div class="pt-2 text-center text-sm text-slate-600">
            Don't have an account?
            <a href="{{ route('register') }}" class="text-emerald-700 hover:text-emerald-800 font-semibold">
                Register here
            </a>
        </div>
    </form>
</x-guest-layout>
