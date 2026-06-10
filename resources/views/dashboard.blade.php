@extends('layouts.app')

@section('content')

<h2>Dashboard</h2>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="mb-3 d-flex justify-content-start gap-2">
    @if(auth()->user()->role->name === 'SuperAdmin')
        <button class="btn btn-info" data-bs-toggle="modal" data-bs-target="#createCompanyModal">
            Create Company
        </button>
        <button class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#inviteModal">
            Invite User
        </button>
    @elseif(auth()->user()->role->name === 'Admin')
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#createUrlModal">
            Create URL
        </button>
        <button class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#inviteModal">
            Invite User
        </button>
    @elseif(auth()->user()->role->name === 'Member')
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#createUrlModal">
            Create URL
        </button>
    @endif
</div>

<table id="dashboard-short-urls-table" class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Short Code</th>
            <th>Original URL</th>
            <th>Created By</th>
            <th>Company</th>
            <th>Created At</th>
        </tr>
    </thead>
    <tbody>
        @foreach($urls as $url)
            <tr>
                <td>{{ $url->id }}</td>
                <td><a href="/s/{{ $url->short_code }}" target="_blank">{{ $url->short_code }}</a></td>
                <td>{{ $url->original_url }}</td>
                <td>{{ $url->user->name ?? 'N/A' }}</td>
                <td>{{ $url->company->name ?? '' }}</td>
                <td>{{ $url->created_at->format('d M Y H:i') }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

@if(auth()->user()->role->name !== 'SuperAdmin')
    <div class="modal fade" id="createUrlModal" tabindex="-1" aria-labelledby="createUrlModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('short-urls.store') }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="createUrlModalLabel">Create Short URL</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Original URL</label>
                            <input type="url" name="original_url" class="form-control" required placeholder="https://example.com/page">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-success">Create URL</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endif

@if(auth()->user()->role->name === 'SuperAdmin')
    <h3 class="mt-4">Companies</h3>
    <table id="dashboard-companies-table" class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Created At</th>
            </tr>
        </thead>
        <tbody>
            @foreach($companies as $company)
                <tr>
                    <td>{{ $company->id }}</td>
                    <td>{{ $company->name }}</td>
                    <td>{{ $company->email }}</td>
                    <td>{{ $company->created_at->format('d M Y H:i') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endif
@if(auth()->user()->role->name !== 'Member')
    <div class="modal fade" id="inviteModal" tabindex="-1" aria-labelledby="inviteModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('invite.store') }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="inviteModalLabel">Invite User</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Name</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        @if(auth()->user()->role->name === 'SuperAdmin')
                            <div class="mb-3">
                                <label class="form-label">Company</label>
                                <select name="company_id" class="form-select" required>
                                    @foreach($companies as $company)
                                        <option value="{{ $company->id }}">{{ $company->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        @else
                            <input type="hidden" name="company_id" value="{{ auth()->user()->company_id }}">
                        @endif
                        <div class="mb-3">
                            <label class="form-label">Role</label>
                            <select name="role" class="form-select" required>
                                @foreach($roles as $role)
                                    <option value="{{ $role->id }}">{{ $role->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-warning">Invite User</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endif

@if(auth()->user()->role->name === 'SuperAdmin')
    <div class="modal fade" id="createCompanyModal" tabindex="-1" aria-labelledby="createCompanyModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('companies.store') }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="createCompanyModalLabel">Create Company</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Company Name</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Create Company</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endif

@endsection

@section('scripts')
<script>
    $(document).ready(function () {
        $('#dashboard-short-urls-table').DataTable({
            dom: 'Bfrtip',
            buttons: [
                { extend: 'pdfHtml5', text: 'Download PDF' }
            ],
            order: [[0, 'desc']],
        });

        if ($('#dashboard-companies-table').length) {
            $('#dashboard-companies-table').DataTable({
                dom: 'Bfrtip',
                buttons: [
                    { extend: 'pdfHtml5', text: 'Download PDF' }
                ],
                order: [[0, 'desc']],
            });
        }
    });
</script>
@endsection