<section class="space-y-4">
    <header>
        <h2 class="text-base font-bold text-rose-400">
            {{ __('modules.profile.delete_title') }}
        </h2>
        <p class="mt-1 text-xs text-slate-400">
            {{ __('modules.profile.delete_sub') }}
        </p>
    </header>

    <x-danger-button
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
    >{{ __('modules.profile.delete_title') }}</x-danger-button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-6 bg-[#1E293B] border border-slate-800 rounded-2xl text-slate-100">
            @csrf
            @method('delete')

            <h2 class="text-base font-bold text-white">
                {{ __('modules.profile.delete_confirm_title') }}
            </h2>

            <p class="mt-2 text-xs text-slate-400">
                {{ __('modules.profile.delete_confirm_sub') }}
            </p>

            <div class="mt-4">
                <x-input-label for="password" :value="__('modules.profile.pw_placeholder')" class="sr-only" />

                <x-text-input
                    id="password"
                    name="password"
                    type="password"
                    class="block w-3/4"
                    :placeholder="__('modules.profile.pw_placeholder')"
                />

                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
            </div>

            <div class="mt-6 flex justify-end gap-3">
                <x-secondary-button x-on:click="$dispatch('close')">
                    {{ __('modules.cancel') }}
                </x-secondary-button>

                <x-danger-button>
                    {{ __('modules.profile.delete_btn') }}
                </x-danger-button>
            </div>
        </form>
    </x-modal>
</section>
