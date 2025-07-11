<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateJackpotsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
		Schema::create('jackpots', function (Blueprint $table) {
			$table->id();
			$table->string('brand_name');
			$table->integer('micro_jps_id');
			$table->string('game_img_url')->nullable();
			$table->string('game_name')->nullable();
			$table->string('game_id')->nullable()->index();
			$table->unsignedBigInteger('amount')->default(0);
			$table->string('request_url');
			$table->string('action')->default('check_game');
			$table->boolean('show_demo')->default(false);
			$table->string('lang', 5)->default('en');
			$table->string('site_type')->default('normal');
			$table->json('extra_details')->nullable();
			$table->timestamps();
		});
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('jackpots');
    }
}
