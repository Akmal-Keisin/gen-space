<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserEducationCollege extends Model
{
    use HasFactory;

    protected $table = 'user_education_college';

    protected $fillable = ['user_id', 'name', 'faculty', 'study_program', 'year_entered', 'semester', 'status'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
