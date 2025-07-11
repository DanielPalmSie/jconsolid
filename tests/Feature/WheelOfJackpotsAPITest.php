<?php

use App\Models\WheelOfJackpot;
use App\Http\Responses\ApiResponse;
use App\Services\WheelOfJackpotsService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Tests\REST;
use App\Http\Requests\WheelOfJackpotsPOSTRequest;
use App\Http\Controllers\WheelOfJackpotsController;
use App\Validators\WheelOfJackpotsValidator;
use App\Contracts\Service\WheelOfJackpotsServiceInterface;
use App\Models\Client;
use App\Validators\BrandValidator;
use App\Enums\Brands;
use App\Validators\CurrencyValidator;
use App\Http\Requests\WheelOfJackpotsGetRequest;
use Database\Seeders\WheelOfJackpots as Seeder;
use Tests\Traits\WheelOfJackpotsTestData;
use App\Enums\WheelOfJackpotAliases;
use App\Contracts\Constants;
use Illuminate\Http\JsonResponse;

uses(REST::class, RefreshDatabase::class, WheelOfJackpotsTestData::class);

beforeEach(function () {
    Artisan::call('migrate');

    $this->service      = Mockery::mock(WheelOfJackpotsServiceInterface::class);
    $this->controller   = Mockery::mock(new WheelOfJackpotsController($this->service));
    $this->request      = Mockery::mock(WheelOfJackpotsPOSTRequest::class);
    $this->token        = Client::factory()->create(['name' => 'test_client'])->createToken('test_token')->plainTextToken;
});

it('/api/woj/wheels - insert wheel', function () {
    $request    = WheelOfJackpotsPOSTRequest::create('/api/woj/wheels', 'POST', ['data' => $this->makePostData()]);
    $controller = new WheelOfJackpotsController(new WheelOfJackpotsService());
    $response   = $controller->insertWheels($request);
    $this->assertResponseIs($response, ApiResponse::success(['message' => WheelOfJackpotsController::SUCCESS_RESPONSE]));
});

it('/api/woj/wheels - test POST validation', function () {
    $url = '/api/woj/wheels';

    $this->withToken($this->token)->postJson($url, ['data' => $this->makePostData()])->assertStatus(200);
    $this->assertPOSTError($url, WheelOfJackpotsValidator::message('valid_wheel_alias'), ['alias' => 'invalid alias']);
    $this->assertPOSTError($url, 'The alias must be a string', ['alias' => '']);

    $this->assertPOSTError($url, BrandValidator::message('valid_brand'), ['brand' => 'invalid brand']);
    $this->assertPOSTError($url, 'The brand must be a string', ['brand' => '']);
    $invalid = array_diff(array_column(Brands::cases(), 'value'), WheelOfJackpot::getConfig('supported_on'));
    if (count($invalid) > 0) {
        $this->assertPOSTError($url, BrandValidator::message('supported_brand'), ['brand' => $invalid[0]]);
    }

    $this->assertPOSTError($url, CurrencyValidator::message('iso_currency'), ['currency' => 'invalid currency']);
    $this->assertPOSTError($url, 'The currency must be a string', ['currency' => '']);

    $this->assertPOSTError($url, 'The curr_amount must be a numeric', ['curr_amount' => 'aaa']);
    $this->assertPOSTError($url, 'The curr_amount must be a numeric', ['curr_amount' => '']);
    $this->assertPOSTError($url, 'The curr_amount must be at least 0', ['curr_amount' => -1]);

    $this->assertPOSTError($url, 'The prev_amount must be a numeric', ['prev_amount' => 'aaa']);
    $this->assertPOSTError($url, 'The prev_amount must be at least 0', ['prev_amount' => -1]);
});

it('/api/woj/wheels.json - get wheels', function () {
    $this->seed(Seeder::class);

    $request    = WheelOfJackpotsGetRequest::create($this->makeGetURL('/api/woj/wheels.json'));
    $controller = new WheelOfJackpotsController(new WheelOfJackpotsService());
    $response   = $controller->index($request);
    expect($response)
        ->and($response->getContent())->toContain('"brand":"' . WheelOfJackpot::getConfig('supported_on')[0] . '"')
        ->and($response->getContent())->toContain('"alias":"MEGA"')
        ->and($response->getContent())->toContain('"currency":"EUR"')
        ->and($response->getContent())->toContain('"created_at":')
        ->and($response->getContent())->toContain('"curr_amount":')
        ->and($response->getContent())->toContain('"prev_amount":')
        ->and($response->getContent())->toContain('"image_url":')
        ->and($response->getContent())->toContain('"currency_symbol":')
        ->and($response->getStatusCode())->toBe(ApiResponse::success([])->getStatusCode());
});

it('/api/woj/wheels.json - test GET validation', function () {
    $this->seed(Seeder::class);

    $url = '/api/woj/wheels.json';
    $this->getJson($this->makeGetURL($url))->assertStatus(200);

    $this->assertGETError($url, WheelOfJackpotsValidator::message('valid_wheel_alias'), ['alias' => 'invalid alias']);

    $this->assertGETError($url, BrandValidator::message('valid_brand'), ['brand' => 'invalid brand']);
    $this->assertGETError($url, 'The brand must be a string', ['brand' => '']);
    $this->assertGETError($url, BrandValidator::message('supported_brand'), ['brand' => Brands::DBET->value]);

    $this->assertGETError($url, CurrencyValidator::message('iso_currency'), ['currency' => 'invalid currency']);
    $this->assertGETError($url, 'The currency must be a string', ['currency' => '']);
});

it('Wheel of Jackpots - Auto-expire of objects', function () {
    $this->seed(Seeder::class);
    expect(WheelOfJackpot::all()->count())->toBe(4);

    WheelOfJackpot::query()
        ->where('alias', WheelOfJackpotAliases::MINI->value)
        ->update(['created_at' => Constants::formatTimestamp(WheelOfJackpot::getConfig('expiry_time') - 10)]);

    $service = new WheelOfJackpotsService();
    $service->deleteOldJackpotData();

    expect(WheelOfJackpot::all()->count())->toBe(3);
});

it('returns wheels', function () {
    $filters = ['alias' => 'MEGA', 'currency' => 'EUR', 'brand' => 'mrvegas'];
    $this->service->shouldReceive('getData')->with($filters)->andReturn(['foo']);
    $request = WheelOfJackpotsGetRequest::create('/woj/wheels.json?' . http_build_query($filters));
    $response = $this->controller->index($request);

    $expected = ApiResponse::success(['foo']);
    expect($response)->toBeInstanceOf(JsonResponse::class)
        ->and($response->getContent())->toEqual($expected->getContent())
        ->and($response->getStatusCode())->toBe($expected->getStatusCode());
});

it('handles index exceptions', function () {
    $this->service->shouldReceive('getData')->andThrow(new Exception('nope'));
    $request = WheelOfJackpotsGetRequest::create('/woj/wheels.json');
    $response = $this->controller->index($request);

    $expected = ApiResponse::error('nope', 400);
    expect($response->getContent())->toEqual($expected->getContent())
        ->and($response->getStatusCode())->toBe($expected->getStatusCode());
});

it('inserts wheels', function () {
    $data = ['foo'];
    $this->service->shouldReceive('processJackpotData')->with($data)->once();
    $request = WheelOfJackpotsPOSTRequest::create('/woj/wheels', 'POST', ['data' => $data]);
    $response = $this->controller->insertWheels($request);

    $expected = ApiResponse::success(['message' => WheelOfJackpotsController::SUCCESS_RESPONSE]);
    expect($response->getContent())->toEqual($expected->getContent())
        ->and($response->getStatusCode())->toBe($expected->getStatusCode());
});

it('handles insert exceptions', function () {
    $this->service->shouldReceive('processJackpotData')->andThrow(new Exception('bad'));
    $request = WheelOfJackpotsPOSTRequest::create('/woj/wheels', 'POST', ['data' => []]);
    $response = $this->controller->insertWheels($request);

    $expected = ApiResponse::error('bad');
    expect($response->getContent())->toEqual($expected->getContent())
        ->and($response->getStatusCode())->toBe($expected->getStatusCode());
});

it('runHealthCheck succeeds', function () {
    app()->instance(
        WheelOfJackpotsServiceInterface::class,
        Mockery::mock(WheelOfJackpotsServiceInterface::class)
            ->shouldReceive('getData')->andReturn([])->getMock()
    );

    $error = WheelOfJackpotsController::runHealthCheck();
    expect($error)->toBeNull();
});

it('runHealthCheck reports error', function () {

    app()->instance(
        WheelOfJackpotsServiceInterface::class,
        Mockery::mock(WheelOfJackpotsServiceInterface::class)
            ->shouldReceive('getData')->andThrow(new Exception('fail'))->getMock()
    );

    $error = WheelOfJackpotsController::runHealthCheck();
    expect($error)->toBe('Error fetching data via '.WheelOfJackpotsController::GET_URI);
});
