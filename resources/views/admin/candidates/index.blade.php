@extends('layouts.app')

@section('title', 'Manage Candidates')
@section('container_class', 'container--wide')

@section('content')
<div class="page-header">
    <h1>Manage candidates</h1>
    <p>Add, edit, or remove election candidates</p>
</div>

<div class="admin-nav">
    <a href="{{ route('admin.dashboard') }}">Election results</a>
    <a href="{{ route('admin.candidates.create') }}">Add candidate</a>
    <form method="POST" action="{{ route('admin.logout') }}" style="display:inline;">
        @csrf
        <button type="submit" class="btn btn--outline">Log out</button>
    </form>
</div>

<div class="card">
    <h2>Candidates</h2>
    @if($candidates->isEmpty())
        <p class="mb-0">No candidates yet. <a href="{{ route('admin.candidates.create') }}">Add one</a>.</p>
    @else
        <table class="results-table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Party</th>
                    <th>Votes</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($candidates as $candidate)
                    <tr>
                        <td>{{ $candidate->name }}</td>
                        <td>{{ $candidate->party ?? '—' }}</td>
                        <td>{{ $candidate->votes_count }}</td>
                        <td class="table-actions">
                            <a href="{{ route('admin.candidates.edit', $candidate) }}" class="btn btn--outline">Edit</a>
                            <form method="POST" action="{{ route('admin.candidates.destroy', $candidate) }}" style="display:inline;" class="form-delete">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn--danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection

@push('scripts')
<script>
document.querySelectorAll('.form-delete').forEach(function(form) {
    form.addEventListener('submit', function(e) {
        if (!confirm('Are you sure you want to delete this candidate? Votes for this candidate will also be removed.')) {
            e.preventDefault();
        }
    });
});
</script>
@endpush
