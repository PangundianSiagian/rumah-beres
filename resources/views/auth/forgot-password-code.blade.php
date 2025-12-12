<h2 class="page-title">Enter Verification Code</h2>
<p class="page-subtitle">We have sent a code to <strong>{{ session('reset_email') }}</strong></p>

@if(session('success')) <div class="alert alert-success small">{{ session('success') }} (Cek Log jika belum setup email)</div> @endif

<form action="{{ route('password.verify.submit') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label class="form-label text-secondary small">Email Verification Code</label>
        <input type="text" name="code" class="form-control text-center" placeholder="123456" style="letter-spacing: 5px; font-size: 1.2rem;" required>
        @error('code') <div class="text-danger">{{ $message }}</div> @enderror
    </div>
    <button type="submit" class="btn btn-submit">Verify Code</button>
</form>