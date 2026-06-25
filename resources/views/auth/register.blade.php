<x-guest-layout>
    <form method="POST" action="{{ route('register') }}">
    @csrf

    <div class="row">

        <!-- NAME -->
        <div class="col-md-6 mb-3">
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- EMAIL -->
        <div class="col-md-6 mb-3">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- PHONE -->
        <div class="col-md-6 mb-3">
            <x-input-label for="phone" :value="__('Phone')" />
            <x-text-input id="phone" class="block mt-1 w-full" type="text" name="phone" :value="old('phone')" />
            <x-input-error :messages="$errors->get('phone')" class="mt-2" />
        </div>

        <!-- CITY -->
        <div class="col-md-6 mb-3">
            <x-input-label for="city" :value="__('City')" />
            <x-text-input id="city" class="block mt-1 w-full" type="text" name="city" :value="old('city')" />
            <x-input-error :messages="$errors->get('city')" class="mt-2" />
        </div>

        <!-- PROVINCE -->
        <div class="col-md-6 mb-3">
            <x-input-label for="province" :value="__('Province')" />
            <x-text-input id="province" class="block mt-1 w-full" type="text" name="province" :value="old('province')" />
            <x-input-error :messages="$errors->get('province')" class="mt-2" />
        </div>

        <!-- PASSWORD -->
        <div class="col-md-6 mb-3">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- ADDRESS (FULL WIDTH BIAR RAPI) -->
        <div class="col-12 mb-3">
            <x-input-label for="address" :value="__('Address')" />
            <textarea name="address"
                class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                {{ old('address') }}
            </textarea>
            <x-input-error :messages="$errors->get('address')" class="mt-2" />
        </div>

        <!-- CONFIRM PASSWORD -->
        <div class="col-md-6 mb-3">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
            <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" required />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

    </div>

    <div class="mb-3">
        {!! NoCaptcha::display() !!}
        @error('g-recaptcha-response')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <!-- BUTTON -->
    <div class="flex items-center justify-end mt-4">
        <a class="underline text-sm text-gray-600" href="{{ route('login') }}">
            {{ __('Already registered?') }}
        </a>

        <x-primary-button class="ms-4">
            {{ __('Register') }}
        </x-primary-button>
    </div>
</form>
{!! NoCaptcha::renderJs() !!}
</x-guest-layout>