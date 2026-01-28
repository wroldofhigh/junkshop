@extends('admin.navbar')

@section('content')
    <h1 class="text-center mb-4">Chat with Seller: {{ $sellprod->first_name }} {{ $sellprod->last_name }}</h1>

    <!-- Chat box -->
    <div id="chat-box" class="chat-box mb-4">
        @if ($messages->isEmpty())
            <div class="message system-message">
                <i>No messages yet. Start the conversation!</i>
            </div>
        @else
            @foreach($messages as $message)
                <div class="message @if ($message->user_id == auth()->id()) my-message @else seller-message @endif">
                    <div class="message-bubble">
                        @if ($message->user_id == auth()->id())
                            <strong class="auth">{{ $message->user->name }}:</strong>
                        @else
                            <strong>{{ $message->sellprod->first_name }}:</strong>
                        @endif
                        <p>{{ $message->message }}</p>
                    </div>
                </div>
            @endforeach
        @endif
    </div>

    <!-- New Message Notification -->
    <div id="new-message-notification" class="new-message-notification">
        <p>New message received!</p>
        <button id="go-to-chat" class="btn btn-primary btn-sm">Go to Chat</button>
    </div>

    <!-- Send a new message -->
    <div class="form-container text-center">
        <form action="{{ route('chat.store', ['sellprod' => $sellprod->id]) }}" method="POST" class="mt-4">
            @csrf
            <div class="input-group justify-content-center">
                <textarea name="message" rows="3" class="form-control" placeholder="Type your message..." required></textarea>
                <button type="submit" class="btn btn-primarys send-btn">
                    <!-- Font Awesome arrow icon -->
                    <i class="fa fa-arrow-right"></i>
                </button>
            </div>
        </form>
    </div>

    <!-- Delete Messages & Redirect to Rating/Feedback -->
    @if($messages->where('user_id', auth()->id())->count() > 0)
        <form action="{{ route('chat.deleteAndRedirect', ['sellprod' => $sellprod->id]) }}" method="POST" class="mt-4">
            @csrf
            <button type="submit" class="btn btn-danger">Delete My Messages & Rate</button>
        </form>
    @endif
@endsection

@push('css')
    <style>
        .chat-box {
            max-width: 600px;
            margin: 0 auto;
            background-color: #f7f7f7;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            height: 350px;
            overflow-y: scroll;
            margin-bottom: 30px;
        }

        /* System message */
        .system-message {
            font-style: italic;
            text-align: center;
            color: #aaa;
        }

        /* Message bubble styles */
        .message {
            display: flex;
            margin-bottom: 10px;
            justify-content: flex-start;
        }

        .my-message {
            justify-content: flex-end;
        }

        .message-bubble {
            background-color: #e0e0e0;
            padding: 12px 16px;
            border-radius: 20px;
            max-width: 75%;
            position: relative;
            word-wrap: break-word;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
        }

        .my-message .message-bubble {
            background-color: #0084ff;
            color: white;
        }

        .seller-message .message-bubble {
            background-color: #f1f1f1;
            color: #333;
        }

        /* Author name */
        .message strong {
            display: block;
            font-size: 0.9rem;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .auth {
            text-align: right;
            font-weight: bold;
        }

        /* New message notification */
        .new-message-notification {
            display: none;
            position: fixed;
            bottom: 20px;
            right: 20px;
            background-color: #ffcc00;
            color: white;
            padding: 15px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            font-size: 1rem;
            z-index: 999;
            animation: fadeIn 1s;
        }

        .new-message-notification p {
            margin: 0;
        }

        #go-to-chat {
            margin-top: 10px;
            font-size: 0.85rem;
        }

        /* Form Container for centering */
        .form-container {
            max-width: 600px;
            margin: 0 auto;
            text-align: center;
        }

        /* Input area */
        .input-group {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
        }

        .form-control {
            border-radius: 30px;
            padding: 10px 15px;
            width: 70%;
            border: 1px solid #ddd;
            box-sizing: border-box;
        }

        .send-btn {
            background-color: #0084ff;
            color: white;
            border: none;
            border-radius: 50%;
            width: 80px;
            height: 93px;
            padding: 0;
            font-size: 1.5rem;
            cursor: pointer;
            margin-left: 15px;
            transition: background-color 0.3s ease;
        }

        .send-btn i {
            font-size: 1.5rem;
        }

        .send-btn:hover {
            background-color: #006bb3;
        }

        .form-control:focus {
            border-color: #0084ff;
            outline: none;
        }

        /* Delete button styling */
        .btn-danger {
            background-color: #dc3545;
            border-radius: 5px;
            padding: 10px 20px;
            font-size: 1rem;
            transition: background-color 0.3s ease;
            width: auto;
            margin: 0 auto;
            display: block;
        }

        .btn-danger:hover {
            background-color: #c82333;
        }

        /* Additional Responsiveness */
        @media (max-width: 767px) {
            .btn-danger {
                width: 80%;
            }
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }
    </style>
@endpush

@push('js')
    <script>
        // Function to scroll the chat box to the bottom when a new message is added
        function scrollToBottom() {
            var chatBox = document.getElementById("chat-box");
            chatBox.scrollTop = chatBox.scrollHeight;
        }

        // Show the new message notification if there is a new message
        function showNewMessageNotification() {
            var notification = document.getElementById('new-message-notification');
            notification.style.display = 'block';
        }

        // Hide the notification when clicking on the "Go to Chat" button
        document.getElementById('go-to-chat').addEventListener('click', function () {
            var notification = document.getElementById('new-message-notification');
            notification.style.display = 'none';
            scrollToBottom();
        });

        // Call scrollToBottom after the page loads and after a new message is sent
        window.onload = function() {
            scrollToBottom();
        };

        // If a new message is sent, scroll to the bottom again
        const form = document.querySelector('form');
        form.addEventListener('submit', function () {
            setTimeout(scrollToBottom, 500); // Wait for the message to be sent before scrolling
            showNewMessageNotification(); // Show the notification when a new message is sent
        });
    </script>
@endpush
