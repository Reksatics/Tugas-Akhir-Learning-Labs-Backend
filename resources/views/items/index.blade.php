@extends('layouts.app')

@section('content')

<!-- HEADER -->
<div class="mb-6 flex items-center justify-between">
    <h1 class="text-3xl font-bold flex items-center gap-3">
        <div class="w-10 h-10 flex items-center justify-center">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-10 h-10 text-gray-800 dark:text-white">
                <rect x="3" y="3" width="18" height="18" rx="2" ry="2"/>
                <line x1="3" y1="9" x2="21" y2="9"/>
                <line x1="9" y1="21" x2="9" y2="9"/>
            </svg>
        </div>

        Inventaris Pendakian
    </h1>
</div>

<!-- SEARCH + FILTER -->
<form method="GET" action="{{ route('items.index') }}" class="flex gap-3 mb-6">

    <input type="text" name="search" value="{{ request('search') }}"
           placeholder="Cari barang..."
           class="w-64 p-2 border rounded">

    <select name="kategori" class="p-2 border rounded">
        <option value="">Semua Kategori</option>
        <option value="Makanan & Minuman" @selected(request('kategori')=='Makanan & Minuman')>
        Makanan & Minuman
        </option>
        <option value="Alat Pendakian" @selected(request('kategori')=='Alat Pendakian')>
            Alat Pendakian
        </option>
        <option value="Pakaian" @selected(request('kategori')=='Pakaian')>
            Pakaian
        </option>
        <option value="Lainnya" @selected(request('kategori')=='Lainnya')>
            Lainnya
        </option>
    </select>

    <select name="kondisi" class="p-2 border rounded">
        <option value="">Semua Kondisi</option>
        <option value="Baik" @selected(request('kondisi')=='Baik')>Baik</option>
        <option value="Kurang" @selected(request('kondisi')=='Kurang')>Kurang</option>
        <option value="Rusak" @selected(request('kondisi')=='Rusak')>Rusak</option>
    </select>

    <button class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition">
        Filter
    </button>

</form>

<!-- DASHBOARD STATISTIK -->
<div class="grid grid-cols-4 gap-4 mb-8">

    <div class="p-6 bg-white shadow rounded-xl fade-in border-l-4 border-blue-500">
        <p>Total Barang</p>
        <h2 class="text-3xl font-bold">{{ $totalItems }}</h2>
    </div>

    <div class="p-6 bg-white shadow rounded-xl fade-in border-l-4 border-green-500">
        <p>Total Qty</p>
        <h2 class="text-3xl font-bold">{{ $totalQty }}</h2>
    </div>

    <div class="p-6 bg-white shadow rounded-xl fade-in border-l-4 border-yellow-500">
        <p>Jumlah Kategori</p>
        <h2 class="text-3xl font-bold">{{ $categories }}</h2>
    </div>

    <div class="p-6 bg-white shadow rounded-xl fade-in border-l-4 border-red-500">
        <p>Jumlah Kondisi</p>
        <h2 class="text-3xl font-bold">{{ $conditions }}</h2>
    </div>

</div>


<!-- BUTTON TAMBAH -->
<a href="{{ route('items.create') }}"
   class="px-4 py-2 bg-blue-600 text-white rounded-lg shadow hover:bg-blue-700 transition">
   + Tambah Barang
</a>

<!-- TABLE -->
<table class="w-full mt-6 bg-white shadow rounded-xl overflow-hidden">
    <thead>
        <tr class="bg-gray-200 text-left">
            <th class="p-3">No</th>
            <th class="p-3">Nama</th>
            <th class="p-3">Jumlah</th>
            <th class="p-3">Kategori</th>
            <th class="p-3">Kondisi</th>
            <th class="p-3">Aksi</th>
        </tr>
    </thead>

    <tbody>
        @foreach ($barang as $i => $item)
        <tr class="fade-row hover:bg-gray-50 transition">
            <td class="p-3">{{ $i + 1 }}</td>
            <td class="p-3">{{ $item->nama }}</td>
            <td class="p-3">{{ $item->jumlah }}</td>

            <!-- ICON KATEGORI -->
            <td class="p-3 flex items-center gap-2">
               @if ($item->kategori == "Makanan & Minuman")
                    <i data-feather="coffee" class="text-orange-500"></i>

                @elseif ($item->kategori == "Alat Pendakian")
                    <i data-feather="triangle" class="text-green-600"></i>

                @elseif ($item->kategori == "Pakaian")
                    <i data-feather="shopping-bag" class="text-blue-600"></i>

                @else
                    <i data-feather="tag"></i>
                @endif
                {{ $item->kategori }}
            </td>

            <td class="p-3">{{ $item->kondisi }}</td>

            <td class="p-3 flex gap-2">

                <!-- EDIT BUTTON -->
                <a href="{{ route('items.edit', $item->id) }}"
                   class="px-3 py-1 bg-yellow-500 text-white rounded hover:bg-yellow-600 transition">
                    Edit
                </a>

                <!-- DELETE BUTTON MEMANGGIL MODAL -->
                <button onclick="openDeleteModal('{{ route('items.destroy', $item->id) }}')"
                        class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700 transition">
                    Hapus
                </button>

            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<!-- FEATHER ICON -->
<script src="https://unpkg.com/feather-icons"></script>
<script> feather.replace(); </script>

<!-- MODAL KONFIRMASI HAPUS -->
<div id="deleteModal"
     class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center z-50">
    <div class="bg-white p-6 rounded-xl shadow-xl w-96 text-center">
        <h2 class="text-xl font-bold mb-3">Yakin ingin menghapus barang ini?</h2>

        <form id="deleteForm" method="POST">
            @csrf
            @method('DELETE')

            <div class="flex justify-center gap-3 mt-6">
                <button type="button"
                        onclick="closeModal()"
                        class="px-4 py-2 bg-gray-400 text-white rounded hover:bg-gray-500 transition">
                    Tidak
                </button>

                <button type="submit"
                        class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700 transition">
                    Ya, Hapus
                </button>
            </div>
        </form>
    </div>
</div>


<!-- SCRIPT MODAL -->
<script>
function openDeleteModal(url) {
    document.getElementById('deleteForm').action = url;
    document.getElementById('deleteModal').classList.remove('hidden');
}

function closeModal() {
    document.getElementById('deleteModal').classList.add('hidden');
}
</script>

<!-- ANIMASI -->
<style>
.fade-in {
    animation: fadeIn .5s ease-in-out;
}
.fade-row {
    animation: fadeInRow .4s ease;
}
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(8px); }
    to   { opacity: 1; transform: translateY(0); }
}
@keyframes fadeInRow {
    from { opacity: 0; }
    to   { opacity: 1; }
}
</style>

@endsection
