<?php

namespace App\Livewire;

use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;

#[Layout('components.landing')]
class Land2 extends Land
{
    public function render(): View
    {
        return view('livewire.land2', [
            'ecosystems' => $this->ecosystems(),
        ]);
    }
}
