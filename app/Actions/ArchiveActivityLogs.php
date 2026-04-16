<?php

declare(strict_types=1);

namespace App\Actions;

use App\Services\StorageService;
use Illuminate\Support\Facades\Log;
use RuntimeException;
use Spatie\Activitylog\Models\Activity;
use Throwable;

final readonly class ArchiveActivityLogs
{
    public function __construct(private StorageService $storage) {}

    /**
     * Archive activity logs older than specified days and upload to B2.
     *
     * @return int The number of records archived and deleted.
     *
     * @throws Throwable
     */
    public function handle(int $daysToKeep = 60): int
    {
        $cutoffDate = now()->subDays($daysToKeep);
        $count = Activity::where('created_at', '<', $cutoffDate)->count();

        if ($count === 0) {
            return 0;
        }

        $filename = 'archives/activity-logs/'.now()->format('Y/m/d')."_expire_{$daysToKeep}_days.json";

        try {
            $tempPath = tempnam(sys_get_temp_dir(), 'activity_log_');

            if (! $tempPath) {
                throw new RuntimeException('Could not create temporary file for archival.');
            }

            $handle = fopen($tempPath, 'w');

            if (! $handle) {
                throw new RuntimeException('Could not open temporary file for writing.');
            }

            fwrite($handle, "[\n");

            $first = true;
            Activity::where('created_at', '<', $cutoffDate)
                ->chunk(1000, function ($activities) use ($handle, &$first) {
                    /** @var Activity $activity */
                    foreach ($activities as $activity) {
                        if (! $first) {
                            fwrite($handle, ",\n");
                        }
                        fwrite($handle, $activity->toJson());
                        $first = false;
                    }
                });

            fwrite($handle, "\n]");
            fclose($handle);

            // Upload the archive to B2 (or the default storage disk configured for archives)
            // We use 'b2' explicitly as per production requirements
            $uploaded = $this->storage->putContent(
                file_get_contents($tempPath),
                $filename,
                'b2'
            );

            @unlink($tempPath);

            if (! $uploaded) {
                throw new RuntimeException("Failed to upload activity log archive to B2: {$filename}");
            }

            // Prune the database only after success
            return Activity::where('created_at', '<', $cutoffDate)->delete();

        } catch (Throwable $e) {
            Log::error('ArchiveActivityLogs failure', [
                'filename' => $filename,
                'exception' => $e->getMessage(),
            ]);

            throw $e;
        }
    }
}
