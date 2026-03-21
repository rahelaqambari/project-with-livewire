<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Singer>
 */
class SingerFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            //
            "name"=>fake()->randomElement(['Hamid','Mohsen','Yasser','Meysam','Hamid']),
            "last-name"=>fake()->name(),
            "song-name"=>fake()->country(),
        ];
    }
}
