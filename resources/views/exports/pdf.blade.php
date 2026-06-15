<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan SPK Wisata</title>
    <style>
        body { font-family: sans-serif; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #000; padding: 5px; text-align: center; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h2 style="text-align: center;">Laporan Hasil SPK Destinasi Wisata Jawa Barat</h2>
    
    <h3>Bobot Kriteria (AHP)</h3>
    <table>
        <thead><tr><th>Kriteria</th><th>Bobot</th></tr></thead>
        <tbody>
            @foreach($criteria as $c)
            <tr><td>{{ $c['name'] }}</td><td>{{ $ahpResults['weights'][$c['id']] ?? 0 }}</td></tr>
            @endforeach
        </tbody>
    </table>

    <h3>Peringkat SAW</h3>
    <table>
        <thead><tr><th>Ranking</th><th>Alternatif</th><th>Nilai Vi</th></tr></thead>
        <tbody>
            @foreach($alternatives as $i => $alt)
            <tr>
                <td>{{ $sawResults['ranking'][$i] ?? '-' }}</td>
                <td>{{ $alt['name'] }}</td>
                <td>{{ $sawResults['vi'][$i] ?? 0 }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>