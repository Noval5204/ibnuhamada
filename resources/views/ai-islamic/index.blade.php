@extends('layouts.app')
@section('title', 'AI Islamic Assistant')

@section('content')
<meta name="csrf-token" content="{{ csrf_token() }}">
<style>
    .chat-container {
        max-width: 800px;
        margin: auto;
        height: 85vh;
        display: flex;
        flex-direction: column;
    }

    .chat-box {
        flex: 1;
        overflow-y: auto;
        padding: 20px;
        display: flex;
        flex-direction: column;
        gap: 15px;
        scroll-behavior: smooth;
    }

    .message {
        padding: 15px 20px;
        border-radius: 20px;
        max-width: 80%;
        line-height: 1.6;
    }

    .ai-msg {
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.1);
        align-self: flex-start;
        color: #f8f3e6;
    }

    .user-msg {
        background: #16a34a;
        color: white;
        align-self: flex-end;
    }

    .input-area {
        background: rgba(255, 255, 255, 0.05);
        padding: 15px;
        border-radius: 25px;
        display: flex;
        gap: 10px;
        align-items: center;
        border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .btn-icon {
        background: none;
        border: none;
        color: #d4af37;
        cursor: pointer;
        font-size: 1.5rem;
        transition: 0.3s;
    }

    .btn-icon:hover {
        color: #fff;
        transform: scale(1.1);
    }
</style>

<div class="chat-container">
    <h2 style="color: #d4af37; text-align: center; margin-bottom: 20px;">✨ AI Islamic Assistant</h2>

    <div id="chatBox" class="chat-box">
        <div class="message ai-msg">🤖 Assalamu'alaikum! Saya siap membantu menjawab pertanyaan Anda seputar Islam,
            Fiqih, Doa, dan lainnya.</div>
    </div>

    <div class="input-area">
        <input type="file" id="fileInput" hidden accept="image/*,.pdf,.doc,.docx" onchange="handleFile(this)">
        <button class="btn-icon" onclick="document.getElementById('fileInput').click()">📎</button>

        <textarea id="message" placeholder="Tanyakan sesuatu..."
            style="flex:1; background:transparent; border:none; color:white; outline:none; resize:none; height:40px;"></textarea>

        <button onclick="sendMessage()"
            style="background:#16a34a; color:white; border:none; padding:10px 25px; border-radius:50px; font-weight:bold;">Kirim</button>
    </div>
</div>

<script>
    // FUNGSI CHAT (Sama seperti sebelumnya, tambahkan logic file)
    async function handleFile(input) {
        if (input.files && input.files[0]) {
            const file = input.files[0];
            alert("File terpilih: " + file.name + ". (Integrasikan dengan upload controller Anda)");
            // Di sini Anda bisa menambahkan logic upload via AJAX sebelum dikirim ke AI
        }
    }

    async function sendMessage() {
        const messageInput = document.getElementById('message');
        const chatBox = document.getElementById('chatBox');
        const message = messageInput.value.trim();

        if (!message) return;

        chatBox.innerHTML += `<div class="message user-msg">${message}</div>`;
        messageInput.value = '';
        chatBox.scrollTop = chatBox.scrollHeight;

        // ... (sisipkan logika fetch yang sudah Anda miliki) ...
    }
</script>
@endsection