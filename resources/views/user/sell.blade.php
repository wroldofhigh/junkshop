@extends('user.navb')

@section('content')

<div class="container py-5">
    <div class="row">
        <!-- Page Heading -->
        <div class="col-md-12 text-center mb-4">
            <h1 class="display-4 text-white">Sell Product to Junkshop Owner: <span class="text-primary">{{ $admin->name }}</span></h1>
        </div>

        <!-- Form Container -->
        <div class="col-md-8 offset-md-2">
            <!-- Form for creating a new Sellprod -->
            <form action="{{ route('user.store', ['user_id' => $admin->id]) }}" method="POST" enctype="multipart/form-data">
                @csrf

                <!-- Product details fields -->
                <div class="form-group mb-3">
                    <label for="first_name" class="text-white">First Name</label>
                    <input type="text" class="form-control" id="first_name" name="first_name" required>
                </div>

                <div class="form-group mb-3">
                    <label for="last_name" class="text-white">Last Name</label>
                    <input type="text" class="form-control" id="last_name" name="last_name" required>
                </div>

                <!-- Categories as Checkboxes -->
                <div class="form-group mb-3">
                    <label for="category" class="text-white">Category</label><br>
                    <div class="d-flex flex-wrap">
                        <div class="form-check form-check-inline mr-4">
                            <input type="checkbox" class="form-check-input" name="category[]" value="Assorted Paper">
                            <label class="form-check-label text-white">Assorted Paper</label>
                        </div>
                        <div class="form-check form-check-inline mr-4">
                            <input type="checkbox" class="form-check-input" name="category[]" value="Aluminum Cans">
                            <label class="form-check-label text-white">Aluminum Cans</label>
                        </div>
                        <div class="form-check form-check-inline mr-4">
                            <input type="checkbox" class="form-check-input" name="category[]" value="Car Battery">
                            <label class="form-check-label text-white">Car Battery</label>
                        </div>
                        <div class="form-check form-check-inline mr-4">
                            <input type="checkbox" class="form-check-input" name="category[]" value="Carton">
                            <label class="form-check-label text-white">Carton</label>
                        </div>
                        <div class="form-check form-check-inline mr-4">
                            <input type="checkbox" class="form-check-input" name="category[]" value="Copper">
                            <label class="form-check-label text-white">Copper</label>
                        </div>
                        <div class="form-check form-check-inline mr-4">
                            <input type="checkbox" class="form-check-input" name="category[]" value="Glass Cullets">
                            <label class="form-check-label text-white">Glass Cullets</label>
                        </div>
                        <div class="form-check form-check-inline mr-4">
                            <input type="checkbox" class="form-check-input" name="category[]" value="Glass Bottles">
                            <label class="form-check-label text-white">Glass Bottles</label>
                        </div>
                        <div class="form-check form-check-inline mr-4">
                            <input type="checkbox" class="form-check-input" name="category[]" value="Metal">
                            <label class="form-check-label text-white">Metal</label>
                        </div>
                        <div class="form-check form-check-inline mr-4">
                            <input type="checkbox" class="form-check-input" name="category[]" value="News Paper">
                            <label class="form-check-label text-white">News Paper</label>
                        </div>
                        <div class="form-check form-check-inline mr-4">
                            <input type="checkbox" class="form-check-input" name="category[]" value="Plastic Bottles">
                            <label class="form-check-label text-white">Plastic Bottles</label>
                        </div>
                        <div class="form-check form-check-inline mr-4">
                            <input type="checkbox" class="form-check-input" name="category[]" value="Paper Box">
                            <label class="form-check-label text-white">Paper Box</label>
                        </div>
                        <div class="form-check form-check-inline mr-4">
                            <input type="checkbox" class="form-check-input" name="category[]" value="Stainless">
                            <label class="form-check-label text-white">Stainless</label>
                        </div>
                        <div class="form-check form-check-inline mr-4">
                            <input type="checkbox" class="form-check-input" name="category[]" value="Tin Cans">
                            <label class="form-check-label text-white">Tin Cans</label>
                        </div>
                    </div>
                </div>

                <!-- Proof Image File Input -->
                <div class="form-group mb-3">
                    <label for="proof_image" class="text-white">Proof Of Image (optional)</label>
                    <input type="file" class="form-control" id="proof_image" name="proof_image[]" multiple>
                </div>

                <!-- Submit Button -->
                <div class="text-center">
                    <button type="submit" class="btn btn-primary btn-lg">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
