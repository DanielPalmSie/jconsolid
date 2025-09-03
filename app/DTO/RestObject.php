<?php

namespace App\DTO;

use Illuminate\Database\Eloquent\Model;

/**
 * Class RestObject
 * @package App\DTO
 *
 * This class ensures all REST objects returned are consistent
 * between all controllers
 */
abstract class RestObject {

    private Model $obj;

    /**
     * Controls the properties of $obj that will be
     * exposed to the API
     *
     * @var array
     */
    protected array $exposed = [];

    public function __construct(Model $model)
    {
        $this->obj = $model;
    }

    public function getObj(): Model
    {
        return $this->obj;
    }

    /**
     * Override-able function to validate the object before exposing
     * Note: This does not get called automatically in any flow, it needs to be explicitly
     * implemented in the services
     *
     * @param array|null $filters
     * @return bool
     */
    public function canExpose(?array $filters = null): bool
    {
        return true;
    }

    /**
     * Convert this $obj to an array ready to be used as an API response
     * Calls $obj::beforeExpose & $obj::afterExpose if they exist on the model
     *
     * @return array
     */
    public function expose(): array
    {
        if (method_exists($this->obj, 'beforeExpose')) {
            $this->obj->beforeExpose($this);
        }

        $data = [];

        foreach ($this->exposed as $name => $field) {
            if (is_int($name)) {
                $name = $field;
            }

            if (method_exists($this->obj, $field)) {
                $data[$name] = $this->obj->{$field}();
            } elseif ($this->obj->hasAttribute($name)) {
                $data[$name] = $this->obj->getAttribute($field);
            } else {
                $data[$name] = null;
            }
        }

        if (method_exists($this->obj, 'afterExpose')) {
            $this->obj->afterExpose($this, $data);
        }

        return $data;
    }

    /**
     * @return array
     */
    public function getExposedFields(): array
    {
        return $this->exposed;
    }

    /**
     * Helper function for chaining calls
     *
     * @param Model $model
     * @return RestObject
     */
    public static function create(Model $model): RestObject
    {
        return new static($model);
    }
}
