<?php

namespace Database\Seeders;

use App\Models\Service;
use App\Models\Setting;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class GoticSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@gotic-ci.com'],
            ['name' => 'Admin GoTIC', 'password' => Hash::make('ChangeMoi123!')]
        );

        $settings = [
            'site_name' => 'GoTIC - Conception Digitale',
            'hero_title' => 'Optez pour un Partenaire de Confiance',
            'hero_subtitle' => 'GoTIC propose des solutions sur mesure, performantes et adaptées à tous les secteurs d\'activité.',
            'discount_percent' => '30',
            'phone' => '+225 07 47 63 75 63',
            'whatsapp_number' => '2250747637563',
            'email' => 'contact@gotic-ci.com',
            'address' => "Côte d'Ivoire",
            'website' => 'www.gotic-ci.com',
        ];
        foreach ($settings as $key => $value) {
            Setting::set($key, $value);
        }

        $services = [
            ['title' => 'Création Site web', 'icon' => 'bi-globe', 'description' => 'Sites vitrines et plateformes web modernes, rapides et responsives.'],
            ['title' => 'Applications web & mobile', 'icon' => 'bi-phone', 'description' => 'Développement d\'applications sur mesure pour vos besoins métiers.'],
            ['title' => 'Référencement web (SEO-SEM)', 'icon' => 'bi-search', 'description' => 'Optimisation de votre visibilité sur les moteurs de recherche.'],
            ['title' => 'Marketing digital', 'icon' => 'bi-megaphone', 'description' => 'Stratégies digitales pour booster votre présence en ligne.'],
            ['title' => 'Graphic Design', 'icon' => 'bi-palette', 'description' => 'Identité visuelle, logos, flyers et supports de communication.'],
            ['title' => 'Maintenance informatique', 'icon' => 'bi-tools', 'description' => 'Installation, dépannage et maintenance de votre parc informatique.'],
        ];
        foreach ($services as $i => $s) {
            Service::firstOrCreate(['title' => $s['title']], [
                'slug' => \Illuminate\Support\Str::slug($s['title']),
                'description' => $s['description'],
                'icon' => $s['icon'],
                'order' => $i,
                'is_active' => true,
            ]);
        }

        $testimonials = [
            ['client_name' => 'Aïcha K.', 'company' => 'Boutique en ligne', 'message' => 'GoTIC a créé notre site e-commerce en un temps record. Equipe très professionnelle !', 'rating' => 5],
            ['client_name' => 'Moussa D.', 'company' => 'Cabinet Conseil', 'message' => 'Un accompagnement de qualité pour notre transformation digitale. Je recommande vivement.', 'rating' => 5],
            ['client_name' => 'Fatou S.', 'company' => 'Restaurant', 'message' => 'Réactivité, écoute et résultats concrets sur notre visibilité en ligne.', 'rating' => 4],
        ];
        foreach ($testimonials as $i => $t) {
            Testimonial::firstOrCreate(['client_name' => $t['client_name']], [
                'company' => $t['company'],
                'message' => $t['message'],
                'rating' => $t['rating'],
                'is_published' => true,
                'order' => $i,
            ]);
        }
    }
}