<?php

namespace App\Services;

use App\Contracts\Constants;
use App\Contracts\Service\WheelOfJackpotsServiceInterface;
use App\Enums\WheelOfJackpotAliases;
use App\Models\WheelOfJackpot;
use NumberFormatter;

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
            $format = new NumberFormatter('en-US@currency=' . strtoupper($filters['currency']), NumberFormatter::CURRENCY);
            $symbol = $format->getSymbol(NumberFormatter::CURRENCY_SYMBOL);

            $wheels = WheelOfJackpot::query()
                ->where('currency', '=', $filters['currency'])
                ->where('brand', '=', $filters['brand'])
                ->where('alias', '=', $filters['alias'])
                ->orderByDesc('created_at')
                ->limit(1)
                ->get()
                ->toArray();

            foreach ($wheels as $i => $wheel) {
                $wheels[$i]['curr_amount']      = number_format($wheel['curr_amount'] / 100, 2);
                $wheels[$i]['prev_amount']      = number_format($wheel['prev_amount'] / 100, 2);
                $wheels[$i]['currency_symbol']  = $symbol;
            }

            return $wheels;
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
        try {
            $this->deleteOldJackpotData();
        } catch (\Exception $e) {
            error_log($e->getMessage());
        }

        /** @var array $item */
        foreach ($items as $item) {
            $wheel = new WheelOfJackpot();
            $wheel->currency    = $item['currency'];
            $wheel->brand       = $item['brand'];
            $wheel->alias       = $item['alias'];
            $wheel->prev_amount = $item['prev_amount'] ?? 0;
            $wheel->curr_amount = $item['curr_amount'];
            $wheel->image_url   = $item['image_url'] ?? null;
            $wheel->save();
        }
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
}
