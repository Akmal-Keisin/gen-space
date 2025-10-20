<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserBioData extends Model
{
    use HasFactory;

    protected $table = 'user_bio_data';

    protected $fillable = [
        'user_id',
        'profile_photo_path',
        'full_name',
        'phone_number',
        'nickname',
        'birth_city',
        'date_of_birth',
        'gender',
        'talent',
        'interests',
        'father_name',
        'father_phone',
        'mother_name',
        'mother_phone',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
