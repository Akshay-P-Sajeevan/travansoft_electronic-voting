@extends('layouts.app')

@section('title', 'Cast Your Vote')

@section('content')
<div class="page-header">
    <h1>Cast Your Vote</h1>
    <p>Select your preferred candidate. You can only vote once.</p>
</div>

@if($candidates->isEmpty())
    <div class="card">
        <p class="mb-0">No candidates are available for this election yet. Please check back later.</p>
    </div>
@else
    <div class="card">
        <h2>Select a candidate</h2>
        <form method="POST" action="{{ route('vote.store') }}" id="vote-form">
            @csrf
            <ul class="candidate-list">
                @foreach($candidates as $candidate)
                    <li class="candidate-item" data-candidate-id="{{ $candidate->id }}">
                        <input type="radio" name="candidate_id" id="candidate-{{ $candidate->id }}" value="{{ $candidate->id }}" required>
                        <label for="candidate-{{ $candidate->id }}" class="candidate-info">
                            <strong>{{ $candidate->name }}</strong>
                            @if($candidate->party)
                                <span>{{ $candidate->party }}</span>
                            @endif
                            @if($candidate->description)
                                <span>{{ Str::limit($candidate->description, 120) }}</span>
                            @endif
                        </label>
                    </li>
                @endforeach
            </ul>
            @error('candidate_id')
                <div class="error mt-1">{{ $message }}</div>
            @enderror
            <div class="mt-2">
                <button type="submit" class="btn btn--accent btn--block">Submit vote</button>
            </div>
        </form>
    </div>
@endif

<div class="nav-links">
    <form method="POST" action="{{ route('voter.logout') }}" style="display:inline;">
        @csrf
        <button type="submit" class="btn btn--outline">Log out</button>
    </form>
</div>
@endsection

@push('scripts')
<script>
(function() {
    var items = document.querySelectorAll('.candidate-item');
    items.forEach(function(item) {
        item.addEventListener('click', function(e) {
            if (e.target.type === 'radio') return;
            var radio = item.querySelector('input[type="radio"]');
            radio.checked = true;
            items.forEach(function(i) { i.classList.remove('selected'); });
            item.classList.add('selected');
        });
    });
    document.querySelectorAll('input[name="candidate_id"]').forEach(function(r) {
        r.addEventListener('change', function() {
            items.forEach(function(i) {
                i.classList.toggle('selected', i.querySelector('input').checked);
            });
        });
    });
})();
</script>
@endpush
