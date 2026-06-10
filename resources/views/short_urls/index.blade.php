@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Short URLs</h3>
        <div>
            <a href="/invite" class="btn btn-warning me-2">Invite User</a>
            @if(auth()->user()->role->name === 'SuperAdmin')
                <a href="/companies" class="btn btn-secondary me-2">Create Company</a>
            @endif
            <a href="{{ route('short-urls.create') }}" class="btn btn-success">Create URL</a>
        </div>
    </div>

    <table id="short-urls-table" class="table table-bordered table-striped">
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
@endsection

@section('scripts')
<script>
    $(document).ready(function () {
        $('#short-urls-table').DataTable({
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