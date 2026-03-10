<!DOCTYPE html>
<html>
<head>
<title>Clients</title>
</head>

<body style="font-family:Arial;background:#f5f0e6;padding:40px;">

<h2 style="color:#2e7d32;">Liste des Clients</h2>

<a href="/clients/create" style="background:#2e7d32;color:white;padding:10px 15px;text-decoration:none;border-radius:5px;">
Ajouter Client
</a>

<br><br>

<table border="1" cellpadding="10" style="background:white;border-collapse:collapse;width:100%;">
<tr style="background:#e6f4ea;">
<th>ID</th>
<th>Nom</th>
<th>Prenom</th>
<th>CIN</th>
<th>Telephone</th>
<th>Email</th>
<th>Adresse</th>
<th>Actions</th>
</tr>

@foreach($clients as $client)

<tr>
<td>{{ $client->id }}</td>
<td>{{ $client->nom }}</td>
<td>{{ $client->prenom }}</td>
<td>{{ $client->cin }}</td>
<td>{{ $client->telephone }}</td>
<td>{{ $client->email }}</td>
<td>{{ $client->adresse }}</td>

<td>

<a href="/clients/{{ $client->id }}/edit">Modifier</a>

<form action="/clients/{{ $client->id }}" method="POST" style="display:inline;">
@csrf
@method('DELETE')
<button type="submit">Supprimer</button>
</form>

</td>
</tr>

@endforeach

</table>

</body>
</html>