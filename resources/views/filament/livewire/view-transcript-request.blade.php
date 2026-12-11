<x-filament::page>
    {{$this->infolist}}
    <form wire:submit.prevent="submit">
        {{ $this->form }}
    
        <button type="submit">Save</button>
    
    </form>
</x-filament::page>