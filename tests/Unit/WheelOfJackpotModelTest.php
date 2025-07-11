<?php

use App\Contracts\Constants;
use App\Enums\Brands;
use App\Enums\WheelOfJackpotAliases;
use App\Models\WheelOfJackpot;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

beforeEach(function () {
    Artisan::call('migrate');
});

it('runHealthCheck covers all branches', function () {

    expect(WheelOfJackpot::runHealthCheck())
        ->toBe(WheelOfJackpot::class.' does not have any records');

    $old = Constants::formatTimestamp(strtotime('-2 hours'));

    WheelOfJackpot::insert([
        'brand'       => Brands::MRVEGAS->value,
        'alias'       => WheelOfJackpotAliases::MEGA->value,
        'currency'    => 'EUR',
        'curr_amount' => 10,
        'prev_amount' => 5,
        'created_at'  => $old,
    ]);

    expect(WheelOfJackpot::runHealthCheck())
        ->toBe(WheelOfJackpot::class.' did not create new records in the past hour');

    WheelOfJackpot::query()->delete();

    $tooOld = Constants::formatTimestamp(time() - 172800 - 1);
    WheelOfJackpot::insert([
        'brand'       => Brands::MRVEGAS->value,
        'alias'       => WheelOfJackpotAliases::MEGA->value,
        'currency'    => 'EUR',
        'curr_amount' => 10,
        'prev_amount' => 5,
        'created_at'  => $tooOld,
    ]);

    $now = Constants::formatTimestamp(time());
    WheelOfJackpot::insert([
        'brand'       => Brands::MRVEGAS->value,
        'alias'       => WheelOfJackpotAliases::MEGA->value,
        'currency'    => 'EUR',
        'curr_amount' => 20,
        'prev_amount' => 15,
        'created_at'  => $now,
    ]);

    WheelOfJackpot::setConfig('expiry_time', time() - 86400 + 1);

    expect(WheelOfJackpot::runHealthCheck())
        ->toBe(WheelOfJackpot::class.' data is not being removed after it has expired');

    WheelOfJackpot::query()->delete();

    WheelOfJackpot::insert([
        'brand'       => Brands::MRVEGAS->value,
        'alias'       => WheelOfJackpotAliases::MEGA->value,
        'currency'    => 'EUR',
        'curr_amount' => 30,
        'prev_amount' => 25,
        'created_at'  => $now,
    ]);

    WheelOfJackpot::setConfig('expiry_time', time() + 86400);

    expect(WheelOfJackpot::runHealthCheck())->toBeNull();
});
