<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Islamic Chat</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        body {
            background: linear-gradient(rgba(0, 0, 0, .6), rgba(0, 0, 0, .6)),
                url('https://images.unsplash.com/photo-1519817650390-64a93db51149?q=80&w=1974') center/cover;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .chat-container {
            width: 100%;
            max-width: 900px;
            height: 90vh;
            background: rgba(255, 255, 255, .1);
            backdrop-filter: blur(15px);
            border-radius: 25px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            border: 1px solid rgba(255, 255, 255, .2);
            box-shadow: 0 20px 50px rgba(0, 0, 0, .4);
        }

        .chat-header {
            background: rgba(255, 255, 255, .1);
            padding: 20px;
            color: white;
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, .1);
        }

        .chat-box {
            flex: 1;
            padding: 25px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .message {
            max-width: 80%;
            padding: 15px 20px;
            border-radius: 20px;
            line-height: 1.7;
            animation: fade .3s ease;
            white-space: pre-wrap;
            color: white;
        }

        .user {
            align-self: flex-end;
            background: #22c55e;
            border-bottom-right-radius: 5px;
        }

        .bot {
            align-self: flex-start;
            background: rgba(255, 255, 255, .15);
            border-bottom-left-radius: 5px;
        }

        .chat-input {
            padding: 20px;
            display: flex;
            gap: 10px;
            background: rgba(255, 255, 255, .08);
            align-items: center;
        }

        .chat-input input {
            flex: 1;
            padding: 16px;
            border: none;
            border-radius: 15px;
            outline: none;
            background: rgba(255, 255, 255, .15);
            color: white;
        }

        .btn-action {
            padding: 16px 20px;
            border: none;
            border-radius: 15px;
            background: rgba(255, 255, 255, .2);
            color: white;
            cursor: pointer;
            transition: .3s;
        }

        .btn-send {
            background: #22c55e;
            font-weight: bold;
        }

        .btn-send:hover {
            background: #16a34a;
        }

        @keyframes fade {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, .3);
            border-radius: 10px;
        }
    </style>
</head>

<body>
    <div class="chat-container">
        <div class="chat-header">
            <h1>🤖 AI Islamic</h1>
            <p>Tanya jawab seputar pembelajaran Islam</p>
        </div>

        <div class="chat-box" id="chatBox">
            <div class="message bot">Assalamu’alaikum! Ada yang bisa saya bantu terkait pembelajaran Islam hari ini?
            </div>
        </div>

        <div class="chat-input">
            <input type="file" id="fileInput" hidden onchange="handleFile(this)">
            <button class="btn-action" onclick="document.getElementById('fileInput').click()">📎</button>

            <input type="text" id="message" placeholder="Tulis pertanyaan...">
            <button class="btn-action btn-send" onclick="sendMessage()">Kirim</button>
        </div>
    </div>

    <script>
        let selectedFile = null;

        function handleFile(input) {
            if (input.files && input.files[0]) {
                selectedFile = input.files[0];
                document.getElementById('message').placeholder = "File: " + selectedFile.name;
            }
        }

        async function sendMessage() {
            const input = document.getElementById('message');
            const chatBox = document.getElementById('chatBox');
            const message = input.value.trim();

            if (!message && !selectedFile) return;

            // UI: Tampilkan pesan user
            chatBox.innerHTML += `<div class="message user">${message || '📎 File: ' + selectedFile.name}</div>`;

            const formData = new FormData();
            formData.append('message', message);
            if (selectedFile) formData.append('file', selectedFile);

            input.value = '';
            input.placeholder = "Tulis pertanyaan...";
            selectedFile = null;

            const typingId = Date.now();
            chatBox.innerHTML += `<div class="message bot" id="${typingId}"><i>AI sedang mengetik...</i></div>`;
            chatBox.scrollTop = chatBox.scrollHeight;

            try {
                const response = await fetch('/ai-islamic/chat', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: formData
                });

                const data = await response.json();
                document.getElementById(typingId).remove();
                chatBox.innerHTML += `<div class="message bot">${data.reply}</div>`;
            } catch (error) {
                document.getElementById(typingId).remove();
                chatBox.innerHTML += `<div class="message bot">AI sedang error 😢</div>`;
            }
            chatBox.scrollTop = chatBox.scrollHeight;
        }

        document.getElementById('message').addEventListener('keypress', (e) => {
            if (e.key === 'Enter') sendMessage();
        });
    </script>
</body>

</html>