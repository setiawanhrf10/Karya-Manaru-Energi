<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Article;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        $articles = [
            [
                'title'   => 'Solusi Otomasi Industri Terbaru 2024',
                'author'  => 'Tim Teknis',
                'content' => 'Perkembangan teknologi otomasi industri semakin pesat. Kami hadir dengan solusi terkini mencakup sistem SCADA, PLC, dan instrumentasi presisi untuk meningkatkan efisiensi produksi pabrik Anda.',
            ],
            [
                'title'   => 'Pentingnya Kalibrasi Instrumen di Industri',
                'author'  => 'Dept. Engineering',
                'content' => 'Kalibrasi instrumen secara berkala sangat penting untuk menjaga akurasi pengukuran. Artikel ini membahas prosedur kalibrasi pressure transmitter, flow meter, dan level sensor.',
            ],
            [
                'title'   => 'Tips Pemilihan Kabel Listrik untuk Industri',
                'author'  => 'Tim Electrical',
                'content' => 'Memilih kabel listrik yang tepat untuk instalasi industri bukan perkara mudah. Perhatikan kapasitas arus, tegangan kerja, dan kondisi lingkungan pemasangan agar instalasi aman dan andal.',
            ],
        ];

        foreach ($articles as $article) {
            Article::create($article);
        }
    }
}
