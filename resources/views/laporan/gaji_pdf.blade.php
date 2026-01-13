<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: sans-serif; }
        h2 { color: #1e3a8a; text-align: center; } /* Blue-900 */
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background-color: #1e3a8a; color: white; padding: 10px; text-align: left; }
        td { border: 1px solid #ddd; padding: 8px; }
        tr:nth-child(even) { background-color: #eff6ff; } /* Blue-50 */
    </style>
</head>
<body>

    <h2>Laporan Gaji Dosen Universitas Ma'soem</h2>
    <hr>

    <table>
        <thead>
            <tr>
                <th>Nama Dosen</th>
                <th style="text-align:right">Total Estimasi Gaji</th>
            </tr>
        </thead>
        <tbody>
            @foreach($dosens as $d)
            @php
            $total = $d->aktivitas->sum(fn($a) => $a->jumlah * $a->honor_satuan);
            @endphp
            <tr>
                <td>{{ $d->nama }}</td>
                <td style="text-align:right">Rp {{ number_format($total, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>