<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('jackpots', function ($table) {
            $table->unique(['brand_name', 'micro_jps_id']);
            $table->dropColumn('request_url');
            $table->dropColumn('action');
            $table->dropColumn('show_demo');
            $table->dropColumn('lang');
            $table->dropColumn('site_type');
            $table->dropColumn('extra_details');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('jackpots', function ($table) {
            $table->dropUnique(['brand_name', 'micro_jps_id']);
            $table->string('request_url');
            $table->string('action')->default('check_game');
            $table->boolean('show_demo')->default(false);
            $table->string('lang', 5)->default('en');
            $table->string('site_type')->default('normal');
            $table->json('extra_details')->nullable();
        });
    }
};
