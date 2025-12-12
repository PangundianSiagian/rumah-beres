<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Video Call - Rumah Beres</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <style>
        body { background-color: #0a0a0a; color: white; font-family: 'Poppins', sans-serif; min-height: 100vh; overflow: hidden; }
        
        /* HEADER (Sama seperti halaman lain) */
        .top-bar { padding: 30px 40px; display: flex; justify-content: space-between; align-items: flex-start; z-index: 10; position: relative; }
        .user-greeting { font-size: 0.9rem; color: #ccc; }
        .user-name { font-size: 1.2rem; font-weight: 700; }
        .profile-pic { width: 50px; height: 50px; background-color: #333; border-radius: 12px; overflow: hidden; }
        .profile-pic img { width: 100%; height: 100%; object-fit: cover; }

        /* CONTAINER VIDEO CALL */
        .call-container {
            position: absolute;
            top: 100px; bottom: 30px; left: 30px; right: 30px;
            border-radius: 20px;
            overflow: hidden;
            background-color: #1e1e1e;
            /* Placeholder Gambar Teknisi (Layar Utama) */
            /* Ganti url ini dengan foto teknisi dari DB nanti */
            background-image: url('https://img.freepik.com/free-photo/portrait-smiling-male-worker-factory_1303-14569.jpg'); 
            background-size: cover;
            background-position: center;
        }

        /* OVERLAY GELAP (Supaya teks terbaca) */
        .overlay {
            position: absolute; top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(0,0,0,0.2);
        }

        /* INFO BAR (KIRI ATAS) */
        .info-badge {
            position: absolute; top: 20px; left: 20px;
            background-color: rgba(20, 20, 20, 0.8);
            backdrop-filter: blur(5px);
            padding: 10px 15px;
            border-radius: 15px;
            display: flex; align-items: center; gap: 15px;
            border: 1px solid rgba(255,255,255,0.1);
        }
        .tech-avatar { width: 40px; height: 40px; border-radius: 10px; object-fit: cover; }
        .call-status { font-size: 0.75rem; color: #4ade80; display: flex; align-items: center; gap: 5px; margin-bottom: 2px; }
        .recording-dot { width: 8px; height: 8px; background-color: #4ade80; border-radius: 50%; animation: pulse 1s infinite; }
        .tech-name-call { font-weight: 700; font-size: 0.95rem; }
        .call-timer { font-size: 0.8rem; color: #ccc; }

        @keyframes pulse { 0% { opacity: 1; } 50% { opacity: 0.5; } 100% { opacity: 1; } }

        /* LAYAR KECIL (CUSTOMER / PiP) */
        .pip-window {
            position: absolute; bottom: 20px; right: 20px;
            width: 160px; height: 220px;
            background-color: #333;
            border-radius: 15px;
            overflow: hidden;
            border: 2px solid rgba(255,255,255,0.2);
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        }
        .pip-window img { width: 100%; height: 100%; object-fit: cover; }

        /* KONTROL TOMBOL (TENGAH) */
        .controls-bar {
            position: absolute; top: 50%; right: 40px; transform: translateY(-50%);
            display: flex; flex-direction: column; gap: 15px;
            background-color: rgba(20, 20, 20, 0.6);
            padding: 15px;
            border-radius: 50px;
            backdrop-filter: blur(10px);
            /* Kalau mau horizontal di bawah seperti Zoom/Google Meet, ganti flex-direction jadi row & atur posisi bottom */
        }
        /* Style Sesuai Gambar Referensi (Horizontal Floating) */
        .floating-controls {
            position: absolute; bottom: 40px; left: 50%; transform: translateX(-50%);
            display: flex; gap: 15px;
            background-color: rgba(0,0,0,0.6);
            padding: 10px 20px;
            border-radius: 50px;
            backdrop-filter: blur(10px);
        }

        .btn-control {
            width: 50px; height: 50px; border-radius: 50%; border: none;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.2rem; cursor: pointer; transition: 0.3s;
            background-color: #333; color: white;
        }
        .btn-control:hover { background-color: #555; }
        
        .btn-end { background-color: #ff4757; color: white; }
        .btn-end:hover { background-color: #ff6b81; }

    </style>
</head>
<body>

    <div class="top-bar">
        <div>
            <div class="user-greeting">Welcome Home!</div>
            <div class="user-name">{{ Auth::user()->name }}</div>
        </div>
        <div class="profile-pic">
             @if(Auth::user()->image)
                <img src="{{ asset('storage/'.Auth::user()->image) }}">
            @else
                <i class="bi bi-person-fill" style="font-size: 2rem; color: #888; display:block; text-align:center;"></i>
            @endif
        </div>
    </div>

    <div class="call-container">
        <div class="overlay"></div>

        <div class="info-badge">
            <img src="{{ $booking->technician->image ? asset('storage/'.$booking->technician->image) : 'https://via.placeholder.com/50' }}" class="tech-avatar">
            <div>
                <div class="call-status"><div class="recording-dot"></div> Ongoing Call</div>
                <div class="tech-name-call">{{ $booking->technician->name }}</div>
                <div style="font-size: 0.7rem; color: #FFD700;">
                    <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                </div>
            </div>
            <div class="call-timer ms-3" style="font-size: 1.2rem; font-weight:600;">11 : 34</div>
        </div>

        <div class="floating-controls">
            <button class="btn-control"><i class="bi bi-mic-fill"></i></button>
            <button class="btn-control"><i class="bi bi-camera-video-fill"></i></button>
            <a href="{{ route('chat.show', $booking->id) }}" class="btn-control btn-end"><i class="bi bi-telephone-x-fill"></i></a>
            <button class="btn-control"><i class="bi bi-three-dots"></i></button>
        </div>

        <div class="pip-window">
            @if(Auth::user()->image)
                <img src="{{ asset('storage/'.Auth::user()->image) }}">
            @else
                <img src="https://img.freepik.com/free-photo/young-bearded-man-with-striped-shirt_273609-5677.jpg"> @endif
        </div>

    </div>

</body>
</html>