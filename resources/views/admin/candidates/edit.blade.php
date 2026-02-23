@extends('layouts.app')

@section('title', 'Edit Candidate')
@section('container_class', 'container--wide')

@section('content')
<div class="page-header">
    <h1>Edit candidate</h1>
    <p>Update {{ $candidate->name }}</p>
</div>

<div class="admin-nav">
    <a href="{{ route('admin.candidates.index') }}">Back to candidates</a>
    <a href="{{ route('admin.dashboard') }}">Results</a>
</div>

<div class="card">
    <h2>Edit candidate</h2>
    <form method="POST" action="{{ route('admin.candidates.update', $candidate) }}">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label for="name">Name</label>
            <input type="text" id="name" name="name" value="{{ old('name', $candidate->name) }}" required>
            @error('name')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>
        <div class="form-group">
            <label for="party">Party (optional)</label>
            <input type="text" id="party" name="party" value="{{ old('party', $candidate->party) }}">
            @error('party')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>
        <div class="form-group">
            <label for="description">Description (optional)</label>
            <textarea id="description" name="description" rows="3">{{ old('description', $candidate->description) }}</textarea>
            @error('description')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>
        <button type="submit" class="btn btn--primary">Update candidate</button>
    </form>
</div>
@endsection
