<?php

namespace App\Traits;

/**
 * Trait Configurable
 * @package App\Traits
 *
 * Add helper functions to read & write model specific configs
 */
trait Configurable {

    public static function getConfig(string $key)
    {
        return config('models.' . static::class . '.' . $key);
    }

    /**
     * @param string $key
     * @param mixed $value
     * @return void
     */
    public static function setConfig(string $key, $value): void
    {
        config(['models.' . static::class . '.' . $key => $value]);
    }
}
