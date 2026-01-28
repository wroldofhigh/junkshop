@extends('admin.navbar')

@section('content')

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="container mt-5">
        <form action="{{ route('admin.update', $user->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row">
                <!-- Profile Picture Section -->
                <div class="col-md-4 text-center">
                    <div class="mb-4">
                        @if ($user->photo)
                            <img src="{{ asset('storage/' . $user->photo) }}" class="img-thumbnail" style="width: 200px; height: 200px; object-fit: cover; border-radius: 10px;">
                        @else
                            <img src="placeholder-image-url" class="img-thumbnail" style="width: 200px; height: 200px; object-fit: cover; border-radius: 10px;" alt="Default Profile Photo">
                        @endif
                        <input type="file" name="photo" class="form-control mt-3" accept="image/*">
                    </div>
                </div>

                <!-- User Information Section -->
                <div class="col-md-8">
                    <div class="mb-4">
                        <h3>{{ auth()->user()->email }}</h3>
                    </div>

                    <div class="mb-3">
                        <label for="name" class="form-label">Junkshop Name</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}">
                    </div>

                    <div class="mb-3">
                        <label for="phone_number" class="form-label">Phone Number</label>
                        <input type="text" name="phone_number" class="form-control" value="{{ old('phone_number', $user->phone_number) }}">
                    </div>

                    <div class="mb-3">
                        <label for="address" class="form-label">Address</label>
                        <input type="text" name="address" class="form-control" value="{{ old('address', $user->address) }}">
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">New Password</label>
                        <input type="password" name="password" class="form-control" placeholder="New Password">
                    </div>

                    <!-- Map Section -->
                    <div class="mb-4">
                        <label for="location" class="form-label">Location</label>
                        <div id="map" style="height: 200px; margin-top: 10px;"></div>
                    </div>

                    <!-- Hidden latitude and longitude fields -->
                    <input type="hidden" name="latitude" id="latitude" value="{{ old('latitude', $user->latitude) }}">
                    <input type="hidden" name="longitude" id="longitude" value="{{ old('longitude', $user->longitude) }}">

                    <!-- Buttons -->
                    <div class="d-flex justify-content-between">
                        <button type="submit" class="btn btn-success">Update User</button>
                        <button type="button" class="btn btn-primary" id="pinLocation">Pin Location</button>
                    </div>
                </div>
            </div>
        </form>
    </div>

@push('css')
    <style>
        /* Style for form container */
        .container {
            background-color: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        /* Form Inputs */
        .form-label {
            font-weight: bold;
            color: #495057;
        }

        .form-control {
            border-radius: 5px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.12);
            transition: border-color 0.3s;
        }

        .form-control:focus {
            border-color: #007bff;
            box-shadow: 0 0 8px rgba(0, 123, 255, 0.5);
        }

        /* Map styling */
        #map {
            border-radius: 8px;
            border: 1px solid #ddd;
        }

        /* Button Styling */
        .btn {
            font-weight: bold;
            border-radius: 5px;
        }

        .btn-success {
            background-color: #28a745;
            border: none;
        }

        .btn-primary {
            background-color: #007bff;
            border: none;
        }

        .btn:hover {
            opacity: 0.9;
        }

        /* Header Styling */
        h3 {
            font-weight: 500;
            color: #495057;
        }

        /* Responsive design */
        @media (max-width: 768px) {
            .row {
                flex-direction: column;
                align-items: center;
            }

            .col-md-4, .col-md-8 {
                width: 100%;
                text-align: center;
            }

            .form-control {
                width: 100%;
            }
        }
    </style>
@endpush

@push('scripts')
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
    <script>
        // Initialize the map
        const map = L.map('map').setView([{{ old('latitude', $user->latitude) }}, {{ old('longitude', $user->longitude) }}], 13); // Center on user's location

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
        }).addTo(map);

        // Marker for user's current location
        const marker = L.marker([{{ old('latitude', $user->latitude) }}, {{ old('longitude', $user->longitude) }}]).addTo(map);

        // Function to update latitude and longitude fields
        function updateLocation(lat, lng) {
            document.getElementById('latitude').value = lat;
            document.getElementById('longitude').value = lng;
            marker.setLatLng([lat, lng]);
            map.setView([lat, lng], 13);
        }

        // Get current location
        map.locate({setView: true, maxZoom: 16});

        // Event listener for location found
        map.on('locationfound', function(e) {
            updateLocation(e.latitude, e.longitude);
            marker.setLatLng(e.latlng).addTo(map).bindPopup("You are here").openPopup();
        });

        // Handle location errors
        map.on('locationerror', function(e) {
            alert(e.message);
        });

        // Pin location button
        document.getElementById('pinLocation').addEventListener('click', function() {
            map.locate({setView: true, maxZoom: 16});
        });
    </script>
@endpush

@endsection
