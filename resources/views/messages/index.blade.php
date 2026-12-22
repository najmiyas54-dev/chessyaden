<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Message Box — Chessy Blog</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background: #fdf2f8; color: #4a3f6b; padding: 40px 60px; }
        h1 { font-size: 1.8rem; font-weight: 700; margin-bottom: 8px; }
        p.sub { color: #9b8bb0; font-size: 0.9rem; margin-bottom: 32px; }
        .card {
            background: #fff;
            border-radius: 16px;
            padding: 24px;
            margin-bottom: 20px;
            box-shadow: 0 4px 15px rgba(224,122,170,0.08);
        }
        .sender { font-size: 0.8rem; color: #c4b5d4; margin-bottom: 8px; }
        .message-text { font-size: 0.95rem; color: #4a3f6b; margin-bottom: 16px; }
        .reply-box {
            background: #eff6ff;
            border-radius: 12px;
            padding: 14px 18px;
            font-size: 0.88rem;
            color: #3b82f6;
            margin-bottom: 16px;
        }
        textarea {
            width: 100%;
            padding: 12px 16px;
            border-radius: 12px;
            border: 1.5px solid #fbcfe8;
            font-family: 'Poppins', sans-serif;
            font-size: 0.88rem;
            resize: none;
            outline: none;
            margin-bottom: 10px;
        }
        button {
            background: #e07aaa;
            color: #fff;
            padding: 9px 24px;
            border-radius: 20px;
            border: none;
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            font-size: 0.85rem;
            cursor: pointer;
        }
        button:hover { background: #c4527e; }
        .alert { background: #d1fae5; color: #065f46; padding: 12px 18px; border-radius: 10px; margin-bottom: 24px; font-size: 0.88rem; }
        .back { display: inline-block; margin-bottom: 24px; color: #e07aaa; text-decoration: none; font-size: 0.88rem; font-weight: 600; }
    </style>
</head>
<body>
    <a href="/" class="back">← Kembali</a>
    <h1>💌 Message Box</h1>
    <p class="sub">Pesan yang masuk dari pengunjung.</p>

    @if(session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif

    @forelse($messages as $msg)
        <div class="card">
            <div class="sender">Dari: {{ $msg->sender_name }} · {{ $msg->created_at->diffForHumans() }}</div>
            <div class="message-text">{{ $msg->content }}</div>

            @if($msg->reply)
                <div class="reply-box">💬 Balasan: {{ $msg->reply }}</div>
            @endif

            <form action="/messages/{{ $msg->id }}/reply" method="POST">
                @csrf
                @method('PATCH')
                <textarea name="reply" rows="2" placeholder="Tulis balasan...">{{ $msg->reply }}</textarea>
                <button type="submit">Kirim Balasan</button>
            </form>
        </div>
    @empty
        <p style="color:#9b8bb0;">Belum ada pesan masuk.</p>
    @endforelse
</body>
</html>
