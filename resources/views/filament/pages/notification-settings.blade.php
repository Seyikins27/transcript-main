<x-filament-panels::page>
    <div class="mb-4 rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 p-4 text-sm text-gray-600 dark:text-gray-300">
        Configure which delivery channels (<strong>In-App</strong>, <strong>Email</strong>, and <strong>Browser Push</strong> for requesters) are active for each portal action.
    </div>

    <form wire:submit="save" class="space-y-6">
        <div class="overflow-x-auto rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 shadow-sm">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 text-xs uppercase text-gray-600 dark:text-gray-300">
                    <tr>
                        <th class="px-4 py-3">Action / Event</th>
                        <th class="px-4 py-3 text-center">Recipient</th>
                        <th class="px-4 py-3 text-center">In-App</th>
                        <th class="px-4 py-3 text-center">Email</th>
                        <th class="px-4 py-3 text-center">Push (Requesters)</th>
                        <th class="px-4 py-3 text-center">Enabled</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                    @foreach ($settings as $index => $row)
                        <tr wire:key="notif-row-{{ $row['action_key'] }}">
                            <td class="px-4 py-3">
                                <div class="font-semibold text-gray-900 dark:text-white">{{ $row['label'] }}</div>
                                @if (! empty($row['description']))
                                    <div class="text-xs text-gray-500 mt-0.5">{{ $row['description'] }}</div>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-center">
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium {{ $row['recipient_type'] === 'requester' ? 'bg-blue-100 text-blue-800' : ($row['recipient_type'] === 'staff' ? 'bg-purple-100 text-purple-800' : 'bg-amber-100 text-amber-800') }}">
                                    {{ ucfirst($row['recipient_type']) }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <input type="checkbox" wire:model="settings.{{ $index }}.in_app_enabled" class="h-4 w-4 rounded border-gray-300 text-primary-600 focus:ring-primary-500">
                            </td>
                            <td class="px-4 py-3 text-center">
                                <input type="checkbox" wire:model="settings.{{ $index }}.email_enabled" class="h-4 w-4 rounded border-gray-300 text-primary-600 focus:ring-primary-500">
                            </td>
                            <td class="px-4 py-3 text-center">
                                @if ($row['recipient_type'] === 'requester')
                                    <input type="checkbox" wire:model="settings.{{ $index }}.push_enabled" class="h-4 w-4 rounded border-gray-300 text-primary-600 focus:ring-primary-500">
                                @else
                                    <span class="text-xs text-gray-400">N/A</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-center">
                                <input type="checkbox" wire:model="settings.{{ $index }}.is_active" class="h-4 w-4 rounded border-gray-300 text-emerald-600 focus:ring-emerald-500">
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="flex justify-end">
            <x-filament::button type="submit" size="lg" icon="heroicon-o-check-circle">
                Save Notification Settings
            </x-filament::button>
        </div>
    </form>
</x-filament-panels::page>
