{{-- This view contains the actual form structure --}}
<form method="POST" action="{{ $action }}">
    @csrf {{-- CSRF Protection --}}

    {{-- Display general login errors if any (e.g., "auth.failed") --}}
    @error('email')
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ $message }} {{-- Displays the specific message from ValidationException --}}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @enderror
    @error('password') {{-- Often not needed as failed login usually uses 'email' key --}}
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ $message }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @enderror


    {{-- Email Address --}}
    <div class="mb-3">
        <label for="email" class="form-label">Email Address</label>
        <input type="email" name="email" id="email" class="form-control @error('email', 'login') is-invalid @enderror" value="{{ old('email') }}" required autofocus>
        {{-- @error('email', 'login')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror --}}
    </div>

    {{-- Password --}}
    <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <input type="password" name="password" id="password" class="form-control @error('password', 'login') is-invalid @enderror" required>
        {{-- @error('password', 'login')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror --}}
    </div>

    {{-- Remember Me --}}
    <div class="mb-3 form-check">
        <input type="checkbox" name="remember" id="remember" class="form-check-input">
        <label class="form-check-label" for="remember">
            Remember Me
        </label>
    </div>

    {{-- Submit Button --}}
    <div class="d-grid">
        <button type="submit" class="btn btn-primary">
            Login
        </button>
    </div>

    {{-- Optional: Link to registration --}}
    <p class="mt-3 text-center">
        Don't have an account? <a href="{{ route('register') }}">Register here</a>
    </p>
</form>
