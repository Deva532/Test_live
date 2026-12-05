<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Kategori {{$data->nama}}</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; margin-bottom: 40px; }
        table.items { width: 100%; border-collapse: collapse; margin-top: 10px; }
        table.items th, table.items td { border: 1px solid #333; padding: 4px 6px; text-align: left; }
        footer { position: fixed; bottom: -20px; left: 0; right: 0; font-size: 10px; text-align: right; }
    </style>
</head>
<body>
    <h3>Kategori Item</h3>
    <table>
        <tr><th align="left">Nama</th><td>:</td><td>{{$data->nama}}</td></tr>
        <tr><th align="left">Kode</th><td>:</td><td>{{$data->kode}}</td></tr>
    </table>

    <table class="items">
        <thead>
            <tr><th>No</th><th>Kode</th><th>Nama</th><th>Jenis</th><th>Supplier</th></tr>
        </thead>
        <tbody>
            @forelse($data->items as $i => $mi)
            <tr><td>{{$i + 1}}</td><td>{{$mi->kode}}</td><td>{{$mi->nama}}</td><td>{{$mi->jenis}}</td><td>{{$mi->supplier}}</td></tr>
            @empty
            <tr><td colspan="5">Belum ada item</td></tr>
            @endforelse
        </tbody>
    </table>

    <footer>Dicetak pada {{$printed_at}}</footer>
</body>
</html>
