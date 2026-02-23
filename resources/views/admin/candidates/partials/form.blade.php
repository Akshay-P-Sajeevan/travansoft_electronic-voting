{{-- Shared candidate form for create and edit. Pass $candidate for edit, omit for create. --}}
<form method="POST" action="{{ isset($candidate) ? route('admin.candidates.update', $candidate) : route('admin.candidates.store') }}">
    @csrf
    @if(isset($candidate))
        @method('PUT')
    @endif
    <div class="form-group">
        <label for="name">Name</label>
        <input type="text" id="name" name="name" value="{{ old('name', $candidate->name ?? '') }}" required>
        @error('name')
            <div class="error">{{ $message }}</div>
        @enderror
    </div>
    <div class="form-group">
        <label for="party">Party (optional)</label>
        <input type="text" id="party" name="party" value="{{ old('party', $candidate->party ?? '') }}">
        @error('party')
            <div class="error">{{ $message }}</div>
        @enderror
    </div>
    <div class="form-group">
        <label for="description">Description (optional)</label>
        <textarea id="description" name="description" rows="3">{{ old('description', $candidate->description ?? '') }}</textarea>
        @error('description')
            <div class="error">{{ $message }}</div>
        @enderror
    </div>
    <button type="submit" class="btn btn--primary">{{ isset($candidate) ? 'Update candidate' : 'Add candidate' }}</button>
</form>
