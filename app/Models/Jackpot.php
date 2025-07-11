<?php

namespace App\Models;

use App\Contracts\Constants;
use App\Contracts\Model\HealthCheck;
use App\Traits\Configurable;
use App\Traits\HealthCheckHelper;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;
use NumberFormatter;

/**
 * Class Jackpot
 * @package App\Models
 *
 * @property int $id
 * @property string $brand_name
 * @property int $micro_jps_id
 * @property string $game_name
 * @property string $game_id
 * @property int $amount
 * @property string $currency
 * @property string $network
 * @property string $jurisdiction
 * @property string $game_img_url
 * @property string|\DateTime|null $created_at
 * @property string|\DateTime|null $updated_at
 */
class Jackpot extends Model implements HealthCheck
{
	use HasFactory;
    use HealthCheckHelper;
    use Configurable;

	/**
	 * The attributes that are mass assignable.
	 *
	 * @var array
	 */
	protected $fillable = [
		'brand_name',
        'micro_jps_id',
		'game_img_url',
		'game_name',
		'game_id',
		'amount',
		'currency',
		'network',
		'jurisdiction',
        'created_at',
        'updated_at'
	];

    /**
     * @return string
     */
    public function getC2ImageUrl(): string
    {
        return (!empty($this->game_img_url)) ? str_replace('_c.', '_c2.', $this->game_img_url) : '';
    }

    /**
     * @return int
     */
    public function getJackpotAmount(): int
    {
        return $this->amount / 100;
    }

    /**
     * @return string
     */
    public function getCurrencySymbol(): string
    {
        if (empty($this->currency)) return '';

        $format = new NumberFormatter('en-US@currency=' . strtoupper($this->currency), NumberFormatter::CURRENCY);
        return $format->getSymbol(NumberFormatter::CURRENCY_SYMBOL);
    }

    /**
     * @return string
     */
    public function getUniqueHash(): string
    {
        return md5(implode('.', [
            $this->brand_name   ?? '-',
            $this->game_name    ?? '-',
            $this->game_img_url ?? '-',
            $this->game_id      ?? '-',
            $this->network      ?? '-',
            $this->jurisdiction ?? '-',
            $this->currency     ?? '-'
        ]));
    }

    /**
     * @see HealthCheck::runHealthCheck()
     * @return string|null
     */
    public static function runHealthCheck(): ?string
    {
        if (!static::hasRecords()) return static::class . ' does not have any records';
        try {
            if (!static::hasUpdatedRecordsSince(new \DateTime('-6 hour'))) {
                return static::class . ' did not update any records in the past 6 hours';
            }
        } catch (\Exception $e) {
            Log::error($e->getMessage());
        }

        // Check if we're clearing old data
        // Add 1 hour buffer not to fire false positives
        $cutoff = Constants::formatTimestamp(self::getConfig('expiry_time') - 3600);
        if (self::query()->where('created_at', '<', $cutoff)->count() > 0) {
            return self::class . ' data is not being removed after it has expired';
        }

        return null;
    }

    /**
     * If an object exists that matches criteria in $search update
     * it, else create a new one.
     *
     * @param array $search
     * @param array $data
     * @return Jackpot
     */
    public static function updateOrInsert(array $search, array $data): Jackpot
    {
        $query = static::query();
        foreach ($search as $field => $value) $query->where($field, $value);
        $obj = $query->first();

        if (!$obj) $obj = new static();
        $obj->fill($data)->save();

        return $obj;
    }
}
