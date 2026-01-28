@extends('user.navb')

@section('content')
    <h1 class="text-center mb-4">Chat with Junkshop: {{ $sellprod->user->name }}</h1>

    <!-- Chat Box -->
    <div id="chat-box" class="chat-box mb-4">
        @if ($messages->isEmpty())
            <div class="message system-message text-center">
                <i>No messages yet. Start the conversation!</i>
            </div>
        @else
            @foreach($messages as $message)
                <div class="message @if ($message->user_id == auth()->id()) my-message @else seller-message @endif">
                    <div class="message-bubble">
                        @if ($message->user_id == auth()->id())
                            <strong class="auth">{{ $message->user->name }}:</strong>
                        @else
                            <strong>{{ $message->user->name }}:</strong>
                        @endif
                        <p>{{ $message->message }}</p>
                    </div>
                </div>
            @endforeach
        @endif
    </div>

    <!-- Send a New Message -->
    <form action="{{ route('chats.store', ['sellprod' => $sellprod->id]) }}" method="POST" class="mt-4">
        @csrf
        <div class="input-group">
            <textarea name="message" rows="3" class="form-control" placeholder="Type your message..." required></textarea>
            <button type="submit" class="btn btn-send">
    <i class="fas fa-arrow-right"></i>
</button>

        </div>
    </form>

    <!-- Delete Messages & Redirect to Rating/Feedback -->
    @if($messages->where('user_id', auth()->id())->count() > 0)
        <form action="{{ route('chats.delete', ['sellprod' => $sellprod->id]) }}" method="POST" class="mt-4">
            @csrf
            <button type="submit" class="btn btn-danger">Delete My Messages & Rate</button>
        </form>
    @endif
    
@endsection

@push('css')
    <style>
        /* Chat Box */
        .chat-box {
            max-width: 600px;
            margin: 0 auto;
            background-color: #f9f9f9;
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
            color: #888;
        }

        /* Message Bubble Styles */
        .message {
            display: flex;
            margin-bottom: 15px;
        }

        .my-message {
            justify-content: flex-end;
        }

        .message-bubble {
            background-color: #f1f1f1;
            padding: 12px 18px;
            border-radius: 20px;
            max-width: 75%;
            word-wrap: break-word;
            position: relative;
        }

        .my-message .message-bubble {
            background-color: #007bff;
            color: white;
        }

        .seller-message .message-bubble {
            background-color: #e9ecef;
            color: #333;
        }

        /* Author Name */
        .message strong {
            display: block;
            font-size: 0.95rem;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .auth {
            text-align: right;
            font-weight: bold;
        }

        /* Input Section */
        .input-group {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-top: 15px;
        }

        .form-control {
            border-radius: 30px;
            padding: 10px 15px;
            max-width: 35%;
            border: 1px solid #ddd;
            box-sizing: border-box;
        }

        /* Unique Send Button Design */
        .btn-send {
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 50%;
            width: 80px;
            height: 93px;
            font-size: 2rem;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            margin-left: 10px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .btn-send:hover {
            background-color: #0056b3;
           
            box-shadow: 0 6px 10px rgba(0, 0, 0, 0.2);
        }

        .btn-send:active {
            transform: scale(0.95);
        }

        .form-control:focus {
            border-color: #007bff;
        }

        /* Button Styles */
        .btn {
            font-weight: bold;
            border-radius: 50px;
        }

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

        .btn-primary {
            background-color: #007bff;
            border: none;
        }

        .btn-primary:hover {
            background-color: #0056b3;
        }

        /* Responsiveness */
        @media (max-width: 767px) {
            .chat-box {
                max-width: 100%;
                padding: 15px;
                height: 400px;
            }

            .input-group {
                flex-direction: column;
            }

            .form-control {
                width: 100%;
                margin-bottom: 10px;
            }

            .btn-send {
                width: 70px;
                height: 70px;
                font-size: 1.5rem;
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

        // Call scrollToBottom after the page loads and after a new message is sent
        window.onload = function() {
            scrollToBottom();
        };

        // If a new message is sent, scroll to the bottom again
        const form = document.querySelector('form');
        form.addEventListener('submit', function () {
            setTimeout(scrollToBottom, 500); // Wait for the message to be sent before scrolling
        });
    </script>
@endpush
