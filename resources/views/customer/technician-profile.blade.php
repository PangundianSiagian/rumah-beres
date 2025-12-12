<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Technician Profile - Rumah Beres</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <style>
        body { background-color: #0a0a0a; color: white; font-family: 'Poppins', sans-serif; min-height: 100vh; padding-bottom: 50px; }
        
        /* HEADER */
        .top-bar { padding: 30px 40px; display: flex; justify-content: space-between; align-items: flex-start; }
        .user-greeting { font-size: 0.9rem; color: #ccc; }
        .user-name { font-size: 1.2rem; font-weight: 700; }
        .user-address { font-size: 0.8rem; color: #888; margin-top: 5px; max-width: 250px; }
        .profile-pic { width: 50px; height: 50px; background-color: #333; border-radius: 12px; overflow: hidden; }
        .profile-pic img { width: 100%; height: 100%; object-fit: cover; }

        /* NAMA HALAMAN */
        .page-header { padding: 0 40px 20px 40px; display: flex; justify-content: space-between; align-items: center; }
        .tech-main-name { font-size: 1.8rem; font-weight: 700; }
        .btn-back { background-color: white; color: black; border-radius: 50%; width: 35px; height: 35px; display: flex; align-items: center; justify-content: center; text-decoration: none; font-weight: bold; }

        /* CONTENT GRID */
        .profile-container {
            display: grid;
            grid-template-columns: 4fr 8fr; /* Kiri lebih kecil (foto), Kanan lebih lebar (info) */
            gap: 30px;
            padding: 0 40px;
        }

        /* KOLOM KIRI: FOTO & BOOKING */
        .photo-card {
            background-color: #1a1a1a;
            border-radius: 20px;
            padding: 15px;
            border: 1px solid #333;
            text-align: center;
        }
        .big-photo {
            width: 100%;
            height: 300px;
            object-fit: cover;
            border-radius: 15px;
            margin-bottom: 20px;
            background-color: #333;
        }
        .btn-booking {
            display: block;
            width: 100%;
            background-color: #0a0a0a; /* Hitam pekat */
            color: white;
            padding: 15px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            border: 1px solid #444;
            transition: 0.3s;
        }
        .btn-booking:hover { background-color: white; color: black; }

        /* KOLOM KANAN: INFO & REVIEW */
        .info-section h5 { font-weight: 700; margin-bottom: 15px; font-size: 1.1rem; }
        .bio-text { color: #ccc; font-size: 0.9rem; line-height: 1.6; margin-bottom: 30px; text-align: justify; }

        .rating-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; border-bottom: 1px solid #333; padding-bottom: 10px; }
        .rating-score { font-weight: 700; font-size: 1.2rem; }
        
        .review-card {
            background-color: #1a1a1a;
            border-radius: 15px;
            padding: 15px;
            margin-bottom: 15px;
            border: 1px solid #333;
        }
        .reviewer-info { display: flex; align-items: center; gap: 10px; margin-bottom: 10px; }
        .reviewer-img { width: 30px; height: 30px; border-radius: 50%; background-color: #555; object-fit: cover; }
        .reviewer-name { font-weight: 600; font-size: 0.9rem; }
        .review-text { font-size: 0.85rem; color: #bbb; font-style: italic; }
        .review-stars { color: white; font-size: 0.7rem; margin-left: auto; }
    </style>
</head>
<body>

    <div class="top-bar">
        <div>
            <div class="user-greeting">Welcome Home!</div>
            <div class="user-name">{{ Auth::user()->name }}</div>
            <div class="user-address">{{ Auth::user()->address ?? 'Alamat belum diatur' }}</div>
        </div>
        <div class="profile-pic">
             @if(Auth::user()->image)
                <img src="{{ asset('storage/'.Auth::user()->image) }}">
            @else
                <i class="bi bi-person-fill" style="font-size: 2rem; color: #888; display:block; text-align:center;"></i>
            @endif
        </div>
    </div>

    <div class="page-header">
        <div class="tech-main-name">{{ $technician->name }}</div>
        <a href="javascript:history.back()" class="btn-back"><i class="bi bi-arrow-left"></i></a>
    </div>

    <div class="profile-container">
        
        <div class="photo-card">
            <img src="{{ $technician->image ? asset('storage/'.$technician->image) : 'https://via.placeholder.com/300' }}" class="big-photo">
            
            <a href="{{ route('booking.create', $technician->id) }}" class="btn-booking">Booking</a>
        </div>

        <div class="info-section">
            
            <h5>About Me</h5>
            <div class="bio-text">
                {{ $technician->bio ?? 'Teknisi ini belum mengisi biodata lengkap. Namun teknisi ini sudah terverifikasi oleh Rumah Beres dan memiliki sertifikasi yang valid.' }}
            </div>

            <div class="rating-header">
                <h5>Ratings</h5>
                <div class="rating-score">4.5/5.0 <i class="bi bi-star-fill text-white"></i></div>
            </div>

            <div class="review-card">
                <div class="reviewer-info">
                    <img src="https://via.placeholder.com/30" class="reviewer-img">
                    <div class="reviewer-name">Adi Pratama Putra</div>
                    <div class="review-stars">
                        <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-half"></i> 4.8
                    </div>
                </div>
                <div class="review-text">
                    "Luar biasa puas. AC di rumah mati total pas cuaca lagi panas-panasnya. Teknisi responnya cepat sekali, datang tepat waktu."
                </div>
            </div>

            <div class="review-card">
                <div class="reviewer-info">
                    <img src="https://via.placeholder.com/30" class="reviewer-img">
                    <div class="reviewer-name">Gilang Ferdiansyah</div>
                    <div class="review-stars">
                        <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i> 5.0
                    </div>
                </div>
                <div class="review-text">
                    "Pertama kali coba servis lewat aplikasi ini dan puas sekali. Orangnya sopan, penjelasannya detail dari awal pengecekan."
                </div>
            </div>

        </div>
    </div>

</body>
</html>