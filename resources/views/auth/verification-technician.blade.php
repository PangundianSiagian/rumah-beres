<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verification Technician - Rumah Beres</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <style>
        body { background-color: #0a0a0a; color: white; font-family: 'Poppins', sans-serif; height: 100vh; overflow: hidden; }
        .split-screen { display: flex; height: 100%; }
        .left-side { flex: 1; display: flex; align-items: center; justify-content: center; position: relative; }
        .check-icon { font-size: 15rem; color: #ccc; animation: float 3s ease-in-out infinite; }
        @keyframes float { 0% { transform: translateY(0px); } 50% { transform: translateY(-20px); } 100% { transform: translateY(0px); } }
        .right-side { flex: 1; padding: 40px; display: flex; flex-direction: column; justify-content: center; background-color: #121212; overflow-y: auto; }
        .form-container { max-width: 500px; margin: 0 auto; width: 100%; }
        .brand-logo { font-size: 1.2rem; font-weight: bold; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; }
        .page-title { font-size: 1.8rem; font-weight: 600; }
        .page-subtitle { color: #888; font-size: 0.9rem; margin-bottom: 20px; }
        .form-label { font-size: 0.85rem; color: #bbb; margin-bottom: 5px; }
        .form-control, .form-select { background-color: #2a2a2a; border: 1px solid #444; color: white; padding: 10px; border-radius: 8px; font-size: 0.9rem; }
        .form-control:focus, .form-select:focus { background-color: #333; color: white; box-shadow: none; border-color: white; }
        input[type="file"]::file-selector-button { background-color: #444; color: white; border: none; border-radius: 5px; margin-right: 10px; }
        .btn-submit { background-color: transparent; color: white; border: 2px solid white; font-weight: bold; width: 100%; padding: 10px; border-radius: 50px; margin-top: 20px; transition: 0.3s; }
        .btn-submit:hover { background-color: white; color: black; }
        
        /* WARNA ERROR */
        .text-danger { color: #ff6b6b !important; font-size: 0.8rem; margin-top: 5px; }
    </style>
</head>
<body>

    <div class="split-screen">
        <div class="left-side d-none d-md-flex">
            <i class="bi bi-patch-check-fill check-icon"></i>
        </div>

        <div class="right-side">
            <div class="form-container">
                
                <div class="brand-logo">
                    <i class="bi bi-houses-fill"></i> Rumah Beres
                </div>

                <h2 class="page-title">Verification</h2>
                <p class="page-subtitle">Upload documents to verify your account.</p>

                <form action="{{ route('technician.verification.submit') }}" method="POST" enctype="multipart/form-data">
                    @csrf 
                    
                    <div class="mb-3">
                        <label class="form-label">Service Specialization</label>
                        <select name="specialization" class="form-select">
                            <option selected disabled>Select your skill...</option>
                            <option value="ac">Cooling & Air Treatment (AC)</option>
                            <option value="water">Water Pumps & Heaters</option>
                            <option value="cleaning">Home Cleaning</option>
                            <option value="electric">Electronics & Gadgets</option>
                        </select>
                        @error('specialization') <div class="text-danger">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Identity Card (KTP)</label>
                        <input type="file" name="ktp_image" class="form-control" accept="image/*">
                        @error('ktp_image') <div class="text-danger">{{ $message }} (Max: 2MB)</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Professional Certification</label>
                        <input type="file" name="cert_image" class="form-control" accept="image/*, .pdf">
                        @error('cert_image') <div class="text-danger">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">ATM Card (For Payment)</label>
                        <input type="file" name="atm_image" class="form-control" accept="image/*">
                        @error('atm_image') <div class="text-danger">{{ $message }} (Max: 2MB)</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Home Address</label>
                        <input type="text" name="address" class="form-control" placeholder="Alamat Lengkap..." value="{{ old('address') }}">
                        @error('address') <div class="text-danger">{{ $message }}</div> @enderror
                    </div>

                    <button type="submit" class="btn btn-submit">Verification</button>

                </form>

            </div>
        </div>
    </div>

</body>
</html>