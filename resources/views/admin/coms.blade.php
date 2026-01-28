@extends('admin.navbar')

@section('content')
    <div class="container mt-4">
        <h2 class="text-center mb-5">Chat Conversations</h2>
        
        <!-- Check if conversations exist -->
        @if(empty($conversations) || count($conversations) === 0)
            <div class="col-md-12 text-center">
                <p class="alert alert-info">No Conversations Available</p>
            </div>
        @else
            <div class="row">
                @foreach($conversations as $conversation)
                    <div class="col-md-12 mb-4">
                        <div class="card conversation-card shadow-sm border-light rounded">
                            <div class="row no-gutters">
                                <!-- Image (Left Side) -->
                                <div class="col-md-4 text-center">
                                    <img src="{{ Storage::url($conversation['sellprod']->seller->photo) }}" 
                                         class="img-fluid square conversation-image" 
                                         alt="{{ $conversation['sellprod']->seller->name }}'s photo" />
                                </div>

                                <!-- Name and Message Preview (Right Side) -->
                                <div class="col-md-8 p-3">
                                    <div class="d-flex justify-content-between mb-2">
                                        <h4 class="font-weight-bold text-truncate" style="max-width: 70%;">{{ $conversation['sellprod']->first_name ?? 'Unknown' }} {{ $conversation['sellprod']->last_name ?? 'Unknown' }}</h4>
                                        <small class="text-muted">{{ $conversation['latest_message'] ? \Carbon\Carbon::parse($conversation['latest_message']->created_at)->diffForHumans() : 'No messages yet' }}</small>
                                    </div>
                                    <p class="chat-message-preview text-truncate" style="max-width: 80%;">
                                        {{ $conversation['latest_message'] ? $conversation['latest_message']->message : 'No messages yet' }}
                                    </p>
                                    <a href="{{ route('admin.chat', ['sellprod' => $conversation['sellprod']->id]) }}" class="btn btn-primary btn-sm mt-3">Open Conversation</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection

@push('css')
    <style>
        /* General Styling for Chat Conversations */
        .conversation-card {
            background-color: #f9f9f9;
            border-radius: 10px;
            padding: 10px;
            border: 1px solid #ddd;
            transition: all 0.3s ease;
            cursor: pointer;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .conversation-card:hover {
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            background-color: #f1f1f1;
        }

        .conversation-image {
            width: 100%;
            height: auto;
            object-fit: cover;
            max-width: 180px;
            border-radius: 10px;
        }

        .chat-message-preview {
            font-size: 0.9rem;
            color: #555;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .btn-sm {
            font-size: 0.85rem;
            padding: 5px 15px;
            border-radius: 20px;
        }

        .btn-primary {
            background-color: #007bff;
            border: none;
        }

        .btn-primary:hover {
            background-color: #0056b3;
        }

        /* Responsive Styling */
        @media (max-width: 767px) {
            .conversation-card {
                padding: 15px;
            }

            .conversation-image {
                max-width: 120px;
                margin: 0 auto;
            }

            .col-md-4,
            .col-md-8 {
                text-align: center;
            }

            .btn-sm {
                width: 100%;
            }

            .conversation-card .row {
                flex-direction: column;
                align-items: center;
            }
        }
    </style>
@endpush
