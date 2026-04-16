<?php

declare(strict_types=1);

namespace App\Models\Concerns;

use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

trait HasActivityLog
{
    use LogsActivity;

    /**
     * Set up activity log options.
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->logExcept($this->getBlockedAttributes());
    }

    /**
     * Get the attributes that should be blocked from logging.
     *
     * @return array<int, string>
     */
    protected function getBlockedAttributes(): array
    {
        return property_exists($this, 'hidden') ? (array) $this->hidden : [];
    }
}
