<!DOCTYPE html>
<html>
<head>
<title>User</title>
</head>
<body>

<h1>Profile User</h1>

ID: {{ $id }} <br>
Name: {{ $name }}

<br><br>

<a href="{{ route('home') }}">
<button>Kembali ke Home</button>
</a>

</body>
</html>