<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
    <style>
        body{
            font-family: Arial;
            background:#f3f4f6;
            display:flex;
            justify-content:center;
            align-items:center;
            height:100vh;
        }
        .form-box{
            background:white;
            padding:30px;
            width:350px;
            border-radius:10px;
            box-shadow:0 0 10px rgba(0,0,0,0.1);
        }
        input{
            width:100%;
            padding:10px;
            margin-top:10px;
        }
        button{
            width:100%;
            padding:10px;
            margin-top:15px;
            background:#16a34a;
            color:white;
            border:none;
            border-radius:5px;
        }
    </style>
</head>
<body>

<div class="form-box">

    <h2>Register</h2>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <label>Name</label>
        <input type="text" name="name" required>

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <label>Confirm Password</label>
        <input type="password" name="password_confirmation" required>

        <button type="submit">Register</button>

        <a href="{{ route('login') }}">Already registered?</a>

    </form>

</div>

</body>
</html>
