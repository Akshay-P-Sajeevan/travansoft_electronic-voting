{{-- Shared email/password (and optional remember) fields for login forms --}}
<div class="form-group">
    <label for="email">Email</label>
    <input type="email" id="email" name="email" value="{{ old('email', $defaultEmail ?? '') }}" required autofocus placeholder="{{ $defaultEmail ?? 'Email' }}">
    @error('email')
        <div class="error">{{ $message }}</div>
    @enderror
</div>
<div class="form-group">
    <label for="password">Password</label>
    <input type="password" id="password" name="password" placeholder="Enter password" required>
    @error('password')
        <div class="error">{{ $message }}</div>
    @enderror
</div>
@if(!empty($showRemember))
    <div class="form-group">
        <label class="checkbox-wrap" style="cursor:pointer;">
            <input type="checkbox" name="remember"> <span>Remember me</span>
        </label>
    </div>
@endif
<button type="submit" class="btn btn--primary btn--block">{{ $submitText ?? 'Log in' }}</button>
