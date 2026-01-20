<!DOCTYPE html>
<html>
<head>
    <title>Export Artikel PDF</title>
    <style>
        body { font-family: sans-serif; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h2>Daftar Artikel</h2>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Judul</th>
                <th>Kategori</th>
                <th>Penulis</th>
                <th>Tanggal Posting</th>
            </tr>
        </thead>
        <tbody>
            @foreach($artikel as $key => $a)
            <tr>
                <td>{{ $key + 1 }}</td>
                <td>{{ $a->judul }}</td>
                <td>{{ $a->kategori->nama_kategori ?? '-' }}</td>
                <td>{{ $a->user->name ?? '-' }}</td>
                <td>{{ $a->tanggal_posting->format('d-m-Y') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
