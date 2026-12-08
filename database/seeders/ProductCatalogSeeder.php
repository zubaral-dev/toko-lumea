<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\FlashSale;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductCatalogSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Pastikan kategori lengkap
        $categoriesData = [
            'Kalung' => 'kalung',
            'Cincin' => 'cincin',
            'Anting' => 'anting',
            'Gelang' => 'gelang',
            'Tas' => 'tas',
        ];

        $categories = [];
        foreach ($categoriesData as $name => $slug) {
            $categories[$slug] = Category::firstOrCreate(
                ['slug' => $slug],
                ['name' => $name]
            );
        }

        // 2. Daftar Produk Aksesoris Mewah LUMÉA
        $productsData = [
            // KALUNG
            [
                'name' => 'Kalung Berlian Emas Aurora',
                'category_slug' => 'kalung',
                'price' => 450000,
                'stock' => 12,
                'image' => 'products/yX0NPHfXcJjl3vdcHgMnMYpiybo7NcxdK5UqGPmK.jpg',
                'description' => 'Kalung liontin berlian dengan kilau keemasan hangat 18K, menghadirkan pesona elegan yang abadi untuk setiap penampilan istimewa.',
            ],
            [
                'name' => 'Kalung Mutiara Air Tawar Celestia',
                'category_slug' => 'kalung',
                'price' => 380000,
                'stock' => 8,
                'image' => 'products/kalung_celestia.jpg',
                'description' => 'Rangkaian mutiara air tawar alami pilihan dengan clasp perak murni lapis emas, memancarkan keanggunan klasik nan mewah.',
            ],
            [
                'name' => 'Kalung Choker Rose Gold Lumina',
                'category_slug' => 'kalung',
                'price' => 290000,
                'stock' => 15,
                'image' => 'products/kalung_lumina.jpg',
                'description' => 'Choker modern berbalut rose gold dengan aksen rantai halus yang memeluk leher dengan sempurna untuk gaya kontemporer.',
            ],
            [
                'name' => 'Kalung Solitaire Zirconia Étoile',
                'category_slug' => 'kalung',
                'price' => 320000,
                'stock' => 10,
                'image' => 'products/kalung_etoile.jpg',
                'description' => 'Liontin batu cubic zirconia solitaire berkilau setara berlian dengan rantai tipis premium anti-karat.',
            ],

            // CINCIN
            [
                'name' => 'Cincin Solitaire Royal Pavé',
                'category_slug' => 'cincin',
                'price' => 350000,
                'stock' => 14,
                'image' => 'products/cincin_royal.jpg',
                'description' => 'Cincin bermata solitaire megah dengan taburan pavé kristal berkilauan pada lingkar cincin, melambangkan komitmen dan kemewahan.',
            ],
            [
                'name' => 'Cincin Eternity Band Rose Gold',
                'category_slug' => 'cincin',
                'price' => 280000,
                'stock' => 20,
                'image' => 'products/cincin_eternity.jpg',
                'description' => 'Cincin eternity penuh batu permata mikro yang melingkar utuh, sempurna dipakai sendiri maupun dipadukan (stacking).',
            ],
            [
                'name' => 'Cincin Sapphire Blue Versailles',
                'category_slug' => 'cincin',
                'price' => 420000,
                'stock' => 6,
                'image' => 'products/cincin_sapphire.jpg',
                'description' => 'Cincin eksklusif dengan batu sapphire biru royal dipadu halo kristal berkilau bergaya istana Eropa.',
            ],
            [
                'name' => 'Cincin Minimalist Gold Stackable',
                'category_slug' => 'cincin',
                'price' => 195000,
                'stock' => 25,
                'image' => 'products/cincin_minimalist.jpg',
                'description' => 'Desain cincin polos geometris minimalis lapis emas kuning 18K yang anggun untuk pemakaian sehari-hari.',
            ],

            // ANTING
            [
                'name' => 'Anting Gantung Kristal Cascade',
                'category_slug' => 'anting',
                'price' => 275000,
                'stock' => 11,
                'image' => 'products/anting_cascade.jpg',
                'description' => 'Anting juntai dengan untaian kristal berkilauan yang memantulkan cahaya indah di setiap gerakan kepala.',
            ],
            [
                'name' => 'Anting Huggie Hoop Diamond Cut',
                'category_slug' => 'anting',
                'price' => 220000,
                'stock' => 18,
                'image' => 'products/anting_huggie.jpg',
                'description' => 'Anting lingkar kecil (huggie) dengan ukiran berlian mikro yang nyaman dipakai sepanjang hari tanpa membebani telinga.',
            ],
            [
                'name' => 'Anting Mutiara Barok Grace',
                'category_slug' => 'anting',
                'price' => 310000,
                'stock' => 9,
                'image' => 'products/anting_pearl.jpg',
                'description' => 'Anting gantung dengan mutiara barok autentik yang unik dan bernilai seni tinggi, memancarkan pesona aristokrat.',
            ],
            [
                'name' => 'Anting Stud Platinum Petite',
                'category_slug' => 'anting',
                'price' => 185000,
                'stock' => 22,
                'image' => 'products/anting_petite.jpg',
                'description' => 'Anting tusuk mungil berlapis platinum dengan kristal bening berkilau, cocok untuk segala busana kasual maupun formal.',
            ],

            // GELANG
            [
                'name' => 'Gelang Rantai Tennis Zirconia',
                'category_slug' => 'gelang',
                'price' => 390000,
                'stock' => 13,
                'image' => 'products/gelang_tennis.jpg',
                'description' => 'Gelang tennis klasik dengan jajaran batu zirkonia tanpa celah yang berkilau mewah di pergelangan tangan Anda.',
            ],
            [
                'name' => 'Gelang Bangle Emas Klasik Palais',
                'category_slug' => 'gelang',
                'price' => 480000,
                'stock' => 7,
                'image' => 'products/gelang_palais.jpg',
                'description' => 'Bangle kaku berlapis emas 18K tebal dengan engsel tersembunyi yang kuat dan elegan.',
            ],
            [
                'name' => 'Gelang Charm Crystal Blossom',
                'category_slug' => 'gelang',
                'price' => 260000,
                'stock' => 16,
                'image' => 'products/gelang_blossom.jpg',
                'description' => 'Gelang rantai halus dengan gantungan charm bermotif bunga kristal yang manis dan feminin.',
            ],
            [
                'name' => 'Gelang Adjustable Silver Moon',
                'category_slug' => 'gelang',
                'price' => 230000,
                'stock' => 17,
                'image' => 'products/gelang_blossom.jpg',
                'description' => 'Gelang serut perak 925 yang ukurannya dapat disesuaikan dengan mudah untuk lingkar pergelangan tangan mana pun.',
            ],

            // TAS & POUCH AKSESORIS
            [
                'name' => 'Tas Pesta Velvet Clutch Noir',
                'category_slug' => 'tas',
                'price' => 520000,
                'stock' => 5,
                'image' => 'products/tas_box.jpg',
                'description' => 'Clutch beludru hitam pekat dengan bingkai logam keemasan mewah, penyempurna gaun pesta malam Anda.',
            ],
            [
                'name' => 'Mini Handbag Satin Pearl Ivory',
                'category_slug' => 'tas',
                'price' => 460000,
                'stock' => 8,
                'image' => 'products/tas_pearl.jpg',
                'description' => 'Tas tangan mini bahan satin warna gading dengan pegangan mutiara elegan untuk acara formal dan pernikahan.',
            ],
            [
                'name' => 'Jewelry Box Leather Travel Case',
                'category_slug' => 'tas',
                'price' => 340000,
                'stock' => 14,
                'image' => 'products/tas_box.jpg',
                'description' => 'Kotak perhiasan portabel kulit premium dengan sekat beludru halus untuk melindungi koleksi cincin dan kalung saat bepergian.',
            ],
            [
                'name' => 'Tas Selempang Gold Chain Glamour',
                'category_slug' => 'tas',
                'price' => 490000,
                'stock' => 6,
                'image' => 'products/tas_glamour.jpg',
                'description' => 'Tas selempang bertekstur kulit lembut dengan rantai emas tebal yang memberikan sentuhan high-fashion.',
            ],
        ];

        foreach ($productsData as $data) {
            $category = $categories[$data['category_slug']] ?? null;

            Product::updateOrCreate(
                ['name' => $data['name']],
                [
                    'category_id' => $category?->id,
                    'slug' => Str::slug($data['name']),
                    'price' => $data['price'],
                    'stock' => $data['stock'],
                    'image' => $data['image'],
                    'description' => $data['description'],
                ]
            );
        }

        // 3. Tambahkan beberapa Flash Sale aktif untuk memperkaya etalase Flash Sale
        $flashSaleCandidates = Product::whereIn('name', [
            'Kalung Berlian Emas Aurora',
            'Cincin Solitaire Royal Pavé',
            'Gelang Rantai Tennis Zirconia',
            'Anting Gantung Kristal Cascade',
        ])->get();

        foreach ($flashSaleCandidates as $index => $product) {
            $discounts = [30, 40, 35, 25];
            $discountPct = $discounts[$index % count($discounts)];
            $discountedPrice = round($product->price * (1 - ($discountPct / 100)));

            FlashSale::updateOrCreate(
                ['product_id' => $product->id],
                [
                    'discount_percentage' => $discountPct,
                    'discounted_price' => $discountedPrice,
                    'start_time' => now()->subHours(4),
                    'end_time' => now()->addDays(2)->addHours(8),
                    'stock_promo' => 10,
                    'stock_sold' => rand(2, 6),
                    'is_active' => true,
                ]
            );
        }

        // 4. Update Foto Kategori
        Category::where('slug', 'cincin')->update(['image' => 'products/cincin_royal.jpg']);
        Category::where('slug', 'kalung')->update(['image' => 'products/yX0NPHfXcJjl3vdcHgMnMYpiybo7NcxdK5UqGPmK.jpg']);
        Category::where('slug', 'tas')->update(['image' => 'products/tas_box.jpg']);
        Category::where('slug', 'anting')->update(['image' => 'products/anting_cascade.jpg']);
        Category::where('slug', 'gelang')->update(['image' => 'products/gelang_tennis.jpg']);

        // 5. Tambahkan Jadwal Live Shopping
        \App\Models\LiveShopping::updateOrCreate(
            ['title' => 'LUMÉA Glamour Night: Eksplorasi Koleksi Kalung & Cincin Berlian'],
            [
                'host_name' => 'Jessica & Amanda',
                'schedule_time' => now(),
                'description' => 'Saksikan review pemakaian perhiasan mewah secara live dan dapatkan voucher potongan belanja eksklusif khusus pemirsa streaming!',
                'thumbnail' => 'live_thumbnails/live_jewelry_night.jpg',
                'stream_url' => 'https://www.youtube.com/watch?v=5qap5aO4i9A',
                'status' => 'live',
            ]
        );

        \App\Models\LiveShopping::updateOrCreate(
            ['title' => 'Special Weekend Flash Sale & Review Perhiasan Emas 18K'],
            [
                'host_name' => 'Nadia Putri',
                'schedule_time' => now()->addDay()->setHour(19)->setMinute(30),
                'description' => 'Live unboxing perhiasan koleksi Aurora terbaru dan tips padu padan aksesoris untuk outfit kondangan dan pesta.',
                'thumbnail' => 'live_thumbnails/live_aurora_special.jpg',
                'stream_url' => 'https://www.youtube.com/watch?v=5qap5aO4i9A',
                'status' => 'upcoming',
            ]
        );
    }
}
