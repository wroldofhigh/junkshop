@extends('admin.navbar')

@section('content')
@if (session('success'))
    <div id="success-alert" class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="container my-5">
    <div class="row">
        <!-- Product Form Section -->
        <div class="col-md-6">
            <div class="card shadow-lg border-0 rounded-lg">
                <div class="card-header bg-primary text-white">
                    <h4 class="text-center">{{ isset($product) ? 'Edit Product' : 'Add New Product' }}</h4>
                </div>
                <div class="card-body">
                    <form action="{{ isset($product) ? route('admin.products.update', $product->id) : route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @if (isset($product))
                            @method('PUT')
                        @endif

                        <div class="form-group">
    <label for="category" class="text-muted">Category</label>
    <select name="category" class="form-control" required>
        <!-- Predefined category options -->
        <option value="Aluminum Cans" {{ isset($product) && $product->category == 'Aluminum Cans' ? 'selected' : '' }}>Aluminum Cans</option>
        <option value="Assorted Paper" {{ isset($product) && $product->category == 'Assorted Paper' ? 'selected' : '' }}>Assorted Paper</option>
        <option value="Car Battery" {{ isset($product) && $product->category == 'Car Battery' ? 'selected' : '' }}>Car Battery</option>
    
        <option value="Carton" {{ isset($product) && $product->category == 'Carton' ? 'selected' : '' }}>Carton</option>
        <option value="Copper" {{ isset($product) && $product->category == 'Copper' ? 'selected' : '' }}>Copper</option>
        <option value="Glass Bottles" {{ isset($product) && $product->category == 'Glass Bottles' ? 'selected' : '' }}>Glass Bottles</option>

        <option value="Glass Cullets" {{ isset($product) && $product->category == 'Glass Cullets' ? 'selected' : '' }}>Glass Cullets</option>
        <option value="Metal" {{ isset($product) && $product->category == 'Metal' ? 'selected' : '' }}>Metal</option>
        <option value="News Paper" {{ isset($product) && $product->category == 'News Paper' ? 'selected' : '' }}>News Paper</option>

    
        <option value="Plastic Bottles" {{ isset($product) && $product->category == 'Plastic Bottles' ? 'selected' : '' }}>Plastic Bottles</option>
        <option value="Paper Box" {{ isset($product) && $product->category == 'Paper Box' ? 'selected' : '' }}>Paper Box</option>
        <option value="Stainless" {{ isset($product) && $product->category == 'Stainless' ? 'selected' : '' }}>Stainless</option>
        <option value="Tin Cans" {{ isset($product) && $product->category == 'Tin Cans' ? 'selected' : '' }}>Tin Cans</option>
    
    
    
    </select>
</div>


                        <div class="form-group">
                            <label for="type_quantity" class="text-muted">Choose Quantity Type</label>
                            <select name="type_quantity" class="form-control" required>
                                <option value="KG" {{ isset($product) && $product->type_quantity == 'KG' ? 'selected' : '' }}>Per KILO</option>
                                <option value="PCS" {{ isset($product) && $product->type_quantity == 'PCS' ? 'selected' : '' }}>Per Piece</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="price" class="text-muted">Price</label>
                            <input type="number" name="price" class="form-control" step="0.01" value="{{ isset($product) ? $product->price : '' }}" required>
                        </div>

                        <div class="form-group">
                            <label for="image_path" class="text-muted">Product Image</label>
                            <input type="file" name="image_path" class="form-control mb-3">
                            @if (isset($product) && $product->image_path)
                                <div class="img-preview">
                                    <img src="{{ Storage::url($product->image_path) }}" alt="Product Image" style="width: 100px; height: auto;">
                                </div>
                            @endif
                        </div>

                        <button type="submit" class="btn btn-primarys btn-block">{{ isset($product) ? 'Update Product' : 'Add Product' }}</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Product List Section -->
        <div class="col-md-6">
            <div class="card shadow-lg border-0 rounded-lg">
                <div class="card-header bg-info text-white">
                    <h4 class="text-center">Product List</h4>
                </div>
                <div class="card-body">
                    <table class="table table-striped table-dark">
                        <thead>
                            <tr>
                                <th>Image</th>
                                <th>Type</th>
                                <th>Unit</th>
                                <th>Price</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($products as $product)
                                <tr>
                                    <td>
                                        @if ($product->image_path)
                                            <img src="{{ Storage::url($product->image_path) }}" alt="Product Image" style="width: 80px; height: auto;">
                                        @else
                                            <span>No Image</span>
                                        @endif
                                    </td>
                                    <td class="text-white">{{ ucfirst($product->category) }}</td>
                                    <td class="text-white">{{ $product->type_quantity }}</td>
                                    <td class="text-white">₱{{ number_format($product->price, 2) }}</td>
                                    <td>
                                        <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                        <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<style>
  /* Style for the .btn-primarys button */
  .btn-primarys {
    background-color: #007bff; /* Set background color */
    color: white;                /* White text */
    border: none;                /* Remove default border */
    padding: 10px 20px;          /* Add padding */
    font-size: 16px;             /* Font size */
    font-weight: bold;           /* Bold text */
    border-radius: 5px;          /* Rounded corners */
    text-transform: uppercase;   /* Uppercase text */
    cursor: pointer;            /* Pointer cursor on hover */
    transition: all 0.3s ease;   /* Smooth transition for all properties */
  }

  /* Hover effect with animation */
  .btn-primarys:hover {
    background-color: #0056b3;  /* Darker blue background on hover */
    transform: scale(1.05);      /* Slightly enlarge button on hover */
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);  /* Add a subtle shadow */
  }

  /* Active effect on click */
  .btn-primarys:active {
    transform: scale(1);  /* Button shrinks slightly on click */
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2); /* Smaller shadow on click */
  }

  /* Focus effect to improve accessibility */
  .btn-primarys:focus {
    outline: none;  /* Remove default focus outline */
    box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.5);  /* Blue shadow when focused */
  }
</style>

<script>
    // Hide the success alert after 5 seconds
    setTimeout(function() {
        var alert = document.getElementById('success-alert');
        if (alert) {
            alert.style.display = 'none';
        }
    }, 2000);
</script>

@endsection
