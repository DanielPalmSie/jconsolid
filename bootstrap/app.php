<?php

use App\Enums\ErrorCode;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        //
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->renderable(function (NotFoundHttpException $e, $request) {

            Log::error('Not Found Exception: ' . $e->getMessage(), ['url' => $request->fullUrl()]);

            if ($request->is('*api/*')) {
                if ($e->getPrevious() instanceof ModelNotFoundException) {
                    $modelException = $e->getPrevious();
                    $modelName = class_basename($modelException->getModel());

                    return response()->json([
                        'message' => __(ErrorCode::MODEL_NOT_FOUND->value, ['model' => $modelName])
                    ], 404);
                }
            }
            return response()->json(['message' => $e->getMessage()], 500);
        });
    })->create();
