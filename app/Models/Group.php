<?php

namespace App\Models;

use App\Scope\GroupScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Group extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'village_id',
        'name',
    ];

    public static function booted(): void
    {
        static::addGlobalScope(new GroupScope);
    }

    public function admins(): MorphMany
    {
        return $this->morphMany(Admin::class, 'manageable');
    }

    public function village(): BelongsTo
    {
        return $this->belongsTo(Village::class);
    }
}
