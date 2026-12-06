<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('invoice_number', 32)->nullable()->unique()->after('order_number');
            $table->timestamp('invoice_generated_at')->nullable()->after('admin_note');
            $table->timestamp('invoice_emailed_at')->nullable()->after('invoice_generated_at');
            $table->string('invoice_emailed_to')->nullable()->after('invoice_emailed_at');
            $table->text('invoice_email_error')->nullable()->after('invoice_emailed_to');
        });

        // Backfill invoice numbers for any existing orders
        DB::table('orders')
            ->whereNull('invoice_number')
            ->orderBy('id')
            ->chunkById(100, function ($orders) {
                foreach ($orders as $order) {
                    DB::table('orders')
                        ->where('id', $order->id)
                        ->update(['invoice_number' => 'INV-'.$order->order_number]);
                }
            });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropUnique(['invoice_number']);
            $table->dropColumn([
                'invoice_number',
                'invoice_generated_at',
                'invoice_emailed_at',
                'invoice_emailed_to',
                'invoice_email_error',
            ]);
        });
    }
};
