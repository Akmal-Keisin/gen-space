<?php

namespace App\Scope;

use App\Constant\ManageableType;
use App\Models\Admin;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;
use Illuminate\Support\Facades\Auth;

class UserScope implements Scope
{
    public function apply(Builder $builder, Model $model)
    {
        /** @var Admin $admin */
        $admin = Auth::user();

        if (! $admin) {
            // No authenticated admin — return nothing
            $builder->whereRaw('1 = 0');

            return;
        }

        if ($admin->hasRole('Super Admin')) {
            // Super Admin can see all gorups
            return;
        }

        // Region Admin can only see their region
        if ($admin->manageable_type === ManageableType::REGION['value']) {
            $builder->whereHas('group', function ($query) use ($admin) {
                $query->whereHas('village', function ($query) use ($admin) {
                    $query->whereHas('region', function ($query) use ($admin) {
                        $query->where('id', $admin->manageable_id);
                    });
                });
            });

            return;
        }

        // Village Admin can only see their village
        if ($admin->manageable_type === ManageableType::VILLAGE['value']) {
            $builder->whereHas('group', function ($query) use ($admin) {
                $query->whereHas('village', function ($query) use ($admin) {
                    $query->where('id', $admin->manageable_id);
                });
            });

            return;
        }

        // Group Admin can only see their parent village
        if ($admin->manageable_type === ManageableType::GROUP['value']) {
            $builder->whereHas('group', function ($query) use ($admin) {
                $query->where('id', $admin->manageable_id);
            });

            return;
        }

        // Other roles cannot see any village
        $builder->whereRaw('1 = 0');
    }
}
