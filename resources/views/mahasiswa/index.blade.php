<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-blue-900">Data Mahasiswa</h2>
    </x-slot>

    <div class="py-10 max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white p-6 rounded-xl shadow-md border-t-4 border-blue-900">
            
            {{-- BAGIAN JUDUL & TOMBOL TAMBAH --}}
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-lg font-bold text-gray-700">Daftar Mahasiswa Aktif</h3>
                
                <a href="{{ route('mahasiswa.create') }}" 
   class="px-4 py-2 rounded-lg transition shadow-sm flex items-center gap-2"
   style="background-color: #1e40af; color: white; display: inline-flex; align-items: center;">
   <span style="font-size: 1.2em; font-weight: bold; margin-right: 5px;">+</span> 
   Tambah Mahasiswa
</a>
            </div>

            <table id="mahasiswaTable" class="w-full border rounded-lg overflow-hidden stripe hover">
                <thead class="bg-blue-900 text-white">
                    <tr>
                        <th class="p-3 text-left">NIM</th>
                        <th class="p-3 text-left">Nama</th>
                        <th class="p-3 text-left">Program Studi</th>
                        <th class="p-3 text-center">Aksi</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>

    {{-- Script DataTables --}}
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <style>
        #mahasiswaTable thead th { background-color: #1e3a8a !important; color: white !important; }
        table.dataTable tbody tr:hover { background-color: #eff6ff !important; }
    </style>
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

    <script>
    $(function () {
        $('#mahasiswaTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: '{{ route("ajax.mahasiswa") }}',
            columns: [
                { data: 'nim' },
                { data: 'nama' },
                { data: 'prodi' },
                { data: 'aksi', orderable: false, searchable: false },
            ]
        });
    });
    </script>
</x-app-layout>