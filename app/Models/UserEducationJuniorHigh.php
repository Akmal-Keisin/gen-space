<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserEducationJuniorHigh extends Model
{
    use HasFactory;

    protected $table = 'user_education_junior_high';

    protected $fillable = ['user_id', 'name', 'address', 'year_entered'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
