<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Form - Rumah Beres</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <style>
        body { background-color: #0a0a0a; color: white; font-family: 'Poppins', sans-serif; min-height: 100vh; }
        
        /* HEADER */
        .top-bar { padding: 30px 40px; display: flex; justify-content: space-between; align-items: flex-start; }
        .user-greeting { font-size: 0.9rem; color: #ccc; }
        .user-name { font-size: 1.2rem; font-weight: 700; }
        .user-address { font-size: 0.8rem; color: #888; margin-top: 5px; max-width: 250px; }
        .profile-pic { width: 50px; height: 50px; background-color: #333; border-radius: 12px; overflow: hidden; }
        .profile-pic img { width: 100%; height: 100%; object-fit: cover; }

        /* CONTAINER FORM (MODAL STYLE) */
        .form-wrapper {
            display: flex; justify-content: center; padding: 20px;
        }
        
        .booking-card {
            background-color: #161616;
            width: 100%;
            max-width: 900px;
            padding: 40px;
            border-radius: 20px;
            border: 1px solid #333;
        }

        .tech-name-header { font-size: 1.5rem; font-weight: 700; margin-bottom: 30px; }
        
        /* FORM GRID */
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr; /* Kiri Kanan */
            gap: 40px;
        }

        .form-label { color: #888; font-size: 0.9rem; margin-bottom: 8px; }
        
        .form-control, .form-select {
            background-color: #2a2a2a;
            border: none;
            color: white;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .form-control:focus, .form-select:focus {
            background-color: #333; color: white; box-shadow: none; border: 1px solid #555;
        }
        
        textarea.form-control {
            height: 200px; /* Tinggi Description */
            resize: none;
        }

        /* BUTTONS */
        .btn-group-custom { display: flex; gap: 15px; margin-top: 20px; }
        
        .btn-cancel {
            background-color: transparent; border: 1px solid #555; color: white;
            padding: 10px 30px; border-radius: 8px; font-weight: 600; text-decoration: none;
        }
        .btn-booking {
            background-color: white; border: none; color: black;
            padding: 10px 30px; border-radius: 8px; font-weight: 600;
        }
        .btn-booking:hover { background-color: #ddd; }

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

    <div class="form-wrapper">
        <div class="booking-card">
            
            <div class="tech-name-header">{{ $technician->name }}</div>

            <form action="{{ route('booking.store') }}" method="POST">
                @csrf
                <input type="hidden" name="technician_id" value="{{ $technician->id }}">

                <div class="form-grid">
                    <div>
                        <div class="mb-3">
                            <label class="form-label">Home Appliances</label>
                            <input type="text" name="item_name" class="form-control" placeholder="e.g. Midea MSAF-05CRN2" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Category</label>
                            <select name="category_id" class="form-select">
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="btn-group-custom">
                            <a href="javascript:history.back()" class="btn-cancel">Cancel</a>
                            <button type="submit" class="btn-booking">Booking</button>
                        </div>
                    </div>

                    <div>
                        <label class="form-label">Description</label>
                        <textarea name="problem_description" class="form-control" placeholder="Lorem ipsum dolor sit amet, consectetur adipiscing elit..."></textarea>
                    </div>
                </div>

            </form>

        </div>
    </div>

</body>
</html>