<?php

use App\Models\Jackpot;
use App\Contracts\Constants;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

beforeEach(function () {
    Artisan::call('migrate');
});

it('returns correct c2 image url and jackpot amount', function () {
    $jackpot = new Jackpot(['game_img_url' => 'https://host/game_c.jpg', 'amount' => 250]);
    expect($jackpot->getC2ImageUrl())->toBe('https://host/game_c2.jpg')
        ->and($jackpot->getJackpotAmount())->toBe(2);

    $jackpot->game_img_url = '';
    expect($jackpot->getC2ImageUrl())->toBe('');
});

it('generates consistent unique hash', function () {
    $jackpot = new Jackpot([
        'brand_name'   => 'brand',
        'game_name'    => 'game',
        'game_img_url' => 'img',
        'game_id'      => 'id',
        'network'      => 'net',
        'jurisdiction' => 'MT',
        'currency'     => 'EUR',
    ]);

    $expected = md5('brand.game.img.id.net.MT.EUR');
    expect($jackpot->getUniqueHash())->toBe($expected);
});

it('updateOrInsert creates and updates records', function () {
    $search = ['brand_name' => 'brand', 'micro_jps_id' => 1];
    $data = $search + [
            'game_name'    => 'game',
            'game_img_url' => 'url',
            'game_id'      => 'gid',
            'amount'       => 100,
            'currency'     => 'EUR',
            'network'      => 'net',
            'jurisdiction' => 'MT',
        ];

    $first = Jackpot::updateOrInsert($search, $data);
    expect(Jackpot::count())->toBe(1)
        ->and($first->amount)->toBe(100);

    $data['amount'] = 200;
    $second = Jackpot::updateOrInsert($search, $data);
    expect(Jackpot::count())->toBe(1)
        ->and($second->id)->toBe($first->id)
        ->and($second->amount)->toBe(200);
});

it('runHealthCheck covers all branches', function () {

    expect(Jackpot::runHealthCheck())->toBe(Jackpot::class . ' does not have any records');


    $old = Constants::formatTimestamp(strtotime('-7 hours'));
    Jackpot::insert([
        'brand_name'   => 'brand',
        'micro_jps_id' => 1,
        'game_name'    => 'game',
        'game_img_url' => 'url',
        'game_id'      => 'gid',
        'amount'       => 100,
        'currency'     => 'EUR',
        'network'      => 'net',
        'jurisdiction' => 'MT',
        'created_at'   => $old,
        'updated_at'   => $old,
    ]);
    expect(Jackpot::runHealthCheck())
        ->toBe(Jackpot::class . ' did not update any records in the past 6 hours');


    Jackpot::query()->delete();
    $tooOld = Constants::formatTimestamp(strtotime('-3 hours'));
    Jackpot::insert([
        'brand_name'   => 'brand',
        'micro_jps_id' => 1,
        'game_name'    => 'game',
        'game_img_url' => 'url',
        'game_id'      => 'gid',
        'amount'       => 100,
        'currency'     => 'EUR',
        'network'      => 'net',
        'jurisdiction' => 'MT',
        'created_at'   => $tooOld,
        'updated_at'   => Constants::formatTimestamp(time()),
    ]);
    Jackpot::setConfig('expiry_time', time() - 3600);
    expect(Jackpot::runHealthCheck())
        ->toBe(Jackpot::class . ' data is not being removed after it has expired');

    Jackpot::query()->delete();
    $now = Constants::formatTimestamp(time());
    Jackpot::insert([
        'brand_name'   => 'brand',
        'micro_jps_id' => 1,
        'game_name'    => 'game',
        'game_img_url' => 'url',
        'game_id'      => 'gid',
        'amount'       => 100,
        'currency'     => 'EUR',
        'network'      => 'net',
        'jurisdiction' => 'MT',
        'created_at'   => $now,
        'updated_at'   => $now,
    ]);
    Jackpot::setConfig('expiry_time', time() + 3600);
    expect(Jackpot::runHealthCheck())->toBeNull();
});
