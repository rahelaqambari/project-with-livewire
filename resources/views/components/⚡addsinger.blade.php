<?php

use Livewire\Component;

new class extends Component
{
    //
};
?>

<div class="w-full h-screen flex justify-center gap-5">
    <div class="border w-1/2 flex flex-col p-5 h-fit gap-6">
    <h1 class="text-xl font-medium font-serif text-center text-text-color">ADD New Book</h1>
    <input class="border py-2 rounded-md px-3 " wire:input="getTitle($event.target.value)" type="text" placeholder="singer Name" />
    <input class="border py-2 rounded-md px-3 " wire:input="getauthor($event.target.value)" type="text" placeholder="singer lastName" />
    <input class="border py-2 rounded-md px-3 " wire:input="getrating($event.target.value)" type="number" placeholder="song name" />
    <input class="border py-2 rounded-md " wire:click="insertbook" type="submit" />
    </div>
    {{-- You must be the change you wish to see in the world. - Mahatma Gandhi --}}
</div>