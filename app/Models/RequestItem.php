<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RequestItem extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'request_id',
        'item_name',
        'status',
        'asset_id', // The foreign key linking to a specific asset
        'remarks',
    ];

    /**
     * Get the parent request that this item belongs to.
     */
    public function request()
    {
        return $this->belongsTo(Request::class, 'request_id');
    }

    /**
     * Get the service catalog entry that defines this item.
     */
    public function serviceCatalog()
    {
        return $this->belongsTo(ServiceCatalog::class, 'item_name', 'name');
    }

    
    public function asset()
    {
        return $this->belongsTo(Asset::class);
    }
}