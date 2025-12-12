<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Rumah Beres</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <style>
        body { background-color: #0a0a0a; color: white; font-family: 'Poppins', sans-serif; height: 100vh; overflow: hidden; }
        .split-screen { display: flex; height: 100%; }
        
        /* KIRI: GEMBOK 3D */
        .left-side { flex: 1; display: flex; align-items: center; justify-content: center; position: relative; }
        .lock-icon { font-size: 15rem; color: #ccc; }

        /* KANAN: FORM */
        .right-side { flex: 1; padding: 50px; display: flex; flex-direction: column; justify-content: center; background-color: #121212; }
        .form-container { max-width: 450px; margin: 0 auto; width: 100%; }
        .brand-logo { font-size: 1.2rem; font-weight: bold; margin-bottom: 40px; display: flex; align-items: center; gap: 10px; }
        .page-title { font-size: 1.8rem; font-weight: 600; }
        .page-subtitle { color: #888; font-size: 0.9rem; margin-bottom: 30px; }
        
        .form-control { background-color: #2a2a2a; border: none; color: white; padding: 12px; border-radius: 8px; }
        .form-control:focus { background-color: #333; color: white; box-shadow: none; border: 1px solid #555; }
        .form-label { color: #bbb; font-size: 0.9rem; }
        
        .btn-submit { background-color: white; color: black; font-weight: bold; width: 100%; padding: 12px; border-radius: 50px; margin-top: 20px; transition: 0.3s; }
        .btn-submit:hover { background-color: #ddd; }

        .links { display: flex; justify-content: space-between; margin-top: 15px; font-size: 0.85rem; }
        .links a { color: #bbb; text-decoration: none; }
        .links a:hover { color: white; }
        
        .alert-success { background-color: #198754; color: white; border: none; }
        .text-danger { font-size: 0.85rem; margin-top: 5px; }
    </style>
</head>
<body>

    <div class="split-screen">
        <div class="left-side d-none d-md-flex">
            <i class="bi bi-shield-lock-fill lock-icon"></i>
        </div>

        <div class="right-side">
            <div class="form-container">
                
                <div class="brand-logo">
                    <i class="bi bi-houses-fill"></i> Rumah Beres
                </div>

                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                <h2 class="page-title">Login Now To Your Account</h2>
                <p class="page-subtitle">Access your account to manage settings, explore features.</p>

                <form action="{{ route('login.submit') }}" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" placeholder="adipratama@email.com" value="{{ old('email') }}" required>
                        @error('email')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                    </div>

                    <button type="submit" class="btn btn-submit">Sign In</button>

                    <div class="links">
                         <div>
                            <input type="checkbox" id="remember" name="remember"> <label for="remember">Remember Me</label>
                         </div>
    
                    <a href="{{ route('password.request') }}">Forgot Password?</a>
                    </div>

                    <div class="text-center mt-4" style="font-size: 0.9rem; color: #888;">
                        Don't Have an Account? <a href="{{ url('/register-option') }}" style="color: white; font-weight: bold;">Sign Up</a>
                    </div>

                </form>
            </div>
        </div>
    </div>

</body>
</html>