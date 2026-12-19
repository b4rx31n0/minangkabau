<?php

namespace Database\Seeders;

use App\Models\Profile;
use App\Models\Project;
use App\Models\SocialLink;
use Illuminate\Database\Seeder;

class DesktopSeeder extends Seeder
{
    public function run(): void
    {
        Profile::query()->updateOrCreate(
            ['id' => 1],
            [
                'name' => 'ProtoDev',
                'role' => 'Tim Inovasi AI Budaya',
                'headline' => 'Inovasi Kecerdasan Buatan untuk Meningkatkan Literasi Budaya Minangkabau.',
                'bio' => "Kami adalah ProtoDev, tim yang mengembangkan solusi berbasis kecerdasan buatan untuk membantu masyarakat mengenal, memahami, dan melestarikan budaya Minangkabau.\n\nMelalui pendekatan digital yang interaktif, kami ingin membuat literasi budaya lebih mudah diakses oleh pelajar, generasi muda, dan masyarakat luas.",
                'location' => 'Sumatera Barat, Indonesia',
                'avatar_text' => 'PD',
            ]
        );

        $projects = [
            [
                'title' => 'Chatbot Budaya Minang',
                'slug' => 'chatbot-budaya-minang',
                'description' => 'Asisten AI yang menjawab pertanyaan seputar adat, pepatah, sejarah, dan tradisi Minangkabau secara interaktif.',
                'tags' => 'AI, NLP, Chatbot',
                'url' => 'https://example.com',
                'icon' => 'smart_toy',
                'color' => '#04FEEE',
                'sort_order' => 1,
            ],
            [
                'title' => 'Pengenalan Rumah Gadang',
                'slug' => 'pengenalan-rumah-gadang',
                'description' => 'Modul visual dan AI untuk mengenali elemen arsitektur Rumah Gadang beserta makna filosofisnya.',
                'tags' => 'Computer Vision, Budaya',
                'url' => 'https://example.com',
                'icon' => 'home_work',
                'color' => '#00FFCB',
                'sort_order' => 2,
            ],
            [
                'title' => 'Kamus Pepatah Minang',
                'slug' => 'kamus-pepatah-minang',
                'description' => 'Koleksi pepatah petitih Minangkabau dengan terjemahan, konteks, dan rekomendasi berbasis AI.',
                'tags' => 'Literasi, Bahasa, AI',
                'url' => 'https://example.com',
                'icon' => 'menu_book',
                'color' => '#FFB74D',
                'sort_order' => 3,
            ],
            [
                'title' => 'Peta Budaya Interaktif',
                'slug' => 'peta-budaya-interaktif',
                'description' => 'Peta digital untuk menjelajahi lokasi budaya, kuliner, dan destinasi bersejarah di Ranah Minang.',
                'tags' => 'Peta, Edukasi, Web',
                'url' => 'https://example.com',
                'icon' => 'map',
                'color' => '#FF75AC',
                'sort_order' => 4,
            ],
        ];

        foreach ($projects as $project) {
            Project::query()->updateOrCreate(['slug' => $project['slug']], $project);
        }

        $links = [
            ['label' => 'GitHub', 'url' => 'https://github.com/', 'icon' => 'code', 'sort_order' => 1],
            ['label' => 'Instagram', 'url' => 'https://instagram.com/', 'icon' => 'photo_camera', 'sort_order' => 2],
            ['label' => 'Email', 'url' => 'mailto:protodev@example.com', 'icon' => 'mail', 'sort_order' => 3],
        ];

        foreach ($links as $link) {
            SocialLink::query()->updateOrCreate(['label' => $link['label']], $link);
        }
    }
}
