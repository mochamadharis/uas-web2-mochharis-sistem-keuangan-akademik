<x-app-layout>
<h2>Laporan Gaji Dosen</h2>

<table border="1" cellpadding="5">
<tr>
    <th>Nama Dosen</th>
    <th>Total Aktivitas</th>
    <th>Total Gaji</th>
</tr>

@foreach($dosens as $d)
@php
$total = $d->aktivitas->sum(fn($a) => $a->jumlah * $a->honor_satuan);
@endphp
<tr>
    <td>{{ $d->nama }}</td>
    <td>{{ $d->aktivitas->count() }}</td>
    <td>Rp {{ number_format($total) }}</td>
</tr>
@endforeach
</table>
</x-app-layout>