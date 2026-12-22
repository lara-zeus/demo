<x-filament::page>
    <div>
        <form wire:submit="create">
            {{ $this->form }}

            <button type="submit">
                Submit
            </button>
        </form>

        <x-submitted-data :data="$submittedData" />

        <x-filament-actions::modals />
    </div>
</x-filament::page>
