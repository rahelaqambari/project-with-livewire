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
     public function deletesinger($id){
        $this->songId = $id;
        $this->isModelOpen = true;
    }

    // cancel
     public function cancel(){
        $this->bookId = null;
        $this->isModelOpen = false;
    }
};
?>

<div>
    {{-- No surplus words or unnecessary actions. - Marcus Aurelius --}}
</div>