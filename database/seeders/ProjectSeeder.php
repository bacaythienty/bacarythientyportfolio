<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Project;

class ProjectSeeder extends Seeder
{
    public function run()
    {
        Project::create([
            'title' => 'Portfolio Bacary Thienty',
            'slug' => 'portfolio-bacary-thienty',
            'short_description' => 'Mon site portfolio personnel présentant mes projets web et mobile.',
            'description' => 'Portfolio complet réalisé avec Laravel. Contient pages, projets, contact et démonstrations.',
            'image' => 'https://via.placeholder.com/800x450.png?text=Portfolio',
            'url' => 'https://ton-site-exemple.com',
            'tech' => json_encode(['Laravel','PHP','MySQL','Bootstrap']),
        ]);

        Project::create([
            'title' => 'App Mobile Exemple',
            'slug' => 'app-mobile-exemple',
            'short_description' => 'Une application mobile multiplateforme.',
            'description' => 'Application conçue pour Android & iOS avec une interface réactive.',
            'image' => 'https://via.placeholder.com/800x450.png?text=App+Mobile',
            'url' => null,
            'tech' => json_encode(['Flutter','Dart','Firebase']),
        ]);
    }
}
