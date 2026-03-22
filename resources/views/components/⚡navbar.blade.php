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

<div>
    <div class=" w-full max-w-8/12 bg-gray-800 p-4 flex justufiy-between ">
        <h1>MUSIC</h1>
        <input class="p-4 border " placeholder="Search" />
        <div/>
    {{-- Life is available only in the present moment. - Thich Nhat Hanh --}}
</div>