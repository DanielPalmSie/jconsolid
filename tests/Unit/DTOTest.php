<?php

use Tests\TestCase;
use Illuminate\Database\Eloquent\Model;
use App\DTO\RestObject;

uses(TestCase::class);

class TestModel extends Model {

    protected $fillable = ['test_field'];

    public function testFunc(): string
    {
        return '__value__';
    }
}

class TestDTO extends RestObject {

    protected array $exposed = [
        'test_field'            => 'test_field',
        'test_field_not_set'    => 'not_set',
        'func_call'             => 'testFunc',
        'non_existent_field'    => 'getNonExistentValue',
        'non_existent_func'     => 'getNonExistentFunction'
    ];

    public function __construct(TestModel $model) {
        parent::__construct($model);
    }
}

it('DTO: Construct', function () {
    $model  = new TestModel(['test_field' => '__value__']);
    $dto    = TestDTO::create($model);

    expect($dto)
        ->toBeInstanceOf(TestDTO::class)
        ->and($dto->getObj())->toBe($model)
        ->and($dto->expose())->toBe([
            'test_field'            => '__value__',
            'test_field_not_set'    => null,
            'func_call'             => '__value__',
            'non_existent_field'    => null,
            'non_existent_func'     => null
        ])
        ->and($dto->getExposedFields())->toBe([
            'test_field'            => 'test_field',
            'test_field_not_set'    => 'not_set',
            'func_call'             => 'testFunc',
            'non_existent_field'    => 'getNonExistentValue',
            'non_existent_func'     => 'getNonExistentFunction'
        ]);
});
