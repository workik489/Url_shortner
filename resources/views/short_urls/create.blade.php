@extends('layouts.app')

@section('content')

<h3>Create Short URL</h3>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form
    method="POST"
    action="{{ route('short-urls.store') }}">

    @csrf

    <div class="mb-3">
        <label class="form-label">
            Original URL
        </label>
        <input
            type="url"
            name="original_url"
            class="form-control"
            value="{{ old('original_url') }}"
            placeholder="https://example.com/page">
    </div>

    <button class="btn btn-primary">
        Create
    </button>

</form>

@endsection