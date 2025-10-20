<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Regency extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'province_id',
        'regency',
        'type',
    ];

    public function province()
    {
        return $this->belongsTo(Province::class);
    }

    public function regions()
    {
        return $this->hasMany(Region::class);
    }
}
