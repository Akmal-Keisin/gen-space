<?php

namespace App\Http\Controllers\User;

use App\Constant\UserCategory;
use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Http\Requests\Master\StoreUserRequest;
use App\Http\Requests\Master\UpdateUserRequest;
use App\Models\Group;
use App\Models\User;
use App\Models\Village;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class UsersController extends Controller
{
    public function index(Request $request): Response
    {
        $search = $request->input('search');

        $users = User::with(['group', 'group.village'])
            ->when($search, fn($query) => $query->where('name', 'like', "%{$search}%")
                ->orWhere('phone_number', 'like', "%{$search}%"))
            ->latest('id')
            ->paginate(15)
            ->withQueryString();
        return Inertia::render('Users/Index', [
            'users' => UserResource::collection($users),
            'can' => [
                'create' => Gate::allows('master-data.users:create'),
                'edit' => Gate::allows('master-data.users:edit'),
                'delete' => Gate::allows('master-data.users:delete'),
                'detail' => Gate::allows('master-data.users:detail'),
            ],
        ]);
    }

    public function create(): Response
    {
        $villages = Village::orderBy('name')->get(['id', 'name']);
        $groups = Group::orderBy('name')->get(['id', 'village_id', 'name']);
        $userCategories = UserCategory::list();
        return Inertia::render('Users/Create', [
            'userCategories' => $userCategories,
            'groups' => $groups,
            'villages' => $villages,
        ]);
    }

    public function store(StoreUserRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data = [
            'name' => trim($data['name']),
            'phone_number' => trim($data['phone_number']),
            'category' => trim($data['category']),
            'group_id' => trim($data['group_id']) ?? null,
            'password' => trim($data['password'] ?? ''),
        ];

        // if password is empty, set default password to name in lowercase without space + last 4 digits of phone number
        if (empty($data['password'])) {
            $data['password'] = str_replace(' ', '', strtolower($data['name'])) . substr($data['phone_number'], -4);
        }

        $user = new User($data);
        $user->save();

        // Sync name and phone_number to bio data
        $user->bioData()->create([
            'full_name' => $user->name,
            'phone_number' => $user->phone_number,
        ]);

        return redirect()->route('master-data.users.index')->with('success', 'User created');
    }

    public function edit(User $user): Response
    {
        $user->load('group', 'group.village');
        $userCategories = UserCategory::list();
        $villages = Village::orderBy('name')->get(['id', 'name']);
        $groups = Group::orderBy('name')->get(['id', 'village_id', 'name']);
        return Inertia::render('Users/Edit', [
            'user' => new UserResource($user),
            'userCategories' => $userCategories,
            'villages' => $villages,
            'groups' => $groups,
        ]);
    }

    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        $data = $request->validated();
        $data = [
            'name' => trim($data['name']),
            'phone_number' => trim($data['phone_number']),
            'category' => trim($data['category']),
            'group_id' => trim($data['group_id']) ?? null,
            'password' => trim($data['password'] ?? ''),
        ];

        // password is optional; if not present, don't override
        if (empty($data['password']) && ($user->password != null && $user->password != '')) {
            unset($data['password']);
        }

        // if password is empty, set default password to name in lowercase without space + last 4 digits of phone number
        if (empty($data['password']) && ($user->password == null || $user->password == '')) {
            $data['password'] = str_replace(' ', '', strtolower($data['name'])) . substr($data['phone_number'], -4);
        }

        $user->update($data);

        // Sync name and phone_number to bio data
        if ($user->bioData) {
            $user->bioData->update([
                'full_name' => $data['name'],
                'phone_number' => $data['phone_number'],
            ]);
        } else {
            $user->bioData()->create([
                'full_name' => $data['name'],
                'phone_number' => $data['phone_number'],
            ]);
        }

        return redirect()->route('master-data.users.index')->with('success', 'User updated');
    }

    public function show(User $user): Response
    {
        $user->load(['group', 'group.village', 'bioData', 'foreignerData', 'educationElementary', 'educationJuniorHigh', 'educationSeniorHigh', 'educationCollege', 'jobData', 'marriageData']);
        $userCategories = UserCategory::list();
        return Inertia::render('Users/Show', [
            'user' => new UserResource($user),
            'userCategories' => $userCategories,
            'can' => [
                'edit' => Gate::allows('master-data.users:edit'),
                'data' => Gate::allows('master-data.users:edit'),
            ],
        ]);
    }

    public function destroy(User $user): RedirectResponse
    {
        $user->delete();
        return back()->with('success', 'User deleted');
    }
}
