<?php

namespace Database\Seeders;

use App\Enums\Brands;
use App\Enums\WheelOfJackpotAliases;
use App\Models\WheelOfJackpot;
use Illuminate\Database\Seeder;

/**
 * Class WheelOfJackpots
 * @namespace Database\Seeders
 *
 * This seeder is used by unit tests only
 * It will not create data in your database automatically
 */
class WheelOfJackpots extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        WheelOfJackpot::insert([
            [
                'brand'         => Brands::MRVEGAS->value,
                'alias'         => WheelOfJackpotAliases::MEGA->value,
                'currency'      => 'EUR',
                'curr_amount'   => 100,
                'prev_amount'   => 50
            ],
            [
                'brand'         => Brands::MRVEGAS->value,
                'alias'         => WheelOfJackpotAliases::MEGA->value,
                'currency'      => 'GBP',
                'curr_amount'   => 120,
                'prev_amount'   => 60
            ],
            [
                'brand'         => Brands::MRVEGAS->value,
                'alias'         => WheelOfJackpotAliases::MAJOR->value,
                'currency'      => 'GBP',
                'curr_amount'   => 75,
                'prev_amount'   => 25
            ],
            [
                'brand'         => Brands::MRVEGAS->value,
                'alias'         => WheelOfJackpotAliases::MINI->value,
                'currency'      => 'EUR',
                'curr_amount'   => 25,
                'prev_amount'   => 35
            ]
        ]);
    }
}
