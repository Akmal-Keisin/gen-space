<?php

namespace App\Scope;

use App\Constant\ManageableType;
use App\Models\Admin;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;
use Illuminate\Support\Facades\Auth;

class GroupScope implements Scope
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
            // Super Admin can see all groups
            return;
        }

        // Region Admin can see groups in villages of their region
        if ($admin->manageable_type === ManageableType::REGION['value']) {
            $builder->whereHas('village', fn ($query) => $query->where('region_id', $admin->manageable_id));

            return;
        }

        // Village Admin can see groups in their village
        if ($admin->manageable_type === ManageableType::VILLAGE['value']) {
            $builder->whereHas('village', fn ($query) => $query->where('id', $admin->manageable_id));

            return;
        }

        // Group Admin can only see their group
        if ($admin->manageable_type === ManageableType::GROUP['value']) {
            $builder->where('id', $admin->manageable_id);

            return;
        }

        // Other roles cannot see any group
        $builder->whereRaw('1 = 0');

    }
}
