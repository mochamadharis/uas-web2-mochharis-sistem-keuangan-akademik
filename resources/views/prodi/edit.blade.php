<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl">Edit Program Studi</h2>
    </x-slot>

    <div class="py-10 max-w-4xl mx-auto">
        <x-page-wrapper title="Form Edit Prodi">

            <form method="POST" action="{{ route('prodi.update', $prodi->id) }}" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="font-medium">Nama Program Studi</label>
                    <input 
                        name="nama_prodi"
                        value="{{ old('nama_prodi', $prodi->nama_prodi) }}"
                        class="w-full rounded-lg border mt-1"
                        required
                    >
                </div>

                <div class="flex justify-end gap-2">
                    <a href="{{ route('prodi.index') }}"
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