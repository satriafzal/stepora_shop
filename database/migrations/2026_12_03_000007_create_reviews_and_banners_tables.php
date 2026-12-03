<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->foreignId('order_item_id')->nullable()->unique()->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('rating');
            $table->string('fit_feedback', 20)->default('true_to_size'); // too_small | true_to_size | too_large
            $table->text('comment');
            $table->string('photo_url')->nullable();
            $table->boolean('is_visible')->default(true)->index();
            $table->text('moderation_note')->nullable();
            $table->timestamps();

            $table->index(['product_id', 'is_visible']);
        });

        Schema::create('banners', function (Blueprint $table) {
            $table->id();
            $table->string('tag')->nullable();
            $table->string('title');
            $table->text('subtitle')->nullable();
            $table->string('left_image_url')->nullable();
            $table->string('image_url');
            $table->string('target_url')->nullable();
            $table->unsignedInteger('sort_order')->default(1)->index();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('store_settings', function (Blueprint $table) {
            $table->id();
            $table->string('store_name')->default('STEPORA OFFICIAL');
            $table->string('warehouse_city')->default('Jakarta Selatan');
            $table->text('warehouse_address')->nullable();
            $table->string('support_email')->nullable();
            $table->string('support_phone', 30)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('store_settings');
        Schema::dropIfExists('banners');
        Schema::dropIfExists('reviews');
    }
};
