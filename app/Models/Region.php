<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Region extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'regency_id',
        'name',
    ];

    public function regency()
    {
        return $this->belongsTo(Regency::class);
    }
}
