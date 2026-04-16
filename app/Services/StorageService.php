<?php

declare(strict_types=1);

namespace App\Services;

use DateTimeInterface;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Spatie\Image\Image;
use Throwable;

final readonly class StorageService
{
    /**
     * Store raw content as a file on the given disk.
     */
    public function putContent(string $content, string $path, ?string $disk = null): bool
    {
        $disk ??= config('filesystems.default', 'local');

        try {
            return Storage::disk($disk)->put($path, $content, 'private');
        } catch (Throwable $e) {
            Log::error('StorageService putContent failure', [
                'path' => $path,
                'disk' => $disk,
                'exception' => $e->getMessage(),
            ]);

            return false;
        }
    }

    /**
     * Store a file on the given disk.
     *
     * @throws Throwable
     */
    public function put(UploadedFile $file, string $path, ?string $disk = null): string
    {
        $disk ??= config('filesystems.default', 'local');

        try {
            $directory = dirname($path);
            $filename = basename($path);

            $storedPath = Storage::disk($disk)->putFileAs(
                $directory === '.' ? '' : $directory,
                $file,
                $filename,
                'private'
            );

            if (! $storedPath) {
                throw new RuntimeException("Failed to store file at {$path} on disk {$disk}");
            }

            return $storedPath;
        } catch (Throwable $e) {
            Log::error('StorageService put failure', [
                'path' => $path,
                'disk' => $disk,
                'exception' => $e->getMessage(),
            ]);

            throw $e;
        }
    }

    /**
     * Optimize an image and store it on the given disk as WebP.
     *
     * @param  array{max_width?: int, max_height?: int, quality?: int}  $options
     *
     * @throws Throwable
     */
    public function optimizeAndPut(UploadedFile $file, string $path, array $options = [], ?string $disk = null): string
    {
        $disk ??= config('filesystems.default', 'local');

        // Ensure target filename ends with .webp for production-ready consistency
        $path = preg_replace('/\.[^.]+$/', '.webp', $path);

        try {
            $tempPath = tempnam(sys_get_temp_dir(), 'opt_');

            if (! $tempPath) {
                throw new RuntimeException('Could not create temporary file for image optimization.');
            }

            // Production-ready presets: WebP, resized to sane limits, 80% quality
            Image::load($file->getRealPath())
                ->width($options['max_width'] ?? 2000)
                ->height($options['max_height'] ?? 2000)
                ->quality($options['quality'] ?? 80)
                ->format('webp')
                ->save($tempPath);

            $result = Storage::disk($disk)->put($path, file_get_contents($tempPath), 'private');

            @unlink($tempPath);

            if (! $result) {
                throw new RuntimeException("Failed to store optimized image at {$path} on disk {$disk}");
            }

            return $path;
        } catch (Throwable $e) {
            Log::error('StorageService optimizeAndPut failure', [
                'path' => $path,
                'disk' => $disk,
                'exception' => $e->getMessage(),
            ]);

            throw $e;
        }
    }

    /**
     * Delete a file from the given disk.
     */
    public function delete(string $path, ?string $disk = null): bool
    {
        $disk ??= config('filesystems.default', 'local');

        try {
            return Storage::disk($disk)->delete($path);
        } catch (Throwable $e) {
            Log::error('StorageService delete failure', [
                'path' => $path,
                'disk' => $disk,
                'exception' => $e->getMessage(),
            ]);

            return false;
        }
    }

    /**
     * Get the public URL of a file.
     */
    public function url(string $path, ?string $disk = null): string
    {
        $disk ??= config('filesystems.default', 'local');

        /** @var \Illuminate\Filesystem\FilesystemAdapter $diskInstance */
        $diskInstance = Storage::disk($disk);

        return $diskInstance->url($path);
    }

    /**
     * Get a temporary URL for a file (required for B2/S3 private files).
     */
    public function temporaryUrl(string $path, DateTimeInterface $expiration, ?string $disk = null): string
    {
        $disk ??= config('filesystems.default', 'local');

        /** @var \Illuminate\Filesystem\FilesystemAdapter $diskInstance */
        $diskInstance = Storage::disk($disk);

        return $diskInstance->temporaryUrl($path, $expiration);
    }

    /**
     * Check if a file exists on the given disk.
     */
    public function exists(string $path, ?string $disk = null): bool
    {
        $disk ??= config('filesystems.default', 'local');

        return Storage::disk($disk)->exists($path);
    }
}
