<x-filament-panels::page>
    <form wire:submit="submit" style="Padding:20px 0px 20px 0px;">
        {{ $this->schema }}
        <div style="margin-top:3%;float:right;">
            <x-filament::button type="submit" size="md" wire:loading.remove wire:target="submit">
                Save Changes
            </x-filament::button>
            <x-filament::button size="md" wire:loading.flex wire:target="submit" disabled>
                <x-filament::loading-indicator class="h-5 w-5" />
            </x-filament::button>
        </div>
    </form>
</x-filament-panels::page>
