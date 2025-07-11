<?php

use App\Contracts\Service\JackpotServiceInterface;
use App\DTO\JackpotDTO;
use App\Enums\Brands;
use App\Http\Controllers\JackpotController;
use App\Http\Requests\JackpotGetRequest;
use App\Http\Requests\JackpotPostRequest;
use App\Models\Jackpot;
use App\Services\JackpotService;
use Database\Seeders\JackpotSeeder;
use Illuminate\Http\JsonResponse;
use App\Http\Responses\ApiResponse;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Tests\REST;
use App\Models\Client;
use App\Validators\BrandValidator;
use App\Validators\CurrencyValidator;
use Tests\Traits\JackpotsTestData;
use App\Contracts\Constants;

uses(REST::class, RefreshDatabase::class, JackpotsTestData::class);

beforeEach(function () {
    Artisan::call('migrate');

    $this->service      = Mockery::mock(JackpotServiceInterface::class);
    $this->controller   = Mockery::mock(new JackpotController($this->service));
    $this->request      = Mockery::mock(JackpotPOSTRequest::class);
    $this->token        = Client::factory()->create(['name' => 'test_client'])->createToken('test_token')->plainTextToken;
});

it('/api/jackpots/aggregate - insert jackpots', function () {
    $request    = JackpotPOSTRequest::create('/api/jackpots/aggregate', 'POST', ['data' => $this->makePostData()]);
    $controller = new JackpotController(new JackpotService());
    $response   = $controller->aggregate($request);
    $this->assertResponseIs($response, ApiResponse::success(['message' => JackpotController::SUCCESS_RESPONSE]));
});

it('/api/jackpots/aggregate - test POST validation', function () {
    $url = '/api/jackpots/aggregate';

    $this->withToken($this->token)->postJson($url, ['data' => $this->makePostData()])->assertStatus(200);
    $this->assertPOSTError($url, BrandValidator::message('valid_brand'), ['brand_name' => 'invalid brand']);
    $this->assertPOSTError($url, 'The brand_name must be a string', ['brand_name' => '']);
    $invalid = array_diff(array_column(Brands::cases(), 'value'), Jackpot::getConfig('supported_on'));
    if (count($invalid) > 0) {
        $this->assertPOSTError($url, BrandValidator::message('supported_brand'), ['brand_name' => $invalid[0]]);
    }

    $this->assertPOSTError($url, CurrencyValidator::message('iso_currency'), ['currency' => 'invalid currency']);
    $this->assertPOSTError($url, 'The currency is required', ['currency' => '']);

    $this->assertPOSTError($url, 'The amount must be a numeric', ['amount' => 'aaa']);
    $this->assertPOSTError($url, 'The amount must be a numeric', ['amount' => '']);
    $this->assertPOSTError($url, 'The amount must be at least 0', ['amount' => -1]);

    $strings = ['network', 'jurisdiction', 'game_img_url', 'game_name'];
    foreach ($strings as $string) {
        $this->assertPOSTError($url, "The {$string} is required", [$string => '']);
        $this->assertPOSTError($url, "The {$string} must be a string", [$string => 123]);
    }

    $this->assertPOSTError($url, 'The micro_jps_id is required', ['micro_jps_id' => '']);
    $this->assertPOSTError($url, 'The micro_jps_id must be an integer', ['micro_jps_id' => 'abc']);

});

it('/api/jackpots.json - get jackpots', function () {
    $this->seed(JackpotSeeder::class);

    $request    = JackpotGetRequest::create($this->makeGetURL('/api/jackpots.json'));
    $controller = new JackpotController(new JackpotService());
    $response   = $controller->index($request);
    $test       = expect($response)
        ->toBeInstanceOf(JsonResponse::class)
        ->and($response->getContent())->toContain('"brand_name":"' . Jackpot::getConfig('supported_on')[0] . '"')
        ->and($response->getContent())->toContain('"currency":"EUR"')
        ->and($response->getContent())->toContain('"currency_symbol":')
        ->and($response->getStatusCode())->toBe(ApiResponse::success([])->getStatusCode());

    foreach (JackpotDTO::create(new Jackpot())->getExposedFields() as $field => $value) {
        $test->and($response->getContent())->toContain($field);
    }
});

it('/api/jackpots.json - test GET validation', function () {
    $this->seed(JackpotSeeder::class);

    $url = '/api/jackpots.json';
    $this->getJson($this->makeGetURL($url))->assertStatus(200);

    $this->assertGETError($url, BrandValidator::message('valid_brand'), ['brand_name' => 'invalid brand']);
    $this->assertGETError($url, 'The brand_name must be a string', ['brand_name' => '']);

    $this->assertGETError($url, CurrencyValidator::message('iso_currency'), ['currency' => 'invalid currency']);
    $this->assertGETError($url, 'The currency must be a string', ['currency' => '']);
});

it('Jackpots - Auto-expire of objects', function () {
    $this->seed(JackpotSeeder::class);
    expect(Jackpot::all()->count())->toBe(2);

    // Update a jackpot to be expired
    Jackpot::query()->limit(1)
        ->update(['updated_at' => Constants::formatTimestamp(Jackpot::getConfig('expiry_time') - 10)]);

    $service = new JackpotService();
    $service->deleteOldJackpots();

    expect(Jackpot::all()->count())->toBe(1);
});

it('returns jackpot list', function () {
    $filters = ['currency' => 'EUR'];
    $this->service->shouldReceive('getJackpotData')->with($filters, 5)->andReturn(['foo']);
    $request  = JackpotGetRequest::create('/jackpots.json?currency=EUR&limit=5');
    $response = $this->controller->index($request);

    $expected = ApiResponse::success(['foo']);
    expect($response)->toBeInstanceOf(JsonResponse::class)
        ->and($response->getContent())->toEqual($expected->getContent())
        ->and($response->getStatusCode())->toBe($expected->getStatusCode());
});

it('aggregates jackpot data', function () {
    $data = ['bar'];
    $this->service->shouldReceive('aggregateJackpotData')->with($data)->once();
    $request  = JackpotPostRequest::create('/jackpots/aggregate', 'POST', ['data' => $data]);
    $response = $this->controller->aggregate($request);

    $expected = ApiResponse::success(['message' => JackpotController::SUCCESS_RESPONSE]);
    expect($response->getContent())->toEqual($expected->getContent())
        ->and($response->getStatusCode())->toBe($expected->getStatusCode());
});

it('handles aggregate exceptions', function () {
    $this->service->shouldReceive('aggregateJackpotData')->andThrow(new Exception('boom'));
    $request  = JackpotPostRequest::create('/jackpots/aggregate', 'POST', ['data' => []]);
    $response = $this->controller->aggregate($request);

    $expected = ApiResponse::error('boom');
    expect($response->getContent())->toEqual($expected->getContent())
        ->and($response->getStatusCode())->toBe($expected->getStatusCode());
});

it('runHealthCheck succeeds', function () {
    $service = Mockery::mock(JackpotServiceInterface::class)
        ->shouldReceive('getJackpotData')
        ->andReturn([])
        ->getMock();

    $error = JackpotController::runHealthCheck();

    expect($error)->toBeNull();
});
