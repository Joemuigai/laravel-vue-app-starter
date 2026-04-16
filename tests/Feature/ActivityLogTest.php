<?php

declare(strict_types=1);

use App\Models\User;
use Spatie\Activitylog\Models\Activity;

it('logs user attribute changes', function (): void {
    $user = User::factory()->create([
        'name' => 'Original Name',
    ]);

    $user->update([
        'name' => 'Updated Name',
    ]);

    $activity = Activity::where('subject_id', $user->id)
        ->where('description', 'updated')
        ->first();

    expect($activity)->not->toBeNull()
        ->and($activity->properties['old']['name'])->toBe('Original Name')
        ->and($activity->properties['attributes']['name'])->toBe('Updated Name');
});

it('does not log sensitive attributes', function (): void {
    $user = User::factory()->create();

    $initialCount = Activity::count();

    $user->update([
        'password' => 'new-password',
    ]);

    // Since we ignore password and use dontSubmitEmptyLogs, count should not increase
    expect(Activity::count())->toBe($initialCount);
});
