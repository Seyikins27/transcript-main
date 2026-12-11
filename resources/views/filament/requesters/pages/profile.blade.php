<x-filament-panels::page>
    <form wire:submit="save_changes" style="Padding:20px 0px 20px 0px;">
        {{ $this->schema }}
        {{-- <x-filament::button wire:loading.remove type="submit" size="md" style="width:130px;top:4%;">
            Save Changes
        </x-filament::button>
        <x-filament::button wire:loading size="md" style="width:50px;top:4%;" disabled>
            <x-filament::loading-indicator class="h-5 w-5" />
        </x-filament::button> --}}
    </form>
</x-filament-panels::page>
