<?php

use Tests\TestCase;
use App\Providers\ValidationProvider;
use App\Contracts\Validators\ValidatorInterface;

beforeEach(function () {});

uses(TestCase::class);

// Example of bad validator
class EmptyValidator implements ValidatorInterface {
    public static function message(string $key): string { return ''; }
    public static function validators(): array { return []; }
}

class BadValidator implements ValidatorInterface {
    public static function message(string $key): string { return ''; }
    public static function validators(): array { return ['bad_method' => 'bad_method']; }
}

it("Confirm Validation Provider can load all Validators", function() {
    $app = $this->createApplication();
    $provider = new ValidationProvider($app);
    expect($provider->boot())->toBeNull();
});

it("Validation Provider will not load validators without validation array", function() {
    $app        = $this->createApplication();
    $provider   = new ValidationProvider($app);
    expect($provider->registerValidator(EmptyValidator::class))
        ->toBeNull()
        ->toThrow(Exception::class);
})->throws(Exception::class, "validators method in ". EmptyValidator::class ." must return an array of ['validation_rule' => 'function_to_call']");

it("Validation Provider will not load broken Validators", function() {
    $app        = $this->createApplication();
    $provider   = new ValidationProvider($app);
    expect($provider->registerValidator(BadValidator::class))
        ->toBeNull()
        ->toThrow(Exception::class);
})->throws(Exception::class, "bad_method method in ". BadValidator::class ." does not exist");

it("Validation Provider will not load non existent validators", function() {
    $app        = $this->createApplication();
    $provider   = new ValidationProvider($app);
    expect($provider->registerValidator('BadClass'))
        ->toBeNull()
        ->toThrow(ReflectionException::class);
})->throws(ReflectionException::class);
