<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class ReturnItem extends Model
{
   use HasFactory;

    protected $table = 'return_items';

    protected $fillable = [
        'return_id',
        'request_item_id',
        'condition',
        'remarks',
    ];

    // Relationships
    public function return()
    {
        return $this->belongsTo(ReturnModel::class, 'return_id');
    }

    public function requestItem()
    {
        return $this->belongsTo(RequestItem::class, 'request_item_id');
    }
}
