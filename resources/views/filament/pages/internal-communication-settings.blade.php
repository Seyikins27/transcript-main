<x-filament-panels::page>
    @php
        $diag = $this->diagnostics;
    @endphp

    <div class="grid gap-4 md:grid-cols-4 mb-6">
        <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 p-4 shadow-sm">
            <div class="text-xs font-medium text-gray-500 uppercase tracking-wider">Connection Status</div>
            <div class="mt-2 flex items-center gap-2">
                @if (! $diag['enabled'])
                    <span class="inline-flex items-center rounded-full bg-gray-100 px-2.5 py-0.5 text-xs font-semibold text-gray-700">Disabled</span>
                @elseif ($diag['is_configured'])
                    <span class="inline-flex items-center rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-semibold text-emerald-800">Configured &amp; Active</span>
                @else
                    <span class="inline-flex items-center rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-semibold text-amber-800">Incomplete Setup</span>
                @endif
            </div>
        </div>

        <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 p-4 shadow-sm">
            <div class="text-xs font-medium text-gray-500 uppercase tracking-wider">Resolved Root URL</div>
            <div class="mt-2 text-sm font-semibold text-gray-900 dark:text-white truncate" title="{{ $diag['root_url'] }}">
                {{ $diag['root_url'] }}
            </div>
        </div>

        <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 p-4 shadow-sm">
            <div class="text-xs font-medium text-gray-500 uppercase tracking-wider">Credentials</div>
            <div class="mt-2 text-sm font-semibold text-gray-900 dark:text-white">
                {{ $diag['has_password'] ? 'Password Configured' : 'Password Not Set' }}
            </div>
        </div>

        <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 p-4 shadow-sm">
            <div class="text-xs font-medium text-gray-500 uppercase tracking-wider">Last Connection Test</div>
            <div class="mt-2 text-sm font-semibold {{ $diag['last_test_status'] === 'success' ? 'text-emerald-600' : ($diag['last_test_status'] === 'failed' ? 'text-rose-600' : 'text-gray-500') }}">
                @if ($diag['last_tested_at'])
                    {{ ucfirst($diag['last_test_status']) }} &middot; {{ $diag['last_tested_at']->diffForHumans() }}
                @else
                    Not tested yet
                @endif
            </div>
        </div>
    </div>

    @if (! empty($diag['last_test_message']))
        <div class="mb-6 rounded-xl border p-4 text-sm {{ $diag['last_test_status'] === 'success' ? 'border-emerald-200 bg-emerald-50 text-emerald-900' : 'border-rose-200 bg-rose-50 text-rose-900' }}">
            <strong>Last Test Result:</strong> {{ $diag['last_test_message'] }}
        </div>
    @endif

    <form wire:submit="save" class="space-y-6">
        {{ $this->form }}

        <div class="flex justify-end pt-2">
            <x-filament::button type="submit" size="lg" icon="heroicon-o-check-circle">
                Save Configuration
            </x-filament::button>
        </div>
    </form>
</x-filament-panels::page>
