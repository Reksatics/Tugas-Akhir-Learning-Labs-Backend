<?php  
$conn = new mysqli("localhost", "root", "", "inventaris_db");
if ($conn->connect_error) { die("Koneksi gagal: " . $conn->connect_error); }

// Tambah Barang
if (isset($_POST['tambah'])) {
    $nama = $_POST['nama'];
    $jumlah = $_POST['jumlah'];
    $kategori = $_POST['kategori'];
    $kondisi = $_POST['kondisi'];
    $conn->query("INSERT INTO barang (nama, jumlah, kategori, kondisi) VALUES ('$nama', '$jumlah', '$kategori', '$kondisi')");
    header("Location: /"); exit;
}

// Update Barang
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $jumlah = $_POST['jumlah'];
    $kategori = $_POST['kategori'];
    $kondisi = $_POST['kondisi'];
    $conn->query("UPDATE barang SET nama='$nama', jumlah='$jumlah', kategori='$kategori', kondisi='$kondisi' WHERE id=$id");
    header("Location: /"); exit;
}

// Hapus Barang
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $conn->query("DELETE FROM barang WHERE id=$id");
    header("Location: /"); exit;
}

// Ambil data
$data = $conn->query("SELECT * FROM barang");

// Hitung total, kategori, kondisi
$totalQty = 0; $categories = array(); $conditions = array(); $items = array();
while($row = $data->fetch_assoc()) {
    $totalQty += $row['jumlah']; $items[] = $row;

    if (isset($categories[$row['kategori']])) { $categories[$row['kategori']] += 1; } 
    else { $categories[$row['kategori']] = 1; }

    if (isset($conditions[$row['kondisi']])) { $conditions[$row['kondisi']] += 1; } 
    else { $conditions[$row['kondisi']] = 1; }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Inventaris Pendakian</title>
<style>
body { margin:0; padding:0; font-family:'Poppins',sans-serif; background:#f5f5f5; color:#333; }
.container { width:90%; max-width:1000px; margin:50px auto; padding:30px; background:#fff; border-radius:12px; box-shadow:0 5px 20px rgba(0,0,0,0.1); animation:fadeIn 1s ease forwards; }
h2 { text-align:center; font-size:36px; font-weight:700; margin-bottom:20px; }

/* Animasi fadeIn */
@keyframes fadeIn {
  0% { opacity:0; transform:translateY(20px); }
  100% { opacity:1; transform:translateY(0); }
}

/* Info Boxes */
.info-boxes { display:flex; justify-content:space-between; margin-bottom:20px; }
.info-box { flex:1; padding:20px; margin:0 10px; background:#007bff; color:white; border-radius:12px; text-align:center; box-shadow:0 10px 20px rgba(0,0,0,0.15); transition: transform 0.3s ease, box-shadow 0.3s ease; }
.info-box:hover { transform: translateY(-8px); box-shadow:0 20px 30px rgba(0,0,0,0.25); }

.info-box h3 { margin:0; font-size:18px; font-weight:500; }
.info-box p { margin:10px 0 0; font-size:22px; font-weight:700; }

/* Form */
form { margin-bottom:20px; }
input[type=text], input[type=number], select { width:100%; padding:10px; margin-top:6px; margin-bottom:12px; border-radius:8px; border:1px solid #ccc; font-weight:500; }
input:focus, select:focus { border-color:#007bff; outline:none; }

/* Buttons */
.btn { padding:10px 20px; border-radius:8px; font-weight:600; border:none; cursor:pointer; color:#fff; transition: all 0.3s ease; text-decoration:none; display:inline-block; }
.btn-primary { background-color:#007bff; }
.btn-warning { background-color:#ffc107; color:#333; }
.btn-danger { background-color:#dc3545; }
.btn:hover { transform:translateY(-5px); box-shadow:0 8px 15px rgba(0,0,0,0.3); }

/* Table */
table { width:100%; border-collapse:collapse; margin-top:15px; border-radius:8px; overflow:hidden; background:#fafafa; animation:fadeIn 1s ease forwards; }
th,td { padding:12px; font-size:15px; text-align:left; }
th { background:#007bff; color:white; }
tr:nth-child(even){background:#f2f2f2;}
tr:hover{background:#e9ecef;}
</style>
</head>
<body>

<div class="container">
<h2>Inventaris Pendakian</h2>

<!-- Info Boxes -->
<div class="info-boxes">
    <div class="info-box"><h3>Kategori</h3><p><?= count($categories) ?></p></div>
    <div class="info-box"><h3>Total Barang</h3><p><?= $totalQty ?></p></div>
    <div class="info-box"><h3>Kondisi</h3><p><?= count($conditions) ?></p></div>
</div>

<!-- Form -->
<form method="POST">
<label>Nama Barang:</label>
<input type="text" name="nama" required>
<label>Jumlah:</label>
<input type="number" name="jumlah" required>
<label>Kategori:</label>
<select name="kategori" required>
<option value="">--Pilih Kategori--</option>
<option value="Alat Pendakian">Alat Pendakian</option>
<option value="Makanan & Minuman">Makanan & Minuman</option>
<option value="Pakaian">Pakaian</option>
<option value="Lainnya">Lainnya</option>
</select>
<label>Kondisi:</label>
<select name="kondisi" required>
<option value="">--Pilih Kondisi--</option>
<option value="Baru">Baru</option>
<option value="Baik">Baik</option>
<option value="Rusak Ringan">Rusak Ringan</option>
<option value="Rusak Berat">Rusak Berat</option>
</select>
<button class="btn btn-primary" name="tambah">Tambah Barang</button>
</form>

<!-- Tabel -->
<table>
<tr><th>No</th><th>Nama Barang</th><th>Kategori</th><th>Kondisi</th><th>Jumlah</th><th>Aksi</th></tr>
<?php $no=1; foreach($items as $row): ?>
<tr>
<td><?= $no++ ?></td>
<td><?= $row['nama'] ?></td>
<td><?= $row['kategori'] ?></td>
<td><?= $row['kondisi'] ?></td>
<td><?= $row['jumlah'] ?></td>
<td>
<button class="btn btn-warning" name="edit">Edit</button>
<a class="btn btn-danger" href="?hapus=<?= $row['id'] ?>">Hapus</a>
</td>
</tr>
<?php endforeach; ?>
</table>
</div>

</body>
</html>
