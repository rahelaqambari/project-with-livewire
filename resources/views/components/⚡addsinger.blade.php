<?php

use Livewire\Component;
use App\Models\Singer; 
new class extends Component
{
    //
     public $name;
    public $lastName;
    public $song;

    public function getname($name){
        $this->name = $name;
    }

    public function getlastName($lastName){
        $this->lastName = $lastName;
    }
    public function getsong($song){
        $this->song = $song;
    }

     public function insertsong(){
        $song = new Singer();
        $song->create([
            "name"=>$this->name,
            "lastName"=>$this->lastName,
            "song"=>$this->song,
        ]);
    }
};
?>

<div class="w-full h-screen flex justify-center gap-5">
    <div class="border w-1/2 flex flex-col p-5 h-fit gap-6">
    <h1 class="text-xl font-medium font-serif text-center text-text-color">ADD New Book</h1>
    <input class="border py-2 rounded-md px-3 " wire:input="getname($event.target.value)" type="text" placeholder="singer Name" />
    <input class="border py-2 rounded-md px-3 " wire:input="getlastName($event.target.value)" type="text" placeholder="singer lastName" />
    <input class="border py-2 rounded-md px-3 " wire:input="getsong($event.target.value)" type="number" placeholder="song name" />
    <input class="border py-2 rounded-md " wire:click="insertbook" type="submit" />
    </div>
    {{-- You must be the change you wish to see in the world. - Mahatma Gandhi --}}
</div>