<!DOCTYPE html>
<html>
<head>
<title>Modifier Client</title>
</head>

<body style="font-family:Arial;background:#f5f0e6;display:flex;justify-content:center;align-items:center;height:100vh;">

<div style="background:#e6f4ea;padding:30px;border-radius:10px;width:350px;">

<h2 style="color:#2e7d32;text-align:center;">Modifier Client</h2>

<form action="/clients/{{ $client->id }}" method="POST">
@csrf
@method('PUT')

<input type="text" name="nom" value="{{ $client->nom }}"><br><br>

<input type="text" name="prenom" value="{{ $client->prenom }}"><br><br>

<input type="text" name="cin" value="{{ $client->cin }}"><br><br>

<input type="text" name="telephone" value="{{ $client->telephone }}"><br><br>

<input type="email" name="email" value="{{ $client->email }}"><br><br>

<input type="text" name="adresse" value="{{ $client->adresse }}"><br><br>

<button type="submit" style="background:#2e7d32;color:white;padding:10px;border:none;border-radius:5px;">
Modifier
</button>

</form>

</div>

</body>
</html>