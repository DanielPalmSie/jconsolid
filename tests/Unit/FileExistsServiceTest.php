<?php

use Tests\TestCase;
use App\Services\FileExistsService;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(TestCase::class, RefreshDatabase::class);

// Because FileExistsService::isInStorage() uses storage_path(...)
// we must create storage/file.test (not storage/app/file.test)
beforeEach(function () {
    @mkdir(storage_path(), 0777, true);
    file_put_contents(storage_path('file.test'), 'ok');

    // If your service checks resources/, ensure this tiny fixture exists too
    if (! file_exists(resource_path('file.test'))) {
        @mkdir(resource_path(), 0777, true);
        file_put_contents(resource_path('file.test'), 'ok');
    }
});

it('File Exists Service', function () {
    expect(FileExistsService::existsRemotely('https://placehold.co/10x10'))->toBeTrue()
        ->and(FileExistsService::existsRemotely('https://placehold.co/no-exist.png', true))->toBeFalse()
        ->and(FileExistsService::getFileResponseCode('https://placehold.co/no-exist.png'))->toBe(Response::HTTP_NOT_FOUND)
        ->and(FileExistsService::getFileResponseCode('https://placehold.co/10x10'))->toBe(Response::HTTP_OK)
        ->and(FileExistsService::isInStorage('file.test'))->toBeTrue()
        ->and(FileExistsService::isInResources('file.test'))->toBeTrue()
        ->and(FileExistsService::isInStorage('file.test.noexist'))->toBeFalse()
        ->and(FileExistsService::isInResources('file.test.noexist'))->toBeFalse();
});
