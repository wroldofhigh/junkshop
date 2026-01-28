<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Section</title>
    <style>
 body ,html{
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
    display: flex;
    height:100%;
}

.container {
    display: flex;
    width: 100%;
}

.sidebar {
    height: 100%;
    width: 250px;
    background-color: #464b49;
    color: white;
    padding: 20px;
    position: fixed;
  
}

.sidebar h2 {
    text-align: center;
    width: 160px; /* Diameter */
            height: 50px; /* Diameter */
}


.sidebar ul {
    list-style: none;
    padding: 0;
}

.sidebar ul li {
    margin: 20px 0;
}

.sidebar ul li a {
    text-decoration: none;
    color: white;
    padding: 10px;
    display: block;
    transition: background-color 0.3s;
}

.sidebar ul li a:hover {
    background-color: #0056b3; 
}

        .button-container {
    position: relative;
}

.circle-button {
    display: inline-block;
    width: 150px; /* Diameter of the circle */
    height: 150px; /* Diameter of the circle */
    border-radius: 50%; /* Makes it circular */
    overflow: hidden; /* Ensures image fits within circle */
    transition: transform 0.3s ease; /* Smooth transition for hover */
}

.circle-button img {
    width: 100%;
    height: 100%;
    object-fit: cover; /* Cover the circle */
    transition: transform 0.3s ease; /* Smooth image transition */
    transform: scale(1.2); /* Slightly enlarge the button */
}

.circle-button:hover {
    transform: scale(1.1); /* Slightly enlarge the button */
}
.content {
            flex: 1;
            padding-left: 320px;
            margin-top:50px;
            align: center;
        }

        @media screen and (max-width: 700px) {
  .sidebar {
    width: 100%;
    height: auto;
    position: relative;
  }
  .sidebar a {float: left;}
  div.content {margin-left: 0;}
}

/* On screens that are less than 400px, display the bar vertically, instead of horizontally */
@media screen and (max-width: 400px) {
  .sidebar a {
    text-align: center;
    float: none;
  }
}
     
        .sidebar ul li a.active {
            background-color:rgb(43, 98, 175); /* Active background color */
            font-weight: bold;  /* Make the text bold */
        }
           /* Style for the logout button */
           .btn-success {
            background-color: #dc3545; /* Red background for logout */
            border: none;
            color: white;
            font-size: 16px;
            padding: 10px;
            width: 100%;
            margin-top: 20px;
            border-radius: 5px;
            text-align: center;
        }

      
        
        .sidebar h3 {
            text-align: center;
            font-size: 24px;
            color: #ffffff;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 20px;
            padding: 10px 0;
            background-color:rgb(94, 104, 116); /* Blue background for "ADMIN SIDE" */
            border-radius: 5px;
        }
    </style>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">

    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"></script>

</head>
<body>
    
    <div class="container1">
        
        <nav class="sidebar">
        <h3>ADMIN SIDE</h3>

            <h2>{{ucfirst ( auth()->user()->name) }}</h2>
            <ul>
                <li><a href="{{ route('superadmin.dashboard') }}"  class="{{ request()->routeIs('superadmin.dashboard') ? 'active' : '' }}">Junck Shop Owners</a></li>
                <li><a href="{{ route('superadmin.sellerdash') }}"  class="{{ request()->routeIs('superadmin.sellerdash') ? 'active' : '' }}">Sellers Section</a></li>
                <li><a href="{{ route('superadmin.ratings') }}"  class="{{ request()->routeIs('superadmin.ratings') ? 'active' : '' }}"> Ratings Section</a></li>
                <li><a href="{{ route('superadmin.nonratings') }}"  class="{{ request()->routeIs('superadmin.nonratings') ? 'active' : '' }}">Non Ratings Section</a></li>
                <li><form action="{{ route('logout') }}" method="POST" id="logout-form">
                    @csrf
                    <button type="submit" class="btn btn-success">Logout</button>
                </form></li>
            </ul>
        </nav>
    </div>

    <main class="content"   >
        @stack('css')
        @yield('content')
        @stack('scripts') 
        @stack('js') 
    </main>

</body>
</html>
