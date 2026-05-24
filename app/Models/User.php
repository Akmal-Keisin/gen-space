<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use App\Scope\UserScope;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, HasRoles, Notifiable;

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
        'uuid',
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
        static::addGlobalScope(new UserScope);

        static::creating(function (User $user) {
            if (empty($user->uuid)) {
                $user->uuid = (string) Str::uuid();
            }
        });
    }

    // Relations
    public function group(): BelongsTo
    {
        return $this->belongsTo(Group::class);
    }

    public function bioData(): HasOne
    {
        return $this->hasOne(UserBioData::class);
    }

    public function foreignerData(): HasOne
    {
        return $this->hasOne(UserForeignerData::class);
    }

    public function educationElementary(): HasOne
    {
        return $this->hasOne(UserEducationElementary::class);
    }

    public function educationJuniorHigh(): HasOne
    {
        return $this->hasOne(UserEducationJuniorHigh::class);
    }

    public function educationSeniorHigh(): HasOne
    {
        return $this->hasOne(UserEducationSeniorHigh::class);
    }

    public function educationCollege(): HasOne
    {
        return $this->hasOne(UserEducationCollege::class);
    }

    public function jobData(): HasOne
    {
        return $this->hasOne(UserJobData::class);
    }

    public function marriageData(): HasOne
    {
        return $this->hasOne(UserMarriageData::class);
    }
}
