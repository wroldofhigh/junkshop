@extends('user.navb')

@section('content')

<!-- Custom CSS for Styling -->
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

    .rating span {
        color: gold;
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
</style>

<!-- Search Bar HTML -->
<div id="transaction-search-bar">
    <input type="text" id="searchInput" placeholder="Search Here..." onkeydown="handleSearchInput(event)" oninput="handleInputChange()">
    <!-- Empty Button, no text, just a green circular button -->
    <button type="button" onclick="searchTransactionHistory()"></button>
</div>

<!-- No Results Message (Initially hidden) -->
<p id="noResultsMessage">No Result</p>

<!-- Main Content -->
<div class="container">
    <div class="row" id="adminList">
        @foreach($adminsWithProducts as $admin)
            <div class="col-md-12 mb-4 admin-item">
                <div class="card">
                    <!-- Admin Details and Products -->
                    <div class="card-body">
                        <div class="row">
                       <!-- Admin Photo Section -->
                       <div class="col-md-4 text-center mb-3">
    <div style="max-width: 200px; height: 200px; display: flex; justify-content: center; align-items: center; margin: 0 auto;">
        @if($admin->photo)
            <img src="{{ asset('storage/' . $admin->photo) }}" class="img-fluid rounded-circle" style="width: 100%; height: 100%; object-fit: cover;">
        @else
            <img src="{{ asset('images/default-avatar.png') }}" class="img-fluid rounded-circle" alt="Default Avatar" style="width: 100%; height: 100%; object-fit: cover;">
        @endif
    </div>
    <h2>{{ $admin->name }}</h2>
       <!-- Sell Button Section -->
  
                                    <a href="{{ route('user.sell', ['user_id' => $admin->id]) }}" class="btn btn-primary btn-lg">Sell To JunkShop Owner</a>
                            
</div>


                            <!-- Admin Information Section -->
                            <div class="col-md-8">
                               

                                <!-- Admin Information Table -->
                                <div class="table-responsive mb-3">
                                    <table class="table table-dark">
                                        <thead>
                                            <tr>
                                                <th>City</th>
                                                <th>Contact No</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>{{ $admin->address }}</td>
                                                <td>{{ $admin->phone_number }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                         


                                <!-- Admin Rating Section -->
                                <div class="mb-3">
                                    <h5>Rating:</h5>
                                    @if($admin->averageRating !== null)
                                        <div class="rating">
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
                                                                        <span class="fa fa-star"></span>
                                                                    @elseif ($i == $fullStars + 1 && $halfStars)
                                                                        <span class="fa fa-star-half-alt"></span>
                                                                    @else
                                                                        <span class="fa fa-star-o"></span>
                                                                    @endif
                                                                @endfor
                                                            </td>
                                                            <td>{{ number_format($admin->averageRating, 1) }} / 5</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    @else
                                        <p>No ratings yet from buyers.</p>
                                    @endif

                                       <!-- Admin Feedback Section -->
                                <div class="feedback mb-3">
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
                                                            <td>{{ucfirst ( $rating->seller->name )}}</td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    @endif
                                </div>
                                </div>
                                    </table>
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
                                            <td>{{ ucfirst ($product->category) }}</td>
                                            <td>{{ucfirst ( $product->type_quantity )}}</td>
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
                </div>
            </div>
        @endforeach
    </div>
</div>

@endsection

<script>
// Function to handle the search
function searchTransactionHistory() {
    const query = document.getElementById('searchInput').value.toLowerCase();
    const adminItems = document.querySelectorAll('.admin-item');
    let itemsVisible = false;

    adminItems.forEach(item => {
        const name = item.querySelector('h2').textContent.toLowerCase();
        const address = item.querySelector('h5').textContent.toLowerCase();
        const contact = item.querySelector('p').textContent.toLowerCase();

        const itemText = name + " " + address + " " + contact;

        if (itemText.includes(query)) {
            item.style.display = 'block';
            itemsVisible = true;
        } else {
            item.style.display = 'none';
        }
    });

    if (!itemsVisible && query.length > 0) {
        document.getElementById('noResultsMessage').style.display = 'block';
    } else {
        document.getElementById('noResultsMessage').style.display = 'none';
    }
}

// Handle the "Enter" key press to trigger the search
function handleSearchInput(event) {
    if (event.key === 'Enter') {
        event.preventDefault();
        searchTransactionHistory();
    }
}

// Show all records when input is empty
function handleInputChange() {
    const query = document.getElementById('searchInput').value.trim();
    if (query === '') {
        showAllRecords();
    }
}

function showAllRecords() {
    const adminItems = document.querySelectorAll('.admin-item');
    adminItems.forEach(item => {
        item.style.display = 'block';
    });
    document.getElementById('noResultsMessage').style.display = 'none';
}
</script>
