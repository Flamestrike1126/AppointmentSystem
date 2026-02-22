<x-guest-layout>
    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <x-input-label for="name" :value="__('Full Name')" />
                <x-text-input id="name" class="mt-1 w-full rounded-xl border-slate-300 focus:border-emerald-600 focus:ring-emerald-600" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="John Doe" />
                <x-input-error :messages="$errors->get('name')" class="mt-1" />
            </div>

            <div>
                <x-input-label for="gender" :value="__('Gender')" />
                <select id="gender" name="gender" required class="mt-1 block w-full rounded-xl border-slate-300 focus:border-emerald-600 focus:ring-emerald-600">
                    <option value="">Select Gender</option>
                    <option value="Male" {{ old('gender') == 'Male' ? 'selected' : '' }}>Male</option>
                    <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>Female</option>
                </select>
                @error('gender')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <x-input-label for="email" :value="__('Email')" />
                <x-text-input id="email" class="mt-1 w-full rounded-xl border-slate-300 focus:border-emerald-600 focus:ring-emerald-600" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="you@example.com" />
                <x-input-error :messages="$errors->get('email')" class="mt-1" />

                <div class="mt-3 flex gap-2">
                    <button type="button" id="sendOtpBtn" class="px-4 py-2 border border-emerald-300 text-emerald-700 bg-emerald-50 rounded-xl text-sm font-semibold hover:bg-emerald-100 transition">
                        Send OTP
                    </button>
                    <button type="button" id="verifyOtpBtn" class="px-4 py-2 border border-slate-300 text-slate-700 bg-white rounded-xl text-sm font-semibold hover:bg-slate-50 transition">
                        Verify OTP
                    </button>
                </div>

                <div class="mt-3">
                    <x-input-label for="otp" :value="__('OTP Code')" />
                    <x-text-input id="otp" class="mt-1 w-full rounded-xl border-slate-300 focus:border-emerald-600 focus:ring-emerald-600" type="text" name="otp" placeholder="Enter 6-digit OTP" />
                    <p id="otpStatus" class="mt-2 text-sm"></p>
                </div>

                <input type="hidden" id="otp_verified" name="otp_verified" value="0">
            </div>

            <div>
                <x-input-label for="age" :value="__('Age')" />
                <x-text-input id="age" type="number" min="1" name="age" value="{{ old('age') }}" required class="mt-1 w-full rounded-xl border-slate-300 focus:border-emerald-600 focus:ring-emerald-600" placeholder="25" />
                @error('age')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <x-input-label for="address" :value="__('Address')" />
                <x-text-input id="address" type="text" name="address" value="{{ old('address') }}" required class="mt-1 w-full rounded-xl border-slate-300 focus:border-emerald-600 focus:ring-emerald-600" placeholder="123 Main St" />
                @error('address')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <x-input-label for="contact_number" :value="__('Contact Number')" />
                <x-text-input id="contact_number" type="text" name="contact_number" value="{{ old('contact_number') }}" required class="mt-1 w-full rounded-xl border-slate-300 focus:border-emerald-600 focus:ring-emerald-600" placeholder="+63 912 345 6789" />
                @error('contact_number')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <x-input-label for="password" :value="__('Password')" />
                <x-text-input id="password" class="mt-1 w-full rounded-xl border-slate-300 focus:border-emerald-600 focus:ring-emerald-600" type="password" name="password" required autocomplete="new-password" placeholder="********" />
                <x-input-error :messages="$errors->get('password')" class="mt-1" />
            </div>

            <div>
                <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
                <x-text-input id="password_confirmation" class="mt-1 w-full rounded-xl border-slate-300 focus:border-emerald-600 focus:ring-emerald-600" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="********" />
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1" />
            </div>
        </div>

        <div class="flex flex-col md:flex-row items-center justify-between pt-2">
            <a class="underline text-sm text-slate-600 hover:text-slate-900" href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>
            <x-primary-button class="mt-4 md:mt-0 px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 focus:bg-emerald-700 active:bg-emerald-800 focus:ring-emerald-500 rounded-xl">
                {{ __('Register') }}
            </x-primary-button>
        </div>
    </form>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const emailEl = document.getElementById('email');
            const otpEl = document.getElementById('otp');
            const sendBtn = document.getElementById('sendOtpBtn');
            const verifyBtn = document.getElementById('verifyOtpBtn');
            const statusEl = document.getElementById('otpStatus');
            const verifiedEl = document.getElementById('otp_verified');

            function setStatus(message, ok = true) {
                statusEl.textContent = message;
                statusEl.className = ok ? 'mt-2 text-sm text-emerald-600' : 'mt-2 text-sm text-red-600';
            }

            async function postJson(url, data) {
                const res = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(data)
                });

                const json = await res.json().catch(() => ({}));
                return { ok: res.ok, status: res.status, json };
            }

            sendBtn.addEventListener('click', async () => {
                verifiedEl.value = '0';

                if (!emailEl.value) {
                    setStatus('Enter your email first.', false);
                    return;
                }

                setStatus('Sending OTP...', true);

                const { ok, json } = await postJson("{{ route('otp.send') }}", { email: emailEl.value });

                if (!ok) {
                    setStatus(json.message ?? 'Failed to send OTP.', false);
                    return;
                }

                setStatus('OTP sent. Check your email.', true);

                let seconds = 60;
                sendBtn.disabled = true;

                const timer = setInterval(() => {
                    seconds--;
                    sendBtn.textContent = `Resend OTP (${seconds}s)`;

                    if (seconds <= 0) {
                        clearInterval(timer);
                        sendBtn.disabled = false;
                        sendBtn.textContent = 'Send OTP';
                    }
                }, 1000);
            });

            verifyBtn.addEventListener('click', async () => {
                if (!emailEl.value || !otpEl.value) {
                    setStatus('Enter email and OTP.', false);
                    return;
                }

                setStatus('Verifying OTP...', true);

                const { ok, json } = await postJson("{{ route('otp.verify') }}", {
                    email: emailEl.value,
                    otp: otpEl.value
                });

                if (!ok) {
                    verifiedEl.value = '0';
                    setStatus(json.message ?? 'OTP verification failed.', false);
                    return;
                }

                verifiedEl.value = '1';
                setStatus('OTP verified. You can register now.', true);
            });

            document.querySelector('form').addEventListener('submit', (e) => {
                if (verifiedEl.value !== '1') {
                    e.preventDefault();
                    setStatus('Please verify OTP before registering.', false);
                }
            });
        });
    </script>
</x-guest-layout>
