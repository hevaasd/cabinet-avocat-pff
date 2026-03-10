<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
</head>
<body style="margin:0;font-family:Arial;background:#f5f0e6;display:flex;justify-content:center;align-items:center;height:100vh;">

<div style="background:#e6f4ea;padding:40px;border-radius:15px;width:350px;box-shadow:0 10px 25px rgba(0,0,0,0.1);">

<h2 style="text-align:center;color:#2e7d32;">Register</h2>

<form action="{{ route('register.post') }}" method="POST">
    @csrf
    <input type="text" name="name" placeholder="Name" required><br>
    <input type="email" name="email" placeholder="Email" required><br>
    <input type="password" name="password" placeholder="Password" required><br>
    <input type="password" name="password_confirmation" placeholder="Confirm Password" required><br>
    <button type="submit">LOGIN</button>
</form>

<br>
<a href="/login" style="color:#2e7d32;">Already have account?</a>

</div>

</body>
</html>