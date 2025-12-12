<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categories - Rumah Beres</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <style>
        body { background-color: #0a0a0a; color: white; font-family: 'Poppins', sans-serif; min-height: 100vh; padding-bottom: 80px; }
        
        /* HEADER */
        .top-bar { padding: 30px 20px; display: flex; justify-content: space-between; align-items: flex-start; }
        .user-greeting { font-size: 0.9rem; color: #ccc; }
        .user-name { font-size: 1.2rem; font-weight: 700; }
        .user-address { font-size: 0.8rem; color: #888; margin-top: 5px; max-width: 200px; }
        .profile-section { display: flex; align-items: center; gap: 15px; }
        .profile-pic { width: 50px; height: 50px; background-color: #333; border-radius: 12px; overflow: hidden; }
        .profile-pic img { width: 100%; height: 100%; object-fit: cover; }

        /* CATEGORY GRID */
        .page-title { padding: 0 20px 20px 20px; font-size: 1.5rem; font-weight: 700; }
        
        .category-grid {
            display: grid;
            grid-template-columns: 1fr 1fr; /* 2 Kolom */
            gap: 15px;
            padding: 0 20px;
        }

        .category-card {
            background-color: #1a1a1a;
            border: 1px solid #333;
            border-radius: 15px;
            height: 100px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 10px;
            text-decoration: none;
            color: white;
            font-weight: 600;
            font-size: 0.9rem;
            transition: 0.3s;
        }
        .category-card:hover {
            background-color: #333;
            border-color: white;
            color: white;
        }

        /* BOTTOM NAV */
        .bottom-nav {
            display: flex; gap: 15px; padding: 20px;
            position: fixed; bottom: 0; left: 0; right: 0;
            background: linear-gradient(0deg, #0a0a0a 80%, transparent);
        }
        .nav-btn {
            flex: 1; background-color: #1a1a1a; border: 1px solid #333;
            color: white; padding: 15px; border-radius: 15px;
            text-align: center; text-decoration: none; font-weight: 600;
        }
        .nav-btn.active { background-color: #2a2a2a; border-color: #555; }
    </style>
</head>
<body>

    <div class="top-bar">
        <div>
            <div class="user-greeting">Welcome Home!</div>
            <div class="user-name">{{ Auth::user()->name }}</div>
            <div class="user-address">{{ Auth::user()->address ?? 'Alamat belum diatur' }}</div>
        </div>
        <div class="profile-section">
            <i class="bi bi-bell-fill" style="font-size: 1.5rem; color: #ccc;"></i>
            <div class="profile-pic">
                 @if(Auth::user()->image)
                    <img src="{{ asset('storage/'.Auth::user()->image) }}">
                @else
                    <i class="bi bi-person-fill" style="font-size: 2rem; color: #888; display:block; text-align:center;"></i>
                @endif
            </div>
        </div>
    </div>

    <div class="page-title">Categories</div>

    <div class="category-grid">
    @foreach($categories as $category)
        <a href="{{ route('categories.show', $category->slug) }}" class="category-card">
            {{ $category->name }}
        </a>
    @endforeach
    </div>

    <div class="bottom-nav">
        <a href="{{ url('/') }}" class="nav-btn">Home</a>
        <a href="#" class="nav-btn active">Categories</a>
    </div>

</body>
</html>