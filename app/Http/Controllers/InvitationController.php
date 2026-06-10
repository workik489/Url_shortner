<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class InvitationController extends Controller
{
    public function create()
    {
        $user = auth()->user();

        if (!in_array($user->role->name, ['SuperAdmin', 'Admin'])) {
            abort(403);
        }

        $companies = $user->role->name === 'SuperAdmin' ? Company::all() : Company::where('id', $user->company_id)->get();
        
        // SuperAdmin can invite Admin and Member, Admin can only invite Member
        $allowedRoles = $user->role->name === 'SuperAdmin' ? ['Admin', 'Member'] : ['Member'];
        $roles = Role::whereIn('name', $allowedRoles)->get();

        return view('invitations.create', compact('companies', 'roles'));
    }

    public function store(Request $request)
    {
        $user = auth()->user();

        if (!in_array($user->role->name, ['SuperAdmin', 'Admin'])) {
            abort(403);
        }

        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'role' => 'required|exists:roles,id',
            'company_id' => 'sometimes|exists:companies,id',
        ]);

        $role = Role::findOrFail($request->role);
        
        // SuperAdmin can invite Admin and Member, Admin can only invite Member
        $allowedRoles = $user->role->name === 'SuperAdmin' ? ['Admin', 'Member'] : ['Member'];
        
        if (!in_array($role->name, $allowedRoles)) {
            abort(403);
        }

        if ($user->role->name === 'SuperAdmin') {
            $companyId = $request->company_id;
        } else {
            $companyId = $user->company_id;
        }

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make('password'),
            'role_id' => $request->role,
            'company_id' => $companyId,
        ]);

        return back()->with('success', 'User Created');
    }
}