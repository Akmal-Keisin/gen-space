<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use App\Scope\UserScope;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'phone_number',
        'password',
        'group_id',
        'category',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public static function booted(): void
    {
        static::addGlobalScope(new UserScope());
    }


    // Relations
    public function group(): BelongsTo
    {
        return $this->belongsTo(Group::class);
    }

    public function bioData(): HasOne
    {
        return $this->hasOne(\App\Models\UserBioData::class);
    }

    public function foreignerData(): HasOne
    {
        return $this->hasOne(\App\Models\UserForeignerData::class);
    }

    public function educationElementary(): HasOne
    {
        return $this->hasOne(\App\Models\UserEducationElementary::class);
    }

    public function educationJuniorHigh(): HasOne
    {
        return $this->hasOne(\App\Models\UserEducationJuniorHigh::class);
    }

    public function educationSeniorHigh(): HasOne
    {
        return $this->hasOne(\App\Models\UserEducationSeniorHigh::class);
    }

    public function educationCollege(): HasOne
    {
        return $this->hasOne(\App\Models\UserEducationCollege::class);
    }

    public function jobData(): HasOne
    {
        return $this->hasOne(\App\Models\UserJobData::class);
    }

    public function marriageData(): HasOne
    {
        return $this->hasOne(\App\Models\UserMarriageData::class);
    }
}
