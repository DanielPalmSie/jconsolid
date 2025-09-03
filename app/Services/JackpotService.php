<?php

namespace App\Services;

use App\Contracts\Constants;
use App\Contracts\Service\JackpotServiceInterface;
use App\DTO\JackpotDTO;
use App\Models\Jackpot;
use Illuminate\Support\Collection;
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
        $query = Jackpot::query()->orderByDesc('amount')->orderByDesc('updated_at');

        foreach ($filters as $field => $value) if (!empty($value)) $query->where($field, $value);

        $data   = [];
        $hashes = [];

        /** @var Jackpot $jackpot */
        foreach ($query->get() as $jackpot) {
            $hash = $jackpot->getUniqueHash();

            if (in_array($hash, $hashes)) continue;
            $hashes[] = $hash;

            $dto = JackpotDTO::create($jackpot);
            if ($dto->canExpose($filters)) $data[] = $dto->expose();

            if (count($data) >= $limit) break;
        }

        return $data;
    }


	public function aggregateJackpotData(array $data): void
	{
        collect($data)
            ->map(function (array $jackpot) {
                return $this->sanitizeInput($jackpot);
            })
            ->chunk(Jackpot::getConfig('insert_chunk') ?: 100)
            ->each(function (Collection $chunk) {
                Jackpot::upsert($chunk->toArray(), ['micro_jps_id', 'brand_name']);
            });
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

    /**
     * @param array $item
     * @return array
     */
    private function sanitizeInput(array $item): array
    {
        return [
            'brand_name'    =>  empty($item['brand_name'])      ? null  : $item['brand_name'],
            'micro_jps_id'  =>  empty($item['micro_jps_id'])    ? 0     : (int) $item['micro_jps_id'],
            'game_img_url'  =>  empty($item['game_img_url'])    ? null  : $item['game_img_url'],
            'game_name'     =>  empty($item['game_name'])       ? null  : $item['game_name'],
            'amount'        =>  empty($item['amount'])          ? 0     : (int) $item['amount'],
            'currency'      =>  empty($item['currency'])        ? null  : $item['currency'],
            'network'       =>  empty($item['network'])         ? null  : $item['network'],
            'game_id'       =>  empty($item['game_id'])         ? null  : $item['game_id'],
            'jurisdiction'  => empty($item['jurisdiction'])     ? null  : $item['jurisdiction']
        ];
    }
}
