<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        $brandsData = [
            ['name' => 'Stepora', 'origin' => 'Indonesia', 'description' => 'Siluet sneakers modern dengan material natural yang ringan dan ramah lingkungan.'],
            ['name' => 'Nike', 'origin' => 'USA', 'description' => 'Inovasi bantalan Air Zoom & ReactX untuk performa lari maupun lifestyle harian.'],
            ['name' => 'Adidas', 'origin' => 'Germany', 'description' => 'Teknologi Light BOOST & Primeknit untuk kenyamanan dan gaya urban ikonik.'],
            ['name' => 'New Balance', 'origin' => 'USA', 'description' => 'Craftsmanship premium seri Made in USA dengan kenyamanan ergonomis sepanjang hari.'],
            ['name' => 'Asics', 'origin' => 'Japan', 'description' => 'Rekayasa bantalan GEL legendaris dengan estetika retro mesh runner.'],
            ['name' => 'Converse', 'origin' => 'USA', 'description' => 'Ikon kanvas high-top dan low-top klasik yang tak lekang oleh waktu.'],
        ];

        $brands = [];
        foreach ($brandsData as $item) {
            $brand = Brand::updateOrCreate(
                ['slug' => Str::slug($item['name'])],
                [
                    'name' => $item['name'],
                    'origin' => $item['origin'],
                    'description' => $item['description'],
                ]
            );
            $brands[$item['name']] = $brand;
        }

        $categoriesData = [
            ['name' => 'Running', 'description' => 'Sepatu lari ringan dengan bantalan responsif dan sirkulasi udara optimal.'],
            ['name' => 'Lifestyle', 'description' => 'Sneakers serbaguna untuk mobilitas harian dan padu padan kasual.'],
            ['name' => 'Slip-On', 'description' => 'Praktis tanpa tali dengan upper fleksibel yang nyaman sejak pemakaian pertama.'],
            ['name' => 'Low-Top', 'description' => 'Potongan rendah klasik yang bersih dan cocok untuk segala aktivitas.'],
            ['name' => 'High-Top', 'description' => 'Siluet tinggi dengan dukungan pergelangan kaki dan karakter street-style kuat.'],
            ['name' => 'Basketball', 'description' => 'Traksi solid dan bantalan stabil terinspirasi dari lapangan basket heritage.'],
        ];

        $categories = [];
        foreach ($categoriesData as $item) {
            $category = Category::updateOrCreate(
                ['slug' => Str::slug($item['name'])],
                [
                    'name' => $item['name'],
                    'description' => $item['description'],
                ]
            );
            $categories[$item['name']] = $category;
        }

        $defaultDescription = 'Sneakers kurasi Stepora yang menggabungkan estetika minimalis, material bernapas, dan bantalan empuk untuk kenyamanan pemakaian sepanjang hari.';
        $defaultMaterial = 'Upper: Breathable Engineered Knit / Suede • Midsole: Dual-density Responsive Foam • Outsole: High-traction Rubber.';
        $defaultCare = 'Bersihkan dengan sikat lembut dan air sabun dingin. Hindari merendam sepatu dan keringkan di tempat teduh.';

        $productsData = [
            [
                'slug' => 'stepora-canvas-cruiser-slip-on',
                'name' => "WOMEN'S CANVAS CRUISER SLIP ON",
                'brand' => 'Stepora',
                'category' => 'Slip-On',
                'gender' => 'women',
                'base_price' => 1199000,
                'sold_count' => 410,
                'is_new' => true,
                'badge' => 'NEW',
                'description' => 'Dirancang untuk mobilitas harian yang praktis tanpa mengorbankan estetika. Canvas Cruiser Slip On memadukan kanvas organik bernapas dengan midsole busa SweetFoam berbahan dasar tebu yang empuk sejak langkah pertama.',
                'material_info' => 'Upper: 100% Organic Cotton Canvas (320gsm) • Lining: Superfine ZQ Merino Wool collar • Midsole: Dual-density SweetFoam® • Outsole: Natural FSC-certified rubber traction pods.',
                'care_guide' => 'Lepaskan insole sebelum mencuci. Bersihkan noda ringan menggunakan sikat lembut dan air sabun hangat, lalu keringkan secara alami di tempat teduh.',
                'types' => [
                    ['label' => 'Standard Fit', 'code' => 'STD', 'adj' => 0],
                    ['label' => 'Wide Fit', 'code' => 'WID', 'adj' => 50000],
                    ['label' => 'Water-Repellent Shield', 'code' => 'WTR', 'adj' => 150000],
                ],
                'colors' => [
                    [
                        'color' => 'Warm White',
                        'group' => 'White',
                        'hex' => '#EAE5DC',
                        'gallery' => [
                            'https://images.unsplash.com/photo-1525966222134-fcfa99b8ae77?auto=format&fit=crop&w=900&q=80',
                            'https://images.unsplash.com/photo-1549298916-b41d501d3772?auto=format&fit=crop&w=900&q=80',
                            'https://images.unsplash.com/photo-1600185365483-26d7a4cc7519?auto=format&fit=crop&w=900&q=80',
                            'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&w=900&q=80',
                        ],
                    ],
                    [
                        'color' => 'Sage Mist',
                        'group' => 'Olive',
                        'hex' => '#9BA59B',
                        'gallery' => [
                            'https://images.unsplash.com/photo-1560769629-975ec94e6a86?auto=format&fit=crop&w=900&q=80',
                            'https://images.unsplash.com/photo-1606107557195-0e29a4b5b4aa?auto=format&fit=crop&w=900&q=80',
                            'https://images.unsplash.com/photo-1595950653106-6c9ebd614d3a?auto=format&fit=crop&w=900&q=80',
                            'https://images.unsplash.com/photo-1603808033192-082d6919d3e1?auto=format&fit=crop&w=900&q=80',
                        ],
                    ],
                ],
                'sizes' => [36 => 4, 37 => 6, 38 => 8, 39 => 3, 40 => 0, 41 => 5, 42 => 2],
            ],
            [
                'slug' => 'stepora-aero-cruiser-slip-on',
                'name' => "MEN'S AERO CRUISER SLIP ON",
                'brand' => 'Stepora',
                'category' => 'Slip-On',
                'gender' => 'men',
                'base_price' => 1499000,
                'sold_count' => 355,
                'is_new' => true,
                'badge' => 'NEW',
                'description' => 'Siluet slip-on minimalis untuk pria dengan konstruksi AeroKnit berbasis serat kayu eukaliptus yang menjaga sirkulasi udara tetap sejuk sepanjang hari.',
                'material_info' => 'Upper: FSC-Certified Eucalyptus Tree Knit • Insole: Contoured Castor Bean Bio-Foam • Midsole: Responsive BounceCore™ EVA.',
                'care_guide' => 'Sikat permukaan rajut secara perlahan menggunakan sikat berbulu halus. Gunakan air dingin dan deterjen cair lembut bila diperlukan.',
                'types' => [
                    ['label' => 'Standard Fit', 'code' => 'STD', 'adj' => 0],
                    ['label' => 'Wide Fit', 'code' => 'WID', 'adj' => 50000],
                ],
                'colors' => [
                    [
                        'color' => 'Blizzard',
                        'group' => 'White',
                        'hex' => '#F0F1F3',
                        'gallery' => [
                            'https://images.unsplash.com/photo-1600185365483-26d7a4cc7519?auto=format&fit=crop&w=900&q=80',
                            'https://images.unsplash.com/photo-1549298916-b41d501d3772?auto=format&fit=crop&w=900&q=80',
                            'https://images.unsplash.com/photo-1525966222134-fcfa99b8ae77?auto=format&fit=crop&w=900&q=80',
                            'https://images.unsplash.com/photo-1584735175315-9d5df23860e6?auto=format&fit=crop&w=900&q=80',
                        ],
                    ],
                    [
                        'color' => 'Core Slate',
                        'group' => 'Blue',
                        'hex' => '#5D6B78',
                        'gallery' => [
                            'https://images.unsplash.com/photo-1539185441755-769473a23570?auto=format&fit=crop&w=900&q=80',
                            'https://images.unsplash.com/photo-1512374382149-233c42b6a83b?auto=format&fit=crop&w=900&q=80',
                            'https://images.unsplash.com/photo-1491553895911-0055eca6402d?auto=format&fit=crop&w=900&q=80',
                        ],
                    ],
                ],
                'sizes' => [40 => 7, 41 => 5, 42 => 9, 43 => 4, 44 => 2, 45 => 0],
            ],
            [
                'slug' => 'stepora-runner-nz-knit',
                'name' => "WOMEN'S RUNNER NZ SLIP ON",
                'brand' => 'Stepora',
                'category' => 'Running',
                'gender' => 'women',
                'base_price' => 1599000,
                'sold_count' => 620,
                'is_new' => true,
                'badge' => 'BEST SELLER',
                'description' => 'Sepatu lari ringan tanpa tali dengan konstruksi rajut 360 derajat yang memeluk kontur kaki secara presisi dan meredam benturan di setiap langkah.',
                'material_info' => 'Upper: Seamless 3D Engineered Tree-Knit • Midsole: CloudCushion™ Sugarcane Foam • Outsole: High-abrasion rubber.',
                'care_guide' => 'Cuci manual dengan air dingin, jangan gunakan pemutih, dan keringkan dengan cara diangin-anginkan.',
                'types' => [
                    ['label' => 'Standard Fit', 'code' => 'STD', 'adj' => 0],
                    ['label' => 'Wide Fit', 'code' => 'WID', 'adj' => 50000],
                    ['label' => 'Carbon Plate Pro', 'code' => 'PRO', 'adj' => 250000],
                ],
                'colors' => [
                    [
                        'color' => 'Mushroom',
                        'group' => 'Cream',
                        'hex' => '#B8ADA1',
                        'gallery' => [
                            'https://images.unsplash.com/photo-1595950653106-6c9ebd614d3a?auto=format&fit=crop&w=900&q=80',
                            'https://images.unsplash.com/photo-1560769629-975ec94e6a86?auto=format&fit=crop&w=900&q=80',
                            'https://images.unsplash.com/photo-1525966222134-fcfa99b8ae77?auto=format&fit=crop&w=900&q=80',
                        ],
                    ],
                    [
                        'color' => 'Dusty Rose',
                        'group' => 'Rose',
                        'hex' => '#C49A98',
                        'gallery' => [
                            'https://images.unsplash.com/photo-1551107696-a4b0c5a0d9a2?auto=format&fit=crop&w=900&q=80',
                            'https://images.unsplash.com/photo-1595950653106-6c9ebd614d3a?auto=format&fit=crop&w=900&q=80',
                        ],
                    ],
                ],
                'sizes' => [36 => 3, 37 => 5, 38 => 7, 39 => 2, 40 => 5, 41 => 0],
            ],
            [
                'slug' => 'nike-air-zoom-pegasus-41',
                'name' => 'AIR ZOOM PEGASUS 41 ROAD RUNNER',
                'brand' => 'Nike',
                'category' => 'Running',
                'gender' => 'men',
                'base_price' => 2099000,
                'sold_count' => 780,
                'is_new' => false,
                'badge' => 'BEST SELLER',
                'description' => 'Responsivitas legendaris untuk lari harian di aspal. Menggabungkan dua unit Air Zoom di bagian forefoot dan tumit dengan busa ReactX terbaru yang menghasilkan pengembalian energi 13% lebih tinggi.',
                'material_info' => 'Upper: Engineered Breathable Monofilament Mesh • Midsole: ReactX Foam + Dual Air Zoom Units • Outsole: Waffle-inspired rubber grip.',
                'care_guide' => 'Bersihkan lumpur atau debu dengan sikat kering setelah berlari. Cuci bagian mesh dengan kain lembap dan sabun ringan.',
                'types' => [
                    ['label' => 'Regular Road', 'code' => 'STD', 'adj' => 0],
                    ['label' => 'Extra Wide (4E)', 'code' => 'WID', 'adj' => 100000],
                ],
                'colors' => [
                    [
                        'color' => 'Crimson Pulse',
                        'group' => 'Red',
                        'hex' => '#C82829',
                        'gallery' => [
                            'https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=900&q=80',
                            'https://images.unsplash.com/photo-1491553895911-0055eca6402d?auto=format&fit=crop&w=900&q=80',
                            'https://images.unsplash.com/photo-1608231387042-66d1773070a5?auto=format&fit=crop&w=900&q=80',
                        ],
                    ],
                    [
                        'color' => 'Anthracite Black',
                        'group' => 'Black',
                        'hex' => '#2C2C2E',
                        'gallery' => [
                            'https://images.unsplash.com/photo-1491553895911-0055eca6402d?auto=format&fit=crop&w=900&q=80',
                            'https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=900&q=80',
                        ],
                    ],
                ],
                'sizes' => [40 => 6, 41 => 4, 42 => 8, 43 => 5, 44 => 3, 45 => 2],
            ],
            [
                'slug' => 'new-balance-990v6-made',
                'name' => 'MADE IN USA 990V6 LIFESTYLE',
                'brand' => 'New Balance',
                'category' => 'Lifestyle',
                'gender' => 'men',
                'base_price' => 3299000,
                'sold_count' => 510,
                'is_new' => true,
                'badge' => 'LIMITED',
                'description' => 'Iterasi keenam dari seri 990 ikonik dengan konstruksi pigskin suede premium, panel mesh aerodinamis, serta tambahan bantalan performa FuelCell dan ENCAP untuk kenyamanan sepanjang hari.',
                'material_info' => 'Upper: Premium Suede & Breathable Mesh • Midsole: FuelCell Foam + ENCAP polyurethane ring • Outsole: Ndurance blown rubber.',
                'care_guide' => 'Gunakan sikat khusus suede dan cairan pembersih kering (dry foam cleaner). Hindari merendam suede di dalam air.',
                'types' => [
                    ['label' => 'D (Standard)', 'code' => 'STD', 'adj' => 0],
                    ['label' => '2E (Wide)', 'code' => 'WID', 'adj' => 0],
                ],
                'colors' => [
                    [
                        'color' => 'Castlerock Grey',
                        'group' => 'Black',
                        'hex' => '#5F6062',
                        'gallery' => [
                            'https://images.unsplash.com/photo-1539185441755-769473a23570?auto=format&fit=crop&w=900&q=80',
                            'https://images.unsplash.com/photo-1549298916-b41d501d3772?auto=format&fit=crop&w=900&q=80',
                        ],
                    ],
                    [
                        'color' => 'Vintage Cream',
                        'group' => 'Cream',
                        'hex' => '#E5DFD3',
                        'gallery' => [
                            'https://images.unsplash.com/photo-1549298916-b41d501d3772?auto=format&fit=crop&w=900&q=80',
                            'https://images.unsplash.com/photo-1539185441755-769473a23570?auto=format&fit=crop&w=900&q=80',
                        ],
                    ],
                ],
                'sizes' => [40 => 2, 41 => 4, 42 => 0, 43 => 3, 44 => 2, 45 => 1],
            ],
            [
                'slug' => 'adidas-ultraboost-light-26',
                'name' => 'ULTRABOOST LIGHTKNIT 26',
                'brand' => 'Adidas',
                'category' => 'Running',
                'gender' => 'men',
                'base_price' => 2499000,
                'sold_count' => 440,
                'is_new' => false,
                'badge' => 'POPULAR',
                'description' => 'Ditenagai generasi terbaru Light BOOST yang 30% lebih ringan dengan ratusan kapsul energi serta upper Primeknit+ yang menyatu mengikuti gerak kaki.',
                'material_info' => 'Upper: Primeknit+ Forged Textile • Midsole: Light BOOST™ + Linear Energy Push (LEP) • Outsole: Continental™ Better Rubber.',
                'care_guide' => 'Bersihkan midsole BOOST dengan sikat lembut dan mild cleaner setiap selesai pemakaian luar ruang.',
                'types' => [
                    ['label' => 'Standard Fit', 'code' => 'STD', 'adj' => 0],
                ],
                'colors' => [
                    [
                        'color' => 'Volt Olive',
                        'group' => 'Olive',
                        'hex' => '#768A6E',
                        'gallery' => [
                            'https://images.unsplash.com/photo-1606107557195-0e29a4b5b4aa?auto=format&fit=crop&w=900&q=80',
                            'https://images.unsplash.com/photo-1608231387042-66d1773070a5?auto=format&fit=crop&w=900&q=80',
                        ],
                    ],
                    [
                        'color' => 'Core Black',
                        'group' => 'Black',
                        'hex' => '#1E1E20',
                        'gallery' => [
                            'https://images.unsplash.com/photo-1608231387042-66d1773070a5?auto=format&fit=crop&w=900&q=80',
                            'https://images.unsplash.com/photo-1606107557195-0e29a4b5b4aa?auto=format&fit=crop&w=900&q=80',
                        ],
                    ],
                ],
                'sizes' => [39 => 4, 40 => 3, 41 => 7, 42 => 5, 43 => 0, 44 => 4],
            ],
            [
                'slug' => 'converse-chuck-70-vintage-high',
                'name' => 'CHUCK 70 VINTAGE CANVAS HIGH-TOP',
                'brand' => 'Converse',
                'category' => 'High-Top',
                'gender' => 'women',
                'base_price' => 1299000,
                'sold_count' => 690,
                'is_new' => false,
                'badge' => 'CLASSIC',
                'description' => $defaultDescription,
                'material_info' => $defaultMaterial,
                'care_guide' => $defaultCare,
                'types' => [
                    ['label' => 'Standard Fit', 'code' => 'STD', 'adj' => 0],
                ],
                'colors' => [
                    [
                        'color' => 'Parchment Cream',
                        'group' => 'Cream',
                        'hex' => '#ECE4D4',
                        'gallery' => ['https://images.unsplash.com/photo-1607522370275-f14206abe5d3?auto=format&fit=crop&w=900&q=80'],
                    ],
                    [
                        'color' => 'Obsidian Canvas',
                        'group' => 'Black',
                        'hex' => '#222222',
                        'gallery' => ['https://images.unsplash.com/photo-1494496195158-c3becb4f2475?auto=format&fit=crop&w=900&q=80'],
                    ],
                ],
                'sizes' => [36 => 6, 37 => 8, 38 => 5, 39 => 9, 40 => 4, 41 => 3, 42 => 2],
            ],
            [
                'slug' => 'asics-gel-kayano-14-retro',
                'name' => 'GEL-KAYANO 14 MESH RUNNER',
                'brand' => 'Asics',
                'category' => 'Lifestyle',
                'gender' => 'women',
                'base_price' => 2399000,
                'sold_count' => 530,
                'is_new' => true,
                'badge' => 'NEW',
                'description' => $defaultDescription,
                'material_info' => $defaultMaterial,
                'care_guide' => $defaultCare,
                'types' => [
                    ['label' => 'Standard Fit', 'code' => 'STD', 'adj' => 0],
                ],
                'colors' => [
                    [
                        'color' => 'Cloud Silver',
                        'group' => 'White',
                        'hex' => '#E6E8EA',
                        'gallery' => ['https://images.unsplash.com/photo-1584735175315-9d5df23860e6?auto=format&fit=crop&w=900&q=80'],
                    ],
                    [
                        'color' => 'Fjord Blue',
                        'group' => 'Blue',
                        'hex' => '#526D82',
                        'gallery' => ['https://images.unsplash.com/photo-1512374382149-233c42b6a83b?auto=format&fit=crop&w=900&q=80'],
                    ],
                ],
                'sizes' => [37 => 5, 38 => 4, 39 => 6, 40 => 3, 41 => 2, 42 => 0],
            ],
            [
                'slug' => 'nike-dunk-low-retro-court',
                'name' => 'COURT VISION DUNK LOW RETRO',
                'brand' => 'Nike',
                'category' => 'Low-Top',
                'gender' => 'men',
                'base_price' => 1749000,
                'sold_count' => 840,
                'is_new' => false,
                'badge' => 'BEST SELLER',
                'description' => $defaultDescription,
                'material_info' => $defaultMaterial,
                'care_guide' => $defaultCare,
                'types' => [
                    ['label' => 'Standard Fit', 'code' => 'STD', 'adj' => 0],
                ],
                'colors' => [
                    [
                        'color' => 'Summit White',
                        'group' => 'White',
                        'hex' => '#F4F4F2',
                        'gallery' => ['https://images.unsplash.com/photo-1549298916-b41d501d3772?auto=format&fit=crop&w=900&q=80'],
                    ],
                    [
                        'color' => 'Varsity Red',
                        'group' => 'Red',
                        'hex' => '#B6292B',
                        'gallery' => ['https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=900&q=80'],
                    ],
                ],
                'sizes' => [40 => 5, 41 => 8, 42 => 6, 43 => 4, 44 => 3, 45 => 2],
            ],
            [
                'slug' => 'stepora-tree-lounger-breeze',
                'name' => "WOMEN'S TREE BREEZE LOW-TOP",
                'brand' => 'Stepora',
                'category' => 'Low-Top',
                'gender' => 'women',
                'base_price' => 1399000,
                'sold_count' => 390,
                'is_new' => true,
                'badge' => 'NEW',
                'description' => $defaultDescription,
                'material_info' => $defaultMaterial,
                'care_guide' => $defaultCare,
                'types' => [
                    ['label' => 'Standard Fit', 'code' => 'STD', 'adj' => 0],
                ],
                'colors' => [
                    [
                        'color' => 'Terracotta Clay',
                        'group' => 'Rose',
                        'hex' => '#B37A74',
                        'gallery' => ['https://images.unsplash.com/photo-1551107696-a4b0c5a0d9a2?auto=format&fit=crop&w=900&q=80'],
                    ],
                    [
                        'color' => 'Natural Oat',
                        'group' => 'Cream',
                        'hex' => '#DED6C6',
                        'gallery' => ['https://images.unsplash.com/photo-1525966222134-fcfa99b8ae77?auto=format&fit=crop&w=900&q=80'],
                    ],
                ],
                'sizes' => [36 => 7, 37 => 5, 38 => 6, 39 => 4, 40 => 3],
            ],
            [
                'slug' => 'adidas-forum-84-court-high',
                'name' => 'FORUM 84 HERITAGE COURT HIGH',
                'brand' => 'Adidas',
                'category' => 'Basketball',
                'gender' => 'men',
                'base_price' => 1999000,
                'sold_count' => 275,
                'is_new' => false,
                'badge' => 'HERITAGE',
                'description' => $defaultDescription,
                'material_info' => $defaultMaterial,
                'care_guide' => $defaultCare,
                'types' => [
                    ['label' => 'Standard Fit', 'code' => 'STD', 'adj' => 0],
                ],
                'colors' => [
                    [
                        'color' => 'Off-White Navy',
                        'group' => 'Blue',
                        'hex' => '#3A4F66',
                        'gallery' => ['https://images.unsplash.com/photo-1584735175315-9d5df23860e6?auto=format&fit=crop&w=900&q=80'],
                    ],
                    [
                        'color' => 'Triple White',
                        'group' => 'White',
                        'hex' => '#F6F6F6',
                        'gallery' => ['https://images.unsplash.com/photo-1600185365483-26d7a4cc7519?auto=format&fit=crop&w=900&q=80'],
                    ],
                ],
                'sizes' => [41 => 4, 42 => 6, 43 => 5, 44 => 3, 45 => 2],
            ],
            [
                'slug' => 'new-balance-327-retro-runner',
                'name' => "WOMEN'S 327 SUEDE NYLON RUNNER",
                'brand' => 'New Balance',
                'category' => 'Lifestyle',
                'gender' => 'women',
                'base_price' => 1699000,
                'sold_count' => 495,
                'is_new' => true,
                'badge' => 'NEW',
                'description' => $defaultDescription,
                'material_info' => $defaultMaterial,
                'care_guide' => $defaultCare,
                'types' => [
                    ['label' => 'Standard Fit', 'code' => 'STD', 'adj' => 0],
                ],
                'colors' => [
                    [
                        'color' => 'Sea Salt Sage',
                        'group' => 'Olive',
                        'hex' => '#849183',
                        'gallery' => ['https://images.unsplash.com/photo-1560769629-975ec94e6a86?auto=format&fit=crop&w=900&q=80'],
                    ],
                    [
                        'color' => 'Sandstone',
                        'group' => 'Cream',
                        'hex' => '#CABFA9',
                        'gallery' => ['https://images.unsplash.com/photo-1595950653106-6c9ebd614d3a?auto=format&fit=crop&w=900&q=80'],
                    ],
                ],
                'sizes' => [36 => 3, 37 => 6, 38 => 5, 39 => 4, 40 => 2, 41 => 4],
            ],
        ];

        foreach ($productsData as $item) {
            $brand = $brands[$item['brand']];
            $category = $categories[$item['category']];

            $product = Product::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'brand_id' => $brand->id,
                    'category_id' => $category->id,
                    'name' => $item['name'],
                    'gender' => $item['gender'],
                    'badge' => $item['badge'],
                    'description' => $item['description'],
                    'material_info' => $item['material_info'],
                    'care_guide' => $item['care_guide'],
                    'base_price' => $item['base_price'],
                    'sold_count' => $item['sold_count'],
                    'is_new' => $item['is_new'],
                    'is_active' => true,
                ]
            );

            // Seed gallery images
            $sortOrder = 1;
            foreach ($item['colors'] as $cIdx => $colorObj) {
                foreach ($colorObj['gallery'] as $gIdx => $imageUrl) {
                    ProductImage::updateOrCreate(
                        [
                            'product_id' => $product->id,
                            'color_tag' => $colorObj['color'],
                            'image_url' => $imageUrl,
                        ],
                        [
                            'sort_order' => $sortOrder++,
                            'is_primary' => $cIdx === 0 && $gIdx === 0,
                        ]
                    );
                }
            }

            // Seed variant matrix (Type x Color x Size)
            $brandPrefix = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $item['brand']), 0, 3));
            foreach ($item['types'] as $typeObj) {
                foreach ($item['colors'] as $colorObj) {
                    $colorCode = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $colorObj['color']), 0, 3));
                    foreach ($item['sizes'] as $euSize => $stock) {
                        $sku = sprintf(
                            'SNK-%s-%d-%s-%s-%s',
                            $brandPrefix,
                            $product->id,
                            $typeObj['code'],
                            $colorCode,
                            $euSize
                        );

                        ProductVariant::updateOrCreate(
                            ['sku' => $sku],
                            [
                                'product_id' => $product->id,
                                'type_variant' => $typeObj['label'],
                                'color' => $colorObj['color'],
                                'color_group' => $colorObj['group'],
                                'color_hex' => $colorObj['hex'],
                                'size' => (string) $euSize,
                                'price_adjustment' => $typeObj['adj'],
                                'stock' => $stock,
                                'is_active' => true,
                            ]
                        );
                    }
                }
            }
        }
    }
}
