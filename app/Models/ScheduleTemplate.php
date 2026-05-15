<?php

namespace App\Models;

use Database\Factories\ScheduleTemplateFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class ScheduleTemplate extends Model
{
    /** @use HasFactory<ScheduleTemplateFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'clock_in',
        'clock_out',
        'manageable_type',
        'manageable_id',
    ];

    public function manageable(): MorphTo
    {
        return $this->morphTo();
    }
}
