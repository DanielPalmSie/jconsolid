<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\WheelOfJackpot;
use App\Enums\Brands;
use App\Enums\WheelOfJackpotAliases;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create(WheelOfJackpot::TABLE_NAME, function (Blueprint $table) {
            $table->enum('alias', array_column(WheelOfJackpotAliases::cases(), 'value'));
            $table->enum('brand', array_column(Brands::cases(), 'value'));
            $table->string('currency', 3);
            $table->timestamp('created_at')->useCurrent();
            $table->decimal('curr_amount', 12)->default(0.00);
            $table->decimal('prev_amount', 12)->default(0.00);
            $table->string('image_url')->nullable();
            $table->primary(['alias', 'currency', 'brand', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists(WheelOfJackpot::TABLE_NAME);
    }
};
