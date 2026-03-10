<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f5f5dc; color: #2e7d32; }
        h1 { text-align: center; margin-top: 50px; }
    </style>
</head>
<body>
    <h2 style="color:#2e7d32;"> Bienvenue, {{ Auth::user()->name }}</h2>
</body>
</html>