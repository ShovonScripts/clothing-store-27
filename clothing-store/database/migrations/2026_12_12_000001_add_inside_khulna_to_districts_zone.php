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
        Schema::table('districts', function (Blueprint $table): void {
            $table->string('zone', 50)->default('outside_dhaka')->change();
        });

        DB::table('districts')
            ->where('zone', 'inside_dhaka')
            ->where('name', '!=', 'Dhaka')
            ->update(['zone' => 'outside_dhaka']);

        DB::table('districts')
            ->where('name', 'Khulna')
            ->update(['zone' => 'inside_khulna']);
    }

    public function down(): void
    {
        DB::table('districts')
            ->where('zone', 'inside_khulna')
            ->update(['zone' => 'outside_dhaka']);

        Schema::table('districts', function (Blueprint $table): void {
            $table->enum('zone', ['inside_dhaka', 'outside_dhaka'])->default('outside_dhaka')->change();
        });
    }
};
