<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Project;
use App\Models\Service;
use Illuminate\Database\Seeder;

class ContentSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            ['Site vitrine', 'site-vitrine', 'Un site professionnel pour présenter votre activité et rassurer vos clients.'],
            ['Application web sur mesure', 'application-web', 'Des outils web adaptés à vos besoins : gestion, réservation, plateforme.'],
            ['Boutique en ligne', 'boutique-en-ligne', 'Vendez vos produits en ligne avec une interface simple à gérer.'],
        ];
        foreach ($services as [$title, $slug, $description]) {
            Service::updateOrCreate(['slug' => $slug], [
                'title' => $title, 'description' => $description, 'is_published' => true,
            ]);
        }

        $vitrine = Category::updateOrCreate(['slug' => 'sites-vitrines'], ['name' => 'Sites vitrines']);
        $apps    = Category::updateOrCreate(['slug' => 'applications-web'], ['name' => 'Applications web']);

        $projects = [
            [$vitrine, 'Site d\'une école', 'site-ecole', 'Site de présentation avec inscriptions.'],
            [$apps, 'Plateforme de réservation', 'plateforme-reservation', 'Application de prise de rendez-vous en ligne.'],
        ];
        foreach ($projects as [$category, $title, $slug, $summary]) {
            Project::updateOrCreate(['slug' => $slug], [
                'category_id' => $category->id, 'title' => $title, 'summary' => $summary,
                'description' => $summary.' Projet d\'exemple à remplacer par une vraie réalisation.',
                'is_published' => true,
            ]);
        }
    }
}