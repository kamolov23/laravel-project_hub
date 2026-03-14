<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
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
            background:#2563eb;
            color:white;
            border:none;
            border-radius:5px;
        }
        a{
            display:block;
            margin-top:10px;
        }
    </style>
</head>
<body>

<div class="form-box">

    <h2>Login</h2>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <label>
            <input type="checkbox" name="remember"> Remember me
        </label>

        <button type="submit">Login</button>

        <a href="{{ route('register') }}">Create account</a>

    </form>

</div>

</body>
</html>
