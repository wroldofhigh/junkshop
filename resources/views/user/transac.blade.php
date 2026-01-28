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

    /* "No Result" message styling */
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

<!-- Table for Selling Records -->
<div class="container py-5">
    <h1 class="text-white mb-4">Selling Records</h1>

    @if ($sellprods->isEmpty())
        <p class="text-white">No records found.</p>
    @else
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-dark shadow-sm rounded">
                <thead>
                    <tr class="text-center">
                    <th scope="col">Proof Image</th>
                        <th scope="col">Name</th>
                        <th scope="col">Unit</th>
                       
                        <th scope="col">Status</th>
                        <th scope="col">Date of Sale</th>
                 
                    </tr>
                </thead>
                <tbody id="selling-records-table">
                    @foreach ($sellprods as $sellprod)
                        <tr class="text-center selling-item">
                        <td>
                                @if ($sellprod->proof_image && is_array(json_decode($sellprod->proof_image)))
                                    @foreach (json_decode($sellprod->proof_image) as $image)
                                        <img src="{{ asset('storage/' . $image) }}" alt="Proof Image" width="100" class="mb-2 rounded">
                                    @endforeach
                                @else
                                    <span class="text-muted">No image available</span>
                                @endif
                            </td>
                            <td>{{ ucfirst ($sellprod->first_name) }} {{ucfirst ($sellprod->last_name) }}</td>
                          
                            <td>{{ ucfirst ($sellprod->category) }}</td>
                    
                            <td>{{ ucfirst($sellprod->status) }}</td>
                            <td>{{ ucfirst($sellprod->created_at) }}</td>
   
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    <!-- "No Result" message, below the table -->
    <div id="noResultsMessage">
        No results found.
    </div>
</div>

@endsection

<script>
// Function to handle the search
function searchTransactionHistory() {
    const query = document.getElementById('searchInput').value.toLowerCase();
    const sellingItems = document.querySelectorAll('.selling-item');
    let itemsVisible = false;

    sellingItems.forEach(item => {
        const firstName = item.querySelector('td:nth-child(1)').textContent.toLowerCase();
        const lastName = item.querySelector('td:nth-child(2)').textContent.toLowerCase();
        const category = item.querySelector('td:nth-child(3)').textContent.toLowerCase();
        const status = item.querySelector('td:nth-child(5)').textContent.toLowerCase();

        const itemText = firstName + " " + lastName + " " + category + " " + status;

        if (itemText.includes(query)) {
            item.style.display = 'table-row';
            itemsVisible = true;
        } else {
            item.style.display = 'none';
        }
    });

    // If no items are found, show the "No Result" message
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
    const sellingItems = document.querySelectorAll('.selling-item');
    sellingItems.forEach(item => {
        item.style.display = 'table-row';
    });
    document.getElementById('noResultsMessage').style.display = 'none';
}
</script>
