<?php
session_start();
include '../koneksi/koneksi.php';

$username = mysqli_real_escape_string($koneksi, $_POST['username']);
$password = mysqli_real_escape_string($koneksi, $_POST['password']);

$query = mysqli_query($koneksi,
    "SELECT * FROM petugas WHERE username='$username' AND password='$password'"
);

if(mysqli_num_rows($query) > 0){

    $data = mysqli_fetch_assoc($query);

    $_SESSION['id_petugas'] = $data['id_petugas'];
    $_SESSION['username']   = $data['username'];
    $_SESSION['nama']       = $data['nama_petugas'];
    $_SESSION['level']      = $data['level'];

    if($data['level'] == 'admin'){
        header("Location: ../admin/index.php");
        exit();
    }

    if($data['level'] == 'petugas'){
        header("Location: ../petugas/index.php");
        exit();
    }

}else{
    echo "
    <script>
        alert('Username atau Password Salah!');
        window.location='index.php';
    </script>";
}
?>