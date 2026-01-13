<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col">
            {{-- Menggunakan Biru Tua Ma'soem (Blue-900) --}}
            <h2 class="font-bold text-2xl text-blue-900 dark:text-blue-100 leading-tight">
                Dashboard Admin
            </h2>
            <p class="text-sm text-blue-600 dark:text-blue-300 mt-1 font-medium">
                Sistem Keuangan Akademik Universitas Ma'soem
            </p>
        </div>
    </x-slot>

    <div class="py-10 bg-slate-50 dark:bg-slate-900 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            @role('admin')

            {{-- 🔢 STATISTIK --}}
            {{-- Grid tetap sama, tapi komponen di dalamnya sebaiknya menyesuaikan warna icon --}}
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <x-dashboard.card 
                    title="Program Studi"
                    :value="$totalProdi"
                    icon="📘" 
                    class="border-l-4 border-blue-500 shadow-lg shadow-blue-100" />

                <x-dashboard.card 
                    title="Mahasiswa"
                    :value="$totalMahasiswa"
                    icon="🎓"
                    class="border-l-4 border-blue-500 shadow-lg shadow-blue-100" />

                <x-dashboard.card 
                    title="Dosen"
                    :value="$totalDosen"
                    icon="👨‍🏫"
                    class="border-l-4 border-blue-500 shadow-lg shadow-blue-100" />

                <x-dashboard.card 
                    title="Total Gaji Dosen"
                    value="Rp {{ number_format($totalGaji,0,',','.') }}"
                    icon="💰"
                    highlight 
                    class="bg-blue-50 border-l-4 border-orange-500" />
            </div>

            {{-- 🗂 MASTER DATA --}}
            {{-- Menambahkan Border Top Biru Tua khas Institusi --}}
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md overflow-hidden border-t-4 border-blue-900">
                <div class="p-6">
                    <h3 class="text-lg font-bold mb-4 text-blue-900 dark:text-blue-100 flex items-center gap-2">
                        <span class="p-1 bg-blue-100 rounded text-blue-600">📂</span>
                        Master Data
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        {{-- Pastikan komponen x-dashboard.menu mendukung passing class/style --}}
                        <x-dashboard.menu 
                            title="Program Studi"
                            desc="Kelola data program studi"
                            route="prodi.index"
                        />

                        <x-dashboard.menu 
                            title="Mahasiswa"
                            desc="Kelola data mahasiswa"
                            route="mahasiswa.index"
                        />

                        <x-dashboard.menu 
                            title="Data Dosen"
                            desc="Kelola data dosen"
                            route="dosen.index"
                        />

                        <x-dashboard.menu 
                            title="Aktivitas Dosen"
                            desc="Input aktivitas sebagai dasar penggajian"
                            route="aktivitas.index"
                        />
                    </div>
                </div>
            </div>

            {{-- 💰 SUB SISTEM PENGGAJIAN --}}
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md overflow-hidden border-t-4 border-blue-900">
                <div class="p-6">
                    <h3 class="text-lg font-bold mb-4 text-blue-900 dark:text-blue-100 flex items-center gap-2">
                        <span class="p-1 bg-blue-100 rounded text-blue-600">💸</span>
                        Sub Sistem Penggajian Dosen
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                        <x-dashboard.menu
                            title="Penggajian Dosen"
                            desc="Rekap gaji dosen berdasarkan aktivitas"
                            route="penggajian.index"
                        />

                        {{-- Export Section dengan background Biru Muda --}}
                        <div class="p-6 border border-blue-100 bg-blue-50 rounded-xl dark:bg-slate-700 dark:border-slate-600">
                            <h4 class="font-semibold text-blue-900 dark:text-blue-100">Export Laporan</h4>
                            <p class="text-sm text-blue-600/80 dark:text-blue-300 mt-1">
                                Unduh laporan penggajian
                            </p>

                            <div class="mt-4 flex gap-2">
                                <a href="/laporan-gaji/pdf"
                                   class="flex-1 px-3 py-2 text-center text-sm font-medium rounded-lg bg-red-600 text-white hover:bg-red-700 transition shadow-sm">
                                    📄 PDF
                                </a>

                                <a href="/laporan-gaji/excel"
   class="flex-1 px-3 py-2 text-center text-sm font-medium rounded-lg bg-green-600 text-white hover:bg-green-700 transition shadow-sm"
   style="background-color: #16a34a; color: white;">
    📊 Excel
</a>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            @endrole

            {{-- 👨‍🏫 DASHBOARD DOSEN --}}
            @role('dosen')
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md border-t-4 border-blue-900 p-6">
                <h3 class="text-xl font-semibold text-blue-900 dark:text-blue-100">
                    Dashboard Dosen
                </h3>
                <p class="text-slate-500 mt-2">
                    Selamat datang di Sistem Keuangan Akademik. Anda dapat melihat aktivitas dan total honor mengajar Anda di sini.
                </p>
            </div>
            @endrole

        </div>
    </div>
</x-app-layout>