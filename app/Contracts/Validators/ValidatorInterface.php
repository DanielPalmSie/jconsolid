<?php

namespace App\Contracts\Validators;

/**
 * Interface ValidatorInterface
 *
 * An interface that ensures validators in `App/Validators`
 * contain the required functions used by ValidationProvider
 * @see \App\Providers\ValidationProvider
 */
interface ValidatorInterface {

    /**
     * Get the error message by $key where
     * $key = the name of the validator function
     *
     * @param string $key
     * @return string
     */
    public static function message(string $key): string;

    /**
     * Get an array of all validators function this provider supports
     *
     * @return array
     */
    public static function validators(): array;
}
