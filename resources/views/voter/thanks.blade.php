@extends('layouts.app')

@section('title', 'Thank You')

@section('content')
<div class="page-header text-center">
    <div class="thanks-icon">✓</div>
    <h1>Thank you for voting</h1>
    <p>Your vote has been recorded successfully.</p>
</div>

<div class="nav-links">
    <form method="POST" action="{{ route('voter.logout') }}" style="display:inline;">
        @csrf
        <button type="submit" class="btn btn--outline">Log out</button>
    </form>
</div>
@endsection
