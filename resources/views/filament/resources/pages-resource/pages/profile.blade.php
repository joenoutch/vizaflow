<x-filament::page>
    <div class="space-y-6 max-w-3xl">

        <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-100">
            {{ __('Mon Profil') }}
        </h2>

        <form wire:submit.prevent="save">

            <div class="bg-white dark:bg-gray-900 shadow rounded-xl p-6">
                {{ $this->form }}
            </div>

            <div class="mt-4">
                <x-filament::button type="submit" class="btn-primary">
                    {{ __('Enregistrer les modifications') }}
                </x-filament::button>
            </div>

        </form>

    </div>
</x-filament::page>
