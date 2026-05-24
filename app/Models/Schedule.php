<?php

namespace App\Models;

use App\Constant\ManageableType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Schedule extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'date',
        'clock_in',
        'clock_out',
        'user_categories',
        'manageable_type',
        'manageable_id',
    ];

    protected $casts = [
        'date' => 'date',
        'user_categories' => 'array',
    ];

    public function manageable(): MorphTo
    {
        return $this->morphTo();
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    public function scopeForAdmin($query, Admin $admin)
    {
        if ($admin->hasRole('Super Admin')) {
            return $query;
        }

        if ($admin->manageable_type === ManageableType::REGION['value']) {
            return $query->where(function ($q) use ($admin) {
                $q->where(function ($q2) use ($admin) {
                    $q2->where('manageable_type', 'region')
                        ->where('manageable_id', $admin->manageable_id);
                })->orWhere(function ($q2) use ($admin) {
                    $q2->where('manageable_type', 'village')
                        ->whereIn('manageable_id', function ($sub) use ($admin) {
                            $sub->select('id')->from('villages')->where('region_id', $admin->manageable_id);
                        });
                })->orWhere(function ($q2) use ($admin) {
                    $q2->where('manageable_type', 'group')
                        ->whereIn('manageable_id', function ($sub) use ($admin) {
                            $sub->select('groups.id')
                                ->from('groups')
                                ->join('villages', 'groups.village_id', '=', 'villages.id')
                                ->where('villages.region_id', $admin->manageable_id);
                        });
                });
            });
        }

        if ($admin->manageable_type === ManageableType::VILLAGE['value']) {
            return $query->where(function ($q) use ($admin) {
                $q->where(function ($q2) use ($admin) {
                    $q2->where('manageable_type', 'village')
                        ->where('manageable_id', $admin->manageable_id);
                })->orWhere(function ($q2) use ($admin) {
                    $q2->where('manageable_type', 'group')
                        ->whereIn('manageable_id', function ($sub) use ($admin) {
                            $sub->select('id')->from('groups')->where('village_id', $admin->manageable_id);
                        });
                });
            });
        }

        if ($admin->manageable_type === ManageableType::GROUP['value']) {
            return $query->where('manageable_type', 'group')
                ->where('manageable_id', $admin->manageable_id);
        }

        return $query->whereRaw('1 = 0');
    }
}
