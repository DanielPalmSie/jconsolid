<?php

use App\Contracts\Model\HealthCheck as ModelHealthCheck;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Illuminate\Support\Facades\Artisan;
use App\Models\WheelOfJackpot;
use Database\Seeders\WheelOfJackpots as Seeder;

uses(TestCase::class, RefreshDatabase::class);

beforeEach(function () {
    Artisan::call('migrate');
});

it('Trait: HealthCheckHelper', function () {
    $this->seed(Seeder::class);

    $trait = Mockery::mock(ModelHealthCheck::class);
    $trait->shouldReceive("hasRecordsSince");
    $trait->shouldReceive("hasUpdatedRecordsSince");
    $trait->shouldReceive("hasRecords");

    expect(WheelOfJackpot::hasRecords())->toBeTrue()
        ->and(WheelOfJackpot::hasNewRecordsSince(new \DateTime('-1 hour')))->toBeTrue()
        ->and(WheelOfJackpot::hasUpdatedRecordsSince(new \DateTime('-1 hour'), 'created_at'))->toBeTrue()
        ->and(WheelOfJackpot::runHealthCheck())->toBeNull();
});
