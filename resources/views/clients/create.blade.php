<!DOCTYPE html>
<html>
<head>
<title>Ajouter Client</title>
</head>

<body style="font-family:Arial;background:#f5f0e6;display:flex;justify-content:center;align-items:center;height:100vh;">

<div style="background:#e6f4ea;padding:30px;border-radius:10px;width:350px;">

<h2 style="color:#2e7d32;text-align:center;">Ajouter Client</h2>

<form action="/clients" method="POST">
@csrf

<input type="text" name="nom" placeholder="Nom" required><br><br>

<input type="text" name="prenom" placeholder="Prenom" required><br><br>

<input type="text" name="cin" placeholder="CIN" required><br><br>

<input type="text" name="telephone" placeholder="Telephone"><br><br>

<input type="email" name="email" placeholder="Email"><br><br>

<input type="text" name="adresse" placeholder="Adresse"><br><br>

<button type="submit" style="background:#2e7d32;color:white;padding:10px;border:none;border-radius:5px;">
Ajouter
</button>

</form>

</div>

</body>
</html>