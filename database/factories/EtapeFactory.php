<?php

namespace Database\Factories;

use App\Models\Etape;
use App\Models\Objectif;
use Illuminate\Database\Eloquent\Factories\Factory;

class EtapeFactory extends Factory
{
    protected $model = Etape::class;

    public function definition()
{
    return [
        'objectif_id' => Objectif::factory(),
        'titre' => $this->faker->sentence(3),
        'description' => $this->faker->paragraph,
        'complete' => $this->faker->boolean(30),
        'date_limite' => $this->faker->dateTimeBetween('now', '+6 months'),
        'ordre' => $this->faker->numberBetween(1, 10),
    ];
}
}