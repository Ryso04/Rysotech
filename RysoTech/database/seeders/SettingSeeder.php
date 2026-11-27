<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Setting;

class SettingSeeder extends Seeder
{
    public function run(): void
{
    $settings = [
        'site_name'     => 'RysoTech',
        'site_tagline'  => 'Transformons vos idées en solutions digitales.',
        'contact_email' => 'contact@rysotech.com',
        'contact_phone' => '+226 64 84 36 15',
        'address'       => 'Bobo-Dioulasso, Burkina Faso',
        'facebook_url'  => '',
        'linkedin_url'  => '',
        'whatsapp'      => '',
    ];

    foreach ($settings as $key => $value) {
        Setting::updateOrCreate(['key' => $key], ['value' => $value]);
    }
}
}
