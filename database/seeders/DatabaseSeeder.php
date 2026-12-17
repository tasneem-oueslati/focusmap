<?php

namespace Database\Seeders;

use App\Models\Badge;
use App\Models\Etape;
use App\Models\Objectif;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Badges attribués automatiquement par GoalController::awardBadges()
        $badges = [
            [
                'nom' => 'Premier pas',
                'description' => 'Premier objectif terminé',
                'icone' => 'fas fa-shoe-prints',
                'condition' => 'first_goal_completed',
            ],
            [
                'nom' => 'Régulier',
                'description' => '10 étapes terminées',
                'icone' => 'fas fa-fire',
                'condition' => 'ten_steps_completed',
            ],
        ];

        foreach ($badges as $badge) {
            Badge::create($badge);
        }

        // Compte de démonstration
        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@focusmap.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        // Utilisateurs de test avec objectifs et étapes
        User::factory(3)
            ->has(Objectif::factory(3)->has(Etape::factory(5)))
            ->create();
    }
}
