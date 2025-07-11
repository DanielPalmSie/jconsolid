<?php

namespace App\Services;

use App\Contracts\Constants;
use App\Contracts\Service\JackpotServiceInterface;
use App\DTO\JackpotDTO;
use App\Models\Jackpot;
use Illuminate\Support\Facades\Date;
use Symfony\Component\HttpFoundation\Response;

/**
 * Class JackpotService
 * @package App\Services
 *
 * Service for managing jackpot data
 *
 */
class JackpotService implements JackpotServiceInterface
{
    /**
     * Load jackpot data filtered by $filters and $limit
     *
     * @param array $filters
     * @param int $limit
     * @return array
     */
	public function getJackpotData(array $filters = [], int $limit = 10): array
    {
        $query = Jackpot::query()
            ->orderByDesc('amount')
            ->orderByDesc('updated_at')
            ->limit(max($limit * 3, 10)); // Add a 300% buffer in-case we need have jackpots that need to be filtered out

        foreach ($filters as $field => $value) if (!empty($value)) $query->where($field, $value);

        $data   = [];
        $hashes = [];

        /** @var Jackpot $jackpot */
        foreach ($query->get() as $jackpot) {
            $try    = 3;
            $hash   = $jackpot->getUniqueHash();

            if (in_array($hash, $hashes) || empty($jackpot->getC2ImageUrl())) continue;

            $hashes[] = $hash;

            do {
                $code = FileExistsService::getFileResponseCode($jackpot->getC2ImageUrl());
                if ($code == Response::HTTP_TOO_MANY_REQUESTS) {
                    // Hit rate limits, sleep and try again
                    usleep(200000 * $try * 1.5);
                    $try++;
                } else if ($code == Response::HTTP_NOT_FOUND) {
                    // Image doesn't exist, just move on
                    break;
                } else if ($code > 199 && $code < 300) {
                    // Image exists, all good
                    $data[] = JackpotDTO::create($jackpot)->expose();
                    break;
                }
            } while ($try < 3);

            if (count($data) >= $limit) break;
        }

        return $data;
    }


	public function aggregateJackpotData(array $data): void
	{
        try {
            $this->deleteOldJackpots();
        } catch (\Exception $e) {
            error_log($e->getMessage());
        }

		foreach ($data as $item) {
			Jackpot::updateOrInsert(
				[
                    'micro_jps_id'  => $item['micro_jps_id'],
                    'brand_name'    => $item['brand_name'],
                ], $item
			);
		}
	}

    /**
     * Delete jackpot data that has expired
     *
     * @return void
     */
    public function deleteOldJackpots(): void
    {
        Jackpot::query()
            ->orWhere('updated_at', '<', Constants::formatTimestamp(Jackpot::getConfig('expiry_time')))
            ->orWhere('created_at', null)
            ->delete();
    }
}
