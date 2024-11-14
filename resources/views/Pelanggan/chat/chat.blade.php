<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat Interface</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            display: flex;
            justify-content: center;
            font-family: Arial, sans-serif;
            background-color: #121212;
            color: #ffffff;
            height: 100vh;
            overflow: hidden;
        }

        .container {
            display: flex;
            width: 100%;
            max-width: 1200px;
            height: 100%;
            border: 1px solid #333;
        }

        /* Sidebar untuk daftar kontak */
        .sidebar {
            width: 30%;
            max-width: 300px;
            background-color: #1f1f1f;
            display: flex;
            flex-direction: column;
            padding-top: 10px;
            overflow-y: auto;
            border-right: 1px solid #333;
        }

        .sidebar h2 {
            color: #007bff;
            padding: 10px 20px;
            font-size: 18px;
            font-weight: bold;
        }

        .contact-list {
            list-style: none;
            width: 100%;
        }

        .contact-item {
            display: flex;
            align-items: center;
            padding: 15px;
            border-bottom: 1px solid #333;
            cursor: pointer;
        }

        .contact-item:hover {
            background-color: #333;
        }

        .contact-item img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            margin-right: 15px;
        }

        .contact-info {
            flex: 1;
        }

        .contact-name {
            font-weight: bold;
        }

        .contact-last-message {
            font-size: 14px;
            color: #aaa;
        }

        .contact-unread {
            background-color: #007bff;
            color: #fff;
            font-size: 12px;
            border-radius: 50%;
            padding: 4px 8px;
            margin-left: 5px;
        }

        /* Area utama chat */
        .chat-area {
            flex: 1;
            display: flex;
            flex-direction: column;
            background-color: #181818;
        }

        .chat-header {
            display: flex;
            align-items: center;
            padding: 15px 20px;
            background-color: #222;
            border-bottom: 1px solid #333;
        }

        .chat-header img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            margin-right: 15px;
        }

        .chat-header .chat-header-name {
            font-size: 18px;
            font-weight: bold;
        }

        .chat-messages {
            flex: 1;
            padding: 20px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .message {
            max-width: 70%;
            padding: 10px 15px;
            border-radius: 20px;
            font-size: 16px;
        }

        .message.sent {
            align-self: flex-end;
            background-color: #007bff;
            color: #fff;
            border-top-right-radius: 0;
        }

        .message.received {
            align-self: flex-start;
            background-color: #333;
            color: #fff;
            border-top-left-radius: 0;
        }

        .chat-input {
            display: flex;
            padding: 15px;
            background-color: #222;
            border-top: 1px solid #333;
        }

        .chat-input input[type="text"] {
            flex: 1;
            padding: 10px;
            border: none;
            border-radius: 25px;
            background-color: #333;
            color: #fff;
            margin-right: 10px;
        }

        .chat-input input[type="text"]::placeholder {
            color: #888;
        }

        .chat-input button {
            padding: 10px 20px;
            border: none;
            background-color: #007bff;
            color: #fff;
            border-radius: 25px;
            cursor: pointer;
        }
    </style>
</head>

<body>

    <div class="container">
        <!-- Sidebar Kiri -->
        <div class="sidebar">
            <h2>Contacts</h2>
            <ul class="contact-list">
                <li class="contact-item">
                    <img src="https://via.placeholder.com/40" alt="User Avatar">
                    <div class="contact-info">
                        <div class="contact-name">User A</div>
                        <div class="contact-last-message">Last message preview</div>
                    </div>
                    <span class="contact-unread">2</span>
                </li>
                <li class="contact-item">
                    <img src="https://via.placeholder.com/40" alt="User Avatar">
                    <div class="contact-info">
                        <div class="contact-name">User B</div>
                        <div class="contact-last-message">Last message preview</div>
                    </div>
                </li>
                <!-- Tambahkan kontak lainnya sesuai kebutuhan -->
            </ul>
        </div>

        <!-- Area Chat -->
        <div class="chat-area">
            <div class="chat-header">
                <img src="https://via.placeholder.com/40" alt="User Avatar">
                <div class="chat-header-name">User A</div>
            </div>

            <div class="chat-messages">
                <div class="message received">Hello, how can I help you?</div>
                <div class="message sent">Hi, I need some information.</div>
                <div class="message received">Sure, what would you like to know?</div>
            </div>

            <div class="chat-input">
                <input type="text" placeholder="Type a message...">
                <button type="button">Send</button>
            </div>
        </div>
    </div>

</body>

</html>
