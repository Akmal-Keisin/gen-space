<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserJobData extends Model
{
    use HasFactory;

    protected $table = 'user_job_data';

    protected $fillable = ['user_id', 'employment_status', 'employment_type', 'job_title', 'address'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
