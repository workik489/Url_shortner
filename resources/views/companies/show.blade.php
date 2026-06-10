@extends('layouts.app')

@section('content')

<h2>Company Details</h2>

<div class="card">

    <div class="card-body">

        <p>
            <strong>ID:</strong>
            {{ $company->id }}
        </p>

        <p>
            <strong>Name:</strong>
            {{ $company->name }}
        </p>

        <p>
            <strong>Email:</strong>
            {{ $company->email }}
        </p>

        <p>
            <strong>Created:</strong>
            {{ $company->created_at }}
        </p>

    </div>

</div>

<a href="{{ route('companies.index') }}"
   class="btn btn-secondary mt-3">
    Back
</a>

@endsection