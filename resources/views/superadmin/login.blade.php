@extends('logintemp')
@section('content')
  
<div class="card">
    <div class="card-header">ADMIN LOGIN</div>
        <div class="card-body"> 
            <div class="container">
            <table width="100%" height="100%" border="0" cellspacing="0" align="center">
            <div class="container">

                    <form  action=" {{ route('login.submit') }}" method="POST">
                        {!! csrf_field() !!}   

                        <label>Email</label>
                        <input type="text" class="form-control" size="10px" id="username" placeholder="Email" name="email"></br>
                    

                        <label>Password</label>
                        <input type="password" class="form-control" size="10px" id="password" placeholder="password" name="password"></br>
                

                        <button type="submit" class="btn btn-primary" >Sign In</button></br></br>

                    </form>
                 <!--    <p>Don't have an account? <a href="{{ route('superadmin.register') }}">Register here</a></p> -->

                </table>
            </div>
        </div>
    </div>
</div>
@stop

@push('css')
<style>

    body {
    font-family: Arial, sans-serif;
    background-color: #f4f4f4;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}

.container {
    background: white;
    padding: 20px;
    border-radius: 5px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
}

h2 {
    margin-bottom: 20px;
}

label {
    display: block;
    margin-bottom: 5px;
}

input {
    width: 100%;
    padding: 10px;
    margin-bottom: 15px;
    border: 1px solid #ccc;
    border-radius: 5px;
}

button {
    width: 100%;
    padding: 10px;
    background-color: #28a745;
    border: none;
    color: white;
    border-radius: 5px;
    cursor: pointer;
}

button:hover {
    background-color: #218838;
}

p {
    margin-top: 15px;
}
</style>
@endpush

               