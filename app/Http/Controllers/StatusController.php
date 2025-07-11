<?php

namespace App\Http\Controllers;

use App\Contracts\Model\HealthCheck as ModelHealthCheck;
use App\Contracts\Controller\HealthCheck as ControllerHealthCheck;
use App\Http\Responses\ApiResponse;
use App\Services\FileExistsService;
use HaydenPierce\ClassFinder\ClassFinder;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Exception;
use Illuminate\Support\Facades\Schema;
use Illuminate\Http\JsonResponse;

/**
 * Class StatusController
 * @package App\Http\Controllers
 *
 * A controller that checks the health of the app
 */
class StatusController extends Controller {

    /**
     * @return JsonResponse
     */
	public function index(): JsonResponse
    {
        foreach (get_class_methods($this) as $method) {
            if (!str_starts_with($method, 'test_')) continue;
            if ($error = $this->$method()) return ApiResponse::error($error);
        }

        return ApiResponse::success(['status' => 'ok']);
    }

    protected function test_controllers(): ?string
    {
        try {
            foreach (ClassFinder::getClassesInNamespace('App\Http\Controllers') as $controller) {
                $reflection = new \ReflectionClass($controller);
                if ($reflection->implementsInterface(ControllerHealthCheck::class)) {
                    /** @var ControllerHealthCheck $controller */
                    if ($error = $controller::runHealthCheck()) return $error;
                }
            }
        } catch (Exception $e) {
            return $e->getMessage();
        }

        return null;
    }

    /**
     * Tests all the models inside the namespace App\Model
     * that implement the interface HealthCheck
     *
     * @see HealthCheck
     *
     * @runnable
     * @return string|null
     */
    protected function test_models(): ?string
    {
        try {
            foreach (ClassFinder::getClassesInNamespace('App\Models') as $model) {
                $reflection = new \ReflectionClass($model);
                if ($reflection->implementsInterface(ModelHealthCheck::class)) {
                    /** @var ModelHealthCheck $model */
                    if ($error = $model::runHealthCheck()) return $error;
                }
            }
        } catch (Exception $e) {
            return $e->getMessage();
        }

        return null;
    }

    /**
     * Tests basic SQL functionality
     *
     * @runnable
     * @return string|null
     */
    protected function test_db(): ?string
    {
        // Test DB connection
        try {
            DB::connection()->getPdo();
        } catch (Exception $e) {
            return $e->getMessage();
        }

        if (!DB::connection()->getDatabaseName()) return 'Could not find the database to connect to';

        try {
            $tables = DB::connection()->select('SHOW TABLES');
            if (count($tables) < 2) return 'Database is missing tables. Did you run artisan migrate?';
        } catch (Exception $e) {
            return $e->getMessage();
        }

        // Test basic SQL functions
        try {
            $table = 'test_tmp_table';

            Schema::dropIfExists($table);

            Schema::create($table, function (Blueprint $table) {
                $table->integer('id')->autoIncrement();
            });

            DB::table($table)->insert(['id' => '1']);
            if (DB::table($table)->select(['*'])->value('id') != 1) return 'Error performing select queries';

            DB::table($table)->delete();
            if (DB::table($table)->count(['*']) > 0) return 'Error performing delete queries';

            Schema::dropIfExists($table);
        } catch (\InvalidArgumentException $e) {
            return $e->getMessage();
        }

        return null;
    }

    /**
     * @return string|null
     */
    private function test_download_files(): ?string
    {
        if (!FileExistsService::existsRemotely('https://placehold.co/600x400')) {
            return 'Service cannot download files from the internet';
        }

        return null;
    }
}
