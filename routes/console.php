<?php

declare(strict_types=1);

use App\Actions\ArchiveActivityLogs;
use Illuminate\Support\Facades\Schedule;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

Schedule::command('backup:clean')->daily()->at('01:00');
Schedule::command('backup:run')->daily()->at('01:30');

Schedule::command('backup:run --only-db --filename-suffix=-snapshot')
    ->everyFifteenMinutes()
    ->onSuccess(function (): void {
        $disk = config('backup.backup.destination.disks')[0] ?? 'b2';
        $appName = config('backup.backup.name');

        $files = collect(Storage::disk($disk)->files($appName))
            ->filter(fn (string $file): bool => Str::endsWith($file, '-snapshot.zip'))
            ->sortByDesc(fn (string $file): int => Storage::disk($disk)->lastModified($file))
            ->values();

        if ($files->count() > 3) {
            Storage::disk($disk)->delete($files->slice(3)->toArray());
        }
    });

Schedule::command('backup:monitor')->daily()->at('03:00');

Schedule::call(fn (ArchiveActivityLogs $action) => $action->handle(60))
    ->weekly()
    ->at('02:00')
    ->description('Archive activity logs older than 60 days to B2 and prune database');
