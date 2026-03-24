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
     <div class="absolute top-1/2 left-1/2 -translate-1/2 py-4 pl-3 px-5 rounded-md bg-white/90">
            <div class="flex flex-col gap-1">
                <h1>Delete a song</h1>
                <span>Are You Sure Want to Delete This song ?</span>
            </div>
    {{-- No surplus words or unnecessary actions. - Marcus Aurelius --}}
</div>