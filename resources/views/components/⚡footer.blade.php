<?php

use Livewire\Component;

new class extends Component
{
    //
    public function year(){
        new Date().getFullYear();
    }
};
?>

     <div  class="w-full mx-auto bg-gray-800 rounded-b-xl backdrop-blur-2xl py-6 flex justify-between p-4">
      <footer className="flex-center border-t">
      <div className="p-5">
        Library | {{ year }}
      </div>
    </footer>
        <div/>
    {{-- Always remember that you are absolutely unique. Just like everyone else. - Margaret Mead --}}
