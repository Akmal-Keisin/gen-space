<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Group extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'village_id',
        'name',
    ];

    public function admins(): MorphMany
    {
        return $this->morphMany(Admin::class, 'manageable');
    }

    public function village(): BelongsTo
    {
        return $this->belongsTo(Village::class);
    }
}
