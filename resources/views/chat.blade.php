<!DOCTYPE html>
<html>
<head>
    <title>Laravel AI Chatbot</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
            display: flex;
            justify-content: center;
        }

        .chat-container {
            width: 600px;
            height: 90vh;
            margin-top: 20px;
            background: white;
            display: flex;
            flex-direction: column;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            overflow: hidden;
        }

        .chat-header {
            background: #4f46e5;
            color: white;
            padding: 15px;
            font-size: 18px;
            font-weight: bold;
        }

        .chat-messages {
            flex: 1;
            padding: 15px;
            overflow-y: auto;
        }

        .message {
            margin-bottom: 15px;
            max-width: 75%;
            padding: 10px 14px;
            border-radius: 15px;
            line-height: 1.4;
        }

        .user {
            background: #4f46e5;
            color: white;
            margin-left: auto;
            border-bottom-right-radius: 0;
        }

        .bot {
            background: #e5e7eb;
            color: #111;
            border-bottom-left-radius: 0;
        }

        .chat-input {
            display: flex;
            padding: 10px;
            border-top: 1px solid #ddd;
        }

        .chat-input input {
            flex: 1;
            padding: 10px;
            border-radius: 20px;
            border: 1px solid #ccc;
            outline: none;
        }

        .chat-input button {
            margin-left: 10px;
            padding: 10px 18px;
            border: none;
            background: #4f46e5;
            color: white;
            border-radius: 20px;
            cursor: pointer;
        }

        .chat-input button:hover {
            background: #4338ca;
        }

        .typing {
            font-style: italic;
            font-size: 13px;
            color: #888;
        }
    </style>
</head>
<body>

<div class="chat-container">
    <div class="chat-header">
        🤖 AI Assistant !
    </div>

    <div class="chat-messages" id="chatMessages">
    </div>

    <div class="chat-input">
        <input type="text" id="messageInput" placeholder="Type your message..." />
        <button onclick="sendMessage()">Send</button>
    </div>
</div>

<script>
function addMessage(content, type) {
    const chatMessages = document.getElementById('chatMessages');

    const messageDiv = document.createElement('div');
    messageDiv.classList.add('message', type);
    messageDiv.innerText = content;

    chatMessages.appendChild(messageDiv);
    chatMessages.scrollTop = chatMessages.scrollHeight;
}

function sendMessage() {
    const input = document.getElementById('messageInput');
    const message = input.value.trim();
    if (!message) return;

    addMessage(message, 'user');
    input.value = '';

    const typingDiv = document.createElement('div');
    typingDiv.classList.add('typing');
    typingDiv.innerText = "AI is typing...";
    typingDiv.id = "typingIndicator";
    document.getElementById('chatMessages').appendChild(typingDiv);

    fetch('/chat', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({ message: message })
    })
    .then(response => response.json())
    .then(data => {
        document.getElementById('typingIndicator').remove();
        addMessage(data, 'bot');
    })
    .catch(error => {
        document.getElementById('typingIndicator').remove();
        addMessage("Error: Unable to connect to AI.", 'bot');
    });
}

document.getElementById("messageInput").addEventListener("keypress", function(e) {
    if (e.key === "Enter") {
        sendMessage();
    }
});
</script>

</body>
</html>