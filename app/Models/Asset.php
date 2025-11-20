<?php

// in app/Models/Asset.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Asset extends Model
{
    use HasFactory;
    protected $fillable = ['service_catalog_id', 'asset_tag', 'status', 'notes'];

    public function serviceCatalog()
    {
        return $this->belongsTo(ServiceCatalog::class);
    }
}