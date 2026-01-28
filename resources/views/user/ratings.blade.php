@extends('user.navb')

@section('content')
    <div class="container my-5">
        <h2 class="text-center mb-4">Leave Feedback for Buyer: <strong>{{ $buyer->name }}</strong></h2>

        <!-- Success Message -->
        @if (session('success'))
            <div class="alert alert-success mb-4">
                {{ session('success') }}
            </div>
        @endif

        <!-- Feedback Form Card -->
        <div class="card shadow-sm border-light rounded p-4">
            <form action="{{ route('userfeedback.store', ['sellprod' => $sellprod->id, 'buyerId' => $buyer->id]) }}" method="POST">
                @csrf

                <!-- Rating Field -->
                <div class="mb-4">
                    <label for="rating" class="form-label font-weight-bold">Rating (1 to 5)</label>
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
                        <div class="text-danger">{{ $message }}</div> 
                    @enderror
                </div>

                <!-- Feedback Field -->
                <div class="mb-4">
                    <label for="feedback" class="form-label font-weight-bold">Feedback</label>
                    <textarea name="feedback" id="feedback" class="form-control" rows="4" placeholder="Write your feedback (optional)"></textarea>
                    @error('feedback') 
                        <div class="text-danger">{{ $message }}</div> 
                    @enderror
                </div>

                <!-- Submit Button -->
                <div class="text-center">
                    <button type="submit" class="btn btn-primary btn-lg">Submit Feedback</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('css')
    <style>
        /* Style for the feedback form */
        .form-label {
            font-size: 1.1rem;
            font-weight: bold;
        }

        .card {
            background-color: #f9f9f9;
            border-radius: 10px;
        }

        .btn-primary {
            background-color: #007bff;
            border: none;
            font-size: 1.1rem;
            padding: 12px 30px;
            border-radius: 25px;
        }

        .btn-primary:hover {
            background-color: #0056b3;
        }

        .text-center {
            text-align: center;
        }

        /* Error message styling */
        .text-danger {
            font-size: 0.9rem;
        }

        /* Star Rating Styling */
        .star-rating {
            display: flex;
            direction: row-reverse; /* Display stars right to left */
            justify-content: flex-start;
            margin-top: 10px;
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

        /* Responsive adjustments */
        @media (max-width: 767px) {
            .card {
                padding: 15px;
            }

            .form-control {
                font-size: 1rem;
                padding: 10px;
            }

            .btn-primary {
                font-size: 1rem;
                padding: 10px 25px;
            }
        }
    </style>
@endpush