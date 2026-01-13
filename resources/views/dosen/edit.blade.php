<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-blue-900">Edit Data Dosen</h2>
    </x-slot>

    <div class="py-10 max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white p-8 rounded-xl shadow-md border-t-4 border-blue-900">
            
            <div class="flex items-center gap-4 mb-6">
                <img src="{{ $dosen->foto_url }}" class="w-20 h-20 rounded-full object-cover border-4 border-blue-100 shadow">
                <div>
                    <h3 class="text-xl font-bold text-gray-800">{{ $dosen->nama }}</h3>
                    <p class="text-sm text-gray-500">Edit informasi dosen</p>
                </div>
            </div>

            <form method="POST" action="{{ route('dosen.update', $dosen->id) }}" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')
                
                <div>
                    <label class="block font-semibold text-blue-900 mb-1">Ganti Foto</label>
                    <input type="file" name="foto"
                        class="w-full text-sm text-gray-500
                                file:mr-4 file:py-2 file:px-4
                                file:rounded-full file:border-0
                                file:text-sm file:font-semibold
                                file:bg-blue-50 file:text-blue-700
                                hover:file:bg-blue-100 cursor-pointer">
                </div>

                <div>
                    <label class="block font-semibold text-blue-900 mb-1">Nama Dosen</label>
                    <input name="nama" value="{{ old('nama', $dosen->nama) }}"
                           class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 transition" required>
                </div>

                <div>
                    <label class="block font-semibold text-blue-900 mb-1">Program Studi</label>
                    <select name="prodi_id" class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 transition" required>
                        @foreach($prodis as $p)
                            <option value="{{ $p->id }}" {{ $dosen->prodi_id == $p->id ? 'selected' : '' }}>
                                {{ $p->nama_prodi }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex justify-end gap-3 pt-4 border-t">
                    <a href="{{ route('dosen.index') }}" class="px-5 py-2 rounded-lg border border-gray-300 text-gray-600 hover:bg-gray-50 transition">
                        Batal
                    </a>
                    <button class="px-6 py-2 bg-blue-800 text-white rounded-lg font-semibold hover:bg-blue-900 transition">
                        Update Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>