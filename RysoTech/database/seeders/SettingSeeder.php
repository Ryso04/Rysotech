<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            'site_name'          => 'RysoTech',
            'site_tagline'       => 'Transformons vos idées en solutions digitales.',
            'contact_email'      => 'contact@rysotech.com',
            'contact_phone'      => '',
            'address'            => 'Bobo-Dioulasso, Burkina Faso',
            'whatsapp'           => '',
            'facebook_url'       => '',
            'linkedin_url'       => '',
            'about_presentation' => 'RysoTech est une marque indépendante de services numériques spécialisée dans le développement web. Nous accompagnons les entreprises, écoles, associations et particuliers au Burkina Faso, en Afrique et à l\'international dans la création de sites et d\'applications web fiables et modernes.',
            'about_approach'     => 'Nous commençons par comprendre votre besoin, puis nous proposons une solution claire. Nous la réalisons étape par étape, en la testant, et nous vous livrons un site que vous pouvez gérer simplement.',
            'about_values'       => "Professionnalisme\nTransparence\nQualité\nProximité",
            'about_skills'       => "Développement web avec PHP et Laravel\nInterfaces adaptées au mobile (HTML, CSS, Tailwind CSS)\nBases de données MySQL\nSécurité et bonnes pratiques",
        ];

        foreach ($settings as $key => $value) {
            // firstOrCreate : ne remplace jamais une valeur déjà présente
            Setting::firstOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}