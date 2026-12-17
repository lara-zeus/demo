<div class="relative">
    @include('livewire.land.nav')
    @include('livewire.land.hero', ['ecosystems' => $ecosystems])
    @include('livewire.land.stats', ['stats' => $stats, 'flagshipPackages' => $flagshipPackages, 'developerTools' => $developerTools])
    @include('livewire.land.ecosystems', ['ecosystems' => $ecosystems])
    @include('livewire.land.packages', ['flagshipPackages' => $flagshipPackages, 'developerTools' => $developerTools])
    @include('livewire.land.features', ['features' => $features])
    @include('livewire.land.code')
    @include('livewire.land.roadmap', ['ecosystems' => $ecosystems])
    @include('livewire.land.cta')
    @include('livewire.land.footer')
</div>
