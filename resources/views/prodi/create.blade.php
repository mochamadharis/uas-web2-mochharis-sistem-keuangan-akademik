<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl">Tambah Program Studi</h2>
    </x-slot>

    <div class="py-10 max-w-4xl mx-auto">
        <x-page-wrapper title="Form Tambah Prodi">

            <form method="POST"
                  action="{{ route('prodi.store') }}"
                  class="space-y-5">
                @csrf

                <div>
                    <label class="block font-medium">Nama Program Studi</label>
                    <input type="text"
                           name="nama_prodi"
                           class="w-full mt-1 rounded-lg border-gray-300 focus:ring focus:ring-blue-200"
                           placeholder="Contoh: Sistem Informasi"
                           required>
                </div>

                <div class="flex justify-end gap-3">
                    <a href="{{ route('prodi.index') }}"
                       class="px-5 py-2 rounded-lg border">
                        Batal
                    </a>

                    <button type="submit"
                            class="px-6 py-2 rounded-lg bg-blue-600 text-white hover:bg-blue-700">
                        Simpan
                    </button>
                </div>

            </form>

        </x-page-wrapper>
    </div>
</x-app-layout>