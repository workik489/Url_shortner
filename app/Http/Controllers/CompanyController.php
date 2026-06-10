<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\Request;

class CompanyController extends Controller
{
    public function index()
    {
        if(auth()->user()->role->name != 'SuperAdmin')
        {
            abort(403);
        }
        $companies = Company::latest()->get();

        return view('companies.index',compact('companies'));
        
    }

    public function create()
    {
        if(auth()->user()->role->name != 'SuperAdmin')
        {
            abort(403);
        }
        return view('companies.create');
    }

    public function store(Request $request)
    {
        if(auth()->user()->role->name != 'SuperAdmin')
        {
            abort(403);
        }
        $request->validate([
            'name' => 'required|max:255',
            'email' => 'nullable|email',
        ]);

        Company::create($request->only('name','email'));

        return redirect()->route('dashboard')->with('success', 'Company Created Successfully');
    }

    public function show(Company $company)
    {
        if(auth()->user()->role->name != 'SuperAdmin')
        {
            abort(403);
        }
        return view('companies.show',compact('company'));
    }

    public function edit(Company $company)
    {
        if(auth()->user()->role->name != 'SuperAdmin')
        {
            abort(403);
        }
        return view('companies.edit',compact('company'));
    }

    public function update(Request $request, Company $company) 
    {
        if(auth()->user()->role->name != 'SuperAdmin')
        {
            abort(403);
        }
        $request->validate([
            'name' => 'required|max:255',
            'email' => 'nullable|email',
        ]);

        $company->update($request->only('name', 'email'));

        return redirect()->route('companies.index')->with('success','Company Updated Successfully');
    }

    public function destroy(Company $company) 
    {
        if(auth()->user()->role->name != 'SuperAdmin')
        {
            abort(403);
        }
        $company->delete();

        return redirect()->route('companies.index')->with('success','Company Deleted Successfully');
    }
}
