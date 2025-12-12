<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Rumah Beres</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <style>
        body {
            background-color: #0a0a0a;
            color: white;
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
        }

        /* HEADER */
        .top-bar {
            padding: 30px 20px;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }
        .user-greeting { font-size: 0.9rem; color: #ccc; }
        .user-name { font-size: 1.2rem; font-weight: 700; color: white; }
        .user-address { font-size: 0.8rem; color: #888; margin-top: 5px; max-width: 200px; }
        
        .profile-section { display: flex; align-items: center; gap: 15px; }
        .notif-icon { font-size: 1.5rem; color: #ccc; cursor: pointer; }
        .profile-pic {
            width: 50px; height: 50px;
            background-color: #333;
            border-radius: 15px;
            display: flex; align-items: center; justify-content: center;
            overflow: hidden;
        }
        .profile-pic img { width: 100%; height: 100%; object-fit: cover; }

        /* PROMO BANNER */
        .promo-banner {
            background: linear-gradient(90deg, #1e1e1e 0%, #000 100%);
            border-radius: 20px;
            padding: 20px;
            margin: 0 20px 30px 20px;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
            border: 1px solid #333;
        }
        .promo-text { flex: 1; z-index: 2; padding-left: 10px; }
        .promo-title { font-size: 1.1rem; font-weight: 600; line-height: 1.4; }
        .promo-code { font-size: 0.8rem; color: #bbb; margin: 10px 0; }
        .btn-book {
            background-color: #333;
            color: white;
            border: 1px solid #555;
            padding: 8px 20px;
            border-radius: 50px;
            font-size: 0.8rem;
            text-decoration: none;
            display: inline-block;
        }
        .promo-img {
            width: 120px;
            height: auto;
            position: absolute;
            right: -10px;
            bottom: -10px;
            z-index: 1;
            /* Placeholder kalau belum ada gambar teknisi */
            opacity: 0.5; 
        }

        /* MENU BUTTONS (Orders & Categories) */
        .menu-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            padding: 0 20px;
        }
        .menu-card {
            background-color: #1a1a1a;
            border-radius: 20px;
            height: 120px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 1.1rem;
            color: white;
            text-decoration: none;
            transition: 0.3s;
            border: 1px solid #333;
        }
        .menu-card:hover {
            background-color: #333;
            border-color: white;
        }

        /* LOGOUT BUTTON (Tambahan biar bisa keluar) */
        .logout-btn {
            position: fixed; bottom: 30px; left: 50%; transform: translateX(-50%);
            color: #ff6b6b; text-decoration: none; font-size: 0.9rem;
        }
    </style>
</head>
<body>

    <div class="top-bar">
        <div>
            <div class="user-greeting">Welcome Home!</div>
            <div class="user-name">{{ Auth::user()->name }}</div>
            <div class="user-address">
                {{ Auth::user()->address ?? 'Karawang, Jawa Barat, Indonesia' }}
            </div>
        </div>
        <div class="profile-section">
            <i class="bi bi-bell-fill notif-icon"></i>
            <div class="profile-pic">
                @if(Auth::user()->image)
                    <img src="{{ asset('storage/'.Auth::user()->image) }}" alt="Profile">
                @else
                    <i class="bi bi-person-fill" style="font-size: 1.5rem; color: #888;"></i>
                @endif
            </div>
        </div>
    </div>

    <div class="promo-banner">
        <img src="https://via.placeholder.com/150" class="promo-img" style="left: -20px; right: auto; opacity: 0.8;">

        <div style="flex: 1;"></div> <div class="promo-text text-end">
            <div class="promo-title">
                Get a 35% discount<br>
                on television repair<br>
                services
            </div>
            <div class="promo-code">Code: PRM1F23</div>
            <a href="#" class="btn-book">Book Now</a>
        </div>
    </div>

    <div class="menu-grid">
    <a href="#" class="menu-card">
        Orders
    </a>
    <a href="{{ route('categories.index') }}" class="menu-card">
        Categories
    </a>
    </div>

    <form action="{{ route('logout') }}" method="POST" class="text-center">
        @csrf
        <button type="submit" class="btn btn-link logout-btn">Log Out</button>
    </form>

</body>
</html>