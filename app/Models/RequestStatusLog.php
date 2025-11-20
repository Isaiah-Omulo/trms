<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RequestStatusLog extends Model
{
    use HasFactory;

    protected $table = 'request_status_logs';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'request_id',
        'changed_by',
        'old_status',
        'new_status',
        'remarks',
    ];

    /**
     * Relationships
     */

    // 🔹 The request this status log belongs to
    public function request()
    {
        return $this->belongsTo(Request::class);
    }

    // 🔹 The user who changed the status
    public function changedBy()
    {
        return $this->belongsTo(User::class, 'changed_by');
    }
}
