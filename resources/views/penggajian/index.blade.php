<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-blue-900">Penggajian Dosen</h2>
    </x-slot>

    <div class="py-10 max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white p-6 rounded-xl shadow-md border-t-4 border-blue-900">
            
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-lg font-semibold text-gray-700">Rekapitulasi Gaji</h3>
                <div class="text-sm text-gray-500">Periode Berjalan</div>
            </div>

            <table class="w-full border rounded-lg overflow-hidden">
                <thead class="bg-blue-900 text-white">
                    <tr>
                        <th class="p-3 text-left">Nama Dosen</th>
                        <th class="p-3 text-center">Total Aktivitas</th>
                        <th class="p-3 text-right">Total Gaji (Rp)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($dosens as $d)
                        @php
                            $totalGaji = $d->aktivitas->sum(fn($a) => $a->total_honor);
                        @endphp
                        <tr class="hover:bg-blue-50 transition">
                            <td class="p-3 font-medium text-gray-800">{{ $d->nama }}</td>
                            <td class="p-3 text-center">
                                <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-xs font-bold">
                                    {{ $d->aktivitas->count() }}
                                </span>
                            </td>
                            <td class="p-3 text-right font-bold text-blue-700 text-lg">
                                Rp {{ number_format($totalGaji,0,',','.') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="mt-6 p-4 bg-gray-50 rounded-lg border border-gray-200 text-center text-gray-600 text-sm">
                *Data dihitung berdasarkan aktivitas yang telah diinputkan ke sistem.
            </div>
        </div>
    </div>
</x-app-layout>