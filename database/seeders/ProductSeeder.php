<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    /**
     * Mengisi tabel products dengan 12 produk merchandise fiktif.
     */
    public function run(): void
    {
        $products = [
            ['Jaket Almamater', 'Pakaian', 385000, 18, true, 'Jaket bomber berbahan fleece tebal dengan bordir logo di dada. Cocok untuk ruang kelas ber-AC maupun acara kampus.'],
            ['Kaos Kampus Navy', 'Pakaian', 95000, 40, false, 'Kaos katun combed 24s warna navy dengan sablon halus. Nyaman dipakai seharian.'],
            ['Hoodie Biru Dongker', 'Pakaian', 245000, 4, true, 'Hoodie tebal dengan kantong kanguru dan tali serut. Stok terbatas pada musim ini.'],
            ['Tote Bag Kanvas', 'Aksesoris', 65000, 32, true, 'Tas kanvas kuat dengan resleting dalam, muat laptop 14 inci dan buku catatan.'],
            ['Topi Baseball', 'Aksesoris', 75000, 12, false, 'Topi baseball dengan bordir timbul dan tali penyetel di belakang.'],
            ['Lanyard Kampus', 'Aksesoris', 25000, 80, false, 'Tali kartu identitas dengan kait logam, lebar 2 cm.'],
            ['Gantungan Kunci Akrilik', 'Aksesoris', 18000, 3, false, 'Gantungan kunci akrilik transparan dengan cetak dua sisi.'],
            ['Notebook A5 Hardcover', 'Alat Tulis', 45000, 55, false, 'Buku catatan A5 bersampul keras, 100 lembar kertas 80 gsm, dilengkapi pita penanda.'],
            ['Pulpen Gel Set 3', 'Alat Tulis', 30000, 70, false, 'Satu set tiga pulpen gel ujung 0,5 mm dengan tinta cepat kering.'],
            ['Sticker Pack Kampus', 'Alat Tulis', 22000, 2, false, 'Sepuluh stiker vinyl tahan air untuk laptop dan botol minum.'],
            ['Tumbler 500 ml', 'Drinkware', 120000, 24, true, 'Tumbler stainless double wall yang menjaga minuman tetap dingin hingga 12 jam.'],
            ['Mug Keramik', 'Drinkware', 55000, 15, false, 'Mug keramik 350 ml dengan glasir mengilap, aman untuk microwave.'],
        ];

        // Product belum memakai $fillable, jadi seeder memakai unguarded().
        Product::unguarded(function () use ($products) {
            foreach ($products as [$name, $category, $price, $stock, $featured, $description]) {
                Product::create([
                    'name' => $name,
                    'slug' => Str::slug($name),
                    'category' => $category,
                    'price' => $price,
                    'stock' => $stock,
                    'is_featured' => $featured,
                    'description' => $description,
                ]);
            }
        });
    }
}
