@extends('layouts.app')

@section('content')
<div class="w-full max-w-4xl mx-auto mt-10">
    <!-- Header -->
    <h2 class="text-3xl font-bold mb-6 flex items-center gap-3 text-gray-800">
        <i data-feather="edit" class="text-blue-600"></i>
        Edit Barang
    </h2>

    <!-- Form Card -->
    <form action="{{ route('items.update', $item->id) }}" method="POST"
          class="bg-white p-8 rounded-2xl shadow-lg space-y-6">
        @csrf
        @method('PUT')

        <!-- Nama Barang -->
        <div>
            <label class="block mb-2 font-medium text-gray-700">Nama Barang</label>
            <input type="text" name="nama" value="{{ $item->nama }}" required
                   class="w-full px-5 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <!-- Jumlah -->
        <div>
            <label class="block mb-2 font-medium text-gray-700">Jumlah</label>
            <input type="number" name="jumlah" value="{{ $item->jumlah }}" required
                   class="w-full px-5 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <!-- Kategori -->
        <div>
            <label class="block mb-2 font-medium text-gray-700">Kategori</label>
            <select name="kategori" required
                    class="w-full px-5 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option disabled>Pilih Kategori</option>
                <option value="Makanan & Minuman" {{ $item->kategori == 'Makanan & Minuman' ? 'selected' : '' }}>
                    Makanan & Minuman
                </option>
                <option value="Alat Pendakian" {{ $item->kategori == 'Alat Pendakian' ? 'selected' : '' }}>
                    Alat Pendakian
                </option>
                <option value="Pakaian" {{ $item->kategori == 'Pakaian' ? 'selected' : '' }}>
                    Pakaian
                </option>
                <option value="Lainnya" {{ $item->kategori == 'Lainnya' ? 'selected' : '' }}>
                    Lainnya
                </option>
            </select>
        </div>

        <!-- Kondisi -->
        <div>
            <label class="block mb-2 font-medium text-gray-700">Kondisi</label>
            <select name="kondisi"
                    class="w-full px-5 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option disabled>Pilih Kondisi</option>
                <option value="Baik" {{ $item->kondisi == 'Baik' ? 'selected' : '' }}>Baik</option>
                <option value="Kurang" {{ $item->kondisi == 'Rusak ringan' ? 'selected' : '' }}>Kurang</option>
                <option value="Rusak" {{ $item->kondisi == 'Rusak berat' ? 'selected' : '' }}>Rusak</option>
            </select>
        </div>

        <!-- Button Update -->
        <button type="submit"
                class="w-full bg-blue-600 text-white py-3 rounded-xl font-semibold hover:bg-blue-700 transition">
            Update
        </button>
    </form>
</div>

<!-- Feather Icons -->
<script>
    feather.replace();
</script>
@endsection
