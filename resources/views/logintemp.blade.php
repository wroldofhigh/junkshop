<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JUNK SHOP HUB</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <style>
        @import url(https://fonts.googleapis.com/css?family=Open+Sans);

        /* Global body styles to ensure background is applied globally */
        html, body {
            font-family: Arial, sans-serif;
            background-color: #c3cfc8; /* Light grey background for better readability */
            color: #090a09; /* Darker text for clarity */
            height: 100%; /* Ensure the body takes full height */
            margin: 0;
            display: flex;
            flex-direction: column;
            overflow-y: auto; /* Enable vertical scrolling */
            background: #092756; /* Custom background gradient */
            background: -moz-radial-gradient(0% 100%, ellipse cover, rgba(104,128,138,.4) 10%,rgba(138,114,76,0) 40%),-moz-linear-gradient(top, rgba(57,173,219,.25) 0%, rgba(42,60,87,.4) 100%), -moz-linear-gradient(-45deg, #670d10 0%, #092756 100%);
            background: -webkit-radial-gradient(0% 100%, ellipse cover, rgba(104,128,138,.4) 10%,rgba(138,114,76,0) 40%), -webkit-linear-gradient(top, rgba(57,173,219,.25) 0%,rgba(42,60,87,.4) 100%), -webkit-linear-gradient(-45deg, #670d10 0%,#092756 100%);
            background: -o-radial-gradient(0% 100%, ellipse cover, rgba(104,128,138,.4) 10%,rgba(138,114,76,0) 40%), -o-linear-gradient(top, rgba(57,173,219,.25) 0%,rgba(42,60,87,.4) 100%), -o-linear-gradient(-45deg, #670d10 0%,#092756 100%);
            background: -ms-radial-gradient(0% 100%, ellipse cover, rgba(104,128,138,.4) 10%,rgba(138,114,76,0) 40%), -ms-linear-gradient(top, rgba(57,173,219,.25) 0%,rgba(42,60,87,.4) 100%), -ms-linear-gradient(-45deg, #670d10 0%,#092756 100%);
            background: -webkit-radial-gradient(0% 100%, ellipse cover, rgba(104,128,138,.4) 10%,rgba(138,114,76,0) 40%), linear-gradient(to bottom, rgba(57,173,219,.25) 0%,rgba(42,60,87,.4) 100%), linear-gradient(135deg, #670d10 0%,#092756 100%);
        }

        /* General body styles */
        body {
            font-family: Arial, sans-serif;
            background-color: #c3cfc8; /* Light grey background for better readability */
            color: #090a09; /* Darker text for clarity */
        }

        /* Header Image Style */
        .header-image {
            width: 100%; /* Make the image full-width */
            height: auto; /* Ensure the image maintains its aspect ratio */
            display: block;
            margin-bottom: 20px; /* Add some space below the image */
        }

        /* Container styles */
        .container {
            font-family: Bold, sans-serif;
            margin-top: 20px;
            margin-bottom: 40px;
            padding: 0px;
            width: 80%;
            max-width: 600px;
        }

        /* Heading styles */
        h1, h2 {
            color: #080d09; /* Green color for headings */
            text-align: center;
            margin-bottom: 10px;
            font-weight: bold;
        }

        /* Button styles */
        .btn-primary {
            background-color: #4CAF50; /* Green button */
            border-color: #4CAF50; /* Green border */
            font-weight: Arial, sans-serif;
            padding: 12px 20px;
            border-radius: 5px;
        }

        /* Custom form styling */
        .form-group label {
            color: #444782;
            font-weight: bold;
            margin-bottom: 5px;
        }

        /* Alerts */
        .alert {
            font-weight: bold;
            color: #ffffff;
            background-color: #28a745; /* Green alert */
            border-radius: 5px;
            margin-bottom: 20px;
            padding: 10px;
            text-align: center;
        }

        /* Custom text alignment */
        .center-text {
            text-align: center;
        }

        /* Pin location button style */
        #pinLocation {
            background-color: #008CBA; /* Blue background */
            border-color: #008CBA;
        }

    </style>
</head>
<body>

    <!-- Container for main content -->
    <div class="container">
        <h1>Welcome to Junk Shop Hub</h1>

        <!-- Display success message if any -->
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
        @if(session('delay'))
    <script>
        setTimeout(function() {
            window.location.href = "{{ route('admin.login') }}";
        }, {{ session('delay') * 2000 }});
    </script>
@endif



        <!-- Main content goes here -->
        @yield('content')
        @stack('css')
        @stack('js')



        <!-- Map Section -->
    </div>

    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
    <script>
        // Initialize the map and set default center coordinates
        const map = L.map('map').setView([13.41, 122.56], 5); // Center on the Philippines

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
        }).addTo(map);

        // Function to handle location found
        function onLocationFound(e) {
            const radius = e.accuracy / 2;
            L.marker(e.latlng).addTo(map)
                .bindPopup("You are within " + radius + " meters from this point").openPopup();
            L.circle(e.latlng, radius).addTo(map);
            map.setView(e.latlng, 13);
                  // Set latitude and longitude values
        document.getElementById('latitude').value = e.latlng.lat;
        document.getElementById('longitude').value = e.latlng.lng;
        }

        // Handle location error
        function onLocationError(e) {
            alert(e.message);
        }

        // Get the user's location
        map.locate({setView: true, maxZoom: 16});

        // Event listeners for location found and error
        map.on('locationfound', onLocationFound);
        map.on('locationerror', onLocationError);

        // Button to pin location
        document.getElementById('pinLocation').addEventListener('click', function() {
            map.locate({setView: true, maxZoom: 16});
        });
    </script>

</body>
</html>
