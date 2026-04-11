<?php

namespace App\Http\Controllers\Settings;

use App\Constant\ManageableType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Settings\StoreAdminRequest;
use App\Http\Requests\Settings\UpdateAdminRequest;
use App\Http\Resources\AdminResource;
use App\Models\Admin;
use App\Models\Group;
use App\Models\Village;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\Permission\Models\Role;

class AdminController extends Controller
{
    public function index(Request $request): Response
    {
        $search = $request->input('search');

        $admins = Admin::with('roles')
            ->when($search, fn($query) => $query->where('name', 'like', "%{$search}%")
                ->orWhere('username', 'like', "%{$search}%"))
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('Settings/Admin/Index', [
            'admins' => AdminResource::collection($admins),
            'can' => [
                'create' => Gate::allows('admin-management:create'),
                'edit' => Gate::allows('admin-management:edit'),
                'delete' => Gate::allows('admin-management:delete'),
                'detail' => Gate::allows('admin-management:detail'),
            ],
        ]);
    }

    public function create(): Response
    {
        $roles = Role::orderBy('name')->get(['id', 'name']);
        $villages = Village::orderBy('name')->get(['id', 'name']);
        $groups = Group::orderBy('name')->get(['id', 'name', 'village_id']);
        $manageable_types = ManageableType::list();

        return Inertia::render('Settings/Admin/Create', [
            'roles' => $roles,
            'villages' => $villages,
            'groups' => $groups,
            'manageable_types' => $manageable_types,
        ]);
    }

    public function store(StoreAdminRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data = [
            'name' => trim($data['name']),
            'username' => trim($data['username']),
            'is_region_admin' => false,
            'manageable_type' => trim($data['manageable_type']),
            'manageable_id' => null,
            'village_id' => $data['village_id'] ?? null,
            'group_id' => $data['group_id'] ?? null,
            'roles' => $data['roles'] ?? [],
            'password' => trim($data['password']),
        ];

        if ($data['manageable_type'] == ManageableType::REGION['value']) {
            $data['is_region_admin'] = true;
            $data['manageable_id'] = null;
        } elseif ($data['manageable_type'] == ManageableType::VILLAGE['value']) {
            $data['manageable_type'] = ucwords($data['manageable_type']);
            $data['manageable_id'] = $data['village_id'];
        } elseif ($data['manageable_type'] == ManageableType::GROUP['value']) {
            $data['manageable_type'] = ucwords($data['manageable_type']);
            $data['manageable_id'] = $data['group_id'];
        }

        unset($data['village_id']);
        unset($data['group_id']);

        $admin = new Admin($data);
        $admin->save();

        // Sync roles
        if (!empty($data['roles'])) {
            $admin->syncRoles($data['roles']);
        }

        return redirect()->route('settings.admins.index')->with('success', 'Admin created successfully');
    }

    public function edit(Admin $admin): Response
    {
        $admin->load('roles');
        $roles = Role::orderBy('name')->get(['id', 'name']);
        $villages = Village::orderBy('name')->get(['id', 'name']);
        $groups = Group::orderBy('name')->get(['id', 'name', 'village_id']);
        $ManageableTypes = ManageableType::list();

        return Inertia::render('Settings/Admin/Edit', [
            'admin' => new AdminResource($admin),
            'manageable_types' => $ManageableTypes,
            'villages' => $villages,
            'groups' => $groups,
            'roles' => $roles,
        ]);
    }

    public function update(UpdateAdminRequest $request, Admin $admin): RedirectResponse
    {
        // Prevent Super Admin from editing themselves
        if ($admin->id === Auth::id() && $admin->hasRole('Super Admin')) {
            return back()->withErrors(['error' => 'Super Admin cannot edit their own account']);
        }

        $data = $request->validated();
        $data = [
            'name' => trim($data['name']),
            'username' => trim($data['username']),
            'is_region_admin' => false,
            'manageable_type' => trim($data['manageable_type']),
            'manageable_id' => null,
            'village_id' => $data['village_id'] ?? null,
            'group_id' => $data['group_id'] ?? null,
            'roles' => $data['roles'] ?? [],
            'password' => trim($data['password']),
        ];

        if ($data['manageable_type'] == ManageableType::REGION['value']) {
            $data['is_region_admin'] = true;
            $data['manageable_id'] = null;
        } elseif ($data['manageable_type'] == ManageableType::VILLAGE['value']) {
            $data['manageable_type'] = ucwords($data['manageable_type']);
            $data['manageable_id'] = $data['village_id'];
        } elseif ($data['manageable_type'] == ManageableType::GROUP['value']) {
            $data['manageable_type'] = ucwords($data['manageable_type']);
            $data['manageable_id'] = $data['group_id'];
        }

        unset($data['village_id']);
        unset($data['group_id']);


        $data = $request->validated();

        // password is optional; if not present, don't override
        if (empty($data['password']) && ($admin->password != null && $admin->password != '')) {
            unset($data['password']);
        }

        $admin->update($data);

        // Sync roles - prevent removing Super Admin role from Super Admin
        if ($admin->hasRole('Super Admin') && !in_array(Role::where('name', 'Super Admin')->first()?->id, $data['roles'] ?? [])) {
            return back()->withErrors(['error' => 'Cannot remove Super Admin role from Super Admin']);
        }

        $admin->syncRoles($data['roles'] ?? []);

        return redirect()->route('settings.admins.index')->with('success', 'Admin updated successfully');
    }

    public function show(Admin $admin): Response
    {
        // TODO: Fix manageable not working, showing group/village not found. Try check how to store polymorphic relation properly
        // dd($admin->manageable);
        $admin->load('roles');
        return Inertia::render('Settings/Admin/Show', [
            'admin' => new AdminResource($admin),
            'can' => [
                'edit' => Gate::allows('admin-management:edit'),
            ],
        ]);
    }

    public function destroy(Admin $admin): RedirectResponse
    {
        // Prevent Super Admin from deleting themselves
        if ($admin->id === Auth::id() && $admin->hasRole('Super Admin')) {
            return back()->withErrors(['error' => 'Super Admin cannot delete their own account']);
        }

        $isCurrentUser = $admin->id === Auth::id();

        $admin->delete();

        // If deleting current user, logout
        if ($isCurrentUser) {
            Auth::logout();
            request()->session()->invalidate();
            request()->session()->regenerateToken();
            return redirect()->route('login')->with('success', 'Your account has been deleted');
        }

        return redirect()->route('settings.admins.index')->with('success', 'Admin deleted successfully');
    }
}
