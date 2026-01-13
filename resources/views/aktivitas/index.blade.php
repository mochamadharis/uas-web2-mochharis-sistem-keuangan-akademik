<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-blue-900">Aktivitas Dosen</h2>
    </x-slot>

    <div class="py-10 max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white p-6 rounded-xl shadow-md border-t-4 border-blue-900">
            
            {{-- BAGIAN JUDUL & TOMBOL TAMBAH --}}
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-lg font-bold text-gray-700">Riwayat Aktivitas</h3>
                
                <a href="{{ route('aktivitas.create') }}" 
   class="px-4 py-2 rounded-lg transition shadow-sm flex items-center gap-2"
   style="background-color: #1e40af; color: white; display: inline-flex; align-items: center;">
   <span style="font-size: 1.2em; font-weight: bold; margin-right: 5px;">+</span> 
   Tambah Aktivitas
</a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full border rounded-lg overflow-hidden">
                    <thead class="bg-blue-900 text-white">
                        <tr>
                            <th class="p-3 text-left">Dosen</th>
                            <th class="p-3 text-left">Aktivitas</th>
                            <th class="p-3 text-center">Jumlah</th>
                            <th class="p-3 text-right">Honor / Unit</th>
                            <th class="p-3 text-right">Total</th>
                            <th class="p-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($aktivitas as $a)
                        <tr class="hover:bg-blue-50 transition">
                            <td class="p-3 font-medium text-gray-800">{{ $a->dosen->nama }}</td>
                            <td class="p-3">{{ $a->jenis_aktivitas }}</td>
                            <td class="p-3 text-center">{{ $a->jumlah }}</td>
                            <td class="p-3 text-right">Rp {{ number_format($a->honor_satuan,0,',','.') }}</td>
                            <td class="p-3 text-right font-bold text-blue-700">Rp {{ number_format($a->total_honor,0,',','.') }}</td>
                            <td class="p-3 text-center">
                                <form action="{{ route('aktivitas.destroy', $a) }}" method="POST" class="inline">
                                    @csrf @method('DELETE')
                                    <button class="px-3 py-1 text-sm text-red-600 bg-red-50 rounded hover:bg-red-100 border border-red-200" onclick="return confirm('Hapus aktivitas ini?')">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="p-6 text-center text-gray-500 italic">Belum ada data aktivitas.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>