<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            $table->foreignId('combo_id')->nullable()->after('variant_id')->constrained('combos')->nullOnDelete();
            $table->foreignId('offer_landing_page_id')->nullable()->after('combo_id')->constrained('offer_landing_pages')->nullOnDelete();
            $table->unsignedInteger('bundle_price')->nullable()->after('line_total');
        });
    }

    public function down(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            $table->dropConstrainedForeignId('offer_landing_page_id');
            $table->dropConstrainedForeignId('combo_id');
            $table->dropColumn('bundle_price');
        });
    }
};
