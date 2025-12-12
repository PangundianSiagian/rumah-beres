<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Technician List - Rumah Beres</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <style>
        body { background-color: #0a0a0a; color: white; font-family: 'Poppins', sans-serif; min-height: 100vh; padding-bottom: 80px; }
        
        /* HEADER (Sama kayak Dashboard) */
        .top-bar { padding: 30px 20px; display: flex; justify-content: space-between; align-items: flex-start; }
        .user-greeting { font-size: 0.9rem; color: #ccc; }
        .user-name { font-size: 1.2rem; font-weight: 700; }
        .user-address { font-size: 0.8rem; color: #888; margin-top: 5px; max-width: 200px; }
        .profile-pic { width: 50px; height: 50px; background-color: #333; border-radius: 12px; overflow: hidden; }
        .profile-pic img { width: 100%; height: 100%; object-fit: cover; }

        /* JUDUL KATEGORI */
        .category-header {
            padding: 0 20px 20px 20px;
            display: flex; justify-content: space-between; align-items: center;
        }
        .cat-title { font-size: 1.3rem; font-weight: 700; }
        .btn-back {
            background-color: white; color: black; border-radius: 50%; width: 35px; height: 35px;
            display: flex; align-items: center; justify-content: center; text-decoration: none; font-weight: bold;
        }

        /* LIST TEKNISI */
        .tech-list { padding: 0 20px; }
        
        .tech-card {
            background-color: #1e1e1e; /* Abu-abu gelap sesuai gambar */
            border-radius: 15px;
            padding: 15px;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 15px;
            border: 1px solid #333;
        }
        
        .tech-img {
            width: 70px; height: 70px; background-color: #333; border-radius: 12px; object-fit: cover;
        }
        
        .tech-info { flex: 1; }
        .tech-name { font-weight: 700; font-size: 1rem; margin-bottom: 2px; }
        .tech-role { font-size: 0.75rem; color: #aaa; margin-bottom: 5px; }
        .tech-rating { color: #fff; font-size: 0.8rem; }
        
        .btn-profile {
            background-color: transparent;
            border: 1px solid #555;
            color: #ccc;
            padding: 5px 15px;
            border-radius: 50px;
            font-size: 0.7rem;
            text-decoration: none;
            white-space: nowrap;
        }
        .btn-profile:hover { background-color: white; color: black; }

        /* EMPTY STATE */
        .empty-state { text-align: center; margin-top: 50px; color: #555; }
    </style>
</head>
<body>

    <div class="top-bar">
        <div>
            <div class="user-greeting">Welcome Home!</div>
            <div class="user-name">{{ Auth::user()->name }}</div>
            <div class="user-address">{{ Auth::user()->address ?? 'Lokasi belum diatur' }}</div>
        </div>
        <div class="profile-pic">
             @if(Auth::user()->image)
                <img src="{{ asset('storage/'.Auth::user()->image) }}">
            @else
                <i class="bi bi-person-fill" style="font-size: 2rem; color: #888; display:block; text-align:center;"></i>
            @endif
        </div>
    </div>

    <div class="category-header">
        <div class="cat-title">{{ $category->name }}</div>
        <a href="{{ route('categories.index') }}" class="btn-back">
            <i class="bi bi-arrow-left"></i>
        </a>
    </div>

    <div class="tech-list">
        
        @if($technicians->isEmpty())
            <div class="empty-state">
                <i class="bi bi-people" style="font-size: 3rem;"></i>
                <p>No technician available in this category yet.</p>
            </div>
        @else
            @foreach($technicians as $tech)
            <div class="tech-card">
                <img src="{{ $tech->image ? asset('storage/'.$tech->image) : 'https://via.placeholder.com/70' }}" class="tech-img">
                
                <div class="tech-info">
                    <div class="tech-name">{{ $tech->name }}</div>
                    <div class="tech-role">Category : Technician / Specialist</div>
                    
                    <div class="tech-rating">
                        <i class="bi bi-star-fill text-white"></i>
                        <i class="bi bi-star-fill text-white"></i>
                        <i class="bi bi-star-fill text-white"></i>
                        <i class="bi bi-star-fill text-white"></i>
                        <i class="bi bi-star-half text-white"></i>
                    </div>
                </div>

                <a href="{{ route('technician.show', $tech->id) }}" class="btn-profile">See Profile</a>
            </div>
            @endforeach
        @endif

    </div>

    <div style="height: 20px;"></div>

</body>
</html>