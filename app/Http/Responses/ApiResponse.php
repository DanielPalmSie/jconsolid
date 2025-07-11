<?php


namespace App\Http\Responses;

use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class ApiResponse
{
	/**
	 * Generate a JSON response for the jackpot data.
	 *
	 * @param array $jackpots
	 * @return JsonResponse
	 */
	public static function success(array $jackpots): JsonResponse
	{
		return response()->json([
			'status' => 'success',
			'data' => $jackpots,
		], Response::HTTP_OK);
	}


	/**
	 * Generate a JSON response for an error.
	 * 
	 * @param string $message
	 * @param int $status
	 * @return JsonResponse
	 */
	public static function error(string $message, int $status = 400): JsonResponse
	{
		return response()->json([
			'status' => 'error',
			'message' => $message,
		], $status);
	}
}
