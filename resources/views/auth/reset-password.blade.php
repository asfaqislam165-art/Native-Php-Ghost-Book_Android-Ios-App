<x-guest-layout>
    <form method="POST" action="{{ route('password.store') }}">
        @csrf

        <!-- Password Reset Token -->
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" class="!text-white text-sm font-medium" />
            <x-text-input id="email"
                          class="block mt-1 w-full bg-[#131318] text-white placeholder-[#71717A] border-white/15 focus:border-[#C65D55] focus:ring-[#C65D55] rounded-xl"
                          type="email"
                          name="email"
                          :value="old('email', $request->email)"
                          required
                          autofocus
                          autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2 !text-red-400" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" class="!text-white text-sm font-medium" />
            <x-text-input id="password"
                          class="block mt-1 w-full bg-[#131318] text-white placeholder-[#71717A] border-white/15 focus:border-[#C65D55] focus:ring-[#C65D55] rounded-xl"
                          type="password"
                          name="password"
                          required
                          autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2 !text-red-400" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" class="!text-white text-sm font-medium" />

            <x-text-input id="password_confirmation"
                          class="block mt-1 w-full bg-[#131318] text-white placeholder-[#71717A] border-white/15 focus:border-[#C65D55] focus:ring-[#C65D55] rounded-xl"
                          type="password"
                          name="password_confirmation"
                          required
                          autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 !text-red-400" />
        </div>

        <div class="flex items-center justify-end mt-5">
            <x-primary-button class="!bg-[#C65D55] hover:!bg-[#a64742] active:!bg-[#853a35] !text-white !border-0 rounded-xl px-5 py-2.5 focus:ring-[#C65D55] focus:ring-offset-[#1B1B22]">
                {{ __('Reset Password') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>