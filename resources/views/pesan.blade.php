<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Message Box — Chessy Blog</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,700;1,700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background: #fdf2f8; color: #4a3f6b; }
        @keyframes fadeUp { from { opacity: 0; transform: translateY(28px); } to { opacity: 1; transform: translateY(0); } }
        .hero-msg { animation: fadeUp 0.6s cubic-bezier(.22,1,.36,1) both; }
        .container { animation: fadeUp 0.75s cubic-bezier(.22,1,.36,1) 0.1s both; }

        nav { background: linear-gradient(135deg, #fff5f9 0%, #f0f7ff 100%); padding: 24px 48px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 16px rgba(224,122,170,0.15); position: sticky; top: 0; z-index: 100; }
        .logo { font-family: 'Playfair Display', serif; font-style: italic; font-size: 2.2rem; font-weight: 700; color: #e07aaa; text-decoration: none; }
        .logo span { color: #93c5fd; }
        .back-btn { background: #fdf2f8; color: #e07aaa; padding: 8px 20px; border-radius: 20px; text-decoration: none; font-weight: 600; font-size: 0.85rem; border: 1.5px solid #fbcfe8; transition: all 0.2s; }
        .back-btn:hover { background: #fbcfe8; }

        .hero-msg { background: linear-gradient(135deg, #e07aaa, #93c5fd); padding: 64px 60px; text-align: center; color: #fff; }
        .hero-msg h1 { font-family: 'Playfair Display', serif; font-size: 2.4rem; font-weight: 700; margin-bottom: 10px; }
        .hero-msg p { font-size: 0.95rem; opacity: 0.88; }

        .container { max-width: 680px; margin: 0 auto; padding: 52px 20px 72px; }

        .form-card { background: #fff; border-radius: 24px; padding: 36px; box-shadow: 0 4px 24px rgba(224,122,170,0.1); margin-bottom: 48px; border: 1px solid #fce7f3; }
        .form-card h2 { font-size: 1.05rem; font-weight: 600; margin-bottom: 20px; color: #4a3f6b; }
        .f-input { width: 100%; padding: 12px 16px; border-radius: 14px; border: 1.5px solid #fbcfe8; font-family: 'Poppins', sans-serif; font-size: 0.88rem; outline: none; margin-bottom: 12px; display: block; color: #4a3f6b; background: #fdf2f8; transition: all 0.2s; }
        .f-input:focus { border-color: #e07aaa; background: #fff; }
        textarea.f-input { resize: none; }
        .btn-send { background: #e07aaa; color: #fff; padding: 12px 30px; border-radius: 22px; border: none; font-family: 'Poppins', sans-serif; font-weight: 600; font-size: 0.88rem; cursor: pointer; transition: background 0.2s; }
        .btn-send:hover { background: #c4527e; }

        .section-title { font-size: 1rem; font-weight: 600; color: #4a3f6b; margin-bottom: 20px; }

        .msg-card { background: #fff; border-radius: 20px; padding: 22px 26px; margin-bottom: 16px; box-shadow: 0 2px 16px rgba(224,122,170,0.07); border: 1px solid #fce7f3; }
        .msg-meta { display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px; }
        .msg-sender { font-size: 0.78rem; font-weight: 600; color: #e07aaa; }
        .msg-time { font-size: 0.72rem; color: #d4b8cc; }
        .msg-content { font-size: 0.9rem; color: #4a3f6b; line-height: 1.7; }

        .reply-bubble { margin-top: 14px; background: linear-gradient(135deg, #eff6ff, #fdf2f8); border-radius: 14px; padding: 12px 16px; border-left: 3px solid #93c5fd; }
        .reply-label { font-size: 0.68rem; font-weight: 700; color: #93c5fd; letter-spacing: 1px; text-transform: uppercase; margin-bottom: 4px; }
        .reply-text { font-size: 0.85rem; color: #4a3f6b; line-height: 1.6; }

        .msg-actions { display: flex; gap: 8px; margin-top: 14px; }
        .btn-reply-act { background: #eff6ff; color: #3b82f6; padding: 6px 14px; border-radius: 10px; border: none; font-family: 'Poppins', sans-serif; font-size: 0.75rem; font-weight: 600; cursor: pointer; transition: background 0.2s; }
        .btn-reply-act:hover { background: #bfdbfe; }
        .btn-del-act { background: #fff0f0; color: #e07aaa; padding: 6px 14px; border-radius: 10px; border: none; font-family: 'Poppins', sans-serif; font-size: 0.75rem; font-weight: 600; cursor: pointer; transition: background 0.2s; }
        .btn-del-act:hover { background: #fecdd3; }

        .reply-form { margin-top: 12px; background: #fdf2f8; border-radius: 14px; padding: 14px 16px; }
        .reply-form textarea { width: 100%; padding: 10px 13px; border: 1.5px solid #fbcfe8; border-radius: 10px; font-family: 'Poppins', sans-serif; font-size: 0.83rem; outline: none; resize: none; color: #4a3f6b; background: #fff; margin-bottom: 10px; }
        .reply-form textarea:focus { border-color: #93c5fd; }
        .btn-send-reply { background: #93c5fd; color: #fff; padding: 7px 18px; border-radius: 10px; border: none; font-family: 'Poppins', sans-serif; font-weight: 600; font-size: 0.78rem; cursor: pointer; }
        .btn-send-reply:hover { background: #60a5fa; }
        .btn-cancel-reply { background: none; border: none; font-family: 'Poppins', sans-serif; font-size: 0.75rem; color: #c4b5d4; cursor: pointer; margin-left: 8px; }
        .btn-edit-act { background: #fdf4ff; color: #a855f7; padding: 6px 14px; border-radius: 10px; border: none; font-family: 'Poppins', sans-serif; font-size: 0.75rem; font-weight: 600; cursor: pointer; transition: background 0.2s; }
        .btn-edit-act:hover { background: #e9d5ff; }
        .edit-form { margin-top: 12px; background: #fdf4ff; border-radius: 14px; padding: 14px 16px; }
        .edit-form textarea { width: 100%; padding: 10px 13px; border: 1.5px solid #e9d5ff; border-radius: 10px; font-family: 'Poppins', sans-serif; font-size: 0.83rem; outline: none; resize: none; color: #4a3f6b; background: #fff; margin-bottom: 10px; }
        .edit-form textarea:focus { border-color: #a855f7; }
        .btn-save-edit { background: #a855f7; color: #fff; padding: 7px 18px; border-radius: 10px; border: none; font-family: 'Poppins', sans-serif; font-weight: 600; font-size: 0.78rem; cursor: pointer; }
        .btn-save-edit:hover { background: #9333ea; }

        /* Modal pilihan hapus */
        .modal-overlay { display: none; position: fixed; inset: 0; z-index: 400; align-items: center; justify-content: center; }
        .modal-overlay.open { display: flex; }
        .modal-bg { position: absolute; inset: 0; background: rgba(74,63,107,0.3); backdrop-filter: blur(2px); }
        .modal-box { position: relative; background: #fff; border-radius: 24px; padding: 32px 36px; width: 90%; max-width: 360px; box-shadow: 0 16px 60px rgba(74,63,107,0.16); text-align: center; }
        .modal-icon { font-size: 2rem; margin-bottom: 12px; }
        .modal-title { font-weight: 700; color: #4a3f6b; font-size: 1rem; margin-bottom: 6px; }
        .modal-sub { font-size: 0.82rem; color: #9b8bb0; margin-bottom: 24px; line-height: 1.5; }
        .modal-actions { display: flex; flex-direction: column; gap: 10px; }
        .btn-choice-msg { background: #fff0f0; color: #e07aaa; padding: 11px; border-radius: 14px; border: none; font-family: 'Poppins', sans-serif; font-size: 0.85rem; font-weight: 600; cursor: pointer; width: 100%; transition: background 0.2s; }
        .btn-choice-msg:hover { background: #fecdd3; }
        .btn-choice-reply { background: #eff6ff; color: #3b82f6; padding: 11px; border-radius: 14px; border: none; font-family: 'Poppins', sans-serif; font-size: 0.85rem; font-weight: 600; cursor: pointer; width: 100%; transition: background 0.2s; }
        .btn-choice-reply:hover { background: #bfdbfe; }
        .btn-cancel-modal { background: none; border: none; font-family: 'Poppins', sans-serif; font-size: 0.82rem; color: #c4b5d4; cursor: pointer; margin-top: 4px; }

        .empty { text-align: center; color: #d4b8cc; font-size: 0.88rem; padding: 40px 0; font-style: italic; }

        .toast { position: fixed; top: 24px; right: 24px; background: #4a3f6b; color: #fff; padding: 12px 22px; border-radius: 14px; font-size: 0.83rem; font-weight: 500; z-index: 999; box-shadow: 0 6px 24px rgba(74,63,107,0.22); opacity: 0; transform: translateY(-10px); transition: all 0.3s; pointer-events: none; }
        .toast.show { opacity: 1; transform: translateY(0); }

        footer { background: #2d2640; color: #a89fc0; padding: 30px 48px; text-align: center; font-size: 0.83rem; }

        @media (max-width: 768px) {
            nav { padding: 14px 20px; }
            .logo { font-size: 1.6rem; }
            .hero-msg { padding: 40px 20px; }
            .hero-msg h1 { font-size: 1.8rem; }
            .container { padding: 32px 16px 60px; }
            .form-card { padding: 24px 20px; }
            .msg-card { padding: 16px 18px; }
            footer { padding: 24px 20px; }
        }
    </style>
</head>
<body>

<nav>
    <a href="/" class="logo">Chessy<span>.blog</span></a>
    <a href="/" class="back-btn">&#8592; Back</a>
    @auth
    <a href="/inbox" style="text-decoration:none;background:#fdf2f8;border:1.5px solid #fbcfe8;border-radius:20px;padding:8px 16px;font-size:0.85rem;font-weight:600;color:#e07aaa;display:inline-flex;align-items:center;gap:6px;">
        &#128140; Inbox
        <span id="notif-badge" style="display:none;background:#e07aaa;color:#fff;border-radius:50%;width:18px;height:18px;font-size:0.65rem;font-weight:700;align-items:center;justify-content:center;">0</span>
    </a>
    @endauth
</nav>

@if(session('success'))
<div class="toast" id="toast">{{ session('success') }}</div>
@endif

<div class="hero-msg">
    <h1>💌 The Message Box</h1>
    <p>Got something to say? Leave a little message for us.</p>
</div>

<div class="container">

    <div class="form-card">
        <h2>Write a message ✍️</h2>
        <form action="{{ route('messages.store') }}" method="POST">
            @csrf
            <input type="text" name="sender_name" placeholder="Your name (optional)" class="f-input">
            <textarea name="content" rows="4" placeholder="Write something here..." required class="f-input"></textarea>
            <button type="submit" class="btn-send">Kirim 💌</button>
        </form>
    </div>

    <div class="section-title">Messages ({{ $messages->count() }}) 💬</div>

    @forelse($messages as $msg)
    <div class="msg-card">
        <div class="msg-meta">
            <span class="msg-sender">{{ $msg->sender_name ?: 'Anonymous' }}</span>
            <span class="msg-time">{{ $msg->created_at->diffForHumans() }}</span>
        </div>
        <div class="msg-content">{{ $msg->content }}</div>

        @if($msg->reply)
        <div class="reply-bubble">
            <div class="reply-label">{{ $msg->reply_by ?? 'Reply' }}</div>
            <div class="reply-text">{{ $msg->reply }}</div>
            @auth
            @if(auth()->user()->name === $msg->reply_by)
            <button onclick="toggleEl('reply-form-{{ $msg->id }}')" style="margin-top:8px;" class="btn-edit-act" style="font-size:0.7rem;">✏️ Edit Balasan</button>
            @endif
            @endauth
        </div>
        @endif

        @auth
        <div class="msg-actions">
            @if(auth()->user()->name === $msg->sender_name)
                <button onclick="toggleEl('edit-form-{{ $msg->id }}')" class="btn-edit-act">✏️ Edit</button>
            @endif
            <button onclick="toggleEl('reply-form-{{ $msg->id }}')" class="btn-reply-act">💬 Balas</button>
            @if($msg->reply)
                <button onclick="openDeleteModal({{ $msg->id }})" class="btn-del-act">🗑 Hapus</button>
            @else
                <form action="/messages/{{ $msg->id }}" method="POST" style="display:inline;">
                    @csrf @method('DELETE')
                    <button type="submit" onclick="return confirm('Hapus pesan ini?')" class="btn-del-act">🗑 Hapus</button>
                </form>
            @endif
        </div>

        <div id="edit-form-{{ $msg->id }}" style="display:none;">
            <div class="edit-form">
                <form action="/messages/{{ $msg->id }}" method="POST">
                    @csrf @method('PATCH')
                    <textarea name="content" rows="3" required>{{ $msg->content }}</textarea>
                    <button type="submit" class="btn-save-edit">Simpan</button>
                    <button type="button" onclick="toggleEl('edit-form-{{ $msg->id }}')" class="btn-cancel-reply">Batal</button>
                </form>
            </div>
        </div>

        <div id="reply-form-{{ $msg->id }}" style="display:none;">
            <div class="reply-form">
                <form action="/messages/{{ $msg->id }}/reply" method="POST">
                    @csrf @method('PATCH')
                    <textarea name="reply" rows="3" placeholder="Tulis balasan..." required>{{ $msg->reply }}</textarea>
                    @if($msg->reply && auth()->user()->name === $msg->reply_by)
                        {{-- edit reply mode --}}
                    @endif
                    <button type="submit" class="btn-send-reply">Kirim Balasan</button>
                    <button type="button" onclick="toggleEl('reply-form-{{ $msg->id }}')" class="btn-cancel-reply">Batal</button>
                </form>
            </div>
        </div>

        {{-- Hidden forms untuk modal hapus --}}
        <form id="form-del-msg-{{ $msg->id }}" action="/messages/{{ $msg->id }}" method="POST" style="display:none;">
            @csrf @method('DELETE')
        </form>
        <form id="form-del-reply-{{ $msg->id }}" action="/messages/{{ $msg->id }}/reply" method="POST" style="display:none;">
            @csrf @method('DELETE')
        </form>
        @endauth
    </div>
    @empty
    <div class="empty">Belum ada pesan. Jadilah yang pertama! 🌸</div>
    @endforelse

</div>

{{-- Modal pilihan hapus --}}
<div class="modal-overlay" id="modal-delete">
    <div class="modal-bg" onclick="closeDeleteModal()"></div>
    <div class="modal-box">
        <div class="modal-icon">🗑️</div>
        <div class="modal-title">Hapus apa?</div>
        <div class="modal-sub">Pilih yang ingin dihapus — komentar atau balasannya saja.</div>
        <div class="modal-actions">
            <button onclick="submitDel('msg')" class="btn-choice-msg">🗑 Hapus Komentar</button>
            <button onclick="submitDel('reply')" class="btn-choice-reply">✕ Hapus Balasan Saja</button>
            <button onclick="closeDeleteModal()" class="btn-cancel-modal">Batal</button>
        </div>
    </div>
</div>

<footer>© 2026 Chessy Blog. LOVE Y'ALL.</footer>

<script>
    var currentMsgId = null;

    function toggleEl(id) {
        var el = document.getElementById(id);
        el.style.display = el.style.display === 'none' ? 'block' : 'none';
    }

    function openDeleteModal(id) {
        currentMsgId = id;
        document.getElementById('modal-delete').classList.add('open');
    }

    function closeDeleteModal() {
        document.getElementById('modal-delete').classList.remove('open');
        currentMsgId = null;
    }

    function submitDel(type) {
        if (!currentMsgId) return;
        var formId = type === 'msg' ? 'form-del-msg-' + currentMsgId : 'form-del-reply-' + currentMsgId;
        document.getElementById(formId).submit();
    }

    var toast = document.getElementById('toast');
    if (toast) {
        setTimeout(() => toast.classList.add('show'), 100);
        setTimeout(() => toast.classList.remove('show'), 3100);
    }

    // Notif badge polling
    function fetchNotif() {
        fetch('/inbox/unread').then(r => r.json()).then(data => {
            var badge = document.getElementById('notif-badge');
            if (!badge) return;
            if (data.count > 0) { badge.textContent = data.count; badge.style.display = 'inline-flex'; }
            else { badge.style.display = 'none'; }
        }).catch(() => {});
    }
    fetchNotif();
    setInterval(fetchNotif, 15000);
</script>

</body>
</html>
