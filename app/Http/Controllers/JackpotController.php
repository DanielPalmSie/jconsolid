<?php

namespace App\Http\Controllers;

use App\Contracts\Controller\HealthCheck;
use App\Contracts\Service\JackpotServiceInterface;
use App\Enums\Brands;
use App\Http\Requests\JackpotGetRequest;
use App\Http\Requests\JackpotPostRequest;
use App\Http\Responses\ApiResponse;
use App\Services\JackpotService;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class JackpotController extends Controller implements HealthCheck
{

    const GET_URI = '/jackpots.json';
    const SUCCESS_RESPONSE = 'Jackpot data inserted successfully.';

    /**
     * @var JackpotServiceInterface
     */
    private JackpotServiceInterface $jackpotService;

    public function __construct(JackpotServiceInterface $jackpotService)
    {
        $this->jackpotService = $jackpotService;
    }

    /**
     * Display a listing of the jackpots.
     *
     * @param JackpotGetRequest $request
     * @return JsonResponse
     */
    public function index(JackpotGetRequest $request): JsonResponse
    {
        $limit      = (int) $request->get('limit') ?: 10;
        $filters    = $request->only(['game_id', 'currency', 'network', 'brand_name', 'jurisdiction']);
        $data       = $this->jackpotService->getJackpotData($filters, $limit);
        return ApiResponse::success($data);
    }

    /**
     * Aggregate the jackpot data.
     *
     * @param JackpotPostRequest $request
     * @return JsonResponse
     */
    public function aggregate(JackpotPostRequest $request): JsonResponse
    {
        try {
            $data = $request->input('data');
            $this->jackpotService->aggregateJackpotData($data);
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
        $query      = ['currency' => 'EUR', 'brand' => Brands::MEGARICHES->value, 'limit' => 1];
        $request    = JackpotGetRequest::create(self::GET_URI . '?' . http_build_query($query));
        $controller = new self(new JackpotService());
        $response   = $controller->index($request);

        if ($response->getStatusCode() !== Response::HTTP_OK) return 'Error fetching data via ' . self::GET_URI;

        return null;
    }
}
