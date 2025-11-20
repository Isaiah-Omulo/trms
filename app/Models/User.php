<?php

namespace App\Models;

use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'google_id',
        'email_verified_at',
        'logged_in_at',
        'logged_out_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'logged_in_at' => 'datetime',
            'logged_out_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * ============================
     *  RELATIONSHIPS
     * ============================
     */

    public function requests()
    {
        return $this->hasMany(Request::class);
    }

    public function approvedRequests()
    {
        return $this->hasMany(Request::class, 'approved_by');
    }

    public function supervisedRequests()
    {
        return $this->hasMany(Request::class, 'supervised_by');
    }

    public function statusLogs()
    {
        return $this->hasMany(RequestStatusLog::class, 'changed_by');
    }

    /**
     * ============================
     *  PERMISSIONS SYSTEM
     * ============================
     */
    public function permissions()
    {
        return $this->belongsToMany(Permission::class, 'user_permission')
                    ->withPivot('granted_by')
                    ->withTimestamps();
    }

    public function hasPermission(string $permissionKey): bool
    {
        return $this->permissions->contains('permission_key', $permissionKey);
    }

    public function givePermission(string|Permission $permission, ?int $grantedBy = null)
    {
        $permissionId = $permission instanceof Permission
            ? $permission->id
            : Permission::where('permission_key', $permission)->value('id');

        if ($permissionId) {
            $this->permissions()->syncWithoutDetaching([
                $permissionId => ['granted_by' => $grantedBy],
            ]);
        }
    }

    public function revokePermission(string|Permission $permission)
    {
        $permissionId = $permission instanceof Permission
            ? $permission->id
            : Permission::where('permission_key', $permission)->value('id');

        if ($permissionId) {
            $this->permissions()->detach($permissionId);
        }
    }
}
