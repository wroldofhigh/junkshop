@extends('logintemp')

@section('content')

<div class="card">
    <div class="card-header text-center">
        <h4>Junkshop Login Form</h4>
    </div>
    <div class="card-body">
        <div class="container">
            <!-- Login Form Section -->
            <h2 class="text-center mb-4">Login</h2>

            <!-- Success Message (if any) -->
            @if (session('success'))
                <div class="alert alert-success text-center">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Redirect after delay (if session delay exists) -->
            @if(session('delay'))
                <script>
                    setTimeout(function() {
                        window.location.href = "{{ route('admin.login') }}";
                    }, {{ session('delay') * 2000 }});
                </script>
            @endif

            <!-- Login Form -->
            <form action="{{ route('admin.check') }}" method="POST">
                @csrf

                <!-- Email Field -->
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" placeholder="Enter your email" required>
                </div>

                <!-- Password Field -->
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password" placeholder="Enter your password" required>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn btn-primary w-100">Sign In</button>

                <!-- Back to Home Button -->
                <button type="button" class="btn btn-secondary w-100 mt-3" onclick="window.location.href='{{ url('/') }}'">Back to Home</button>

                <!-- Registration Link -->
                <div class="mt-3 text-center">
                    <p>Don't have an account? <a href="{{ route('admin.register') }}">Register here</a>.</p>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('css')
<style>
    /* Basic reset */
    body, html {
        margin: 0;
        padding: 10px;
        height: 100%;
        font-family: Arial, sans-serif;
    }

    /* Centering the content */
    .container {
        max-width: 800px;
        margin: 0 auto;
        padding: 30px;
        background-color: #fff;
        border-radius: 8px;
        box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
    }

    .card-header {
        background-color: #28a745;
        color: white;
        padding: 20px;
    }

    .card-body {
        padding: 20px;
    }

    /* Form Inputs Styling */
    .form-label {
        font-weight: 600;
    }

    .form-control {
        border-radius: 5px;
        border: 1px solid #ccc;
        padding: 10px;
        margin-bottom: 15px;
    }

    .form-control:focus {
        border-color: #28a745;
        box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
    }

    /* Submit Button */
    button {
        background-color: #28a745;
        border: none;
        color: white;
        padding: 12px;
        border-radius: 5px;
        cursor: pointer;
        font-size: 16px;
    }

    button:hover {
        background-color: #218838;
    }

    /* Back to Home Button */
    .btn-secondary {
        background-color: #6c757d;
        border: none;
        color: white;
    }

    .btn-secondary:hover {
        background-color: #5a6268;
    }

    /* Register Link */
    p {
        font-size: 14px;
    }

    /* Success Alert */
    .alert {
        margin-bottom: 20px;
    }
</style>
@endpush
