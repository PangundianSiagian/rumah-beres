<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Customer - Rumah Beres</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <style>
        body {
            background-color: #0a0a0a;
            color: white;
            font-family: 'Poppins', sans-serif;
            height: 100vh;
            overflow: hidden; 
        }

        .split-screen {
            display: flex;
            height: 100%;
        }

        /* BAGIAN KIRI (GAMBAR) */
        .left-side {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }
        
        .gear-icon {
            font-size: 15rem;
            color: #333;
            animation: spin 20s linear infinite; 
        }

        @keyframes spin { 100% { transform: rotate(360deg); } }

        /* BAGIAN KANAN (FORM) */
        .right-side {
            flex: 1;
            padding: 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background-color: #121212;
        }

        .form-container {
            max-width: 450px;
            margin: 0 auto;
            width: 100%;
        }

        .brand-logo {
            font-size: 1.2rem;
            font-weight: bold;
            margin-bottom: 40px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .page-title {
            font-size: 1.8rem;
            font-weight: 600;
        }

        .page-subtitle {
            color: #888;
            font-size: 0.9rem;
            margin-bottom: 30px;
        }

        /* CUSTOM INPUT STYLE */
        .form-label {
            font-size: 0.9rem;
            color: #bbb;
            margin-bottom: 5px;
        }
        
        .form-control {
            background-color: #2a2a2a;
            border: none;
            color: white;
            padding: 12px;
            border-radius: 8px;
        }
        
        .form-control:focus {
            background-color: #333;
            color: white;
            box-shadow: none;
            border: 1px solid #555;
        }

        .btn-submit {
            background-color: white;
            color: black;
            font-weight: bold;
            width: 100%;
            padding: 12px;
            border-radius: 50px;
            margin-top: 20px;
            transition: 0.3s;
        }

        .btn-submit:hover {
            background-color: #ddd;
        }

        .login-link {
            text-align: center;
            margin-top: 20px;
            font-size: 0.9rem;
            color: #888;
        }
        .login-link a {
            color: white;
            text-decoration: none;
            font-weight: bold;
        }

        /* Input Password dengan Icon Mata */
        .password-wrapper {
            position: relative;
        }
        .toggle-password {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #888;
        }
    </style>
</head>
<body>

    <div class="split-screen">
        
        <div class="left-side d-none d-md-flex"> 
            <i class="bi bi-gear-wide-connected gear-icon"></i>
        </div>

        <div class="right-side">
            <div class="form-container">
                
                <div class="brand-logo">
                    <i class="bi bi-houses-fill"></i> Rumah Beres
                </div>

                <h2 class="page-title">Create An Account Customer</h2>
                <p class="page-subtitle">Get started in seconds. Unlock exclusive features and manage everything in one place.</p>

                <form action="{{ route('register.customer.submit') }}" method="POST">
                    @csrf 
                    
                    <div class="mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="name" class="form-control" placeholder="Name" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" placeholder="example@email.com" required>
                    </div>

                    <div class="mb-3 password-wrapper">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" id="password" class="form-control" placeholder="••••••••" required>
                        <i class="bi bi-eye-slash toggle-password" onclick="togglePass('password')"></i>
                    </div>

                    <div class="mb-3 password-wrapper">
                        <label class="form-label">Confirm Password</label>
                        <input type="password" name="password_confirmation" id="confirm_password" class="form-control" placeholder="••••••••" required>
                        <i class="bi bi-eye-slash toggle-password" onclick="togglePass('confirm_password')"></i>
                    </div>

                    <button type="submit" class="btn btn-submit">Sign Up</button>

                    <div class="login-link">
                        Already Have an Account? <a href="{{ url('/login-option') }}">Sign In</a>
                    </div>
                </form>

            </div>
        </div>
    </div>

    <script>
        function togglePass(id) {
            var x = document.getElementById(id);
            if (x.type === "password") {
                x.type = "text";
            } else {
                x.type = "password";
            }
        }
    </script>

</body>
</html>