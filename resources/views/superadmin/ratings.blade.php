@extends('superadmin.sidebar')

@section('content')

  
  
    <h2 align="center">Seller with Ratings</h2>
    

        <!-- Display Regular Users with Ratings -->
        
        <div class="row">
            @foreach ($usersWithRatings as $user)
                <div class="col-md-4 mb-3">
                    <div class="card">
                        <div class="card-body">
                            <!-- User Photo -->
                            <div class="text-center ">
                                @if($user->photo)
                                    <img src="{{ asset('storage/' . $user->photo) }}" class="img-fluid rounded-circle" style="width: 100px; height: 100px;">
                                @else
                                    <img src="{{ asset('images/default-avatar.png') }}" class="img-fluid rounded-circle" style="width: 100px; height: 100px;" alt="Default Avatar">
                                @endif
                            </div>

                            <h5 class="card-title">{{ ucfirst ($user->name) }}</h5>
                            <p class="card-text">{{ $user->email }}</p>

                            <!-- Show rating -->
                            @php
                                $averageRating = $user->buyerRatings->avg('rating');
                                $fullStars = floor($averageRating);
                                $halfStars = $averageRating - $fullStars >= 0.5 ? 1 : 0;
                            @endphp
                            <div class="rating">
                                @for ($i = 1; $i <= 5; $i++)
                                    @if ($i <= $fullStars)
                                        <span class="fa fa-star" style="color: gold;"></span>
                                    @elseif ($i == $fullStars + 1 && $halfStars)
                                        <span class="fa fa-star-half-alt" style="color: gold;"></span>
                                    @else
                                        <span class="fa fa-star-o" style="color: gold;"></span>
                                    @endif
                                @endfor
                                <p>{{ number_format($averageRating, 1) }} / 5</p>
                            </div>

                            <!-- User Feedback -->
                            <div class="feedback">
                                <h5>Feedback:</h5>
                                @if($user->buyerRatings->isEmpty())
                                    <p>No feedback yet</p>
                                @else
                                    <ul>
                                        @foreach($user->buyerRatings as $rating)
                                            <li>
                                                <strong>{{ ucfirst ($rating->seller->name) }}:</strong> {{ $rating->feedback ?? 'No feedback provided.' }}
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif
                            </div>
                              <!-- View Profile Button -->
                              <a href="{{ route('superadmin.sellerinfo', $user->id) }}" class="btn btn-primary">View Profile</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
       

        <!-- Display Admins with Ratings -->
        <h2 align="center">Buyer with Ratings</h2>
        <div class="row">
            @foreach ($adminsWithRatings as $admin)
                <div class="col-md-4 mb-3">
                    <div class="card">
                        <div class="card-body">
                            <!-- Admin Photo -->
                            <div class="text-center ">
                                @if($admin->photo)
                                    <img src="{{ asset('storage/' . $admin->photo) }}" class="img-fluid rounded-circle" style="width: 100px; height: 100px;">
                                @else
                                    <img src="{{ asset('images/default-avatar.png') }}" class="img-fluid rounded-circle" style="width: 100px; height: 100px;" alt="Default Avatar">
                                @endif
                            </div>

                            <h5 class="card-title">{{ ucfirst( $admin->name) }}</h5>
                            <p class="card-text">{{ ($admin->email) }}</p>

                            <!-- Show rating -->
                            @php
                                $averageRating = $admin->buyerRatings->avg('rating');
                                $fullStars = floor($averageRating);
                                $halfStars = $averageRating - $fullStars >= 0.5 ? 1 : 0;
                            @endphp
                            <div class="rating">
                                @for ($i = 1; $i <= 5; $i++)
                                    @if ($i <= $fullStars)
                                        <span class="fa fa-star" style="color: gold;"></span>
                                    @elseif ($i == $fullStars + 1 && $halfStars)
                                        <span class="fa fa-star-half-alt" style="color: gold;"></span>
                                    @else
                                        <span class="fa fa-star-o" style="color: gold;"></span>
                                    @endif
                                @endfor
                                <p>{{ number_format($averageRating, 1) }} / 5</p>
                            </div>

                            <!-- Admin Feedback -->
                            <div class="feedback">
                                <h5>Feedback:</h5>
                                @if($admin->buyerRatings->isEmpty())
                                    <p>No feedback yet</p>
                                @else
                                    <ul>
                                        @foreach($admin->buyerRatings as $rating)
                                            <li>
                                                <strong>{{ ucfirst( $rating->seller->name )}}:</strong> {{ $rating->feedback ?? 'No feedback provided.' }}
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif
                            </div>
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
