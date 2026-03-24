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
        $this->singerId = null;
        $this->isModelOpen = false;
    }
     public function deleteBTN(){
        $singer = Singer::findOrFail($this->singerId);
        $singer>delete();
        $this->singer = Singer::all();
        $this->isModelOpen = false;

};
?>

<div>
    {{-- No surplus words or unnecessary actions. - Marcus Aurelius --}}
</div>