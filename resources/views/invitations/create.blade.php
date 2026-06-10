@extends('layouts.app')

@section('content')
    <h3>Invite User</h3>

    <form method="POST" action="/invite">
        @csrf
        <div class="mb-3">
            <label>Name</label>
            <input name="name" class="form-control">
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input name="email" type="email" class="form-control">
        </div>

        @if(auth()->user()->role->name === 'SuperAdmin')
            <div class="mb-3">
                <label>Company</label>
                <select name="company_id" class="form-control mb-2">
                    @foreach($companies as $company)
                        <option value="{{ $company->id }}"> {{ $company->name }}</option>
                    @endforeach
                </select>
            </div>
        @else
            <input type="hidden" name="company_id" value="{{ auth()->user()->company_id }}">
        @endif

        <div class="mb-3">
            <label>Role</label>
            <select name="role" class="form-control">
                @foreach($roles as $role)
                    <option value="{{ $role->id }}">{{ $role->name }}</option>
                @endforeach
            </select>
        </div>
        <button class="btn btn-primary">
            Create User
        </button>
    </form>
@endsection
