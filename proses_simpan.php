<?php
// 1. Panggil jembatan koneksinya
include 'koneksi.php';

// 2. Tangkap data yang dikirim dari formulir HTML
// Kata di dalam kotak ['...'] harus sama persis dengan atribut "name" di HTML
$nim       = $_POST['nim'];
$nama      = $_POST['nama'];
$tgl_lahir   = $_POST['tgl_lahir'];
$alamat = $_POST['alamat'];
$agama      = $_POST['agama'];
$kelamin   = $_POST['kelamin'];
$no_hp     = $_POST['no_hp'];
$email    = $_POST['email'];
$id_prodi    = $_POST['id_prodi'];

// 3. Buat perintah SQL untuk memasukkan data ke tabel (laci)
$query = "INSERT INTO tb_pendaftar (nama, email, instansi, pendidikan, nilai, kategori, alasan) 
          VALUES ('$nim', '$nama', '$tgl_lahir', '$alamat', '$agama', '$kelamin', '$no_hp', 'email', 'idprodi')";

// 4. Jalankan perintahnya!
$simpan = mysqli_query($koneksi, $query);

// 5. Beri tahu pengguna apakah berhasil atau gagal
if ($simpan) {
    echo "<script>
            alert('Mantap! Data Berhasil Disimpan ke Database!');
            window.location.href='index.php'; // Kembali ke halaman awal
          </script>";
} else {
    echo "Gagal menyimpan data: " . mysqli_error($koneksi);
}
?>