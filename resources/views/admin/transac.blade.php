@extends('admin.navbar')

@section('content')
<!-- Adding the custom styles and the search bar together -->
<style>
    body {
        color: white;
        background-color: #343a40;
    }

    h1, p {
        color: white;
        margin-bottom: 20px;
    }

    .container {
        margin-top: 30px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }

    th, td {
        padding: 12px;
        text-align: center;
        border: 1px solid #555;
    }

    th {
        background-color: #444;
    }

    td {
        background-color: #2c2f33;
    }

    .btn {
        color: white;
        border-radius: 5px;
        padding: 8px 16px;
    }

    .btn-success {
        background-color: #28a745;
    }

    .btn-success:hover {
        background-color: #218838;
    }

    .btn-danger {
        background-color: #dc3545;
    }

    .btn-danger:hover {
        background-color: #c82333;
    }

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
        background-color: #28a745;
        border: none;
        padding: 8px 12px;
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

    #transaction-search-bar button i {
        font-size: 18px;
        transition: transform 0.2s ease;
    }

    /* Message for no results found */
    #noResultsMessage {
        color: white; /* Set the font color to white */
        font-size: 20px;
        text-align: center;
        margin-top: 20px; /* Adjust spacing between the table and the message */
        display: none;
    }
</style>

<!-- Search Bar -->
<div id="transaction-search-bar">
  <input type="text" id="searchInput" placeholder="Search..." onkeydown="handleSearchInput(event)" oninput="handleInputChange()">
  <button type="button" id="searchBtn" onclick="searchTransactionHistory()" title="Search">
    <i class="fas fa-search"></i>
  </button>
</div>

<h1 class="text-center">Your Transaction History</h1>

<div class="container">
    @if ($sellprods->isEmpty())
        <p>No transactions found.</p>
    @else
        <table>
            <thead>
                <tr>
                <th>Proof Of Image</th>
                <th>Unit</th>
   
              
        
                    <th>Name</th>
           
                    <th>Status</th>
                    <th>Purchased Date</th>
                    <th>Location</th>
                </tr>
            </thead>
            <tbody id="transactionTable">
                @foreach ($sellprods as $sellprod)
                 
                <td>
                            @if ($sellprod->proof_image && is_array(json_decode($sellprod->proof_image)))
                                @foreach (json_decode($sellprod->proof_image) as $image)
                                    <img src="{{ asset('storage/' . $image) }}" alt="Proof Image" width="100" class="mb-2 rounded">
                                @endforeach
                            @else
                                <span class="text-muted">No image available</span>
                            @endif
                        </td>
                        
                        <td>{{ucfirst( $sellprod->category) }}</td>
                        <td>{{ ucfirst($sellprod->first_name) }} {{ucfirst ($sellprod->last_name)}}</td>
                  
           
                     
                        <td>{{ ucfirst ($sellprod->status )}}</td>
                        <td>{{ $sellprod->updated_at }}</td>

          
                        <td>
                            @if ($sellprod->seller->latitude && $sellprod->seller->longitude)
                                <div id="map-{{ $sellprod->id }}" style="height: 150px; width: 300px; margin-bottom: 8px;"></div>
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
                                <span>No location available</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <!-- Message to be shown when no search results are found -->
    <p id="noResultsMessage">No Result Found.</p>
</div>

<script>
    // Function to handle the search
    function searchTransactionHistory() {
        const query = document.getElementById('searchInput').value.toLowerCase();
        const transactionItems = document.querySelectorAll('.transaction-item');
        let itemsVisible = false;

        // Loop through each transaction item and check if it matches the query
        transactionItems.forEach(item => {
            const firstName = item.querySelector('td:nth-child(2)').textContent.toLowerCase();  // First Name column
            const lastName = item.querySelector('td:nth-child(3)').textContent.toLowerCase();   // Last Name column
            const category = item.querySelector('td:nth-child(4)').textContent.toLowerCase();   // Category column
            const status = item.querySelector('td:nth-child(6)').textContent.toLowerCase();     // Status column

            // Concatenate all the text content from the relevant columns
            const itemText = firstName + " " + lastName + " " + category + " " + status;

            // Check if the item text includes the search query
            if (itemText.includes(query)) {
                item.style.display = 'table-row';  // Show the matching row
                itemsVisible = true;
            } else {
                item.style.display = 'none';  // Hide the non-matching row
            }
        });

        // Show or hide the "No Result Found" message based on search results
        if (!itemsVisible && query.length > 0) {
            document.getElementById('noResultsMessage').style.display = 'block';
        } else {
            document.getElementById('noResultsMessage').style.display = 'none';
        }
    }

    // Handle the "Enter" key press to trigger the search
    function handleSearchInput(event) {
        if (event.key === 'Enter') {
            event.preventDefault(); // Prevent form submission or page reload
            searchTransactionHistory(); // Trigger the search
        }
    }

    // Show all records when input is empty
    function handleInputChange() {
        const query = document.getElementById('searchInput').value.trim();
        if (query === '') {
            showAllRecords(); // Show all records when search input is cleared
        }
    }

    function showAllRecords() {
        const transactionItems = document.querySelectorAll('.transaction-item');
        transactionItems.forEach(item => {
            item.style.display = 'table-row';  // Show all records
        });
        document.getElementById('noResultsMessage').style.display = 'none';  // Hide no results message
    }
</script>
@endsection
