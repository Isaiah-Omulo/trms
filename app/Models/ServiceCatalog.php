<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceCatalog extends Model
{
    use HasFactory;
    protected $table = 'service_catalogs';
    protected $fillable = ['name', 'description', 'type'];

    public function assets()
    {
        return $this->hasMany(Asset::class);
    }
}