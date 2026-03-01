<!DOCTYPE html>
<html>
<head>
    <title>Products</title>
</head>
<body>

<h1>Halaman Produk</h1>

<h3>Daftar Kategori</h3>

<a href="{{ route('category.food') }}">
    <button>Food & Beverage</button>
</a>

<br><br>

<a href="{{ route('category.beauty') }}">
    <button>Beauty & Health</button>
</a>

<br><br>

<a href="{{ route('category.home') }}">
    <button>Home Care</button>
</a>

<br><br>

<a href="{{ route('category.baby') }}">
    <button>Baby Kid</button>
</a>

<br><br>

<a href="{{ route('home') }}">
    <button>Kembali ke Home</button>
</a>

</body>
</html>