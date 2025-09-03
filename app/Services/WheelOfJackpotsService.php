<?php

namespace App\Services;

use App\Contracts\Constants;
use App\Contracts\Service\WheelOfJackpotsServiceInterface;
use App\DTO\WheelOfJackpotDTO;
use App\Enums\WheelOfJackpotAliases;
use App\Models\WheelOfJackpot;
use Illuminate\Support\Collection;

/**
 * Class WheelOfJackpotsService
 * @package App\Services
 *
 * Service to handle data insertion and extraction of the WheelOfJackpots models
 */
class WheelOfJackpotsService implements WheelOfJackpotsServiceInterface
{
    /**
     * Get Wheel of Jackpots
     *
     * Note: The data here is already pre-validated via WheelOfJackpotsGETRequest
     * @see \App\Http\Requests\WheelOfJackpotsGETRequest
     *
     * @param array $filters
     * @return array|WheelOfJackpot[]
     */
    public function getData(array $filters = []): array
    {
        if (!empty($filters['alias'])) {
            $wheel = WheelOfJackpot::query()
                ->where([
                    'currency'  => $filters['currency'],
                    'brand'     => $filters['brand'],
                    'alias'     => $filters['alias']
                ])
                ->orderByDesc('created_at')
                ->first();

            return $wheel ? [WheelOfJackpotDTO::create($wheel)->expose()] : [];
        } else {
            $items = [];

            foreach (WheelOfJackpotAliases::cases() as $alias) {
                $filters['alias'] = $alias->value;
                $items = array_merge($items, $this->getData($filters));
            }

            return $items;
        }
    }


    /**
     * Process and insert array of wheels
     * Notes:
     * - This function also takes care of deleting old data
     * - The data here is already pre-validated via WheelOfJackpotsPOSTRequest
     *
     * @see \App\Http\Requests\WheelOfJackpotsPOSTRequest
     *
     * @param array $items
     * @return void
     */
    public function processJackpotData(array $items): void
    {
        collect($items)
            ->map(function (array $item) {
                return $this->sanitizeInput($item);
            })
            ->chunk(WheelOfJackpot::getConfig('insert_chunk') ?: 100)
            ->each(function (Collection $chunk) {
                WheelOfJackpot::insertOrIgnore($chunk->toArray());
            });
    }

    /**
     * Delete jackpot data that has expired
     *
     * @return void
     */
    public function deleteOldJackpotData(): void
    {
        WheelOfJackpot::query()->where(
            'created_at',
            '<',
            Constants::formatTimestamp(WheelOfJackpot::getConfig('expiry_time'))
        )->delete();
    }

    /**
     * @param array $item
     * @return array
     */
    private function sanitizeInput(array $item): array
    {
        return [
            'alias'         => empty($item['alias'])        ? null  : $item['alias'],
            'brand'         => empty($item['brand'])        ? null  : $item['brand'],
            'currency'      => empty($item['currency'])     ? null  : $item['currency'],
            'prev_amount'   => empty($item['prev_amount'])  ? 0     : (float) $item['prev_amount'],
            'curr_amount'   => empty($item['curr_amount'])  ? 0     : (float) $item['curr_amount'],
            'image_url'     => empty($item['image_url'])    ? null  : $item['image_url']
        ];
    }
}
