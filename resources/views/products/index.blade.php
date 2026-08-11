<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Produk</title>
</head>
<body>

    <h1>Daftar Produk</h1>

    <table border="1" cellpadding="8">
        <tr>
            <th>Nama Produk</th>
            <th>Harga</th>
        </tr>

        {{-- @foreach mengulang setiap data di dalam $products satu per satu --}}
        @foreach ($products as $product)
            <tr>
                {{-- {{ }} adalah cara Blade menampilkan nilai variabel ke HTML --}}
                <td>{{ $product->name }}</td>
                <td>Rp{{ number_format($product->price, 0, ',', '.') }}</td>
            </tr>
        @endforeach
    </table>

</body>
</html>