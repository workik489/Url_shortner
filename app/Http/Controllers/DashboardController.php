<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Role;
use App\Models\ShortUrl;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $query = ShortUrl::with(['user', 'company'])->latest();

        if ($user->role->name === 'Admin') {
            $query->where('company_id', $user->company_id);
        } elseif ($user->role->name === 'Member') {
            $query->where('user_id', $user->id);
        } elseif ($user->role->name !== 'SuperAdmin') {
            abort(403);
        }

        $urls = $query->get();
        $companies = Company::get();
        
        // Filter roles for invite modal based on user's role
        $allowedRoles = $user->role->name === 'SuperAdmin' ? ['Admin', 'Member'] : ['Member'];
        $roles = Role::whereIn('name', $allowedRoles)->get();

        return view('dashboard', compact('urls', 'roles', 'companies'));
    }
}
