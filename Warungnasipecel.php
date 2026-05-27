
<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "warung_pecel";
$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
die("Koneksi gagal: " . mysqli_connect_error());
}

if (isset($_POST['simpan'])) {
$nama = $_POST['nama'];
$alamat = $_POST['alamat'];
$maps = $_POST['maps'];
$menu = $_POST['menu'];
$jam = $_POST['jam'];


mysqli_query($conn, "INSERT INTO warung VALUES(NULL,'$nama','$alamat','$maps','$menu','$jam')");
header("Location: index.php");
}

if (isset($_GET['hapus'])) {
mysqli_query($conn, "DELETE FROM warung WHERE id='$_GET[hapus]'");
header("Location: index.php");
}
?>

<?php
if (isset($_GET['hapus'])) {
mysqli_query($conn, "DELETE FROM warung WHERE id='$_GET[hapus]'");
header("Location: index.php");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Warung Nasi Pecel</title>
<style>
body { font-family: Arial; background: #91ca8fff;; }
h2 { text-align:center; }
form { width:50%; margin:auto; background: #bfe7cbff;; padding:20px; border-radius:5px; }
input, textarea { width:100%; margin:5px 0; padding:8px; }
button { padding:8px 15px; background: #a5ddb8ff;; color: #020303ff;; border:none; }
table { width:90%; margin:20px auto; border-collapse:collapse; background: #68cf96ff;; }
th, td { border:1px solid #ddd; padding:8px; }
th { background: #1bbb36ff;; color:white; }
a { text-decoration:none; color:red; }
</style>
</head>
<body>


<h2>Warung Nasi Pecel</h2>


<form method="post">
<label>Nama Warung</label>
<input type="text" name="nama" required>


<label>Alamat Warung</label>
<textarea name="alamat" required></textarea>


<label>Google Maps (Embed URL)</label>
<input type="text" name="maps" placeholder="https://www.google.com/maps/embed?..." required>


<label>Menu Hari Ini</label>
<input type="text" name="menu" required>


<label>Jam Buka</label>
<input type="text" name="jam" placeholder="06.00 - 14.00" required>


<button type="submit" name="simpan">Simpan</button>
</form>


<table>
<tr>
<th>No</th>
<th>Nama Warung</th>
<th>Alamat</th>
<th>Menu</th>
<th>Jam Buka</th>
<th>Maps</th>
<th>Aksi</th>
</tr>
<?php
$no = 1;
$data = mysqli_query($conn, "SELECT * FROM warung");
while ($d = mysqli_fetch_array($data)) {
?>
<tr>
<td><?= $no++ ?></td>
<td><?= $d['nama'] ?></td>
<td><?= $d['alamat'] ?></td>
<td><?= $d['menu'] ?></td>
<td><?= $d['jam'] ?></td>
<td>
<iframe src="<?= $d['maps'] ?>" width="200" height="150" style="border:0;" allowfullscreen loading="lazy"></iframe>
</td>
<td>
<a href="?hapus=<?= $d['id'] ?>" onclick="return confirm('Hapus data?')">Hapus</a>
</td>
</tr>
<?php } ?>
</table>


</body>
</html>