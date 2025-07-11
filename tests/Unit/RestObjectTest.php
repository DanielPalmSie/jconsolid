<?php

use App\DTO\RestObject;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Database\Eloquent\Model;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

beforeEach(function () {
    Artisan::call('migrate');
});

class DummyModel extends Model {
    protected $fillable = ['attr'];
    public bool $beforeCalled = false;

    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);
        $this->fill($attributes);
    }

    public function hasAttribute($key): bool
    {
        return array_key_exists($key, $this->attributes);
    }

    public function getMethodValue(): string
    {
        return strtoupper($this->attr);
    }

    public function beforeExpose(RestObject $obj): void
    {
        $this->beforeCalled = true;
    }

    public function afterExpose(RestObject $obj, array &$data): void
    {
        $data['after'] = 'done';
    }
}

class DummyRestObject extends RestObject {
    protected array $exposed = [
        'attr',
        'method' => 'getMethodValue',
        'missing' => 'nothing',
    ];
}

it('exposes object consistently', function () {
    $model = new DummyModel(['attr' => 'foo']);
    $dto = DummyRestObject::create($model);
    $result = $dto->expose();

    expect($model->beforeCalled)->toBeTrue()
        ->and($result['attr'])->toBe('foo')
        ->and($result['method'])->toBe('FOO')
        ->and($result['missing'])->toBeNull()
        ->and($result['after'])->toBe('done')
        ->and($dto->getObj())->toBe($model)
        ->and($dto->getExposedFields())->toBe([
            'attr',
            'method' => 'getMethodValue',
            'missing' => 'nothing',
        ]);
});
