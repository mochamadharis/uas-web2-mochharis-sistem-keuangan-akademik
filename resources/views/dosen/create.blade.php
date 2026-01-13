<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-blue-900">Tambah Dosen</h2>
    </x-slot>

    <div class="py-10 max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white p-8 rounded-xl shadow-md border-t-4 border-blue-900">
            
            <form method="POST" action="{{ route('dosen.store') }}" enctype="multipart/form-data" class="space-y-6">
                @csrf
                
                <div>
                    <label class="block font-semibold text-blue-900 mb-1">Foto Dosen (Opsional)</label>
                    <input type="file" name="foto" accept="image/*"
                           class="w-full text-sm text-gray-500
                                  file:mr-4 file:py-2 file:px-4
                                  file:rounded-full file:border-0
                                  file:text-sm file:font-semibold
                                  file:bg-blue-50 file:text-blue-700
                                  hover:file:bg-blue-100 cursor-pointer">
                </div>

                <div>
                    <label class="block font-semibold text-blue-900 mb-1">Nama Lengkap</label>
                    <input type="text" name="nama"
                           class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 transition"
                           placeholder="Masukkan nama lengkap beserta gelar" required>
                </div>

                <div>
                    <label class="block font-semibold text-blue-900 mb-1">Program Studi</label>
                    <select name="prodi_id" class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 transition" required>
                        <option value="">-- Pilih Prodi --</option>
                        @foreach($prodis as $p)
                            <option value="{{ $p->id }}">{{ $p->nama_prodi }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex justify-end gap-3 pt-4 border-t">
                    <a href="{{ route('dosen.index') }}" class="px-5 py-2 rounded-lg border border-gray-300 text-gray-600 hover:bg-gray-50 transition">
                        Batal
                    </a>
                    <button type="submit" class="px-6 py-2 rounded-lg bg-blue-800 text-white font-semibold hover:bg-blue-900 shadow-md transition">
                        Simpan Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>