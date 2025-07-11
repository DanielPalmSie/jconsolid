<?php

use App\Http\Controllers\BlockedController;
use Symfony\Component\HttpFoundation\Response;
use Tests\TestCase;
use Illuminate\Http\JsonResponse;

uses(TestCase::class);

it('Blocked Home Page Access', function () {

    $controller = Mockery::mock(BlockedController::class);
    $json       = Mockery::mock(JsonResponse::class);

    $controller->shouldReceive('index')->once()->andReturn($json);
    $json->shouldReceive('getStatusCode')->once()->andReturn(Response::HTTP_FORBIDDEN);
    $json->shouldReceive('getContent')->once()->andReturn('URL not accessible');

    $result = $controller->index();
    expect($result)
        ->toBe($json)
        ->and($json->getStatusCode())->toBe(Response::HTTP_FORBIDDEN)
        ->and($json->getContent())->toBe('URL not accessible');

    $get = $this->getJson('/');
    expect($get)
        ->assertStatus(403)
        ->and($get->decodeResponseJson()['message'])
        ->toContain('URL not accessible');

    $post = $this->post('/');
    expect($post)
        ->assertStatus(403)
        ->and($post->decodeResponseJson()['message'])
        ->toContain('URL not accessible');

    $options = $this->options('/');
    expect($options)
        ->assertStatus(403)
        ->and($options->decodeResponseJson()['message'])
        ->toContain('URL not accessible');
});
