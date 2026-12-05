<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('offer_landing_pages', function (Blueprint $table) {
            $table->id();
            $table->string('target_type', 20)->default('product'); // 'product' or 'combo'
            $table->foreignId('product_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('combo_id')->nullable()->constrained()->onDelete('set null');
            $table->string('headline');
            $table->text('description')->nullable();
            $table->longText('promo_content')->nullable();
            $table->string('hero_image')->nullable();
            $table->string('youtube_url')->nullable();
            $table->unsignedInteger('regular_price')->nullable();
            $table->unsignedInteger('offer_price')->nullable();
            $table->string('cta_label', 60)->nullable();
            $table->boolean('is_published')->default(false);
            $table->string('meta_title')->nullable();
            $table->string('meta_description', 500)->nullable();
            $table->string('meta_keywords')->nullable();
            $table->string('og_image')->nullable();
            $table->timestamps();

            $table->index(['is_published', 'target_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('offer_landing_pages');
    }
};
