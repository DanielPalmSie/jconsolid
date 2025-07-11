<?php

namespace App\Traits;

use App\Contracts\Constants;

/**
 * Trait HealthCheckerHelper
 * @package App\Traits
 *
 * Adds some helper functions to use for health checks
 */
trait HealthCheckHelper {

    /**
     * Checks if there have been new records added since $time
     *
     * @param \DateTime $time
     * @param string $field
     * @return bool
     */
    public static function hasNewRecordsSince(\DateTime $time, string $field = 'created_at'): bool
    {
        return self::query()
                ->where($field, '>', $time->format(Constants::DB_DATE_FORMAT))
                ->count() > 0;
    }

    /**
     * Checks if there have been record updates since $time
     *
     * @param \DateTime $time
     * @param string $field
     * @return bool
     */
    public static function hasUpdatedRecordsSince(\DateTime $time, string $field = 'updated_at'): bool
    {
        return self::query()
                ->where($field, '>', $time->format(Constants::DB_DATE_FORMAT))
                ->count() > 0;
    }

    /**
     * Checks if this model has records
     *
     * @return bool
     */
    public static function hasRecords(): bool
    {
        return self::query()->count() > 0;
    }
}
