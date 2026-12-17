<?php

namespace Database\Factories;

use App\Models\Objectif;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ObjectifFactory extends Factory
{
    protected $model = Objectif::class;

    public function definition()
    {
        return [
            'user_id' => User::factory(),
            'titre' => $this->faker->sentence(4),
            'description' => $this->faker->paragraph,
            'categorie' => $this->faker->randomElement(['sport', 'etudes', 'projet', 'sante', 'autre']),
            'date_limite' => $this->faker->dateTimeBetween('now', '+1 year'),
            'progression' => $this->faker->numberBetween(0, 100),
            'latitude' => $this->faker->latitude,
            'longitude' => $this->faker->longitude,
            'is_public' => $this->faker->boolean(30),
        ];
    }
}