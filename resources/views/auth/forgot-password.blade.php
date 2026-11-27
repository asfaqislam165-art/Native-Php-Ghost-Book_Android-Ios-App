<x-guest-layout>
    <div class="mb-4 text-sm text-[#A1A1AA] leading-relaxed">
        {{ __('Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.') }}
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4 text-sm text-emerald-400" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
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
                          autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-2 !text-red-400" />
        </div>

        <div class="flex items-center justify-end mt-5">
            <x-primary-button class="!bg-[#C65D55] hover:!bg-[#a64742] active:!bg-[#853a35] !text-white !border-0 rounded-xl px-5 py-2.5 focus:ring-[#C65D55] focus:ring-offset-[#1B1B22]">
                {{ __('Email Password Reset Link') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>