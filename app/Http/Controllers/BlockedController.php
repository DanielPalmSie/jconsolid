<?php

namespace App\Http\Controllers;

use App\Http\Responses\ApiResponse;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

/**
 * Class BlockedController
 * @package App\Http\Controllers
 *
 * A simple controller to map URLs that are blocked to
 */
class BlockedController extends Controller {

    /**
     * @return JsonResponse
     */
	public function index(): JsonResponse
    {
        return ApiResponse::error('URL not accessible', Response::HTTP_FORBIDDEN);
    }
}
