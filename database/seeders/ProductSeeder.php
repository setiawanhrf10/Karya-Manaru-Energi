<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name'        => 'Panel Listrik MCC',
                'category'    => 'Electrical',
                'description' => 'Motor Control Center untuk sistem kelistrikan industri berskala besar.',
                'image'       => 'products/panel-listrik-mcc.jpg',
            ],
            [
                'name'        => 'Kabel NYY 4x10mm',
                'category'    => 'Electrical',
                'description' => 'Kabel instalasi daya tegangan menengah untuk pabrik dan industri.',
                'image'       => 'products/kabel-nyy.jpg',
            ],
            [
                'name'        => 'Pressure Transmitter',
                'category'    => 'Instrumentation',
                'description' => 'Sensor tekanan presisi tinggi untuk monitoring proses industri.',
                'image'       => 'products/pressure-transmitter.jpg',
            ],
            [
                'name'        => 'Flow Meter Ultrasonic',
                'category'    => 'Instrumentation',
                'description' => 'Pengukur aliran cairan non-invasive untuk pipeline industri.',
                'image'       => 'products/flow-meter.jpg',
            ],
            [
                'name'        => 'Conveyor Belt System',
                'category'    => 'Industrial',
                'description' => 'Sistem conveyor untuk pemindahan material di lini produksi.',
                'image'       => 'products/conveyor-belt.jpg',
            ],
            [
                'name'        => 'Pompa Sentrifugal',
                'category'    => 'Industrial',
                'description' => 'Pompa industri berkapasitas tinggi untuk fluida proses.',
                'image'       => 'products/pompa-sentrifugal.jpg',
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
