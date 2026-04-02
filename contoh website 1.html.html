<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

ob_start();
session_start();

// KONEKSI
$conn = mysqli_connect("localhost", "root", "", "db_jwp");

// CEK KONEKSI
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// HALAMAN
$page = $_GET['page'] ?? 'login';

// LOGIN
if (isset($_POST['login'])) {
    $user = $_POST['userid'];
    $pass = $_POST['passw'];
    $nama = $_POST['nama'];

    $q = mysqli_query($conn, "SELECT * FROM users WHERE userid='$user'");
    $d = mysqli_fetch_assoc($q);

    if ($d && $pass == $d['passw']) {
        $_SESSION['user'] = $user;
        $_SESSION['nama'] = $nama;

        header("Location: index.php?page=dashboard");
        exit;
    } else {
        header("Location: index.php");
        exit;
    }
}

// LOGOUT
if ($page == "logout") {
    session_destroy();
    header("Location: index.php");
    exit;
}

// PROTEKSI
if (!isset($_SESSION['user']) && $page != "login") {
    header("Location: index.php");
    exit;
}

// SIMPAN DATA
if (isset($_POST['simpan'])) {
    $nim       = $_POST['nim'];
    $nama      = $_POST['nama'];
    $tgl_lahir = $_POST['tgl_lahir'];
    $alamat    = $_POST['alamat'];
    $agama     = $_POST['agama'];
    $kelamin   = $_POST['kelamin'];
    $no_hp     = $_POST['no_hp'];
    $email     = $_POST['email'];
    $id_prodi  = $_POST['prodi']; // Pastikan ini id_prodi

    // Query diperbaiki agar sesuai jumlah kolom di tabel mahasiswa
    mysqli_query($conn, "INSERT INTO mahasiswa VALUES(
        '$nim','$nama','$tgl_lahir','$alamat','$agama','$kelamin','$no_hp','$email','$id_prodi'
    )");

    header("Location: index.php?page=mahasiswa");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Aplikasi Akademik</title>

<style>
body {
    font-family: Arial;
    background: #0f172a;
    margin: 0;
    color: white;
}

.navbar {
    background: #020617;
    padding: 15px;
    display: flex;
    justify-content: space-between;
}

.container {
    width: 90%;
    margin: auto;
}

.card {
    background: #1e293b;
    padding: 20px;
    margin-top: 20px;
    border-radius: 10px;
}

input, select {
    width: 100%;
    padding: 10px;
    margin: 8px 0;
    border: none;
    border-radius: 5px;
}

button {
    padding: 10px;
    border: none;
    background: #2563eb;
    color: white;
    border-radius: 5px;
    cursor: pointer;
}

table {
    width: 100%;
    margin-top: 10px;
    border-collapse: collapse;
}

th, td {
    padding: 10px;
    border-bottom: 1px solid #444;
    text-align: center;
}

th {
    background: #2563eb;
}
</style>
</head>

<body>

<div class="navbar">
    <div>Website Mahasiswa</div>
    <div><?= $_SESSION['nama'] ?? "" ?></div>
</div>

<div class="container">

<?php if ($page == "login") { ?>

<div class="card" style="max-width:400px; margin:auto;">
    <h2>Login</h2>
    <form method="POST">
        <input name="userid" placeholder="User ID" required>
        <input type="password" name="passw" placeholder="Password" required>
        <input name="nama" placeholder="Nama" required>
        <button name="login">Login</button>
    </form>
</div>

<?php } elseif ($page == "dashboard") { ?>

<div class="card">
    <h2>Data Mahasiswa</h2>
    <p>Selamat datang, <b><?= $_SESSION['nama'] ?></b></p>

    <a href="?page=mahasiswa"><button>Data Mahasiswa</button></a>
    <a href="?page=logout"><button style="background:red;">Logout</button></a>
</div>

<?php } elseif ($page == "mahasiswa") { ?>

<div class="card">
    <h3>Lengkapi Kolom Dibawah Ini!</h3>

    <form method="POST">
        <input name="nim" placeholder="NIM" required>
        <input name="nama" placeholder="Nama" required>
        <input name="tgl_lahir" placeholder="Tanggal Lahir" required>
        <input name="alamat" placeholder="Alamat" required>
        <input name="agama" placeholder="Agama" required>
        <input name="kelamin" placeholder="Kelamin" required>
        <input name="no_hp" placeholder="No Handphone" required>
        <input name="email" placeholder="Email" required>

        <select name="prodi" required>
            <option value="">Pilih Prodi</option>
            <?php
            $p = mysqli_query($conn, "SELECT * FROM prodi");
            while($pr = mysqli_fetch_array($p)){
                echo "<option value='$pr[id_prodi]'>$pr[nama_prodi]</option>";
            }
            ?>
        </select>
        <button name="simpan">Simpan</button>
    </form>
</div>

<div class="card">
    <h3>Data Mahasiswa</h3>

    <table>
        <tr>
            <th>NIM</th>
            <th>Nama</th>
            <th>Prodi</th>
            <th>Email</th>
        </tr>

        <?php
// Query ini sekarang aman karena nama kolom sudah sinkron dengan database
$query = "SELECT m.*, p.nama_prodi 
          FROM mahasiswa m
          INNER JOIN prodi p ON m.id_prodi = p.id_prodi";

$data = mysqli_query($conn, $query);

if (!$data) {
    echo "<tr><td colspan='4'>Error Database: " . mysqli_error($conn) . "</td></tr>";
} else {
    while ($d = mysqli_fetch_array($data)) {
        echo "<tr>
            <td>".$d['nim']."</td>
            <td>".$d['nama']."</td>
            <td>".$d['nama_prodi']."</td>
            <td>".$d['email']."</td>
        </tr>";
    }
}
?>
    </table>

    <br>
    <a href="?page=dashboard"><button>Kembali</button></a>
</div>

<?php } ?>

</div>
</body>
</html>