<?php

declare(strict_types=1);

namespace App\Models\Concerns;

use Illuminate\Support\Facades\Auth;

trait HasBlameable
{
    /**
     * Boot the blameable trait for the model.
     */
    public static function bootHasBlameable(): void
    {
        static::creating(static function ($model): void {
            if (Auth::check() && ! $model->isDirty('created_by')) {
                $model->created_by = Auth::id();
            }
        });

        static::updating(static function ($model): void {
            if (Auth::check() && ! $model->isDirty('updated_by')) {
                $model->updated_by = Auth::id();
            }
        });

        static::deleting(static function ($model): void {
            if (Auth::check() && ! $model->isDirty('deleted_by') && method_exists($model, 'isForceDeleting') && ! $model->isForceDeleting()) {
                $model->deleted_by = Auth::id();
                $model->saveQuietly();
            }
        });
    }

    /**
     * Get the user who created the model.
     */
    public function creator(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class, 'created_by');
    }

    /**
     * Get the user who updated the model.
     */
    public function updater(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class, 'updated_by');
    }

    /**
     * Get the user who deleted the model.
     */
    public function deleter(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class, 'deleted_by');
    }
}
