@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <a href="/invite" class="btn btn-warning me-2">Invite User</a>
        <a href="{{ route('companies.create') }}" class="btn btn-primary">Create Company</a>
    </div>
    <h2 class="mb-0">Companies</h2>
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<table id="companies-table" class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Company Name</th>
            <th>Email</th>
            <th>Created At</th>
            <th width="200">Actions</th>
        </tr>
    </thead>

    <tbody>

    @forelse($companies as $company)

        <tr>
            <td>{{ $company->id }}</td>
            <td>{{ $company->name }}</td>
            <td>{{ $company->email }}</td>
            <td>{{ $company->created_at->format('d M Y') }}</td>

            <td>

                <a href="{{ route('companies.show',$company) }}"
                   class="btn btn-info btn-sm">
                    View
                </a>

                <a href="{{ route('companies.edit',$company) }}"
                   class="btn btn-warning btn-sm">
                    Edit
                </a>

                <form
                    action="{{ route('companies.destroy',$company) }}"
                    method="POST"
                    class="d-inline">

                    @csrf
                    @method('DELETE')

                    <button
                        class="btn btn-danger btn-sm"
                        onclick="return confirm('Delete Company?')">
                        Delete
                    </button>

                </form>

            </td>
        </tr>

    @empty

        <tr>
            <td colspan="5" class="text-center">
                No Companies Found
            </td>
        </tr>

    @endforelse

    </tbody>
</table>

@endsection

@section('scripts')
<script>
    $(document).ready(function () {
        $('#companies-table').DataTable({
            dom: 'Bfrtip',
            buttons: [
                'copy',
                'csv',
                'excel',
                'pdf',
                'print'
            ],
            order: [[0, 'desc']],
        });
    });
</script>
@endsection