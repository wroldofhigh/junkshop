@extends('admin.navbar')

@section('content')
    <div class="container mt-5">
        <h1 class="text-center mb-4">Leave Feedback for Buyer: <strong>{{ $buyer->name }}</strong></h1>

        <form action="{{ route('feedback.store', ['sellprod' => $sellprod->id, 'buyerId' => $buyer->id]) }}" method="POST" class="shadow-lg p-4 rounded bg-white">
            @csrf

            <!-- Star Rating Input -->
            <div class="mb-3">
                <label for="rating" class="form-label">Rating (1 to 5)</label>
                <div class="star-rating">
                    <input type="radio" name="rating" id="star-5" value="5" class="star-rating-input" />
                    <label for="star-5" class="star-rating-label">★</label>

                    <input type="radio" name="rating" id="star-4" value="4" class="star-rating-input" />
                    <label for="star-4" class="star-rating-label">★</label>

                    <input type="radio" name="rating" id="star-3" value="3" class="star-rating-input" />
                    <label for="star-3" class="star-rating-label">★</label>

                    <input type="radio" name="rating" id="star-2" value="2" class="star-rating-input" />
                    <label for="star-2" class="star-rating-label">★</label>

                    <input type="radio" name="rating" id="star-1" value="1" class="star-rating-input" />
                    <label for="star-1" class="star-rating-label">★</label>
                </div>
                @error('rating') 
                    <div class="text-danger mt-2">{{ $message }}</div> 
                @enderror
            </div>

            <!-- Feedback Input -->
            <div class="mb-3">
                <label for="feedback" class="form-label">Feedback</label>
                <textarea name="feedback" id="feedback" class="form-control" rows="4" placeholder="Write your feedback (optional)"></textarea>
                @error('feedback') 
                    <div class="text-danger mt-2">{{ $message }}</div> 
                @enderror
            </div>

            <!-- Submit Button -->
            <div class="d-flex justify-content-center">
                <button type="submit" class="btn btn-primary px-4 py-2">Submit Feedback</button>
            </div>
        </form>

        <!-- Success Message -->
        @if (session('success'))
            <div class="alert alert-success mt-4">
                {{ session('success') }}
            </div>
        @endif
    </div>


@endsection

@push('css')
    <style>
        /* General form styling */
        .container {
            max-width: 800px;
        }

        .form-label {
            font-weight: bold;
            color: #333;
        }

        .form-control {
            border-radius: 8px;
            padding: 12px 16px;
        }

        /* Button Styling */
        .btn-primary {
            background-color: #007bff;
            border-color: #007bff;
            font-size: 1rem;
            transition: background-color 0.3s ease;
        }

        .btn-primary:hover {
            background-color: #0056b3;
            border-color: #0056b3;
        }

        /* Error message styling */
        .text-danger {
            font-size: 0.875rem;
            color: #e74c3c;
        }

        /* Star Rating Styling */
        .star-rating {
            display: flex;
            direction: row-reverse; /* Changed from 'row' to 'row-reverse' to make it swipe right-to-left */
            justify-content: flex-start;
        }

        .star-rating-input {
            display: none;
        }

        .star-rating-label {
            font-size: 2rem;
            color: #d3d3d3;
            cursor: pointer;
            transition: color 0.2s ease;
        }

        .star-rating-input:checked ~ .star-rating-label {
            color: #ffd700;
        }

        .star-rating-label:hover,
        .star-rating-label:hover ~ .star-rating-label {
            color: #ffcc00;
        }

        /* Responsive design for smaller screens */
        @media (max-width: 768px) {
            .container {
                padding: 15px;
            }

            .form-control {
                font-size: 0.95rem;
            }

            .btn-primary {
                font-size: 1.1rem;
            }
        }
    </style>
@endpush