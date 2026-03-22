<?php

use Livewire\Component;

new class extends Component
{
    //
    //
    public $myname = "Rahela";
    public $date = 0;
    public $greeting = "";

    public function getValue($value){
        $this->myname = $value;
    }

        public function mount(){
        date_default_timezone_set("Asia/Kabul");
        $this->date = date('H');
        if($this->date>=18){
            $this->greeting = "Good Evening";
        }
        elseif ($this->date >= 12) {
            $this->greeting = "Good Afternoon";
        }
        else {
            $this->greeting = "Good Morning";
        }
    }

};
?>

    <div  class="w-full max-w-6xl mx-auto bg-gray-800 rounded-b-xl backdrop-blur-2xl py-6 flex justify-between p-4">
       <h1 class="text-text-color text-2xl">Hi Dear, {{ $myname }} {{ $greeting }}
    </h1>
    <input wire:input="getValue($event.target.value)" type="text" class ="ring-2 ring-text-color py-2 pl-2 pr-14 text-white rounded-md border-white fouces:outline-0" placeholder="Enter your name"/>
        <div/>
    {{-- Life is available only in the present moment. - Thich Nhat Hanh --}}
