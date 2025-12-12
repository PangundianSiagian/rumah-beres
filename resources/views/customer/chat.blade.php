<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat Consultation - Rumah Beres</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <style>
        body { background-color: #0a0a0a; color: white; font-family: 'Poppins', sans-serif; height: 100vh; display: flex; flex-direction: column; }
        
        /* HEADER KHUSUS CHAT */
        .chat-header {
            padding: 20px 30px;
            background-color: #1a1a1a;
            border-bottom: 1px solid #333;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .tech-info { display: flex; align-items: center; gap: 15px; }
        .tech-img { width: 50px; height: 50px; border-radius: 12px; background: #333; object-fit: cover; }
        .tech-name { font-weight: 700; font-size: 1.1rem; line-height: 1.2; }
        .tech-role { font-size: 0.8rem; color: #aaa; }
        .header-actions { display: flex; gap: 15px; }
        .btn-icon { color: white; font-size: 1.5rem; text-decoration: none; }

        /* AREA CHAT */
        .chat-area {
            flex: 1;
            padding: 30px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 20px;
            background-color: #0a0a0a;
        }

        /* BUBBLE CHAT */
        .message-row { display: flex; width: 100%; }
        .message-row.technician { justify-content: flex-start; }
        .message-row.customer { justify-content: flex-end; }

        .bubble {
            max-width: 70%;
            padding: 15px 20px;
            border-radius: 15px;
            font-size: 0.9rem;
            line-height: 1.5;
            position: relative;
        }
        
        .message-row.technician .bubble {
            background-color: #1e1e1e;
            color: #ddd;
            border-bottom-left-radius: 2px;
        }

        .message-row.customer .bubble {
            background-color: #333; 
            color: white;
            border-bottom-right-radius: 2px;
        }

        /* WIDGET VIDEO CALL & PAYMENT */
        .widget-bubble {
            background-color: #1e1e1e;
            padding: 15px;
            border-radius: 15px;
            border: 1px solid #333;
            width: 100%;
            max-width: 400px;
        }
        .widget-row { display: flex; align-items: center; gap: 10px; margin-top: 10px; }
        .btn-widget {
            background-color: #2a2a2a; border: 1px solid #444; color: white;
            padding: 8px 15px; border-radius: 8px; font-size: 0.8rem; text-decoration: none;
            display: flex; align-items: center; gap: 5px;
        }
        .btn-widget:hover { background-color: white; color: black; }

        /* INPUT AREA */
        .input-area {
            padding: 20px;
            background-color: #1a1a1a;
            border-top: 1px solid #333;
            display: flex; gap: 10px;
        }
        .chat-input {
            flex: 1; background-color: #0a0a0a; border: 1px solid #333; color: white;
            padding: 12px 20px; border-radius: 50px; outline: none;
        }
        .btn-send {
            width: 50px; height: 50px; border-radius: 50%; background-color: white; color: black;
            border: none; display: flex; align-items: center; justify-content: center;
        }
    </style>
</head>
<body>

    <div class="chat-header">
        <div class="tech-info">
            <img src="{{ $booking->technician->image ? asset('storage/'.$booking->technician->image) : 'https://via.placeholder.com/50' }}" class="tech-img">
            <div>
                <div class="tech-name">{{ $booking->technician->name }}</div>
                <div class="tech-role">AC Technician / Specialist</div>
                <div style="font-size: 0.8rem; color: #FFD700;">
                    <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-half"></i>
                </div>
            </div>
        </div>
        <div class="header-actions">
            <a href="{{ route('chat.video', $booking->id) }}" class="btn-icon"><i class="bi bi-camera-video-fill"></i></a>
            <a href="{{ route('orders.show', $booking->id) }}" class="btn-icon"><i class="bi bi-arrow-left-circle-fill"></i></a>
        </div>
    </div>

    <div class="chat-area">
        
        <div class="message-row technician">
            <div class="bubble">
                Selamat sore, Bapak. Perkenalkan, saya {{ $booking->technician->name }}, teknisi dari Rumah Beres.
            </div>
        </div>

        <div class="message-row customer">
            <div class="bubble">
                Baik, Bapak, saya mengerti keluhannya. Boleh kita video call sebentar?
            </div>
        </div>

        <div class="message-row technician">
            <div class="widget-bubble">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <i class="bi bi-camera-video"></i> <span>Video Call Ended</span>
                </div>
                <div class="widget-row">
                    <div style="background:#333; padding:5px 10px; border-radius:5px; font-size:0.8rem;">11 M 34 S</div>
                    <a href="{{ route('chat.video', $booking->id) }}" class="btn-widget">Join Call</a>
                </div>
            </div>
        </div>

        <div class="message-row technician">
            <div class="bubble">
                Baik, Bapak, terima kasih. Saya siap berangkat sekarang.
            </div>
        </div>

        <div class="message-row technician">
            <div class="widget-bubble">
                <div>Service & Sparepart Details</div>
                <div class="widget-row" style="flex-wrap: wrap;">
                    <a href="#" class="btn-widget"><i class="bi bi-cash"></i> Payment</a>
                    <a href="#" class="btn-widget">See Detail</a>
                    
                    <a href="{{ route('booking.track', $booking->id) }}" class="btn-widget">
                        <i class="bi bi-geo-alt"></i> Tracking
                    </a>
                    
                    <a href="{{ route('booking.track', $booking->id) }}" class="btn-widget">
                        View on Map
                    </a>
                </div>
            </div>
        </div>

        @foreach($messages as $msg)
            <div class="message-row {{ $msg->sender_id == Auth::id() ? 'customer' : 'technician' }}">
                <div class="bubble">
                    {{ $msg->message }}
                </div>
            </div>
        @endforeach

    </div>

    <form action="{{ route('chat.store', $booking->id) }}" method="POST" class="input-area">
        @csrf
        <input type="text" name="message" class="chat-input" placeholder="Type a message..." required autocomplete="off">
        <button type="submit" class="btn-send"><i class="bi bi-send-fill"></i></button>
    </form>

</body>
</html>