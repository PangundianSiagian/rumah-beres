<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Details - Rumah Beres</title>
    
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

        /* TITLE & BACK */
        .page-header { padding: 0 40px 20px 40px; display: flex; justify-content: space-between; align-items: center; }
        .page-title { font-size: 1.5rem; font-weight: 700; }
        .btn-back { background-color: white; color: black; border-radius: 50%; width: 35px; height: 35px; display: flex; align-items: center; justify-content: center; text-decoration: none; font-weight: bold; }

        /* GRID LAYOUT */
        .content-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            padding: 0 40px;
        }

        /* CARD STYLE */
        .info-card {
            background-color: #1a1a1a;
            border: 1px solid #333;
            border-radius: 20px;
            padding: 20px;
            margin-bottom: 20px;
        }

        /* TECHNICIAN INFO */
        .card-label { color: #ccc; font-size: 0.9rem; margin-bottom: 15px; font-weight: 600; }
        .tech-flex { display: flex; gap: 15px; align-items: center; }
        .tech-img { width: 60px; height: 60px; background-color: #333; border-radius: 12px; object-fit: cover; }
        .tech-details { flex: 1; }
        .tech-name { font-weight: 700; font-size: 1.1rem; }
        .tech-role { font-size: 0.8rem; color: #aaa; }
        .tech-rating { font-size: 0.85rem; margin-top: 3px; }
        .btn-aboutme { background-color: #333; border: 1px solid #555; color: white; padding: 5px 15px; border-radius: 8px; font-size: 0.75rem; text-decoration: none; }

        /* ITEM INFO */
        .item-name { font-size: 1.4rem; font-weight: 700; text-align: center; margin-top: 10px; }
        .est-time { background-color: #333; color: #ccc; padding: 5px 20px; border-radius: 50px; font-size: 0.8rem; display: inline-block; margin-top: 10px; }

        /* TIMELINE (STATUS ORDER) */
        .status-list { list-style: none; padding: 0; position: relative; margin-top: 10px; }
        .status-item { display: flex; gap: 15px; margin-bottom: 25px; position: relative; }
        
        .status-item::before {
            content: ''; position: absolute; left: 12px; top: 30px; bottom: -25px; width: 2px; background-color: #333; z-index: 0;
        }
        .status-item:last-child::before { display: none; }

        .status-dot {
            width: 26px; height: 26px; background-color: #0a0a0a; border: 2px solid #555; border-radius: 50%; z-index: 1;
            display: flex; align-items: center; justify-content: center; color: black; font-size: 0.8rem;
        }
        .status-dot.active { background-color: white; border-color: white; }
        
        .status-text { flex: 1; }
        .status-title { font-weight: 600; font-size: 0.95rem; }
        .status-desc { font-size: 0.75rem; color: #888; margin-top: 2px; line-height: 1.4; }
        
        .status-icon { font-size: 1.2rem; color: #555; transition: 0.3s; }
        .status-icon:hover { color: white; }

        /* HIGHLIGHT ACTIVE STATE */
        .status-item.highlight {
            background-color: #333;
            padding: 15px;
            border-radius: 15px;
            margin-left: -15px;
            border: 1px solid #555;
        }
        .status-item.highlight .status-dot { margin-left: 15px; }

        /* BUTTONS BOTTOM */
        .action-btns { display: flex; gap: 20px; margin-top: 20px; }
        .btn-action { flex: 1; padding: 12px; border-radius: 50px; text-align: center; font-weight: 600; text-decoration: none; border: 1px solid #333; background-color: #1a1a1a; color: #888; }
        .btn-action.primary { background-color: white; color: black; border: none; }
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
        <div class="page-title">Orders Details</div>
        <a href="{{ url('/') }}" class="btn-back"><i class="bi bi-arrow-left"></i></a>
    </div>

    <div class="content-grid">
        
        <div>
            <div class="info-card">
                <div class="card-label">Technician Info</div>
                <div class="tech-flex">
                    <img src="{{ $order->technician->image ? asset('storage/'.$order->technician->image) : 'https://via.placeholder.com/60' }}" class="tech-img">
                    <div class="tech-details">
                        <div class="tech-name">{{ $order->technician->name }}</div>
                        <div class="tech-role">AC Technician / Specialist</div>
                        <div class="tech-rating">
                            <i class="bi bi-star-fill text-white"></i> 
                            <i class="bi bi-star-fill text-white"></i> 
                            <i class="bi bi-star-fill text-white"></i> 
                            <i class="bi bi-star-fill text-white"></i> 
                            <i class="bi bi-star-half text-white"></i>
                        </div>
                    </div>
                    <a href="#" class="btn-aboutme">About Me</a>
                </div>
            </div>

            <div class="info-card" style="text-align: center; padding: 30px 20px;">
                <div class="item-name">{{ $order->item_name ?? 'Device Name' }}</div>
                <div class="est-time">Estimated Completion Time : 2-3 Hours</div>
            </div>
        </div>

        <div>
            <div class="card-label">Status Order</div>
            
            <ul class="status-list">
                <li class="status-item active">
                    <div class="status-dot active"><i class="bi bi-check"></i></div>
                    <div class="status-text">
                        <div class="status-title">Online Consultation</div>
                        <div class="status-desc">Your technician is diagnosing the issue via video call.</div>
                    </div>
                    
                    <a href="{{ route('chat.show', $order->id) }}" class="status-icon" style="text-decoration: none;">
                        <i class="bi bi-chat-dots-fill"></i>
                    </a>
                </li>

                <li class="status-item active">
                    <div class="status-dot active"><i class="bi bi-check"></i></div>
                    <div class="status-text">
                        <div class="status-title">Generating Quote</div>
                        <div class="status-desc">We are calculating the estimated cost for your approval.</div>
                    </div>
                    <div class="status-icon"><i class="bi bi-currency-dollar"></i></div>
                </li>

                <li class="status-item {{ $order->status == 'pending' || $order->status == 'process' ? 'highlight active' : '' }}">
                    <div class="status-dot {{ $order->status == 'pending' ? 'active' : '' }}"></div>
                    <div class="status-text">
                        <div class="status-title">Technician En-route</div>
                        <div class="status-desc">Your technician is on the way. You can track their location on the map.</div>
                    </div>
                    <div class="status-icon"><i class="bi bi-geo-alt-fill"></i></div>
                </li>

                <li class="status-item">
                    <div class="status-dot"></div>
                    <div class="status-text">
                        <div class="status-title">Service In-progress</div>
                        <div class="status-desc">The technician is currently working on repairing your device.</div>
                    </div>
                    <div class="status-icon"><i class="bi bi-gear-wide-connected"></i></div>
                </li>

                <li class="status-item">
                    <div class="status-dot"></div>
                    <div class="status-text">
                        <div class="status-title">Service Complete</div>
                        <div class="status-desc">Your device has been repaired. Please proceed to payment.</div>
                    </div>
                    <div class="status-icon"><i class="bi bi-check-circle-fill"></i></div>
                </li>
            </ul>

            <div class="action-btns">
                <a href="#" class="btn-action">Pay Now</a>
                <a href="#" class="btn-action">Rating</a>
            </div>
        </div>

    </div>

</body>
</html>