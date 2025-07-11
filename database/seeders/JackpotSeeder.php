<?php

namespace Database\Seeders;

use App\Contracts\Constants;
use App\Enums\Brands;
use Illuminate\Database\Seeder;
use App\Models\Jackpot;

class JackpotSeeder extends Seeder
{
	public function run()
	{
		Jackpot::insert([
			[
				'game_img_url' => 'https://placehold.co/600x400?test_c.png',
				'micro_jps_id' => 100,
				'game_name' => 'Jackpot Giant',
				'amount' => 7642620.84,
				'currency' => 'USD',
				'network' => 'playtech',
				'game_id' => 'playtech_jpgt',
				'jurisdiction' => 'MT',
				'brand_name' => Brands::MEGARICHES->value,
                'created_at' => date(Constants::DB_DATE_FORMAT),
                'updated_at' => date(Constants::DB_DATE_FORMAT)
			],
			[
				'game_img_url' => 'https://placehold.co/600x400?test_c.png',
				'micro_jps_id' => 101,
				'game_name' => 'Mega Moolah',
				'amount' => 10234567.89,
				'currency' => 'EUR',
				'network' => 'microgaming',
				'game_id' => 'playtech_mm',
				'jurisdiction' => 'SE',
				'brand_name' => Brands::MEGARICHES->value,
                'created_at' => date(Constants::DB_DATE_FORMAT),
                'updated_at' => date(Constants::DB_DATE_FORMAT)
			]
		]);
	}
}
