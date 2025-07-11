<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ClientFactory extends Factory
{
	protected $model = \App\Models\Client::class;

	public function definition()
	{
		$faker = \Faker\Factory::create();
		return [
			'name' => $faker->company
		];
	}
}
