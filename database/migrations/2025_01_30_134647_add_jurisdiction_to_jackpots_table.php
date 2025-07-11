<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('jackpots', function (Blueprint $table) {
            $table->string('jurisdiction')->after('network')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('jackpots', function (Blueprint $table) {
            $table->dropColumn(['jurisdiction']);
        });
    }
};
