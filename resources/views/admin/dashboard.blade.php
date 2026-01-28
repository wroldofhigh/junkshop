@extends('admin.navbar')

@section('content')
<!-- Adding custom CSS for a professional and clean design -->
<style>
    body {
        color: white;
        background-color: #343a40; /* Dark background to contrast with white text */
        font-family: 'Arial', sans-serif; /* Clean font */
    }

    h1, p {
        color: white;
        margin-bottom: 20px;
    }

 

    table {
        width: 100%;
        border-collapse: collapse;
       
    }

    th, td {
        padding: 12px;
        text-align: center;
        border: 1px solid #555;
    }

    th {
        background-color: #444;
        font-weight: bold;
    }

    td {
        background-color: #2c2f33;
    }


    .btn-successs {
        background-color: #28a745; /* Green button */
        width: 100%;
    }

    .btn-successs:hover {
        background-color: #218838; /* Darker green on hover */
    }

    .btn-danger {
        background-color: #dc3545; /* Red button */
        margin-top: 10px;
        width: 100%;
    }

    .btn-danger:hover {
        background-color: #c82333; /* Darker red on hover */
    }

    .alert-success {
        background-color: #28a745; /* Green background for success messages */
        color: white;
        margin-bottom: 20px;
        padding: 15px;
        border-radius: 5px;
        font-weight: bold;
    }

    .alert-success a {
        color: white; /* Link color inside success alert */
        text-decoration: underline;
    }

    .map-container {
        background-color: #fff; /* Ensure map container has a visible background */
        border-radius: 8px;
    }

    .map-container iframe {
        border-radius: 8px;
    }

    .feedback {
        margin-top: 10px;
        background-color: #555;
        padding: 12px;
        border-radius: 5px;
    }

    .feedback strong {
        font-weight: bold;
    }

    .table img {
        border-radius: 5px;
    }

    /* Styling for the search bar */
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

    /* Styling the search input field */
    #transaction-search-bar input {
        padding: 8px 12px;
        width: 250px;
        border-radius: 20px;
        border: 1px solid #ccc;
        margin-right: 10px;
        transition: width 0.3s ease;
    }

    /* Focus effect for the search input */
    #transaction-search-bar input:focus {
        outline: none;
        border-color: #28a745; /* Green border when focused */
        width: 300px;
    }

    /* Styling the search button with green color */
    #transaction-search-bar button {
        background-color: #28a745; /* Green background */
        border: none;
        padding: 8px 12px;
        border-radius: 50%;
        color: white;
        cursor: pointer;
        transition: background-color 0.3s ease, transform 0.2s ease;
    }

    /* Hover effect for the button */
    #transaction-search-bar button:hover {
        background-color: #218838; /* Darker green on hover */
        transform: scale(1.1); /* Slight scaling effect */
    }

    /* Adding a shadow effect for the button on hover */
    #transaction-search-bar button:active {
        transform: scale(0.95); /* Shrink slightly when clicked */
    }

    /* Styling the icon inside the button */
    #transaction-search-bar button i {
        font-size: 18px; /* Increase icon size */
        transition: transform 0.2s ease;
    }

    /* Styling for the "No Result Found" message */
    #noResultsMessage {
        color: white; /* Set the font color to white */
        font-size: 20px;
        text-align: center;
        margin-top: 20px;  /* Space it out from the table */
        display: none;     /* Initially hide the message */
    }
    .border-container {
  border-left: 2px solid black;  /* Left border */
  border-right: 2px solid black; /* Right border */
  border-bottom: 2px solid black; /* Bottom border */
  border-top: 2px solid black;    /* Top border */
    
}

</style>

<h1 class="text-center">Pending Sales</h1>

<!-- Display success message if available -->
@if(session('status'))
    <div id="success-message" class="alert alert-success">
        {{ session('status') }}
    </div>
    
    <script>
        setTimeout(function() {
            var message = document.getElementById('success-message');
            if (message) {
                message.style.display = 'none'; // Hide the message
            }
        }, 5000); // Hide after 5 seconds
    </script>
@endif

<!-- Search Bar for filtering the records -->
<div id="transaction-search-bar">
    <input type="text" id="searchInput" placeholder="Search..." onkeydown="handleSearchInput(event)" oninput="handleInputChange()">
    <button type="button" id="searchBtn" onclick="searchTransactionHistory()" title="Search">
        <i class="fas fa-search"></i>
    </button>
</div>

<div class="border-container">
    @if ($sellprods->isEmpty())
        <p class="text-center">No pending items found.</p>
    @else
       <!-- Seller's Location and Rating -->
       <table>
            <thead>
                <tr>
                    <th>Location</th> 
                    <th>Rating</th> 
                    <th>Feedback</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($sellprods as $sellprod)
                    <tr>
                        <td>
                            @if ($sellprod->seller->latitude && $sellprod->seller->longitude)
                                <div id="map-{{ $sellprod->id }}" style="height: 150px; width: 250px;" class="map-container"></div>
                                <script>
                                    var latitude = {{ $sellprod->seller->latitude }}; 
                                    var longitude = {{ $sellprod->seller->longitude }};
                                    var map = L.map('map-{{ $sellprod->id }}').setView([latitude, longitude], 13);

                                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                                        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
                                    }).addTo(map);

                                    L.marker([latitude, longitude]).addTo(map)
                                        .bindPopup('Seller Location')
                                        .openPopup();
                                </script>
                            @else
                                No location available
                            @endif
                        </td>

                        <td>
                            @if($sellprod->average_rating !== null)
                                <div>
                                    @php
                                        $fullStars = floor($sellprod->average_rating);
                                        $halfStars = $sellprod->average_rating - $fullStars >= 0.5 ? 1 : 0;
                                    @endphp
                                    @for ($i = 1; $i <= 5; $i++)
                                        @if ($i <= $fullStars)
                                            <span class="fa fa-star" style="color: gold;"></span>
                                        @elseif ($i == $fullStars + 1 && $halfStars)
                                            <span class="fa fa-star-half-alt" style="color: gold;"></span>
                                        @else
                                            <span class="fa fa-star-o" style="color: gold;"></span>
                                        @endif
                                    @endfor
                                    <p>{{ number_format($sellprod->average_rating, 1) }} / 5</p>
                                </div>
                            @else
                                <p>No ratings yet</p>
                            @endif
                        </td>
                        <td>
                            @foreach ($ratings as $rate)
                                <p><strong>{{ $rate->user->name }}</strong>: {{ $rate->feedback }}</p>
                            @endforeach
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <table>
            <thead>
                <tr>
                    <th>Proof Of Image</th> 
                    <th>Unit</th> 
                    <th>Name</th> 
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="transactionTable">
                @foreach ($sellprods as $sellprod)
                    @if ($sellprod->status === 'pending') 
                        <tr class="transaction-item">
                            <td>
                                @if ($sellprod->proof_image && is_array(json_decode($sellprod->proof_image))) 
                                    @foreach (json_decode($sellprod->proof_image) as $image) 
                                        <img src="{{ asset('storage/' . $image) }}" alt="Proof Image" width="100" class="mb-2">
                                    @endforeach
                                @else
                                    No proof image available
                                @endif
                            </td>
                            <td>{{ ucfirst( $sellprod->category) }}</td>
                            <td>{{ ucfirst( $sellprod->first_name) }} {{ ucfirst( $sellprod->last_name) }}</td>
                            <td>{{ ucfirst( $sellprod->status) }}</td>
                            <td>
                                <form action="{{ route('sellprods.updateStatus', $sellprod->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')

                                    <button type="submit" name="status" value="approved" class="btn btn-successs">
                                        Approve
                                    </button>
                                    <button type="submit" name="status" value="rejected" class="btn btn-danger">
                                        Reject
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endif
                @endforeach
            </tbody>
        </table>
        
     
    @endif

    <p id="noResultsMessage">No Result Found.</p>
</div>

<script>
    function searchTransactionHistory() {
        const query = document.getElementById('searchInput').value.toLowerCase();
        const transactionItems = document.querySelectorAll('.transaction-item');
        let itemsVisible = false;

        transactionItems.forEach(item => {
            const firstName = item.querySelector('td:nth-child(3)').textContent.toLowerCase();
            const lastName = item.querySelector('td:nth-child(4)').textContent.toLowerCase();
            const category = item.querySelector('td:nth-child(5)').textContent.toLowerCase();
            const status = item.querySelector('td:nth-child(6)').textContent.toLowerCase();
            const itemText = firstName + " " + lastName + " " + category + " " + status;

            if (itemText.includes(query)) {
                item.style.display = 'table-row';
                itemsVisible = true;
            } else {
                item.style.display = 'none';
            }
        });

        document.getElementById('noResultsMessage').style.display = itemsVisible ? 'none' : 'block';
    }

    function handleSearchInput(event) {
        if (event.key === 'Enter') {
            event.preventDefault();
            searchTransactionHistory();
        }
    }

    function handleInputChange() {
        if (document.getElementById('searchInput').value.trim() === '') {
            showAllRecords();
        }
    }

    function showAllRecords() {
        const transactionItems = document.querySelectorAll('.transaction-item');
        transactionItems.forEach(item => {
            item.style.display = 'table-row';
        });
        document.getElementById('noResultsMessage').style.display = 'none';
    }
</script>
@endsection
