@extends('layouts.app')

@section('title', 'E-Voting System')

@section('content')
<div class="hero">
    <h1 class="logo">E-Voting</h1>
    <p class="tagline">Secure electronic voting system</p>
</div>

<div class="page-header">
    <h1>How would you like to continue?</h1>
    <p>Choose your role to sign in or get started</p>
</div>

<div class="role-cards">
    <a href="{{ route('voter.login') }}" class="role-card voter">
        <span class="icon">🗳️</span>
        <h3>Voter</h3>
        <p>Log in to cast your vote, or register if you're new.</p>
    </a>
    <a href="{{ route('admin.login') }}" class="role-card admin">
        <span class="icon">⚙️</span>
        <h3>Admin</h3>
        <p>View results and manage candidates.</p>
    </a>
</div>

<div class="nav-links">
    <a href="{{ route('voter.register') }}">Register as voter</a>
</div>
@endsection
