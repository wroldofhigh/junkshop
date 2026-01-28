@extends('superadmin.sidebar')

@section('content')

 


<h2 align="center">Sellers Without Ratings</h2>
    

        <!-- Display Regular Users without Ratings -->
     
        <div class="row">
            @foreach ($regularUsersWithoutRatings as $user)
                <div class="col-md-4 mb-3">
                    <div class="card">
                        <div class="card-body">
                            <!-- User Photo -->
                            <div class="text-center mb-3">
                                @if($user->photo)
                                    <img src="{{ asset('storage/' . $user->photo) }}" class="img-fluid rounded-circle" style="width: 100px; height: 100px;">
                                @else
                                    <img src="{{ asset('images/default-avatar.png') }}" class="img-fluid rounded-circle" style="width: 100px; height: 100px;" alt="Default Avatar">
                                @endif
                            </div>

                            <h5 class="card-title">{{ ucfirst ($user->name) }}</h5>
                            <p class="card-text">{{ $user->email }}</p>

                            <!-- No Rating -->
                            <p>No ratings yet</p>
                              <!-- View Profile Button -->
  <a href="{{ route('superadmin.sellerinfo', $user->id) }}" class="btn btn-primary">View Profile</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
       
        
        <h2 align="center">Buyers Without Ratings</h2>
    
        <!-- Display Admins without Ratings -->
      
        <div class="row">
            @foreach ($adminsWithoutRatings as $admin)
                <div class="col-md-4 mb-3">
                    <div class="card">
                        <div class="card-body">
                            <!-- Admin Photo -->
                            <div class="text-center mb-3">
                                @if($admin->photo)
                                    <img src="{{ asset('storage/' . $admin->photo) }}" class="img-fluid rounded-circle" style="width: 100px; height: 100px;">
                                @else
                                    <img src="{{ asset('images/default-avatar.png') }}" class="img-fluid rounded-circle" style="width: 100px; height: 100px;" alt="Default Avatar">
                                @endif
                            </div>

                            <h5 class="card-title">{{ ucfirst ($admin->name) }}</h5>
                            <p class="card-text">{{ $admin->email }}</p>

                            <!-- No Rating -->
                            <p>No ratings yet</p>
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
