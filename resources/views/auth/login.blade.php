<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4 text-sm text-[#A1A1AA]" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" class="!text-white text-sm font-medium" />
            <x-text-input id="email"
                          class="block mt-1 w-full bg-[#131318] text-white placeholder-[#71717A] border-white/15 focus:border-[#C65D55] focus:ring-[#C65D55] rounded-xl"
                          type="email"
                          name="email"
                          :value="old('email')"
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
                          autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2 !text-red-400" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                <input id="remember_me"
                       type="checkbox"
                       class="rounded bg-[#131318] border-white/20 text-[#C65D55] shadow-sm focus:ring-[#C65D55] focus:ring-offset-[#1B1B22]"
                       name="remember">
                <span class="ms-2 text-sm text-[#A1A1AA]">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-between mt-5 gap-3">
            @if (Route::has('password.request'))
                <a class="underline text-sm text-[#A1A1AA] hover:text-white rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#C65D55] focus:ring-offset-[#1B1B22]"
                   href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <x-primary-button class="ms-3 !bg-[#C65D55] hover:!bg-[#a64742] active:!bg-[#853a35] !text-white !border-0 rounded-xl px-5 py-2.5 focus:ring-[#C65D55] focus:ring-offset-[#1B1B22]">
                {{ __('Log in') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>