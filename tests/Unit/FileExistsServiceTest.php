<?php

use Tests\TestCase;
use App\Services\FileExistsService;
use Symfony\Component\HttpFoundation\Response;

uses(TestCase::class);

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
