<?php

use Illuminate\Support\Facades\Route;

/**
 * Api end-points that are used by backend stuff will be put here (e.g. backoffice)
 * The routes in this file are already protected by a middleware @see \Immensegroup\MicroservicesCommon\Http\Middleware\ServiceAuthMiddleware
 * There is a prefix for these routes: /admin/api
 */

Route::prefix('/v1')->group(function () {

    /*Route::controller(Controller::class)->prefix('/route-prefix')->group(function () {
        Route::get('/', 'index');
    });*/

});
