<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl">Edit Mahasiswa</h2>
    </x-slot>

    <div class="py-10 max-w-4xl mx-auto">
        <x-page-wrapper title="Form Edit Mahasiswa">

            <form method="POST" action="{{ route('mahasiswa.update', $mahasiswa->id) }}" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label>NIM</label>
                    <input 
                        name="nim"
                        value="{{ old('nim', $mahasiswa->nim) }}"
                        class="w-full rounded-lg border mt-1"
                        required
                    >
                </div>

                <div>
                    <label>Nama</label>
                    <input 
                        name="nama"
                        value="{{ old('nama', $mahasiswa->nama) }}"
                        class="w-full rounded-lg border mt-1"
                        required
                    >
                </div>

                <div>
                    <label>Program Studi</label>
                    <select name="prodi_id" class="w-full rounded-lg border mt-1" required>
                        @foreach($prodis as $p)
                            <option value="{{ $p->id }}"
                                {{ $mahasiswa->prodi_id == $p->id ? 'selected' : '' }}>
                                {{ $p->nama_prodi }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex justify-end gap-2">
                    <a href="{{ route('mahasiswa.index') }}"
                       class="px-4 py-2 border rounded-lg">
                        Batal
                    </a>
                    <button class="px-6 py-2 bg-blue-600 text-white rounded-lg">
                        Update
                    </button>
                </div>

            </form>

        </x-page-wrapper>
    </div>
</x-app-layout>