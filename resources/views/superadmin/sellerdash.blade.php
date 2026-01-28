@extends('superadmin.sidebar')

@section('content')
    <h2 align="center">Seller List</h2>


        <div class="row">
            @foreach ($regularUsers as $user)
            <div class="col-md-4 mb-3">
                <div class="card">
                    <div class="card-body">
                    <div class="text-center mb-3">
                               <!-- Profile Picture with Circle Border and Shadow -->
                               @if($user->photo)
                                <img src="{{ asset('storage/' . $user->photo) }}" class="img-fluid rounded-circle shadow" style="width: 150px; height: 150px; object-fit: cover;">
                            @else
                                <img src="{{ asset('images/default-avatar.png') }}" class="img-fluid rounded-circle shadow" alt="Default Avatar" style="width: 150px; height: 150px; object-fit: cover;">
                            @endif
                                </div>
                                <h5 class="card-title">Name: {{ ucfirst ($user->name) }}</h5>
                                <h6 class="card-title">City: {{ ucfirst ($user->address) }}</h6>
                                
                        <p class="card-text">Contact Number: {{ $user->phone_number }}</p>

       
                        <a href="{{ route('superadmin.sellerinfo', $user->id) }}" class="btn btn-primary">View Profile</a>
              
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
