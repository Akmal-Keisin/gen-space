<?php

namespace App\Http\Controllers\Settings;

use App\Constant\DomainType;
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
        $domain_types = DomainType::list();

        return Inertia::render('Settings/Admin/Create', [
            'roles' => $roles,
            'villages' => $villages,
            'groups' => $groups,
            'domain_types' => $domain_types,
        ]);
    }

    public function store(StoreAdminRequest $request): RedirectResponse
    {
        $data = $request->validated();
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
        $DomainTypes = DomainType::list();

        return Inertia::render('Settings/Admin/Edit', [
            'admin' => new AdminResource($admin),
            'domain_types' => $DomainTypes,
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

        // Password is optional; if not present, don't override
        if (empty($data['password'])) {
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
