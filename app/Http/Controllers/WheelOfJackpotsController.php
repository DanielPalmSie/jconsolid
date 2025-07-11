<?php

namespace App\Http\Controllers;

use App\Contracts\Controller\HealthCheck;
use App\Contracts\Service\WheelOfJackpotsServiceInterface;
use App\Enums\Brands;
use App\Http\Requests\WheelOfJackpotsGetRequest;
use App\Http\Requests\WheelOfJackpotsPOSTRequest;
use App\Http\Responses\ApiResponse;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

/**
 * Class WheelOfJackpotsController
 * @package App\Http\Controllers
 *
 * REST API Controller for the wheel of jackpots
 */
class WheelOfJackpotsController extends Controller implements HealthCheck
{

    const SUCCESS_RESPONSE = 'Wheel of Jackpots data inserted successfully';
    const GET_URI = '/woj/wheels.json';

	/**
	 * @var WheelOfJackpotsServiceInterface
	 */
	private WheelOfJackpotsServiceInterface $service;

	public function __construct(WheelOfJackpotsServiceInterface $service)
	{
		$this->service = $service;
	}

	/**
	 * Display a listing of the jackpots.
     *
	 * @param WheelOfJackpotsGetRequest $request
	 * @return JsonResponse
	 */
    public function index(WheelOfJackpotsGetRequest $request): JsonResponse
    {
        try {
            $data = $this->service->getData(
                $request->only(['alias', 'currency', 'brand'])
            );

            return ApiResponse::success($data);

        } catch (\Exception $e) {
            return ApiResponse::error($e->getMessage(), Response::HTTP_BAD_REQUEST);
        }
    }


    /**
	 * Insert the Wheels of Jackpot Data
	 *
	 * @param WheelOfJackpotsPOSTRequest $request
	 * @return JsonResponse
	 */
	public function insertWheels(WheelOfJackpotsPOSTRequest $request): JsonResponse
	{
		try {
			$data = $request->input('data');
			$this->service->processJackpotData($data);
			return ApiResponse::success(['message' => self::SUCCESS_RESPONSE]);
		} catch (\Exception $e) {
			return ApiResponse::error($e->getMessage());
		}
	}

    /**
     * @see HealthCheck::runHealthCheck()
     * @return string|null
     */
    public static function runHealthCheck(): ?string
    {
        $query   = ['currency' => 'EUR', 'brand' => Brands::MRVEGAS->value];
        $request = WheelOfJackpotsGetRequest::create(
            self::GET_URI.'?'.http_build_query($query)
        );

        $service    = app(WheelOfJackpotsServiceInterface::class);
        $controller = new self($service);

        $response = $controller->index($request);

        return $response->getStatusCode() === Response::HTTP_OK
            ? null
            : 'Error fetching data via '.self::GET_URI;
    }

}
