<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'display_name',
    ];

    public function users()
    {
        return $this->belongsToMany(User::class);
    }

    public function permissions()
    {
        return $this->belongsToMany(Permission::class);
    }

    /**
     * Check if role has a permission (or one of multiple permissions).
     */
    public function hasPermission(string|array $permissions): bool
    {
        $permissions = is_array($permissions) ? $permissions : explode(',', $permissions);

        foreach ($this->permissions as $permission) {
            if (in_array($permission->name, array_map('trim', $permissions), true)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Assign permission(s) to the role.
     */
    public function grantPermission(string|Permission $permission): void
    {
        if (is_string($permission)) {
            $permission = Permission::firstOrCreate(['name' => $permission]);
        }

        $this->permissions()->syncWithoutDetaching([$permission->id]);
    }
}
