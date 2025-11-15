<!DOCTYPE html>
<html>
<head>
    <title>Inventaris Pendakian</title>
    <style>
        body { font-family:'Poppins',sans-serif; background:#f5f5f5; margin:0; padding:0; }
        .container { width:90%; max-width:1000px; margin:50px auto; padding:30px; background:#fff; border-radius:12px; box-shadow:0 5px 20px rgba(0,0,0,0.1); }

        h2 { text-align:center; font-size:36px; margin-bottom:20px; }

        form { margin-bottom:20px; }
        input, select { width:100%; padding:10px; margin:6px 0 12px 0; border-radius:8px; border:1px solid #ccc; }

        .btn { padding:10px 20px; border:none; border-radius:8px; cursor:pointer; color:white; font-weight:600; text-decoration:none; }
        .btn-primary { background:#007bff; }
        .btn-warning { background:#ffc107; color:#333; }
        .btn-danger { background:#dc3545; }
        .btn-primary:hover, .btn-warning:hover, .btn-danger:hover { transform: translateY(-5px); transition:0.3s; }

        /* Kotak info floating dengan animasi hover */
        .info-boxes { display:flex; justify-content:space-between; margin-bottom:20px; }
        .info-box {
            flex:1; margin:0 10px; padding:20px; background:#007bff; color:white; text-align:center; border-radius:12px;
            transition: transform 0.3s ease, box-shadow 0.3s ease, background 0.3s ease;
        }
        .info-box:hover {
            transform: translateY(-10px) scale(1.05);
            box-shadow: 0 15px 30px rgba(0,0,0,0.25);
            background: linear-gradient(135deg, #00c6ff, #0072ff);
        }
        .info-box h3 { margin:0; font-size:18px; }
        .info-box p { margin:10px 0 0; font-size:22px; font-weight:700; }

        table { width:100%; border-collapse:collapse; margin-top:15px; }
        th,td { padding:12px; border-bottom:1px solid #ccc; text-align:left; }
        th { background:#007bff; color:white; }
        tr:hover { background:#f2f2f2; }
    </style>
</head>
<body>
<div class="container">
<h2>Inventaris Pendakian</h2>

<!-- FORM TAMBAH BARANG -->
<form method="POST" action="{{ route('barang.store') }}">
    @csrf
    <input type="text" name="nama" placeholder="Nama Barang" required>
    <input type="number" name="jumlah" placeholder="Jumlah Barang" required>
    <select name="kategori" required>
        <option value="">--Pilih Kategori--</option>
        <option value="Alat Pendakian">Alat Pendakian</option>
        <option value="Makanan & Minuman">Makanan & Minuman</option>
        <option value="Pakaian">Pakaian</option>
        <option value="Lainnya">Lainnya</option>
    </select>
    <select name="kondisi" required>
        <option value="">--Pilih Kondisi--</option>
        <option value="Baru">Baru</option>
        <option value="Baik">Baik</option>
        <option value="Rusak Ringan">Rusak Ringan</option>
        <option value="Rusak Berat">Rusak Berat</option>
    </select>
    <button type="submit" class="btn btn-primary">Tambah Barang</button>
</form>

<!-- KOTAK INFO FLOATING -->
<div class="info-boxes">
    <div class="info-box">
        <h3>Kategori</h3>
        <p>{{ $categories }}</p>
    </div>
    <div class="info-box">
        <h3>Total Barang</h3>
        <p>{{ $totalQty }}</p>
    </div>
    <div class="info-box">
        <h3>Kondisi</h3>
        <p>{{ $conditions }}</p>
    </div>
</div>

<!-- TABEL DATA BARANG -->
<table>
    <tr>
        <th>No</th>
        <th>Nama Barang</th>
        <th>Kategori</th>
        <th>Kondisi</th>
        <th>Jumlah</th>
        <th>Aksi</th>
    </tr>
    @php $no = 1; @endphp
    @foreach($barang as $b)
    <tr>
        <td>{{ $no++ }}</td>
        <td>{{ $b->nama }}</td>
        <td>{{ $b->kategori }}</td>
        <td>{{ $b->kondisi }}</td>
        <td>{{ $b->jumlah }}</td>
        <td>
            <a href="{{ route('barang.edit', $b->id) }}" class="btn btn-warning">Edit</a>
            <form action="{{ route('barang.destroy', $b->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Hapus</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>

</div>
</body>
</html>
