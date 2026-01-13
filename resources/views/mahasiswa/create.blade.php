<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl">Tambah Mahasiswa</h2>
    </x-slot>

    <div class="py-10 max-w-4xl mx-auto">
        <x-page-wrapper title="Form Mahasiswa">

            <form method="POST" action="{{ route('mahasiswa.store') }}" class="space-y-4">
                @csrf

                <div>
                    <label>NIM</label>
                    <input name="nim" class="w-full rounded-lg border mt-1"/>
                </div>

                <div>
                    <label>Nama</label>
                    <input name="nama" class="w-full rounded-lg border mt-1"/>
                </div>

                <div>
                    <label>Program Studi</label>
                    <select name="prodi_id" class="w-full rounded-lg border mt-1">
                        @foreach($prodis as $p)
                            <option value="{{ $p->id }}">{{ $p->nama_prodi }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex justify-end">
                    <button class="px-6 py-2 bg-blue-600 text-white rounded-lg">
                        Simpan
                    </button>
                </div>
            </form>

        </x-page-wrapper>
    </div>
</x-app-layout>