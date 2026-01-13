<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-blue-900">Tambah Aktivitas Dosen</h2>
    </x-slot>

    <div class="py-10 max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white p-6 rounded-xl shadow-md border-t-4 border-blue-900">
            
            @if ($errors->any())
                <div class="bg-red-100 text-red-700 p-4 rounded-lg mb-6 border border-red-200">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('aktivitas.store') }}" class="space-y-5">
                @csrf

                <div>
                    <label class="block font-semibold text-blue-900 mb-1">Nama Dosen</label>
                    <select name="dosen_id" class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 transition">
                        @foreach($dosens as $d)
                            <option value="{{ $d->id }}">{{ $d->nama }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block font-semibold text-blue-900 mb-1">Jenis Aktivitas</label>
                    <input name="jenis_aktivitas" type="text" placeholder="Contoh: Mengajar Teori" class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 transition">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block font-semibold text-blue-900 mb-1">Jumlah SKS/Jam</label>
                        <input type="number" name="jumlah" class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 transition">
                    </div>

                    <div>
                        <label class="block font-semibold text-blue-900 mb-1">Honor per Unit (Rp)</label>
                        <input type="number" name="honor_satuan" class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 transition">
                    </div>
                </div>

                <div class="flex justify-end pt-4">
                    <button class="px-6 py-2 bg-blue-800 text-white font-semibold rounded-lg hover:bg-blue-900 transition shadow-lg">
                        💾 Simpan Data
                    </button>
                </div>

            </form>
        </div>
    </div>
</x-app-layout>