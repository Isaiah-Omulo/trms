<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Request extends Model
{
    use HasFactory;

    protected $table = 'requests';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'user_id',
        'applying_as', // 👈 Add this
        'applying_as_other', // 👈 Add this
        'supporting_document_path', // 👈 Add this
        'request_code',
        'title',
        'description',
        'venue',
        'event_date',
        'event_time',
        'status',
        'approved_by',
        'supervised_by',
        'schedule_date',
        'remarks',
        'return_status'
    ];

       protected $casts = [
        'event_date' => 'datetime',
        'schedule_date' => 'datetime',
    ];

    /**
     * Relationships
     */

    // 🔹 Request made by (belongs to user)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // 🔹 Approved by (Head of Section)
    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    // 🔹 Supervised by (Head Supervisor)
    public function supervisor()
    {
        return $this->belongsTo(User::class, 'supervised_by');
    }

    // 🔹 Request has many items
    public function items()
    {
        return $this->hasMany(RequestItem::class);
    }

    // 🔹 Request has many status logs
    public function statusLogs()
    {
        return $this->hasMany(RequestStatusLog::class);
    }

     public function getDocumentUploadPath(): string
    {
        // We use the creation date of the request to organize files chronologically.
        return 'uploads/supporting_documents/' . $this->created_at->format('Y/m');
    }
}
