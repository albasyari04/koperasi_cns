<?php

namespace App\Http\Traits;

use App\Models\Permission;
use App\Models\Role;

trait HasPermissions
{
    /**
     * Check if user has a specific permission
     *
     * @param string|Permission $permission
     * @return bool
     */
    public function hasPermission($permission): bool
    {
        if (is_string($permission)) {
            $permission = Permission::where('name', $permission)->first();
            if (!$permission) {
                return false;
            }
        }

        return $this->permissions()->where('name', $permission->name)->exists() ||
               $this->roles()->whereHas('permissions', function ($query) use ($permission) {
                   $query->where('name', $permission->name);
               })->exists();
    }

    /**
     * Check if user has any of the given permissions
     *
     * @param array $permissions
     * @return bool
     */
    public function hasAnyPermission(array $permissions): bool
    {
        foreach ($permissions as $permission) {
            if ($this->hasPermission($permission)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Check if user has all of the given permissions
     *
     * @param array $permissions
     * @return bool
     */
    public function hasAllPermissions(array $permissions): bool
    {
        foreach ($permissions as $permission) {
            if (!$this->hasPermission($permission)) {
                return false;
            }
        }

        return true;
    }

    /**
     * Check if user has a specific role
     *
     * @param string|Role $role
     * @return bool
     */
    public function hasRole($role): bool
    {
        if (is_string($role)) {
            return $this->roles()->where('name', $role)->exists();
        }

        return $this->roles->contains('id', $role->id);
    }

    /**
     * Check if user has any of the given roles
     *
     * @param array $roles
     * @return bool
     */
    public function hasAnyRole(array $roles): bool
    {
        foreach ($roles as $role) {
            if ($this->hasRole($role)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Check if user has all of the given roles
     *
     * @param array $roles
     * @return bool
     */
    public function hasAllRoles(array $roles): bool
    {
        foreach ($roles as $role) {
            if (!$this->hasRole($role)) {
                return false;
            }
        }

        return true;
    }

    /**
     * Assign permission to user
     *
     * @param string|Permission $permission
     * @return $this
     */
    public function givePermissionTo($permission)
    {
        if (is_string($permission)) {
            $permission = Permission::where('name', $permission)->firstOrFail();
        }

        $this->permissions()->syncWithoutDetaching([$permission->id]);

        return $this;
    }

    /**
     * Revoke permission from user
     *
     * @param string|Permission $permission
     * @return $this
     */
    public function revokePermissionTo($permission)
    {
        if (is_string($permission)) {
            $permission = Permission::where('name', $permission)->firstOrFail();
        }

        $this->permissions()->detach($permission->id);

        return $this;
    }

    /**
     * Assign role to user
     *
     * @param string|Role $role
     * @return $this
     */
    public function assignRole($role)
    {
        if (is_string($role)) {
            $role = Role::where('name', $role)->firstOrFail();
        }

        $this->roles()->syncWithoutDetaching([$role->id]);

        return $this;
    }

    /**
     * Remove role from user
     *
     * @param string|Role $role
     * @return $this
     */
    public function removeRole($role)
    {
        if (is_string($role)) {
            $role = Role::where('name', $role)->firstOrFail();
        }

        $this->roles()->detach($role->id);

        return $this;
    }

    /**
     * Sync user permissions
     *
     * @param array $permissions
     * @return $this
     */
    public function syncPermissions(array $permissions)
    {
        $permissionIds = [];

        foreach ($permissions as $permission) {
            if (is_string($permission)) {
                $permission = Permission::where('name', $permission)->first();
            }

            if ($permission) {
                $permissionIds[] = $permission->id;
            }
        }

        $this->permissions()->sync($permissionIds);

        return $this;
    }

    /**
     * Sync user roles
     *
     * @param array $roles
     * @return $this
     */
    public function syncRoles(array $roles)
    {
        $roleIds = [];

        foreach ($roles as $role) {
            if (is_string($role)) {
                $role = Role::where('name', $role)->first();
            }

            if ($role) {
                $roleIds[] = $role->id;
            }
        }

        $this->roles()->sync($roleIds);

        return $this;
    }

    /**
     * Get all user permissions (direct + through roles)
     *
     * @return \Illuminate\Support\Collection
     */
    public function getAllPermissions()
    {
        $permissions = $this->permissions;

        foreach ($this->roles as $role) {
            $permissions = $permissions->merge($role->permissions);
        }

        return $permissions->unique('id');
    }

    /**
     * Check if user is admin
     *
     * @return bool
     */
    public function isAdmin(): bool
    {
        return $this->hasRole('admin');
    }

    /**
     * Check if user is super admin
     *
     * @return bool
     */
    public function isSuperAdmin(): bool
    {
        return $this->hasRole('super-admin');
    }

    /**
     * Check if user is member/user
     *
     * @return bool
     */
    public function isMember(): bool
    {
        return $this->hasRole('member') || $this->hasRole('user');
    }

    /**
     * Check if user can access admin panel
     *
     * @return bool
     */
    public function canAccessAdmin(): bool
    {
        return $this->hasAnyRole(['admin', 'super-admin']) ||
               $this->hasPermission('access-admin-panel');
    }

    /**
     * Check if user can manage users
     *
     * @return bool
     */
    public function canManageUsers(): bool
    {
        return $this->hasPermission('manage-users') ||
               $this->isAdmin() ||
               $this->isSuperAdmin();
    }

    /**
     * Check if user can manage roles and permissions
     *
     * @return bool
     */
    public function canManageRoles(): bool
    {
        return $this->hasPermission('manage-roles') ||
               $this->isSuperAdmin();
    }

    /**
     * Check if user can view reports
     *
     * @return bool
     */
    public function canViewReports(): bool
    {
        return $this->hasPermission('view-reports') ||
               $this->isAdmin() ||
               $this->isSuperAdmin();
    }

    /**
     * Check if user can manage settings
     *
     * @return bool
     */
    public function canManageSettings(): bool
    {
        return $this->hasPermission('manage-settings') ||
               $this->isSuperAdmin();
    }
}
