<?php

namespace App\Models;

use App\Scope\VillageScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Village extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
    ];

    public static function booted(): void
    {
        static::addGlobalScope(new VillageScope());
    }


    public function admins(): MorphMany
    {
        return $this->morphMany(Admin::class, 'manageable');
    }

    public function groups()
    {
        return $this->hasMany(Group::class);
    }
}
