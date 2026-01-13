<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-blue-900">Data Dosen</h2>
    </x-slot>

    <div class="py-10 max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white p-6 rounded-xl shadow-md border-t-4 border-blue-900">
            
            {{-- BAGIAN JUDUL & TOMBOL TAMBAH --}}
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-lg font-bold text-gray-700">Direktori Dosen</h3>
                
                <a href="{{ route('dosen.create') }}" 
   class="px-4 py-2 rounded-lg transition shadow-sm flex items-center gap-2"
   style="background-color: #1e40af; color: white; display: inline-flex; align-items: center;">
   <span style="font-size: 1.2em; font-weight: bold; margin-right: 5px;">+</span> 
   Tambah Dosen
</a>
            </div>

            <table class="w-full border rounded-lg overflow-hidden">
                <thead class="bg-blue-900 text-white">
                    <tr>
                        <th class="p-3 text-center w-24">Foto</th>
                        <th class="p-3 text-left">Nama Dosen</th>
                        <th class="p-3 text-left">Program Studi</th>
                        <th class="p-3 text-center w-40">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-200">
                    @forelse($dosens as $d)
                        <tr class="hover:bg-blue-50 transition align-middle">
                            <td class="p-3">
                                <div class="flex justify-center">
                                    {{-- Menggunakan style width/height agar gambar kecil --}}
                                    <img src="{{ $d->foto_url }}"
                                         class="rounded-full object-cover border-2 border-blue-200 shadow-sm"
                                         style="width: 50px; height: 50px;" 
                                         alt="Foto">
                                </div>
                            </td>
                            <td class="p-3 font-medium text-gray-800">{{ $d->nama }}</td>
                            <td class="p-3">
                                <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded text-xs font-semibold">
                                    {{ $d->prodi->nama_prodi ?? '-' }}
                                </span>
                            </td>
                            <td class="p-3 text-center space-x-2">
                                <a href="{{ route('dosen.edit', $d->id) }}" class="text-blue-600 hover:text-blue-800 font-medium text-sm">Edit</a>
                                <span class="text-gray-300">|</span>
                                <form action="{{ route('dosen.destroy', $d->id) }}" method="POST" class="inline">
                                    @csrf @method('DELETE')
                                    <button class="text-red-600 hover:text-red-800 font-medium text-sm" onclick="return confirm('Hapus data dosen?')">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="p-6 text-center text-gray-500 italic">Belum ada data dosen.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>