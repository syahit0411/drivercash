<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-xl font-bold text-white tracking-tight">{{ __('modules.profile.page_title') }}</h1>
            <p class="text-xs text-slate-400">{{ __('modules.profile.page_sub') }}</p>
        </div>
    </x-slot>

    <div class="space-y-6 max-w-4xl">
        <div class="p-6 sm:p-8 bg-[#1E293B] border border-slate-800/80 rounded-2xl shadow-sm">
            <div class="max-w-xl">
                @include('profile.partials.update-profile-information-form')
            </div>
        </div>

        <div class="p-6 sm:p-8 bg-[#1E293B] border border-slate-800/80 rounded-2xl shadow-sm">
            <div class="max-w-xl">
                @include('profile.partials.update-password-form')
            </div>
        </div>

        <div class="p-6 sm:p-8 bg-[#1E293B] border border-slate-800/80 rounded-2xl shadow-sm">
            <div class="max-w-xl">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
</x-app-layout>
