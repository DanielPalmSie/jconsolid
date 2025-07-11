<?php

use App\Http\Controllers\StatusController;
use App\Http\Responses\ApiResponse;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

beforeEach(function () {
    Artisan::call('migrate');
});

afterEach(function () {
    Mockery::close();
});

it('index succeeds when all tests pass', function () {
    $controller = Mockery::mock(StatusController::class)->makePartial();
    $controller->shouldAllowMockingProtectedMethods();
    $controller->shouldReceive('test_controllers')->andReturnNull();
    $controller->shouldReceive('test_models')->andReturnNull();
    $controller->shouldReceive('test_db')->andReturnNull();

    $response = $controller->index();
    $expected = ApiResponse::success(['status' => 'ok']);
    expect($response->getContent())->toEqual($expected->getContent())
        ->and($response->getStatusCode())->toBe($expected->getStatusCode());
});

it('index returns error when sub test fails', function () {
    $controller = Mockery::mock(StatusController::class)->makePartial();
    $controller->shouldAllowMockingProtectedMethods();
    $controller->shouldReceive('test_controllers')->andReturn('fail');

    $response = $controller->index();
    $expected = ApiResponse::error('fail');
    expect($response->getContent())->toEqual($expected->getContent());
});


it('test_db handles error from connection', function () {
    DB::shouldReceive('connection')->andThrow(new Exception('db'));
    $method = new ReflectionMethod(StatusController::class, 'test_db');
    $method->setAccessible(true);
    $result = $method->invoke(new StatusController());
    expect($result)->toBe('db');
});

it('test_db succeeds', function () {

    $connection = Mockery::mock();
    $connection->shouldReceive('getPdo');
    $connection->shouldReceive('getDatabaseName')->andReturn('sqlite');
    $connection->shouldReceive('select')->andReturn([1, 2]);

    $schemaBuilder = Mockery::mock();
    $schemaBuilder->shouldReceive('dropIfExists');
    $schemaBuilder->shouldReceive('create');
    $connection->shouldReceive('getSchemaBuilder')->andReturn($schemaBuilder);

    DB::shouldReceive('connection')->andReturn($connection);

    $builder = Mockery::mock();
    $builder->shouldReceive('insert');
    $builder->shouldReceive('select')->andReturn($builder);
    $builder->shouldReceive('value')->andReturn(1);
    $builder->shouldReceive('delete');
    $builder->shouldReceive('count')->andReturn(0);
    DB::shouldReceive('table')->andReturn($builder);

    $method = new ReflectionMethod(StatusController::class, 'test_db');
    $method->setAccessible(true);
    $result = $method->invoke(new StatusController());

    expect($result)->toBeNull();
});
