<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        $users = User::orderBy('id')->get();

        return view('admin.users.index', compact('users'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'role' => ['required', 'in:super_admin,admin_humas,panitia_ppdb'],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => $data['role'],
            'is_active' => true,
        ]);

        ActivityLogger::log('user.create', "Menambahkan akun admin: {$user->email} ({$user->role})", $user);

        return redirect()->route('admin.users.index')->with('success', 'Akun administrator baru berhasil dibuat.');
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user->id)],
            'role' => ['required', 'in:super_admin,admin_humas,panitia_ppdb'],
            'password' => ['nullable', 'string', 'min:8'],
        ]);

        $isActive = $request->boolean('is_active');
        if ($user->id === Auth::id() && ! $isActive) {
            return back()->withErrors(['user' => 'Anda tidak dapat menonaktifkan akun Anda sendiri.']);
        }

        if ($user->isSuperAdmin() && $data['role'] !== 'super_admin' && User::where('role', 'super_admin')->where('is_active', true)->count() <= 1) {
            return back()->withErrors(['user' => 'Minimal harus ada satu Super Admin aktif.']);
        }

        $payload = [
            'name' => $data['name'],
            'email' => $data['email'],
            'role' => $data['role'],
            'is_active' => $isActive,
        ];

        if (! empty($data['password'])) {
            $payload['password'] = Hash::make($data['password']);
        }

        $user->update($payload);
        ActivityLogger::log('user.update', "Memperbarui akun admin: {$user->email}", $user);

        return redirect()->route('admin.users.index')->with('success', 'Data administrator berhasil diperbarui.');
    }

    public function destroy(User $user): RedirectResponse
    {
        if ($user->id === Auth::id()) {
            return back()->withErrors(['user' => 'Anda tidak dapat menghapus akun yang sedang digunakan.']);
        }

        if ($user->isSuperAdmin() && User::where('role', 'super_admin')->count() <= 1) {
            return back()->withErrors(['user' => 'Super Admin terakhir tidak dapat dihapus.']);
        }

        ActivityLogger::log('user.delete', "Menghapus akun admin: {$user->email}", $user);
        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'Akun administrator berhasil dihapus.');
    }
}
