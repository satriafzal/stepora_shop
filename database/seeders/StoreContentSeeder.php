<?php

namespace Database\Seeders;

use App\Models\Banner;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use App\Models\Voucher;
use App\Models\Wishlist;
use Illuminate\Database\Seeder;

class StoreContentSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Vouchers
        $vouchers = [
            [
                'code' => 'STEPORA10',
                'discount_type' => 'percentage',
                'discount_value' => 10,
                'max_discount' => 250000,
                'min_purchase' => 0,
                'quota' => 200,
                'used_count' => 68,
                'start_date' => now()->subDays(20),
                'expired_at' => now()->addDays(30),
                'is_active' => true,
            ],
            [
                'code' => 'WELCOME50',
                'discount_type' => 'fixed',
                'discount_value' => 50000,
                'max_discount' => null,
                'min_purchase' => 1000000,
                'quota' => 150,
                'used_count' => 42,
                'start_date' => now()->subDays(15),
                'expired_at' => now()->addDays(45),
                'is_active' => true,
            ],
            [
                'code' => 'SNEAKER150',
                'discount_type' => 'fixed',
                'discount_value' => 150000,
                'max_discount' => null,
                'min_purchase' => 2000000,
                'quota' => 50,
                'used_count' => 37,
                'start_date' => now()->subDays(10),
                'expired_at' => now()->addDays(15),
                'is_active' => true,
            ],
            [
                'code' => 'YEAREND20',
                'discount_type' => 'percentage',
                'discount_value' => 20,
                'max_discount' => 400000,
                'min_purchase' => 1500000,
                'quota' => 100,
                'used_count' => 0,
                'start_date' => now()->addDays(10),
                'expired_at' => now()->addDays(40),
                'is_active' => true,
            ],
            [
                'code' => 'OKTOBER100',
                'discount_type' => 'fixed',
                'discount_value' => 100000,
                'max_discount' => null,
                'min_purchase' => 1200000,
                'quota' => 80,
                'used_count' => 61,
                'start_date' => now()->subDays(60),
                'expired_at' => now()->subDays(5),
                'is_active' => true,
            ],
        ];

        foreach ($vouchers as $v) {
            Voucher::updateOrCreate(['code' => $v['code']], $v);
        }

        // 2. Hero Banners
        $banners = [
            [
                'tag' => 'ALL NEW DASHER NZ COLLECTION',
                'title' => 'Wildly Comfortable. Super Natural.',
                'subtitle' => "EVER HAVE\nA CLOUD HUG\nYOUR FEET?",
                'left_image_url' => 'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&w=800&q=75',
                'image_url' => 'https://images.unsplash.com/photo-1595950653106-6c9ebd614d3a?auto=format&fit=crop&w=1000&q=75',
                'target_url' => '/products?collection=new',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'tag' => 'AERO PULSE PERFORMANCE DROP',
                'title' => 'Engineered Cushioning.',
                'subtitle' => "LIGHTER THAN\nYOUR MORNING\nSTRIDE.",
                'left_image_url' => 'https://images.unsplash.com/photo-1529139574466-a303027c1d8b?auto=format&fit=crop&w=800&q=75',
                'image_url' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=1000&q=75',
                'target_url' => '/products?category=Running',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'tag' => 'CLOUD CRUISER EVERYDAY SERIES',
                'title' => 'Clean Monochrome Silhouettes.',
                'subtitle' => "ZERO BREAK-IN.\nALL DAY\nSOFTNESS.",
                'left_image_url' => 'https://images.unsplash.com/photo-1483985988355-763728e1935b?auto=format&fit=crop&w=800&q=75',
                'image_url' => 'https://images.unsplash.com/photo-1600185365483-26d7a4cc7519?auto=format&fit=crop&w=1000&q=75',
                'target_url' => '/products?category=Slip-On',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'tag' => 'TERRA STRIDE NATURAL KNIT',
                'title' => 'Built For Street & Trail.',
                'subtitle' => "BREATHABLE\nKNIT FOR\nEVERY MILE.",
                'left_image_url' => 'https://images.unsplash.com/photo-1509631179647-0177331693ae?auto=format&fit=crop&w=800&q=75',
                'image_url' => 'https://images.unsplash.com/photo-1606107557195-0e29a4b5b4aa?auto=format&fit=crop&w=1000&q=75',
                'target_url' => '/products',
                'sort_order' => 4,
                'is_active' => true,
            ],
        ];

        foreach ($banners as $b) {
            Banner::updateOrCreate(['sort_order' => $b['sort_order']], $b);
        }

        // 3. Sample Orders & Verified Reviews
        $raka = User::where('email', 'raka@stepora.id')->first();
        $nadia = User::where('email', 'nadia@stepora.id')->first();
        $dimas = User::where('email', 'dimas@stepora.id')->first();
        $bima = User::where('email', 'bima@stepora.id')->first();

        $pegasus = Product::where('slug', 'nike-air-zoom-pegasus-41')->with(['variants', 'images'])->first();
        $canvas = Product::where('slug', 'stepora-canvas-cruiser-slip-on')->with(['variants', 'images'])->first();
        $aero = Product::where('slug', 'stepora-aero-cruiser-slip-on')->with(['variants', 'images'])->first();
        $nb990 = Product::where('slug', 'new-balance-990v6-made')->with(['variants', 'images'])->first();

        if (! $raka || ! $nadia || ! $pegasus || ! $canvas || ! $aero || ! $nb990) {
            return;
        }

        $voucherStep10 = Voucher::where('code', 'STEPORA10')->first();

        // Order 1: Completed (with verified review + photo)
        $orderCompleted = Order::updateOrCreate(
            ['order_code' => 'SNK-20261125-5109'],
            [
                'user_id' => $raka->id,
                'voucher_id' => $voucherStep10?->id,
                'voucher_code' => 'STEPORA10',
                'address_snapshot' => [
                    'label' => 'Rumah',
                    'recipient_name' => 'Raka Pratama',
                    'phone' => '0812-3456-7890',
                    'address_line' => 'Jl. Senopati Raya No. 45, Kebayoran Baru',
                    'city' => 'Jakarta Selatan',
                    'province' => 'DKI Jakarta',
                    'postal_code' => '12190',
                ],
                'subtotal' => 2099000,
                'shipping_cost' => 0,
                'discount_amount' => 209900,
                'total_price' => 1889100,
                'courier_name' => 'Reguler (JNE / SiCepat)',
                'tracking_number' => 'JNE8840192837',
                'payment_type' => 'qris',
                'payment_method' => 'QRIS',
                'paid_at' => now()->subDays(7),
                'status' => 'completed',
                'created_at' => now()->subDays(7),
            ]
        );

        $pegasusVar = $pegasus->variants->firstWhere('size', '42') ?? $pegasus->variants->first();
        $itemCompleted = OrderItem::updateOrCreate(
            ['order_id' => $orderCompleted->id, 'product_id' => $pegasus->id],
            [
                'product_variant_id' => $pegasusVar?->id,
                'product_name_snapshot' => $pegasus->name,
                'image_snapshot' => $pegasus->images->first()?->image_url,
                'variant_snapshot' => [
                    'sku' => $pegasusVar?->sku,
                    'color' => $pegasusVar?->color,
                    'size' => $pegasusVar?->size,
                    'type' => $pegasusVar?->type_variant,
                ],
                'unit_price' => $pegasus->base_price,
                'quantity' => 1,
                'line_total' => $pegasus->base_price,
            ]
        );

        Review::updateOrCreate(
            ['order_item_id' => $itemCompleted->id],
            [
                'user_id' => $raka->id,
                'product_id' => $pegasus->id,
                'rating' => 5,
                'fit_feedback' => 'true_to_size',
                'comment' => 'Bantalannya empuk banget dipakai jalan seharian di kantor maupun commute. Ukuran EU 42 pas sesuai standar sepatu lari biasanya, sirkulasi udara di bagian upper juga adem.',
                'photo_url' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=600&auto=format&fit=crop&q=80',
                'is_visible' => true,
            ]
        );

        // Order 2: Processing (ready for Admin to input tracking number)
        $orderProcessing = Order::updateOrCreate(
            ['order_code' => 'SNK-20261130-7740'],
            [
                'user_id' => $nadia->id,
                'address_snapshot' => [
                    'label' => 'Rumah',
                    'recipient_name' => 'Nadia Kusuma',
                    'phone' => '0813-8899-1122',
                    'address_line' => 'Jl. Kemang Timur No. 18, Mampang Prapatan',
                    'city' => 'Jakarta Selatan',
                    'province' => 'DKI Jakarta',
                    'postal_code' => '12730',
                ],
                'subtotal' => 1199000,
                'shipping_cost' => 25000,
                'discount_amount' => 0,
                'total_price' => 1224000,
                'courier_name' => 'Reguler (JNE / SiCepat)',
                'payment_type' => 'qris',
                'payment_method' => 'QRIS',
                'paid_at' => now()->subHours(6),
                'status' => 'processing',
                'created_at' => now()->subHours(6),
            ]
        );

        $canvasVar = $canvas->variants->firstWhere('size', '38') ?? $canvas->variants->first();
        OrderItem::updateOrCreate(
            ['order_id' => $orderProcessing->id, 'product_id' => $canvas->id],
            [
                'product_variant_id' => $canvasVar?->id,
                'product_name_snapshot' => $canvas->name,
                'image_snapshot' => $canvas->images->first()?->image_url,
                'variant_snapshot' => [
                    'sku' => $canvasVar?->sku,
                    'color' => $canvasVar?->color,
                    'size' => $canvasVar?->size,
                    'type' => $canvasVar?->type_variant,
                ],
                'unit_price' => $canvas->base_price,
                'quantity' => 1,
                'line_total' => $canvas->base_price,
            ]
        );

        // Order 3: Shipped (ready for customer confirmation)
        $orderShipped = Order::updateOrCreate(
            ['order_code' => 'SNK-20261128-3392'],
            [
                'user_id' => $dimas->id,
                'address_snapshot' => [
                    'label' => 'Rumah',
                    'recipient_name' => 'Dimas Wahyudi',
                    'phone' => '0856-7788-4433',
                    'address_line' => 'Jl. Braga No. 82, Sumur Bandung',
                    'city' => 'Bandung',
                    'province' => 'Jawa Barat',
                    'postal_code' => '40111',
                ],
                'subtotal' => 3299000,
                'shipping_cost' => 45000,
                'discount_amount' => 150000,
                'total_price' => 3194000,
                'voucher_code' => 'SNEAKER150',
                'courier_name' => 'Express Next Day',
                'tracking_number' => 'SICEPAT77129044',
                'payment_type' => 'va',
                'payment_method' => 'Virtual Account BCA',
                'va_bank' => 'BCA',
                'va_number' => '3901288192004123',
                'paid_at' => now()->subDays(2),
                'status' => 'shipped',
                'created_at' => now()->subDays(2),
            ]
        );

        $nbVar = $nb990->variants->firstWhere('size', '43') ?? $nb990->variants->first();
        OrderItem::updateOrCreate(
            ['order_id' => $orderShipped->id, 'product_id' => $nb990->id],
            [
                'product_variant_id' => $nbVar?->id,
                'product_name_snapshot' => $nb990->name,
                'image_snapshot' => $nb990->images->first()?->image_url,
                'variant_snapshot' => [
                    'sku' => $nbVar?->sku,
                    'color' => $nbVar?->color,
                    'size' => $nbVar?->size,
                    'type' => $nbVar?->type_variant,
                ],
                'unit_price' => $nb990->base_price,
                'quantity' => 1,
                'line_total' => $nb990->base_price,
            ]
        );

        // Hidden spam review sample for admin moderation
        if ($bima) {
            Review::updateOrCreate(
                ['user_id' => $bima->id, 'product_id' => $aero->id, 'order_item_id' => null],
                [
                    'rating' => 1,
                    'fit_feedback' => 'true_to_size',
                    'comment' => 'PROMO MURAH KLIK LINK BIT.LY/TOKO-PALSU DISKON 90% SEKARANG JUGA!!!',
                    'is_visible' => false,
                    'moderation_note' => 'Disembunyikan otomatis karena terindikasi tautan spam/promosi eksternal.',
                ]
            );
        }

        // Sample Wishlists for Raka
        Wishlist::firstOrCreate(['user_id' => $raka->id, 'product_id' => $nb990->id]);
        Wishlist::firstOrCreate(['user_id' => $raka->id, 'product_id' => $canvas->id]);
    }
}
