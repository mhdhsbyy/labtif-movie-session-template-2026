
<?php

// Menghubungkan file database.php untuk menggunakan konfigurasi database.
require_once __DIR__ . "/../model/database.php";

// Membuat class Register untuk menangani proses registrasi pengguna.
class Register
{
    // Menyimpan koneksi database MySQL.
    public $mysqli;

    // Constructor yang dijalankan otomatis ketika objek Register dibuat.
    function __construct()
    {
        // Membuat koneksi ke database menggunakan konfigurasi yang tersedia.
        $this->mysqli = new mysqli(
            DB_HOST, // Alamat server database.
            DB_USER, // Username database.
            DB_PASS, // Password database.
            DB_NAME  // Nama database yang digunakan.
        );
    }

    // Method untuk menjalankan proses registrasi pengguna.
    function register()
    {
        // Mengambil data username dari form registrasi.
        $user = $_POST['username'];

        // Mengambil data password dari form registrasi.
        $pass = $_POST['password'];

        // Mengambil data nama pengguna dari form registrasi.
        $nama = $_POST['nama'];

        // Memeriksa apakah username, password, atau nama masih kosong.
        if (empty($user) || empty($pass) || empty($nama)) {

            // Menampilkan pesan jika ada data yang belum diisi.
            echo "<script>alert('Data tidak boleh kosong');</script>";

            // Menghentikan proses registrasi.
            return;
        }

        // Membuat query untuk memeriksa apakah username sudah terdaftar.
        $sql = "SELECT username FROM user WHERE username = ?";

        // Menyiapkan query agar parameter dapat diikat dengan aman.
        $query = $this->mysqli->prepare($sql);

        // Mengikat nilai username ke parameter query bertipe string.
        $query->bind_param("s", $user);

        // Menjalankan query untuk memeriksa username.
        $query->execute();

        // Mengambil hasil query pemeriksaan username.
        $result = $query->get_result();

        // Memeriksa apakah username sudah ditemukan di database.
        if ($result->num_rows > 0) {

            // Menampilkan pesan jika username sudah digunakan.
            echo "<script>alert('Username sudah tersedia');</script>";

        } else {

            // Mengenkripsi password menggunakan algoritma hashing bawaan PHP.
            $pass = password_hash($pass, PASSWORD_DEFAULT);

            // Membuat query untuk menyimpan data pengguna baru.
            $sql = "INSERT INTO user (username, password, nama)
                    VALUES (?, ?, ?)";

            // Menyiapkan query INSERT agar parameter dapat diikat.
            $query = $this->mysqli->prepare($sql);

            // Mengikat username, password hasil hashing, dan nama ke query.
            $query->bind_param("sss", $user, $pass, $nama);

            // Menjalankan query untuk menyimpan data pengguna.
            if ($query->execute()) {

                // Menampilkan pesan berhasil dan mengarahkan pengguna ke halaman login.
                echo "<script>
                alert('Register Berhasil');
                window.location.href = 'loginForm.php';
                </script>";

                // Menghentikan eksekusi setelah registrasi berhasil.
                exit;

            } else {

                // Menampilkan pesan jika penyimpanan data registrasi gagal.
                echo "<script>alert('Register gagal');</script>";
            }
        }
    }
}

?>
