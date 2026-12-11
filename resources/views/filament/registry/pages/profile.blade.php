<x-filament-panels::page>
    <form wire:submit="submit">
        {{ $this->form }}
         <x-filament::button type="submit" size="md" style="float:right;" class="mt-4">
           Save Changes
        </x-filament::button>
    </form>
</x-filament-panels::page>
