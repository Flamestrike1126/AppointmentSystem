<x-guest-layout>
    <form method="POST" action="{{ route('register') }}" class="space-y-6">
        @csrf

        {{-- First Row: Name & Gender --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            {{-- Name --}}
            <div>
                <x-input-label for="name" :value="__('Full Name')" />
                <x-text-input id="name" class="mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="John Doe"/>
                <x-input-error :messages="$errors->get('name')" class="mt-1" />
            </div>

            {{-- Gender --}}
            <div>
                <x-input-label for="gender" :value="__('Gender')" />
                <select id="gender" name="gender" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                    <option value="">Select Gender</option>
                    <option value="Male" {{ old('gender') == 'Male' ? 'selected' : '' }}>Male</option>
                    <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>Female</option>
                </select>
                @error('gender')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>
        </div>

        {{-- Second Row: Email & Age --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            {{-- Email --}}
            <div>
                <x-input-label for="email" :value="__('Email')" />
                <x-text-input id="email" class="mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="you@example.com"/>
                <x-input-error :messages="$errors->get('email')" class="mt-1" />
            </div>

            {{-- Age --}}
            <div>
                <x-input-label for="age" :value="__('Age')" />
                <x-text-input id="age" type="number" min="1" name="age" value="{{ old('age') }}" required class="mt-1 w-full" placeholder="25"/>
                @error('age')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>
        </div>

        {{-- Third Row: Address & Contact Number --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            {{-- Address --}}
            <div>
                <x-input-label for="address" :value="__('Address')" />
                <x-text-input id="address" type="text" name="address" value="{{ old('address') }}" required class="mt-1 w-full" placeholder="123 Main St"/>
                @error('address')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            {{-- Contact Number --}}
            <div>
                <x-input-label for="contact_number" :value="__('Contact Number')" />
                <x-text-input id="contact_number" type="text" name="contact_number" value="{{ old('contact_number') }}" required class="mt-1 w-full" placeholder="+63 912 345 6789"/>
                @error('contact_number')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>
        </div>

        {{-- Fourth Row: Password & Confirm Password --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            {{-- Password --}}
            <div>
                <x-input-label for="password" :value="__('Password')" />
                <x-text-input id="password" class="mt-1 w-full" type="password" name="password" required autocomplete="new-password" placeholder="********"/>
                <x-input-error :messages="$errors->get('password')" class="mt-1" />
            </div>

            {{-- Confirm Password --}}
            <div>
                <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
                <x-text-input id="password_confirmation" class="mt-1 w-full" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="********"/>
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1" />
            </div>
        </div>

        {{-- Register Button --}}
        <div class="flex flex-col md:flex-row items-center justify-between mt-6">
            <a class="underline text-sm text-gray-600 hover:text-gray-900" href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>
            <x-primary-button class="mt-4 md:mt-0">
                {{ __('Register') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
