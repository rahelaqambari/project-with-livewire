<?php

use Livewire\Component;

new class extends Component
{
    //
};
?>

<div >
      <div wire:key ="{$book->id}" class="rounded-md shadow-2xl shadow-gray-600 flex flex-col gap-3 w-full bg-gray-700 px-4  py-5">
            <div class="py-1 px-2 rounded-md text-2xl font-bold bg-linear-30 from-green-900 to-green-400 w-fit"><h1 class="text-4xl text-center font-bold">📖</h1></div>
            <h1 class="text-xl text-gray-200">{{ $book->title}}</h1>
            <h1 class="text-xl text-gray-200 font-serif"><span class="text-text-color">Author:</span> {{ $book->author}}</h1>
            <div class="flex items-center justify-between">
                 <h1 class="text-xl text-gray-200"><span class="text-text-color">Rating:</span> {{ $book->rating}}</h1>
                 <button wire:click="deletebook({{ $book->id }})" class="border-red-800 border bg-red-600 py-1 rounded-md px-4 text-white">Delete</button>
            </div>
        </div>
    {{-- Simplicity is the essence of happiness. - Cedric Bledsoe --}}
</div>