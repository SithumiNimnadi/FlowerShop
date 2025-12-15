<x-guest-layout>
    <!-- Header -->
    <div class="mb-6 text-center">
        <h1 class="text-3xl font-bold">Create your account</h1>
        <p class="text-sm text-gray-300 mt-2">Join Bloom Future and start your floral journey</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Full Name')" />
            <x-text-input id="name" class="mt-1" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="Jane Doe" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email Address')" />
            <x-text-input id="email" class="mt-1" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="you@example.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div>
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="mt-1" type="password" name="password" required autocomplete="new-password" placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div>
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
            <x-text-input id="password_confirmation" class="mt-1" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <!-- User Type -->
        <div>
            <x-input-label for="user_type" :value="__('I am a')" />
            <select id="user_type" name="user_type" class="mt-1 w-full rounded-xl border border-gray-300 bg-white text-black placeholder-gray-500 shadow-sm focus:border-pink-500 focus:ring-pink-500">
                <option value="customer" {{ old('user_type') === 'customer' ? 'selected' : '' }}>Customer</option>
                <option value="supplier" {{ old('user_type') === 'supplier' ? 'selected' : '' }}>Supplier</option>
            </select>
            <x-input-error :messages="$errors->get('user_type')" class="mt-2" />
        </div>

        <!-- Actions -->
        <div class="mt-4">
            <x-primary-button class="w-full justify-center">
                {{ __('Create account') }}
            </x-primary-button>
        </div>
    </form>

    <!-- Divider -->
    <div class="flex items-center gap-4 my-6 text-gray-300">
        <span class="flex-1 h-px bg-white/10"></span>
        <span class="text-xs">Already have an account?</span>
        <span class="flex-1 h-px bg-white/10"></span>
    </div>

    <div class="text-center">
        <a href="{{ route('login') }}" class="inline-block glass-effect px-6 py-2 rounded-full border border-white/20 text-white hover:scale-105 transition-transform">
            {{ __('Sign in') }}
        </a>
    </div>
</x-guest-layout>
