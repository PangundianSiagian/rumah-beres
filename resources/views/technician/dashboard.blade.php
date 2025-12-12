<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Technician Dashboard - Rumah Beres</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <style>
        body { background-color: #0a0a0a; color: white; font-family: 'Poppins', sans-serif; min-height: 100vh; padding-bottom: 80px; }
        
        /* HEADER */
        .top-bar { padding: 30px 20px; display: flex; justify-content: space-between; align-items: flex-start; }
        .user-greeting { font-size: 0.9rem; color: #ccc; }
        .user-name { font-size: 1.2rem; font-weight: 700; color: white; }
        .user-address { font-size: 0.8rem; color: #888; margin-top: 5px; max-width: 200px; }
        .profile-section { display: flex; align-items: center; gap: 15px; }
        .notif-icon { font-size: 1.5rem; color: #ccc; }
        .profile-pic { width: 50px; height: 50px; background-color: #333; border-radius: 12px; overflow: hidden; }
        .profile-pic img { width: 100%; height: 100%; object-fit: cover; }

        /* ORDERS SECTION */
        .section-title { padding: 0 20px 15px 20px; font-size: 1.2rem; font-weight: 600; }
        
        .order-card {
            background-color: #1e1e1e;
            border-radius: 15px;
            padding: 20px;
            margin: 0 20px 20px 20px;
            border: 1px solid #333;
            position: relative;
        }
        .order-item { font-size: 1.1rem; font-weight: 700; margin-bottom: 5px; }
        .order-category { color: #aaa; font-size: 0.85rem; }
        .btn-details {
            position: absolute; bottom: 20px; right: 20px;
            background-color: #333; color: white; border: 1px solid #555;
            padding: 5px 15px; border-radius: 8px; font-size: 0.75rem; text-decoration: none;
        }
        
        /* EMPTY STATE (Kalau gak ada order) */
        .empty-state { text-align: center; color: #555; margin-top: 50px; }
        .empty-icon { font-size: 3rem; margin-bottom: 10px; }

        /* BOTTOM NAV BUTTONS */
        .bottom-nav {
            display: flex; gap: 15px; padding: 0 20px;
            margin-top: 20px;
        }
        .nav-btn {
            flex: 1; background-color: #1a1a1a; border: 1px solid #333;
            color: white; padding: 15px; border-radius: 15px;
            text-align: center; text-decoration: none; font-weight: 600;
        }
        .nav-btn.active { background-color: #2a2a2a; border-color: #555; }
        
        /* LOGOUT */
        .logout-btn { display: block; text-align: center; color: #ff6b6b; margin-top: 30px; text-decoration: none; font-size: 0.9rem; }
    </style>
</head>
<body>

    <div class="top-bar">
        <div>
            <div class="user-greeting">Welcome Home!</div>
            <div class="user-name">{{ Auth::user()->name }}</div>
            <div class="user-address">{{ Auth::user()->address ?? 'Location not set' }}</div>
        </div>
        <div class="profile-section">
            <i class="bi bi-bell-fill notif-icon"></i>
            <div class="profile-pic">
                 @if(Auth::user()->image)
                    <img src="{{ asset('storage/'.Auth::user()->image) }}">
                @else
                    <img src="https://via.placeholder.com/50">
                @endif
            </div>
        </div>
    </div>

    <div class="section-title">Orders</div>

    @if($myOrders->isEmpty())
        <div class="empty-state">
            <i class="bi bi-box-seam empty-icon"></i>
            <p>No active orders yet.</p>
        </div>
    @else
        @foreach($myOrders as $order)
        <div class="order-card">
            <div class="order-item">{{ $order->item_type }}</div>
            <div class="order-category">
                Category : {{ Auth::user()->category->name ?? 'General Service' }}
            </div>
            
            <a href="#" class="btn-details">See Details</a>
        </div>
        @endforeach
    @endif

    <div class="bottom-nav">
        <a href="#" class="nav-btn active">Home</a>
        <a href="#" class="nav-btn">Categories</a>
    </div>

    <form action="{{ route('logout') }}" method="POST" class="text-center mt-4">
        @csrf
        <button type="submit" class="btn btn-link logout-btn">Log Out</button>
    </form>

</body>
</html>