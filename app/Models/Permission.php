<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Permission extends Model
{
    use HasFactory;

    protected $fillable = [
        'module',
        'action',
        'permission_key',
        'description',
    ];

    /**
     * ============================
     *  RELATIONSHIPS
     * ============================
     */

    // A permission can belong to many users
    public function users()
    {
        return $this->belongsToMany(User::class, 'user_permission')
                    ->withPivot('granted_by')
                    ->withTimestamps();
    }
}
