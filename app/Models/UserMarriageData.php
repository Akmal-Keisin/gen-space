<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserMarriageData extends Model
{
    use HasFactory;

    protected $table = 'user_marriage_data';

    protected $fillable = ['user_id', 'status', 'candidate_criteria', 'target_marriage_age'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
