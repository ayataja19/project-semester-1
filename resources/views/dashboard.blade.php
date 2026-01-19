<div class="p-6">

    {{-- Judul Halaman --}}
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-800">{{ $pageTitle }}</h1>
        <p class="text-gray-600">{{ $pageSubtitle }}</p>
    </div>

    {{-- Statistik --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

        {{-- Total Orders --}}
        <div class="bg-white shadow rounded-xl p-5 border border-gray-100">
            <div class="text-gray-500 text-sm">Total Pesanan</div>
            <div class="text-3xl font-bold mt-1">{{ number_format($totalOrders) }}</div>
        </div>

        {{-- Total Revenue --}}
        <div class="bg-white shadow rounded-xl p-5 border border-gray-100">
            <div class="text-gray-500 text-sm">Total Pendapatan</div>
            <div class="text-3xl font-bold mt-1">
                Rp {{ number_format($totalRevenue, 0, ',', '.') }}
            </div>
        </div>

        {{-- Card tambahan kalau mau --}}
        <div class="bg-white shadow rounded-xl p-5 border border-gray-100">
            <div class="text-gray-500 text-sm">Pengguna Aktif</div>
            <div class="text-3xl font-bold mt-1">1.250</div>
        </div>

        <div class="bg-white shadow rounded-xl p-5 border border-gray-100">
            <div class="text-gray-500 text-sm">Produk Terjual</div>
            <div class="text-3xl font-bold mt-1">3.410</div>
        </div>
    </div>

    {{-- Chart Placeholder --}}
    <div class="bg-white mt-6 p-6 rounded-xl shadow border border-gray-100">
        <h2 class="text-xl font-semibold mb-4">Grafik Penjualan</h2>

        <div class="h-64 flex items-center justify-center text-gray-400">
            <p>Chart penjualan akan tampil di sini</p>
        </div>
    </div>

</div>
