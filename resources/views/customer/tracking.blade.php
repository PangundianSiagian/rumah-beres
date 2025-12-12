<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tracking - Rumah Beres</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <style>
        body { 
            margin: 0; padding: 0; 
            font-family: 'Poppins', sans-serif; 
            overflow: hidden; /* Supaya tidak bisa di-scroll */
            height: 100vh; 
            background-color: #e5e5e5; 
        }

        /* 1. BACKGROUND PETA (GAMBAR STATIS) */
        .map-background {
            width: 100%; height: 100%;
            /* Gambar Peta Dummy (Bisa diganti gambar peta wilayahmu sendiri) */
            background: url('https://snazzymaps.com/assets/snazzy-maps-example-style-1.png') no-repeat center center;
            background-size: cover;
            position: relative;
        }

        /* 2. KARTU TEKNISI (MENGAMBANG DI KANAN ATAS) */
        .tech-card-float {
            position: absolute; top: 30px; right: 30px;
            background-color: #0a0a0a; /* Hitam */
            color: white;
            padding: 15px 20px;
            border-radius: 15px;
            display: flex; align-items: center; gap: 15px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.3);
            width: 320px;
            z-index: 10; /* Supaya di atas peta */
        }
        .tech-img { width: 50px; height: 50px; border-radius: 10px; object-fit: cover; background: #333; }
        .tech-info { flex: 1; }
        .tech-info h6 { margin: 0; font-weight: 700; font-size: 1rem; }
        .tech-info p { margin: 0; font-size: 0.75rem; color: #aaa; }
        .tech-rating { font-size: 0.75rem; color: #FFD700; margin-top: 2px; }
        
        .btn-back-map {
            background-color: white; color: black;
            width: 35px; height: 35px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            text-decoration: none; font-weight: bold;
            transition: 0.2s;
        }
        .btn-back-map:hover { background-color: #ddd; }

        /* 3. PIN LOKASI (MENGAMBANG DI TENGAH) */
        .marker { position: absolute; display: flex; flex-direction: column; align-items: center; }
        
        /* Lokasi Rumah Customer */
        .marker-home { top: 40%; left: 30%; } /* Atur posisi sesuka hati */
        .label-home {
            background: white; color: black; padding: 5px 12px; border-radius: 8px; 
            font-weight: bold; font-size: 0.8rem; box-shadow: 0 2px 5px rgba(0,0,0,0.2); 
            margin-bottom: 5px; white-space: nowrap;
        }
        .icon-home { font-size: 2.5rem; color: #ff4757; text-shadow: 0 5px 10px rgba(0,0,0,0.3); }

        /* Lokasi Mobil Teknisi */
        .marker-car { top: 55%; left: 60%; } /* Atur posisi sesuka hati */
        .icon-car {
            font-size: 1.5rem; color: #2f3542; background: white; padding: 10px; border-radius: 50%;
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        }

        /* 4. PANEL STATUS BAWAH (ETA & BUTTON) */
        .bottom-panel {
            position: absolute; bottom: 30px; left: 30px; right: 30px;
            background-color: #0a0a0a; /* Hitam */
            color: white;
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 -10px 30px rgba(0,0,0,0.4);
            z-index: 10;
        }

        /* Progress Bar (Garis Jalan) */
        .progress-track {
            position: relative; height: 4px; background-color: #333; border-radius: 10px; margin: 15px 0 25px 0;
        }
        .progress-fill {
            position: absolute; left: 0; top: 0; height: 100%; width: 65%; /* Pura-pura sudah 65% jalan */
            background-color: white; border-radius: 10px;
        }
        .car-icon-progress {
            position: absolute; left: 65%; top: -14px; transform: translateX(-50%);
            color: white; font-size: 1.2rem;
        }

        .panel-content { display: flex; justify-content: space-between; align-items: flex-end; }
        .eta-time { font-size: 1.8rem; font-weight: 700; line-height: 1; margin-bottom: 5px; }
        .eta-details { font-size: 0.8rem; color: #888; }
        
        .btn-contact {
            background-color: #222; border: 1px solid #444; color: white;
            padding: 12px 25px; border-radius: 12px; text-decoration: none; font-size: 0.9rem;
            display: flex; align-items: center; gap: 10px; transition: 0.3s;
        }
        .btn-contact:hover { background-color: white; color: black; }

    </style>
</head>
<body>

    <div class="map-background">
        
        <div class="marker marker-home">
            <div class="label-home">Pick Up Point</div>
            <i class="bi bi-geo-alt-fill icon-home"></i>
            <div style="background:white; padding:2px 8px; border-radius:4px; font-size:0.7rem; font-weight:bold; margin-top:-5px;">Your Home</div>
        </div>

        <div class="marker marker-car">
            <i class="bi bi-car-front-fill icon-car"></i>
        </div>

    </div>

    <div class="tech-card-float">
        <img src="{{ $order->technician->image ? asset('storage/'.$order->technician->image) : 'https://via.placeholder.com/50' }}" class="tech-img">
        
        <div class="tech-info">
            <h6>{{ $order->technician->name }}</h6>
            <p>AC Technician / Specialist</p>
            <div class="tech-rating">
                <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-half"></i>
            </div>
        </div>
        
        <a href="{{ route('chat.show', $order->id) }}" class="btn-back-map">
            <i class="bi bi-arrow-left"></i>
        </a>
    </div>

    <div class="bottom-panel">
        
        <div class="progress-track">
            <div class="progress-fill"></div> <i class="bi bi-car-front-fill car-icon-progress"></i>
        </div>

        <div class="panel-content">
            <div>
                <div class="eta-time">ETA : 25 Mins</div>
                <div class="eta-details">
                    Your Home : <strong>{{ Auth::user()->name }}</strong><br>
                    {{ Auth::user()->address ?? 'Jl. Karawang Barat No. 123' }}
                </div>
            </div>
            
            <a href="{{ route('chat.show', $order->id) }}" class="btn-contact">
                <i class="bi bi-telephone-fill"></i> Contact Technician
            </a>
        </div>

    </div>

</body>
</html>