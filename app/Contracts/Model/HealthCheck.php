<?php

namespace App\Contracts\Model;

use App\Http\Controllers\StatusController;

/**
 * All models that implement this interface
 * will be checked when performing health checks
 *
 * @see StatusController::test_models()
 */
interface HealthCheck {

    /**
     * Perform the necessary health checks on this
     * model and if there is an error, return it
     * as a string
     *
     * @return string|null
     */
    public static function runHealthCheck(): ?string;
}
