@extends('layouts.app')

@section('content')
<div class="w-full max-w-4xl mx-auto mt-10">

    <!-- Header -->
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-3xl font-bold flex items-center gap-2 text-gray-800">
            <i data-feather="plus-circle" class="text-blue-600"></i>
            Tambah Barang
        </h1>

        <a href="{{ route('items.index') }}"
           class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition">
            Kembali
        </a>
    </div>

    <!-- Form Card -->
    <div class="bg-white p-8 rounded-2xl shadow-lg fade-in">
        <form action="{{ route('items.store') }}" method="POST">
            @csrf

            <!-- Nama Barang -->
            <div class="mb-4">
                <label class="block mb-2 font-medium text-gray-700">Nama Barang</label>
                <input type="text" name="nama" placeholder="Masukkan nama barang..."
                       class="w-full px-5 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500"
                       required>
            </div>

            <!-- Jumlah -->
            <div class="mb-4">
                <label class="block mb-2 font-medium text-gray-700">Jumlah</label>
                <input type="number" name="jumlah" placeholder="Masukkan jumlah..."
                       class="w-full px-5 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500"
                       required>
            </div>

            <!-- Kategori -->
            <div class="mb-4">
                <label class="block mb-2 font-medium text-gray-700">Kategori</label>
                <select name="kategori"
                        class="w-full px-5 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500"
                        required>
                    <option value="" disabled selected>Pilih Kategori</option>
                    <option>Makanan & Minuman</option>
                    <option>Alat Pendakian</option>
                    <option>Pakaian</option>
                    <option>Lainnya</option>
                </select>
            </div>

            <!-- Kondisi -->
            <div class="mb-6">
                <label class="block mb-2 font-medium text-gray-700">Kondisi</label>
                <select name="kondisi"
                        class="w-full px-5 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500"
                        required>
                    <option value="" disabled selected>Pilih Kondisi</option>
                    <option>Baik</option>
                    <option>Rusak ringan</option>
                    <option>Rusak berat</option>
                </select>
            </div>

            <!-- Button Simpan -->
            <button type="submit"
                    class="w-full py-3 bg-blue-600 text-white rounded-xl font-semibold hover:bg-blue-700 transition">
                Simpan Barang
            </button>

        </form>
    </div>
</div>

<!-- Feather Icons -->
<script src="https://unpkg.com/feather-icons"></script>
<script> feather.replace(); </script>

<style>
.fade-in {
    animation: fadeIn .5s ease-in-out;
}
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to   { opacity: 1; transform: translateY(0); }
}
</style>
@endsection
