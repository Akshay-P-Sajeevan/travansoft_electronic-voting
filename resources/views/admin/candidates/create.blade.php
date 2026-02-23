@extends('layouts.app')

@section('title', 'Add Candidate')
@section('container_class', 'container--wide')

@section('content')
<div class="page-header">
    <h1>Add candidate</h1>
    <p>Create a new election candidate</p>
</div>

<div class="admin-nav">
    <a href="{{ route('admin.candidates.index') }}">← Back to candidates</a>
    <a href="{{ route('admin.dashboard') }}">Results</a>
</div>

<div class="card">
    <h2>New candidate</h2>
    @include('admin.candidates.partials.form')
</div>
@endsection
