<?php

namespace Tests;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;

/**
 * Class REST
 * @namespace Tests
 *
 * This class adds basic REST test functionality that is also
 * business logic aware
 */
class REST extends TestCase
{
    use RefreshDatabase;

    /**
     * Mock a response from a controller
     *
     * @param string $requestClass
     * @param array $data
     * @param Controller $controller
     * @param string $function
     * @return Response
     */
    function mockResponse (
        Request $request,
        string $requestClass,
        Controller $controller,
        string $function = 'post'
    ): Response {
        return $controller->$function($requestClass::createFromBase($request));
    }

    /**
     * @param Response $test
     * @param Response $expected
     * @return void
     */
    function assertResponseIs(Response $test, Response $expected): void
    {
        expect($test)
            ->toBeInstanceOf($expected::class)
            ->and($test->getContent())->toEqual($expected->getContent())
            ->and($test->getStatusCode())->toEqual($expected->getStatusCode());
    }

    /**
     * @param string $url
     * @param string $error
     * @param array $test_data
     * @return void
     * @throws \Throwable
     */
    function assertPOSTError(string $url, string $error, array $test_data = []): void
    {
        $response = $this
            ->withToken($this->token)
            ->postJson($url, ['data' => $this->makePostData($test_data)]);

        expect($response)
            ->assertStatus(422)
            ->and($response->decodeResponseJson()['message'])
            ->toContain($error);
    }

    /**
     * @param string $url
     * @param string $error
     * @param array $test_data
     * @return void
     * @throws \Throwable
     */
    function assertGETError(string $url, string $error, array $test_data = []): void
    {
        $response = $this->getJson($this->makeGetUrl($url, $test_data));

        expect($response)
            ->assertStatus(422)
            ->and($response->decodeResponseJson()['message'])
            ->toContain($error);
    }

    /**
     * Get a random decimal number between 1 &
     * a 12-digit number with 2 decimal places (10 + 2)
     *
     * This is taken from the table schema of
     * WheelOfJackpots model
     *
     * @return float
     */
    function getRandomAmount(): float
    {
        return rand(1, 99999999999) / 100;
    }
}
