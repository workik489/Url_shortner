@extends('layouts.app')

@section('content')

<h2>Edit Company</h2>

<form action="{{ route('companies.update',$company) }}"
      method="POST">

    @csrf
    @method('PUT')

    <div class="mb-3">

        <label class="form-label">
            Company Name
        </label>

        <input
            type="text"
            name="name"
            class="form-control"
            value="{{ old('name',$company->name) }}">

        @error('name')
            <small class="text-danger">
                {{ $message }}
            </small>
        @enderror

    </div>

    <div class="mb-3">

        <label class="form-label">
            Company Email
        </label>

        <input
            type="email"
            name="email"
            class="form-control"
            value="{{ old('email',$company->email) }}">

    </div>

    <button class="btn btn-primary">
        Update Company
    </button>

    <a href="{{ route('companies.index') }}"
       class="btn btn-secondary">
        Back
    </a>

</form>

@endsection