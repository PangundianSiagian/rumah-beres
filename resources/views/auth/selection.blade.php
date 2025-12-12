<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }} - Rumah Beres</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <style>
        body {
            background-color: #121212;
            color: white;
            font-family: 'Poppins', sans-serif;
            height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .navbar-brand {
            font-weight: bold;
            font-size: 1.5rem;
            color: white !important;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .center-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }

        .page-title {
            font-weight: 600;
            margin-bottom: 30px;
            font-size: 2rem;
        }

        .btn-custom {
            border: 2px solid white;
            border-radius: 50px;
            background: transparent;
            color: white;
            width: 300px;
            padding: 12px;
            margin-bottom: 20px;
            font-weight: bold;
            font-size: 1.1rem;
            transition: 0.3s;
            text-decoration: none;
            display: block;
            text-align: center;
        }

        .btn-custom:hover {
            background: white;
            color: black;
        }
    </style>
</head>
<body>

    <div class="container pt-4">
        <a class="navbar-brand" href="{{ url('/') }}">
            <i class="bi bi-houses-fill"></i> Rumah Beres
        </a>
    </div>

    <div class="center-content">
        <h2 class="page-title">{{ $title }}</h2>

        @if($action == 'register')
            <a href="{{ url('/register/customer') }}" class="btn-custom">
                as Customer
            </a>

            <a href="{{ url('/register/technician') }}" class="btn-custom">
                as Technician
            </a>
        @else
            <a href="{{ url('/login') }}" class="btn-custom">
                as Customer
            </a>

            <a href="{{ url('/login') }}" class="btn-custom">
                as Technician
            </a>
        @endif

    </div>

</body>
</html>