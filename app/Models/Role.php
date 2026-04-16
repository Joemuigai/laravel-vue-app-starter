<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\HasActivityLog;
use App\Models\Concerns\HasBlameable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Permission\Models\Role as SpatieRole;

final class Role extends SpatieRole
{
    use HasActivityLog;
    use HasBlameable;
    use HasUuids;
    use SoftDeletes;

    /**
     * The system roles that cannot be deleted.
     *
     * @var array<int, string>
     */
    public const array SYSTEM_ROLES = [
        'super-admin',
        'admin',
        'user',
    ];

    /**
     * Delete the model from the database.
     *
     * @throws \Exception
     */
    public function delete(): ?bool
    {
        if (in_array($this->name, self::SYSTEM_ROLES, true)) {
            throw new \Exception("System role [{$this->name}] cannot be deleted.");
        }

        if ($this->users()->exists()) {
            throw new \Exception("Role [{$this->name}] cannot be deleted because it is assigned to users.");
        }

        return (bool) parent::delete();
    }
}
