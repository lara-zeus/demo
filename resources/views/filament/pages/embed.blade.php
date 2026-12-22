<x-filament::page>

    <div>
        {{ $this->openAction }}
    </div>

    <x-submitted-data :data="$submittedData" />

    <x-filament-actions::modals />

</x-filament::page>
