@extends('logintemp')

@section('content')

<div class="card">
    <div class="card-header text-center bg-primary text-white">
        <h4>Seller Registration Form</h4>
    </div>
    <div class="card-body">
        <div class="container">
            <h2 class="text-center mb-4">Register</h2>
            
            <form action="{{ route('register') }}" method="post" enctype="multipart/form-data">
                @csrf
                
                <!-- Name Field -->
                <div class="form-group mb-3">
                    <label for="name">Name</label>
                    <input type="text" name="name" class="form-control" id="name" placeholder="Enter your name" required>
                </div>

                <!-- Email Field -->
                <div class="form-group mb-3">
                    <label for="email">Email</label>
                    <input type="email" name="email" class="form-control" id="email" placeholder="Enter your email" required>
                </div>

                <!-- Password Field -->
                <div class="form-group mb-3">
                    <label for="password">Password</label>
                    <input type="password" name="password" class="form-control" id="password" placeholder="Enter your password" required>
                </div>

                <!-- Phone Number Field -->
                <div class="form-group mb-3">
                    <label for="phone_number">Phone Number</label>
                    <input type="text" name="phone_number" class="form-control" id="phone_number" placeholder="Enter your phone number">
                </div>

                <!-- City Field -->
                <div class="form-group mb-3">
                    <label for="address">City</label>
                    <input type="text" name="address" class="form-control" id="address" placeholder="Enter your city">
                </div>

                <!-- Image Upload -->
                <div class="form-group mb-3">
                    <label for="photo">Profile Picture</label>
                    <input class="form-control" name="photo" type="file" id="photo">
                </div>

                <!-- Hidden Latitude and Longitude -->
                <input type="hidden" name="latitude" id="latitude" class="form-control">
                <input type="hidden" name="longitude" id="longitude" class="form-control">
                
                <!-- Map Section -->
                <div class="form-group mb-3">
                    <label for="map">Location</label>
                    <div id="map" style="height: 300px;"></div>
                    <button type="button" class="btn btn-primary w-100 mt-2" id="pinLocation">Pin Location</button>
                </div>

                <!-- Submit Button -->
                <div class="form-group">
                    <input type="submit" value="Save" class="btn btn-success w-100">
                </div>
            </form>

            <!-- Login Link -->
            <div class="mt-3 text-center">
                <p>Already have an account? <a href="{{ route('login') }}">Login here</a>.</p>
            </div>
        </div>
    </div>
</div>

@endsection

@push('css')
<style>
    /* Basic Reset */
    body, html {
        margin: 0;
        padding: 0;
        font-family: 'Poppins', sans-serif;
        background: #092756; /* Custom background gradient */
            background: -moz-radial-gradient(0% 100%, ellipse cover, rgba(104,128,138,.4) 10%,rgba(138,114,76,0) 40%),-moz-linear-gradient(top, rgba(57,173,219,.25) 0%, rgba(42,60,87,.4) 100%), -moz-linear-gradient(-45deg, #670d10 0%, #092756 100%);
            background: -webkit-radial-gradient(0% 100%, ellipse cover, rgba(104,128,138,.4) 10%,rgba(138,114,76,0) 40%), -webkit-linear-gradient(top, rgba(57,173,219,.25) 0%,rgba(42,60,87,.4) 100%), -webkit-linear-gradient(-45deg, #670d10 0%,#092756 100%);
            background: -o-radial-gradient(0% 100%, ellipse cover, rgba(104,128,138,.4) 10%,rgba(138,114,76,0) 40%), -o-linear-gradient(top, rgba(57,173,219,.25) 0%,rgba(42,60,87,.4) 100%), -o-linear-gradient(-45deg, #670d10 0%,#092756 100%);
            background: -ms-radial-gradient(0% 100%, ellipse cover, rgba(104,128,138,.4) 10%,rgba(138,114,76,0) 40%), -ms-linear-gradient(top, rgba(57,173,219,.25) 0%,rgba(42,60,87,.4) 100%), -ms-linear-gradient(-45deg, #670d10 0%,#092756 100%);
            background: -webkit-radial-gradient(0% 100%, ellipse cover, rgba(104,128,138,.4) 10%,rgba(138,114,76,0) 40%), linear-gradient(to bottom, rgba(57,173,219,.25) 0%,rgba(42,60,87,.4) 100%), linear-gradient(135deg, #670d10 0%,#092756 100%);
    
    }

    /* Card container styling */
    .container {
        max-width: 800px;
        margin: 0 auto;
        padding: 30px;
        background-color: #ffffff;
        border-radius: 8px;
        box-shadow: 0 6px 12px rgba(0, 0, 0, 0.1);
    }

    /* Card header styling */
    .card-header {
        background-color: #007bff;
        color: white;
        padding: 20px;
        border-radius: 8px 8px 0 0;
    }

    /* Form styling */
    .form-group label {
        font-weight: 600;
        color: #333;
        font-size: 14px;
    }

    .form-control {
        border-radius: 8px;
        border: 1px solid #ccc;
        padding: 12px;
        margin-bottom: 15px;
        font-size: 16px;
        transition: all 0.3s ease;
    }

    .form-control:focus {
        border-color: #007bff;
        box-shadow: 0 0 6px rgba(0, 123, 255, 0.3);
    }

    /* Buttons */
    .btn {
        font-size: 16px;
        padding: 12px;
        border-radius: 5px;
        transition: all 0.3s ease;
    }

    .btn-primary {
        background-color: #007bff;
        border: none;
        color: white;
    }

    .btn-primary:hover {
        background-color: #0056b3;
    }

    .btn-success {
        background-color: #28a745;
        border: none;
        color: white;
    }

    .btn-success:hover {
        background-color: #218838;
    }

    /* Map Styling */
    #map {
        border-radius: 8px;
        margin-bottom: 20px;
    }

    /* Responsive Design for Small Screens */
    @media (max-width: 768px) {
        .container {
            padding: 20px;
        }

        .form-group label {
            font-size: 16px;
        }

        .form-control {
            font-size: 14px;
        }

        .btn {
            font-size: 14px;
        }
    }
</style>
@endpush
