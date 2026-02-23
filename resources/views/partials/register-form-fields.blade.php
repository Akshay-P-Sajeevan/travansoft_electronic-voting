{{-- Shared registration form fields (name, email, password, confirm) --}}
<div class="form-group">
    <label for="name">Full name</label>
    <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus placeholder="Enter your full name">
    @error('name')
        <div class="error">{{ $message }}</div>
    @enderror
</div>
<div class="form-group">
    <label for="email">Email</label>
    <input type="email" id="email" name="email" value="{{ old('email') }}" required placeholder="you@example.com">
    @error('email')
        <div class="error">{{ $message }}</div>
    @enderror
</div>
<div class="form-group">
    <label for="password">Password</label>
    <input type="password" id="password" name="password" required placeholder="Min. 8 characters">
    @error('password')
        <div class="error">{{ $message }}</div>
    @enderror
</div>
<div class="form-group">
    <label for="password_confirmation">Confirm password</label>
    <input type="password" id="password_confirmation" name="password_confirmation" required placeholder="Repeat password">
</div>
<button type="submit" class="btn btn--primary btn--block">Register</button>
