<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StaffController extends Controller
{
    public function index(): View
    {
        return view('admin.staff.index', [
            'staffMembers' => User::where('role', 'staff')->orderBy('name')->paginate(15),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:191', 'unique:users,email'],
            'password' => ['required', 'string', 'min:12', 'confirmed'],
        ]);

        User::create([
            'name' => $data['name'],
            'email' => strtolower($data['email']),
            'password' => Hash::make($data['password']),
            'role' => 'staff',
            'is_active' => true,
        ]);

        return redirect()->route('admin.staff.index')->with('success', 'បានបង្កើតគណនីបុគ្គលិក។');
    }

    public function update(Request $request, int $staff): RedirectResponse
    {
        $member = $this->findStaff($staff);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:191', Rule::unique('users', 'email')->ignore($member)],
            'password' => ['nullable', 'string', 'min:12', 'confirmed'],
        ]);

        $member->name = $data['name'];
        $member->email = strtolower($data['email']);

        if (filled($data['password'] ?? null)) {
            $member->password = Hash::make($data['password']);
        }

        $member->save();

        return redirect()->route('admin.staff.index')->with('success', 'បានកែប្រែគណនីបុគ្គលិក។');
    }

    public function toggle(int $staff): RedirectResponse
    {
        $member = $this->findStaff($staff);
        $member->update(['is_active' => ! $member->is_active]);

        return redirect()->route('admin.staff.index')->with('success', $member->is_active ? 'បានបើកគណនី។' : 'បានបិទគណនី។');
    }

    private function findStaff(int $id): User
    {
        return User::where('role', 'staff')->findOrFail($id);
    }
}
