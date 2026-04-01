<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\{Role, User, UserProfile};
use Illuminate\Support\Facades\Gate;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $users = User::query();
        $users->when($request->keyword, function($query, $keyword) {
            $query->where(function($q) use ($keyword) {
                $q->where('name', 'like', '%' . $keyword . '%')
                  ->orWhere('email', 'like', '%' . $keyword . '%');
            });
        });
        $users = $users->paginate();
        return view('users.index', compact('users'));
    }

    public function edit($id)
    {
        Gate::authorize('update', User::class);
        $user = User::findOrFail($id);
        $profile = $user->profile;
        $interests = $user->interests;
        $roles = Role::all();
        return view('users.edit', compact('user', 'profile', 'interests', 'roles'));
    }

    public function destroy($id)
    {
        Gate::authorize('destroy', User::class);
        $user = User::findOrFail($id);
        $user->delete();
        return redirect()->route('users.index');
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
        ]);

        return redirect()->route('users.index');
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;

        if ($request->filled('password')) {
            $user->password = bcrypt($request->password);
        }

        $user->save();

        return redirect()->route('users.index');
    }

    public function updateProfile(Request $request, User $user)
    {
        $input = $request->validate([
            'type' => 'required|in:PJ,PF',
            'address' => 'nullable|string|max:255',
        ]);

        $input['endereco'] = $input['address'];
        unset($input['address']);

        UserProfile::updateOrCreate(
            ['user_id' => $user->id],
            $input
        );

        return back()->with('success', 'Profile updated successfully.');
    }

    public function updateInterests(Request $request, User $user)
    {
        $input = $request->validate([
            'interests' => 'nullable|array',
        ]);

        $user->interests()->delete();

        if(!empty($input['interests'])) {
            $user->interests()->createMany($input['interests']);
        }

        return back()->with('success', 'Interests updated successfully.');
    }

    public function updateRoles(User $user, Request $request)
    {
        $input = $request->validate([
            'roles' => 'required|array'
        ]);

        $user->roles()->sync($input['roles']);

        return back()->with('success', 'Roles updated successfully.');
    }
}
