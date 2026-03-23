<?php

use Livewire\Component;

new class extends Component
{
    //
     public $songs;
    public $isModelOpen = false;
    public $songId = null;

    public function mount(){
        $this->books = Singer::all();
    }
};
?>

<div>
    {{-- No surplus words or unnecessary actions. - Marcus Aurelius --}}
</div>