@extends('superadmin.sidebar')

@section('content')

    <!-- Junk Shop Owner List Section -->
    
    <h2 align="center">Junk Shop Owner List</h2>
        
        <div class="row">
            @foreach ($admins as $admin) <!-- Iterate through admins -->
            
            <div class="col-md-4 mb-3">
                
                <div class="card">
                    <div class="card-body">
                        <!-- User Photo -->
                        <div class="text-center mb-3">
                            <!-- Profile Picture with Circle Border and Shadow -->
                            @if($admin->photo)
                                <img src="{{ asset('storage/' . $admin->photo) }}" class="img-fluid rounded-circle shadow" style="width: 150px; height: 150px; object-fit: cover;">
                            @else
                                <img src="{{ asset('images/default-avatar.png') }}" class="img-fluid rounded-circle shadow" alt="Default Avatar" style="width: 150px; height: 150px; object-fit: cover;">
                            @endif
                        </div>

                        <h5 class="card-title">Name: {{ ucfirst ($admin->name) }}</h5>
                        <h6 class="card-title">City: {{ ucfirst ($admin->address) }}</h6>
                        <p class="card-text">Contact Number: {{ $admin->phone_number }}</p>

    
                        <!-- View Profile Button -->
                        <a href="{{ route('superadmin.buyerinfo', $admin->id) }}" class="btn btn-primary">View Profile</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>


    @push('css')
    <style>
           body {
        color: white;
        background-color: #343a40; /* Dark background to contrast with white text */
    }
    </style>
    @endpush

@endsection
