<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <h2 class="text-lg font-bold text-white mb-1">{{ __('modules.auth.login_title') }}</h2>
    <p class="text-xs text-slate-400 mb-6">{{ __('modules.auth.login_sub') }}</p>

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">{{ __('modules.auth.email') }}</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                   placeholder="driver@drivercash.test"
                   class="w-full bg-[#0F172A] border border-slate-700/80 rounded-xl px-4 py-2.5 text-white placeholder-slate-500 focus:outline-none focus:border-emerald-500 text-sm">
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
        </div>

        <!-- Password -->
        <div>
            <div class="flex items-center justify-between mb-1.5">
                <label for="password" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider">{{ __('modules.auth.password') }}</label>
                @if (Route::has('password.request'))
                    <a class="text-xs text-emerald-400 hover:underline" href="{{ route('password.request') }}">
                        {{ __('modules.auth.forgot_password') }}
                    </a>
                @endif
            </div>
            <input id="password" type="password" name="password" required autocomplete="current-password"
                   placeholder="••••••••"
                   class="w-full bg-[#0F172A] border border-slate-700/80 rounded-xl px-4 py-2.5 text-white placeholder-slate-500 focus:outline-none focus:border-emerald-500 text-sm">
            <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center justify-between pt-1">
            <label for="remember_me" class="inline-flex items-center gap-2 cursor-pointer">
                <input id="remember_me" type="checkbox" class="w-4 h-4 rounded bg-[#0F172A] border-slate-700 text-emerald-500 focus:ring-emerald-500/20" name="remember">
                <span class="text-xs text-slate-400">{{ __('modules.auth.remember_me') }}</span>
            </label>
        </div>

        <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-emerald-500 hover:bg-emerald-600 text-slate-950 font-bold text-sm transition shadow-lg shadow-emerald-500/20">
            {{ __('modules.auth.login_btn') }}
        </button>

        <div class="pt-4 text-center border-t border-slate-800 text-xs text-slate-400">
            {{ __('modules.auth.no_account') }}
            <a href="{{ route('register') }}" class="text-emerald-400 font-semibold hover:underline">{{ __('modules.auth.register_now') }}</a>
        </div>
    </form>
</x-guest-layout>
