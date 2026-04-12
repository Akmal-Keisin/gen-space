<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Village extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
    ];

    public function admins(): MorphMany
    {
        return $this->morphMany(Admin::class, 'manageable');
    }

    public function groups()
    {
        return $this->hasMany(Group::class);
    }
}
