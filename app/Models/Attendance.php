<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Admin;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'schedule_id',
        'schedule_snapshot',
        'date',
    ];

    protected $casts = [
        'schedule_snapshot' => 'array',
        'date' => 'date',
    ];

    public function schedule(): BelongsTo
    {
        return $this->belongsTo(Schedule::class);
    }

    public function attendanceUsers(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(AttendanceUser::class);
    }

    public function scopeForAdmin($query, Admin $admin)
    {
        return $query->whereHas('schedule', function ($q) use ($admin) {
            $q->forAdmin($admin);
        });
    }
}
