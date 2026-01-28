@extends('logintemp')

@section('content')

    <div class="card-body">
        <div class="container">
            <div class="header">
                <h1>Enter Your Two-Factor Code</h1>
                <p class="subheading">For extra security, we require a verification code sent to your device.</p>
            </div>

            <!-- Display Errors if Any -->
            @if ($errors->any())
                <div id="errorAlert" class="alert alert-danger">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <!-- 2FA Form -->
            <form action="{{ route('admin.twofactor.verify') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="code">Verification Code</label>
                    <input type="text" id="code" name="code" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-primary">Verify</button>
            </form>

        </div>
    </div>

@endsection

@push('css')
<style>
    /* Global reset */
    body, html {
        margin: 0;
        padding: 0;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color: rgb(0, 0, 0);
        height: 100%;
    }

    /* Container to center the content */
    .container {
        max-width: 650px;
        margin: 50px auto;
        padding: 30px;
        background-color: #ffffff;
        border-radius: 8px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    }

    /* Header styling */
    .header {
        text-align: center;
        margin-bottom: 30px;
    }

    .header h1 {
        font-size: 24px;
        color: #333;
        font-weight: 600;
    }

    .header .subheading {
        color: #777;
        font-size: 14px;
        margin-top: 5px;
    }

    /* Styling for the error messages */
    .alert {
        margin-bottom: 20px;
        padding: 10px;
        background-color: #f2dede;  /* Change the background color to light red */
        color: #a94442;
        border-radius: 5px;
        border: 1px solid #ebccd1;
    }

    /* Form group styling */
    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        font-weight: 600;
        font-size: 14px;
        color: #555;
    }

    .form-control {
        width: 100%;
        padding: 12px;
        border: 1px solid #ccc;
        border-radius: 6px;
        font-size: 16px;
        color: #333;
        transition: border-color 0.3s ease-in-out;
    }

    .form-control:focus {
        border-color: #007bff;
        box-shadow: 0 0 8px rgba(0, 123, 255, 0.5);
    }

    /* Submit button styling */
    .btn {
        width: 100%;
        padding: 12px;
        font-size: 16px;
        font-weight: 600;
        text-align: center;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        transition: background-color 0.3s ease-in-out;
    }

    .btn-primary {
        background-color: #007bff;
        color: #fff;
    }

    .btn-primary:hover {
        background-color: #0056b3;
    }

    /* Mobile responsiveness */
    @media (max-width: 600px) {
        .container {
            padding: 20px;
            width: 90%;
        }

        .header h1 {
            font-size: 20px;
        }

        .form-control {
            font-size: 14px;
        }
    }
</style>
@endpush

@push('js')
<script>
    // Check if error alert exists and hide it after 5 seconds
    window.onload = function() {
        var errorAlert = document.getElementById('errorAlert');
        if (errorAlert) {
            setTimeout(function() {
                errorAlert.style.display = 'none';
            }, 5000); // 5000 milliseconds = 5 seconds
        }
    };
</script>
@endpush
