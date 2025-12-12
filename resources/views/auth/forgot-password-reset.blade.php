<h2 class="page-title">Create New Password</h2>
<p class="page-subtitle">Create a new secure password for your account.</p>

<form action="{{ route('password.update') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label class="form-label text-secondary small">Email</label>
        <input type="text" class="form-control" value="{{ session('reset_email') }}" disabled>
    </div>
    
    <div class="mb-3">
        <label class="form-label text-secondary small">New Password</label>
        <input type="password" name="password" class="form-control" placeholder="••••••••" required>
        @error('password') <div class="text-danger">{{ $message }}</div> @enderror
    </div>

    <div class="mb-3">
        <label class="form-label text-secondary small">Confirm Password</label>
        <input type="password" name="password_confirmation" class="form-control" placeholder="••••••••" required>
    </div>

    <button type="submit" class="btn btn-submit">Change Password</button>
</form>