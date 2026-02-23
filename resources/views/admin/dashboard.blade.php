@extends('layouts.app')

@section('title', 'Election Results')
@section('container_class', 'container--wide')

@section('content')
<div class="dashboard-header">
    <div>
        <h1>Election Results</h1>
        <p class="dashboard-subtitle">Overview of votes and results</p>
    </div>
    <div class="admin-nav admin-nav--end">
        <a href="{{ route('admin.candidates.index') }}">Manage candidates</a>
        <form method="POST" action="{{ route('admin.logout') }}" style="display:inline;">
            @csrf
            <button type="submit" class="btn btn--outline btn--sm">Log out</button>
        </form>
    </div>
</div>

<div class="stat-cards">
    <div class="stat-card">
        <span class="stat-card__icon">🗳️</span>
        <div class="stat-card__content">
            <span class="stat-card__value">{{ $totalVotes }}</span>
            <span class="stat-card__label">Total votes</span>
        </div>
    </div>
    <div class="stat-card">
        <span class="stat-card__icon">👤</span>
        <div class="stat-card__content">
            <span class="stat-card__value">{{ $candidatesCount }}</span>
            <span class="stat-card__label">Candidates</span>
        </div>
    </div>
</div>

@if($results->isEmpty())
    <div class="card">
        <p class="mb-0">No candidates or votes yet. <a href="{{ route('admin.candidates.index') }}">Add candidates</a> to get started.</p>
    </div>
@else
    <div class="card">
        <h2>Results chart</h2>
        <div class="chart-bars">
            @php $maxVotes = $results->max('votes_count') ?: 1; @endphp
            @foreach($results as $row)
                @php $pct = $totalVotes > 0 ? ($row->votes_count / $totalVotes) * 100 : 0; @endphp
                <div class="chart-bar">
                    <div class="chart-bar__label">
                        <span class="chart-bar__name">{{ $row->name }}</span>
                        <span class="chart-bar__meta">{{ $row->votes_count }} votes · {{ number_format($pct, 1) }}%</span>
                    </div>
                    <div class="chart-bar__track">
                        <div class="chart-bar__fill" style="width: {{ $pct }}%;" data-pct="{{ $pct }}"></div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="card">
        <h2>Results by candidate</h2>
        <div class="table-wrap">
            <table class="results-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Candidate</th>
                        <th>Party</th>
                        <th>Votes</th>
                        <th>Share</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($results as $index => $row)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $row->name }}</td>
                            <td>{{ $row->party ?? '—' }}</td>
                            <td>{{ $row->votes_count }}</td>
                            <td>{{ $totalVotes > 0 ? number_format(($row->votes_count / $totalVotes) * 100, 1) : 0 }}%</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif
@endsection

@push('scripts')
<script>
(function() {
    document.querySelectorAll('.chart-bar__fill').forEach(function(fill) {
        var w = fill.getAttribute('data-pct') || '0';
        fill.style.width = '0';
        requestAnimationFrame(function() {
            fill.style.transition = 'width 0.6s ease-out';
            fill.style.width = w + '%';
        });
    });
})();
</script>
@endpush
