<!DOCTYPE html>
<html lang="en">
<head> 
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="all,follow">
    <meta name="description" content="">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    
    
    <title>Seller</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{ asset('/Template/vendor/bootstrap/css/bootstrap.min.css') }}">
    <!-- Font Awesome CSS -->
    <link rel="stylesheet" href="{{ asset('/Template/vendor/font-awesome/css/font-awesome.min.css') }}">
    <!-- Custom Font Icons CSS -->
    <link rel="stylesheet" href="{{ asset('/Template/css/font.css') }}">
    <!-- Google Fonts - Muli -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Muli:300,400,700">
    <!-- Theme Stylesheet -->
    <link rel="stylesheet" href="{{ asset('/Template/css/style.default.css') }}" id="theme-stylesheet">
    <!-- Custom Stylesheet -->
    <link rel="stylesheet" href="{{ asset('/Template/css/custom.css') }}">
    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ asset('/Template/img/favicon.ico') }}">

    <!-- Additional Styles -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">

    <!-- Leaflet.js Script -->
    <script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"></script>

    <style>
 

 /* Remove bullet points from sidebar list items */
#sidebar ul {
list-style-type: none; /* Removes the bullet points */
padding-left: 0; /* Removes left padding */

}


#sidebar ul li a.active {
background-color: #007bff; /* Set background color */
color: white;  /* Ensure text is white */
font-weight: bold;  /* Make the text bold */
}
#sidebar ul li {
padding-left: 10px; /* Optional: Add some padding to the list items for better spacing */
}
 /* Make text bold and white */
 .navbar-brand, .sidebar ul li a {
   font-weight: bold;
   color: white !important; /* Ensures the text is white */
 }

 /* Center profile image and make it circular using Flexbox */
 .circle-button {
   display: flex;
   flex-direction: column;   /* Stack the image and text vertically */
   justify-content: center;  /* Center vertically */
   align-items: center;      /* Center horizontally */
   text-align: center;
   height: 200px;  
             /* Set height to center vertically */
 }
 
 .circle-button img {
   border-radius: 50%; /* Makes the image circular */
   width: 150px; /* Increase width for a bigger image */
   height: 150px; /* Keep height the same for circular shape */
   object-fit: cover; /* Ensures image maintains aspect ratio without distortion */
   margin-top: 20px;
 }

 .circle-button p {
   margin-top: 10px;  /* Add space between the image and the text */
   font-weight: bold;
   color: white; /* Ensure the text is white */
   font-size: 16px; /* Adjust font size */
   
 }

 /* Optional: Make navbar text white */
 .navbar {
   color: white;
 }

 /* Optional: Adjust the background for better visibility */
 .header {
   background-color: #333;
   
 }

 .btn-success {
   margin-left: 20px;
   margin-top: 20px;
   width: 60%;
 }
</style>
</head>
<body>
    <!-- Header Section -->
    <header class="header">
        <nav class="navbar navbar-expand-lg">
            <div class="container-fluid d-flex align-items-center justify-content-between">
                <div class="navbar-header">
                    <!-- Navbar Brand -->
                    <a href="index.html" class="navbar-brand">
                        <div class="brand-text brand-big visible text-uppercase">
                            <strong class="text-primary"></strong><strong>Seller Side</strong>
                        </div>
                        <div class="brand-text brand-sm">
                            <strong class="text-primary">C</strong><strong>E</strong>
                        </div>
                    </a>
                    <!-- Sidebar Toggle Button -->
                    <button class="sidebar-toggle"><i class="fa fa-long-arrow-left"></i></button>
          </div>
          <div class="right-menu list-inline no-margin-bottom">    
          </div>
        </div>
      </nav>
    </header>
    <div class="d-flex align-items-stretch">
        <!-- Sidebar Navigation -->
        <nav id="sidebar">
            <nav class="sidebar">
               <!--   <h2>{{ auth()->user()->name }}</h2> -->
                <div class="button-container">
                    <a href="{{ route('user.profile') }}" class="circle-button">
                        <img src="{{ asset('storage/' . $user->photo) }}" class="img-thumbnail">
                        <p>PROFILE</p>
                    </a>
                </div>

                <ul>
                    <li><a href="{{ route('user.dashboard') }}" class="{{ request()->routeIs('user.dashboard') ? 'active' : '' }}">Dashboard</a></li>
                    <li><a href="{{ route('user.commu') }}" class="{{ request()->routeIs('user.commu') ? 'active' : '' }}">Chat Box</a></li>
                    <li><a href="{{ route('user.transac') }}" class="{{ request()->routeIs('user.transac') ? 'active' : '' }}"> Transaction History</a></li>
                    <li>
                        <form action="{{ route('user.logout') }}" method="POST" id="logout-form">
                            @csrf
                            <button type="submit" class="btn btn-success">Logout</button>

                        </form> 
                    </li>
                </ul>
            </nav>
        </nav>
        <!-- End of Sidebar Navigation -->

        <!-- Main Page Content -->
        <div class="page-content">
            <section>
                @yield('content') 
                @stack('scripts') 
                @stack('css') 
                @stack('js')
            </section>
            
            <!-- Footer Section -->
            <footer class="footer">
                <div class="footer__block block no-margin-bottom">
                    <div class="container-fluid text-center">
                        <p class="no-margin-bottom">2024 &copy; CLEAN AND EARN</p>
                    </div>
                </div>
            </footer>
        </div>
        <!-- End of Page Content -->
    </div>

    <!-- JavaScript Files -->
    <script src="{{ asset('Template/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('Template/vendor/popper.js/umd/popper.min.js') }}"></script>
    <script src="{{ asset('Template/vendor/bootstrap/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('Template/vendor/jquery.cookie/jquery.cookie.js') }}"></script>
    <script src="{{ asset('Template/vendor/chart.js/Chart.min.js') }}"></script>
    <script src="{{ asset('Template/vendor/jquery-validation/jquery.validate.min.js') }}"></script>
    <script src="{{ asset('Template/js/charts-home.js') }}"></script>
    <script src="{{ asset('Template/js/front.js') }}"></script>
</body>
</html>
