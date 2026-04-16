<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\HasActivityLog;
use App\Models\Concerns\HasBlameable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Spatie\Permission\Models\Permission as SpatiePermission;

final class Permission extends SpatiePermission
{
    use HasActivityLog;
    use HasBlameable;
    use HasUuids;
}
