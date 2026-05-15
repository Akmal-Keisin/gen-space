<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserEducationSeniorHigh extends Model
{
    use HasFactory;

    protected $table = 'user_education_senior_high';

    protected $fillable = ['user_id', 'name', 'address', 'is_smk', 'smk_major', 'year_entered', 'status'];

    protected $casts = [
        'is_smk' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
