<?php

namespace App\Models;

use App\Contracts\Constants;
use App\Contracts\Model\HealthCheck;
use App\Traits\Configurable;
use App\Traits\HealthCheckHelper;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;

/**
 * Class WheelOfJackpot
 * @package App\Models
 *
 * Model class for the WheelOfJackpot object
 *
 * @property string $currency
 * @property string $alias
 * @property string $brand
 * @property float $prev_amount // cents
 * @property float $curr_amount // cents
 * @property string $image_url
 * @property string $created_at
 */
class WheelOfJackpot extends Model implements HealthCheck
{
	use HasFactory;
    use HealthCheckHelper;
    use Configurable;

    const TABLE_NAME        = 'jackpot_wheels';
    const UPDATED_AT        = null; // Disable updated_at we never update these records, only insert new ones

    protected $table = self::TABLE_NAME;

	/**
	 * The attributes that are mass assignable.
	 *
	 * @var array
	 */
	protected $guarded = [
		'currency',
		'alias',
        'brand',
		'prev_amount',
		'curr_amount',
		'image_url'
	];

    /**
     * @see HealthCheck::runHealthCheck()
     * @return string|null
     */
    public static function runHealthCheck(): ?string
    {
        if (!static::hasRecords()) return static::class . ' does not have any records';

        try {
            if (!static::hasNewRecordsSince(new \DateTime('-1 hour'))) {
                return static::class . ' did not create new records in the past hour';
            }
        } catch (\Exception $e) {
            Log::error($e->getMessage());
        }

        // Check if we're clearing old data
        // Add 1 day buffer not to fire false positives
        $cutoff = Constants::formatTimestamp(self::getConfig('expiry_time') - 86400);
        if (self::query()->where('created_at', '<', $cutoff)->count() > 0) {
            return self::class . ' data is not being removed after it has expired';
        }

        return null;
    }
}
