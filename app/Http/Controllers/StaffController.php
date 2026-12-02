<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class StaffController extends Controller
{
    public function index()
    {
        $staffs = User::whereIn('role', ['admin', 'operator'])
            ->latest()
            ->get();

        return view('staff.index', compact('staffs'));
    }

    public function create()
    {
        return view('staff.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:50', 'unique:users,username'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', 'in:admin,operator'],
        ]);

        $validated['password'] = Hash::make($validated['password']);

        User::create($validated);

        return to_route('staff.index')
            ->with('success', 'Akun staf berhasil ditambahkan.');
    }

    public function edit(User $staff)
    {
        abort_unless(in_array($staff->role, ['admin', 'operator']), 404);

        return view('staff.edit', compact('staff'));
    }

    public function update(Request $request, User $staff)
    {
        abort_unless(in_array($staff->role, ['admin', 'operator']), 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => [
                'required',
                'string',
                'max:50',
                Rule::unique('users', 'username')->ignore($staff->id),
            ],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($staff->id),
            ],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'role' => ['required', 'in:admin,operator'],
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $staff->update($validated);

        return to_route('staff.index')
            ->with('success', 'Akun staf berhasil diperbarui.');
    }

    public function destroy(User $staff)
    {
        abort_unless(in_array($staff->role, ['admin', 'operator']), 404);

        if ($staff->id === \Illuminate\Support\Facades\Auth::id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }

        $staff->delete();

        return to_route('staff.index')
            ->with('success', 'Akun staf berhasil dihapus.');
    }
}
