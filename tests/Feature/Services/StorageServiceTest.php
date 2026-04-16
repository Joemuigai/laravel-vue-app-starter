<?php

declare(strict_types=1);

use App\Services\StorageService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function (): void {
    Storage::fake('local');
});

it('can store a file', function (): void {
    $file = UploadedFile::fake()->create('document.pdf', 100);
    $path = 'test/document.pdf';

    $storedPath = app(StorageService::class)->put($file, $path);

    expect($storedPath)->toBe($path);
    expect(Storage::disk('local')->exists($path))->toBeTrue();
});

it('can optimize and store an image as webp', function (): void {
    $file = UploadedFile::fake()->image('avatar.jpg');
    $path = 'avatars/user.jpg';
    $expectedPath = 'avatars/user.webp';

    $storedPath = app(StorageService::class)->optimizeAndPut($file, $path);

    expect($storedPath)->toBe($expectedPath);
    expect(Storage::disk('local')->exists($expectedPath))->toBeTrue();
});

it('can delete a file', function (): void {
    Storage::disk('local')->put('to_delete.txt', 'content');

    $result = app(StorageService::class)->delete('to_delete.txt');

    expect($result)->toBeTrue();
    expect(Storage::disk('local')->exists('to_delete.txt'))->toBeFalse();
});

it('can generate a url', function (): void {
    $path = 'file.txt';

    $url = app(StorageService::class)->url($path);

    expect($url)->toContain('file.txt');
});
