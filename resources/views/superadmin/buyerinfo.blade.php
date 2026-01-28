@extends('superadmin.sidebar')

@section('content')
<!-- Success Message if any -->
<style>
    body {
        color: white;
        background-color: #333; /* Set a dark background for the body */
    }

    .container {
        margin-top: 30px;
    }

    .card {
        background-color: #2c2c2c;
        border: none;
        border-radius: 10px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        margin-bottom: 30px;
    }

    .card-body {
        padding: 20px;
        color: white;
    }

    .btn-primary {
        background-color: #007bff;
        color: white;
        border-radius: 25px;
    }

    .btn-primary:hover {
        background-color: #0056b3;
    }

    .product-image {
        width: 100px;
        height: auto;
    }

    .rating span {
        color: gold;
    }

    .map-container {
        margin-top: 30px;
    }

    .table th, .table td {
        vertical-align: middle;
        color: white; /* Ensure table text is white */
    }

    .table td img {
        width: 80px;
        height: auto;
    }

    .feedback ul {
        list-style: none;
        padding-left: 0;
    }

    .feedback li {
        padding: 10px;
        background-color: #444;
        border-radius: 5px;
        margin-bottom: 10px;
        color: white; /* Ensure feedback text is white */
    }

    .feedback li small {
        color: #ccc; /* Lighter color for the "By" text */
    }

    /* Search Bar Styling */
    #transaction-search-bar {
        position: fixed;
        top: 20px;
        right: 20px;
        background: #ffffff;
        padding: 10px 15px;
        border-radius: 30px;
        z-index: 999;
        box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
        display: flex;
        align-items: center;
    }

    #transaction-search-bar input {
        padding: 8px 12px;
        width: 250px;
        border-radius: 20px;
        border: 1px solid #ccc;
        margin-right: 10px;
        transition: width 0.3s ease;
    }

    #transaction-search-bar input:focus {
        outline: none;
        border-color: #28a745;
        width: 300px;
    }

    #transaction-search-bar button {
        background-color: #28a745; /* Green color */
        border: none;
        padding: 10px 12px;
        border-radius: 50%;
        color: white;
        cursor: pointer;
        transition: background-color 0.3s ease, transform 0.2s ease;
    }

    #transaction-search-bar button:hover {
        background-color: #218838;
        transform: scale(1.1);
    }

    #transaction-search-bar button:active {
        transform: scale(0.95);
    }

    #noResultsMessage {
        color: white;
        font-size: 20px;
        text-align: center;
        margin-top: 30px;
        display: none;
    }

    .profile-container {
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 30px;
    }

    .profile-photo {
        width: 150px;
        height: 150px;
        border-radius: 50%;
        overflow: hidden;
        margin-right: 30px;
    }

    .profile-info {
        flex-grow: 1;
    }

    .profile-info h2 {
        font-size: 24px;
        margin-bottom: 10px;
    }

    .rating-container {
        margin-top: 15px;
    }

    .feedback-container {
        margin-top: 15px;
    }

</style>

<!-- Display specific buyer profile -->
<h1 class="text-center text-white">BUYER INFO</h1>

<div class="container">
    <div class="row" id="adminList">
        <div class="col-md-12 mb-4 admin-item">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <!-- Profile Photo Section -->
                        <div class="col-md-4 text-center mb-3">
                        <div style="max-width: 200px; height: 200px; display: flex; justify-content: center; align-items: center; margin: 0 auto;">
                                @if($admin->photo)
                                    <img src="{{ asset('storage/' . $admin->photo) }}"class="img-fluid rounded-circle" style="width: 100%; height: 100%; object-fit: cover;">
                                @else
                                    <img src="{{ asset('images/default-avatar.png') }}" class="img-fluid rounded-circle" alt="Default Avatar" style="width: 100%; height: 100%; object-fit: cover;">
                                @endif
                                
                            </div>
                            <h2>{{ ucfirst( $admin->name) }}</h2> 
                        </div>

                        <!-- Profile Info Section -->
                        <div class="col-md-8 profile-info">


                            <!-- Admin Information Table -->
                            <div class="table-responsive mb-3">
                                <table class="table table-dark">
                                    <thead>
                                        <tr>
                                            <th>Email</th>
                                            <th>City</th>
                                            <th>Contact No</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>{{  $admin->email }}</td>
                                            <td>{{ ucfirst ( $admin->address) }}</td>
                                            <td>{{ $admin->phone_number }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <!-- Rating Section -->
                            <div class="rating-container">
                                <h5>Rating:</h5>
                                @if($admin->averageRating !== null)
                                    @php
                                        $fullStars = floor($admin->averageRating);
                                        $halfStars = $admin->averageRating - $fullStars >= 0.5 ? 1 : 0;
                                    @endphp
                                    <div class="table-responsive">
                                        <table class="table table-dark">
                                            <thead>
                                                <tr>
                                                    <th>Stars</th>
                                                    <th>Average Rating</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>
                                                        @for ($i = 1; $i <= 5; $i++)
                                                            @if ($i <= $fullStars)
                                                                <span class="fa fa-star" style="color: gold;"></span>
                                                            @elseif ($i == $fullStars + 1 && $halfStars)
                                                                <span class="fa fa-star-half-alt" style="color: gold;"></span>
                                                            @else
                                                                <span class="fa fa-star-o" style="color: gold;"></span>
                                                            @endif
                                                        @endfor
                                                    </td>
                                                    <td>{{ number_format($admin->averageRating, 1) }} / 5</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                @else
                                    <p>No ratings yet from buyers.</p>
                                @endif
                            </div>

                            <!-- Feedback Section -->
                            <div class="feedback-container">
                                <h5>Feedback:</h5>
                                @if($admin->filteredRatings->isEmpty())
                                    <p>No feedback yet from buyers.</p>
                                @else
                                    <div class="table-responsive">
                                        <table class="table table-dark">
                                            <thead>
                                                <tr>
                                                    <th>Feedback</th>
                                                    <th>By</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($admin->filteredRatings as $rating)
                                                    <tr>
                                                        <td>{{ $rating->feedback ?? 'No feedback provided.' }}</td>
                                                        <td>{{ ucfirst($rating->seller->name) }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Admin Location Map Section -->
                    <div class="map-container">
                        @if($admin->latitude && $admin->longitude)
                            <div id="map-{{ $admin->id }}" style="height: 300px;"></div>
                            <script>
                                document.addEventListener("DOMContentLoaded", function() {
                                    var latitude = {{ $admin->latitude }};
                                    var longitude = {{ $admin->longitude }};
                                    var map = L.map('map-{{ $admin->id }}').setView([latitude, longitude], 13);

                                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                                        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
                                    }).addTo(map);

                                    L.marker([latitude, longitude]).addTo(map)
                                        .bindPopup('Admin Location')
                                        .openPopup();
                                });
                            </script>
                        @else
                            <p>No location available for this admin.</p>
                        @endif
                    </div>

                    <!-- Admin's Products Table Section -->
                    <div class="mt-4">
                        <h5 class="text-center">Products Offered</h5>
                        <table class="table table-dark">
                            <thead>
                                <tr>
                                    <th>Scrap Image</th>
                                    <th>Type</th>
                                    <th>Unit</th>
                                    <th>Price</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($admin->products as $product)
                                    <tr>
                                        <td>
                                            @if ($product->image_path)
                                                <img src="{{ Storage::url($product->image_path) }}" alt="Product Image" class="product-image">
                                            @else
                                                No Image
                                            @endif
                                        </td>
                                        <td>{{ ucfirst($product->category) }}</td>
                                        <td>{{ ucfirst($product->type_quantity) }}</td>
                                        <td>₱{{ number_format($product->price, 2) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center">No products found for this admin.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

 <!-- Transactions Table Section -->
 <div class="mt-4">
            <h5 class="text-center" style="color:white;">Transaction List</h5>
            <table class="table table-dark">
                <thead>
                    <tr>
                        <th>Proof of Image</th>
                        <th>Unit</th>
                        <th>Name</th>
                        <th>Status</th>
                        <th>Date of Sale</th>
                        <th>Purchased Date</th>
                 
                    </tr>
                </thead>
                <tbody>
                    @forelse($admin->transactions as $transaction)
                        <tr>
                            <td>
                                @if ($transaction->proof_image && is_array(json_decode($transaction->proof_image)))
                                    @foreach (json_decode($transaction->proof_image) as $image)
                                        <img src="{{ asset('storage/' . $image) }}" alt="Proof Image" width="100" class="mb-2">
                                    @endforeach
                                @else
                                    No proof image available
                                @endif
                            </td>
                            <td>{{ $transaction->category }}</td>
                            <td>{{ ucfirst ( $transaction->first_name) }} {{ ucfirst  ($transaction->last_name) }}</td>
                            <td>{{ ucfirst($transaction->status) }}</td>
                            <td>{{ $transaction->created_at}}</td>
                        
                            <td>{{ $transaction->updated_at}}</td>
                          
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">No transactions found for this admin.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>


            </div>
        </div>

       
    </div>
</div>
@endsection
