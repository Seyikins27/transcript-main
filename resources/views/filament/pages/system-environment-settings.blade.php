<x-filament-panels::page>
    <div class="grid gap-4 md:grid-cols-3 mb-6">
        <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 p-4 shadow-sm">
            <div class="text-xs font-medium text-gray-500 uppercase tracking-wider">Active Storage Disk</div>
            <div class="mt-2 text-base font-bold text-gray-900 dark:text-white">
                {{ strtoupper(portal_storage_disk()) }}
            </div>
        </div>

        <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 p-4 shadow-sm">
            <div class="text-xs font-medium text-gray-500 uppercase tracking-wider">Active Mail Driver</div>
            <div class="mt-2 text-base font-bold text-gray-900 dark:text-white">
                {{ strtoupper((string) config('mail.default', 'log')) }}
            </div>
        </div>

        <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 p-4 shadow-sm">
            <div class="text-xs font-medium text-gray-500 uppercase tracking-wider">Web Push VAPID</div>
            <div class="mt-2 text-base font-bold {{ ! empty(config('services.webpush.vapid_public_key')) ? 'text-emerald-600' : 'text-amber-600' }}">
                {{ ! empty(config('services.webpush.vapid_public_key')) ? 'Configured' : 'Not Generated' }}
            </div>
        </div>
    </div>

    <form wire:submit="save" class="space-y-6">
        {{ $this->form }}

        <div class="flex justify-end pt-2">
            <x-filament::button type="submit" size="lg" icon="heroicon-o-check-circle">
                Save Environment &amp; Email Settings
            </x-filament::button>
        </div>
    </form>
</x-filament-panels::page>
