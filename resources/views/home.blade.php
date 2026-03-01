<!DOCTYPE html>
<html>
<head>
    <title>Home POS</title>
</head>
<body>

<h1>Selamat Datang di Sistem POS</h1>

<h3>Menu Utama</h3>

<a href="{{ route('products') }}">
    <button>Products</button>
</a>

<br><br>

<a href="{{ route('sales') }}">
    <button>Sales</button>
</a>

<br><br>

<a href="{{ route('user', ['id'=>1,'name'=>'Raditya']) }}">
    <button>User</button>
</a>

</body>
</html>