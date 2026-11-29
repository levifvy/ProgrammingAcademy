<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AdminUserController extends Controller
{
    public function index(Request $request): View
    {
        $query = User::withCount(['enrollments', 'payments'])->latest();

        if ($request->filled('search')) {
            $search = $request->string('search')->trim()->toString();
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role') && in_array($request->string('role')->toString(), User::ROLES, true)) {
            $query->where('role', $request->string('role')->toString());
        }

        $users = $query->paginate(15)->withQueryString();

        $counts = [
            'total' => User::count(),
            'admins' => User::where('role', User::ROLE_ADMIN)->count(),
            'students' => User::where('role', '!=', User::ROLE_ADMIN)->count(),
        ];

        return view('admin.users.index', compact('users', 'counts'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
            'role' => ['required', 'string', Rule::in(User::ROLES)],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => Str::lower($validated['email']),
            'password' => $validated['password'],
            'role' => $validated['role'],
        ]);

        $user->forceFill(['email_verified_at' => now()])->save();

        return redirect()
            ->route('admin.users.index')
            ->with('success', __('Usuario :name creado con rol :role.', ['name' => $user->name, 'role' => $user->roleLabel()]));
    }

    public function updateRole(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'role' => ['required', 'string', Rule::in(User::ROLES)],
        ]);

        if ($request->user()->is($user)) {
            return back()->withErrors([
                'role' => __('No puedes modificar tu propio rol de administrador desde esta sesión.'),
            ]);
        }

        if ($user->isAdmin() && $validated['role'] !== User::ROLE_ADMIN) {
            $remainingAdmins = User::where('role', User::ROLE_ADMIN)
                ->where('id', '!=', $user->id)
                ->count();

            if ($remainingAdmins === 0) {
                return back()->withErrors([
                    'role' => __('Debe existir al menos un administrador activo en la plataforma.'),
                ]);
            }
        }

        $user->update(['role' => $validated['role']]);

        return back()->with('success', __('Rol de :name actualizado a :role.', ['name' => $user->name, 'role' => $user->fresh()->roleLabel()]));
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($request->user()->is($user)) {
            return back()->withErrors([
                'user' => __('No puedes eliminar tu propia cuenta de administrador.'),
            ]);
        }

        if ($user->isAdmin()) {
            $remainingAdmins = User::where('role', User::ROLE_ADMIN)
                ->where('id', '!=', $user->id)
                ->count();

            if ($remainingAdmins === 0) {
                return back()->withErrors([
                    'user' => __('No se puede eliminar al último administrador de la plataforma.'),
                ]);
            }
        }

        $name = $user->name;
        $user->delete();

        return back()->with('success', __('Usuario :name eliminado correctamente.', ['name' => $name]));
    }
}
