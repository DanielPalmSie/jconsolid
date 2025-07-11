<?php

namespace App\Providers;

use App\Contracts\Validators\ValidatorInterface;
use HaydenPierce\ClassFinder\ClassFinder;
use Illuminate\Support\ServiceProvider;
use Exception;

/**
 * Class ValidatorProvider
 * @namespace App\Providers
 *
 * A provider class to load validators from the namespace App\Validators
 * @see \App\Validators
 */
class ValidationProvider extends ServiceProvider
{
    public function register() {}

    /**
     * Auto-magically load the custom validators within `App\Validators`
     * and make them available to FormRequest
     *
     * @see \Illuminate\Foundation\Http\FormRequest
     * @see ValidatorInterface
     *
     * @return void
     * @throws Exception
     */
    public function boot(): void
    {
        foreach (ClassFinder::getClassesInNamespace('App\Validators') as $class) {
            $this->registerValidator($class);
        }
    }

    /**
     * @param string $class
     * @return void
     * @throws \ReflectionException
     * @throws Exception
     */
    public function registerValidator(string $class): void
    {
        $reflection = new \ReflectionClass($class);
        if ($reflection->implementsInterface(ValidatorInterface::class)) {

            $obj = new $class();
            $validators = $obj->validators();

            if (!is_array($validators) || empty($validators)) {
                throw new Exception("validators method in $class must return an array of ['validation_rule' => 'function_to_call']");
            }

            foreach ($validators as $rule => $func) {
                if (!$reflection->hasMethod($func)) {
                    throw new Exception("$func method in $class does not exist");
                }

                $this->app['validator']->extend($rule, [$class, $func]);
            }
        }
    }
}
