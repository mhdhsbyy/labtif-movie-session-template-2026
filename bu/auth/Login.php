<?php

// Memanggil file database.php untuk menggunakan konfigurasi database
require_once __DIR__ . "/../model/database.php";

// Membuat class Login untuk menangani proses login pengguna
class Login
{
    // Menyimpan objek koneksi database
    public $mysqli;

    // Constructor dijalankan otomatis saat objek Login dibuat
    function __construct()
    {
        // Memeriksa apakah session belum dimulai
        if (session_status() === PHP_SESSION_NONE) {

            // Memulai session agar dapat menyimpan data login pengguna
            session_start();
        }

        // Membuat koneksi ke database menggunakan konfigurasi yang tersedia
        $this->mysqli = new mysqli(
            DB_HOST, // Alamat host database
            DB_USER, // Username database
            DB_PASS, // Password database
            DB_NAME  // Nama database
        );

        // Memanggil method check_login() untuk memeriksa proses login
        $this->check_login();
    }

    // Method untuk memeriksa dan memproses login pengguna
    function check_login()
    {
        // Memeriksa apakah tombol login telah ditekan
        if (isset($_POST['login'])) {

            // Mengambil username yang dikirim melalui form login
            $user = $_POST['username'];

            // Mengambil password yang dikirim melalui form login
            $pass = $_POST['password'];

            // Memeriksa apakah username atau password kosong
            if (empty($user) || empty($pass)) {

                // Menampilkan pesan jika username atau password belum diisi
                echo "<script>alert('Username atau password tidak boleh kosong');</script>";

                // Menghentikan proses login jika data kosong
                return;
            }

            // Membuat query untuk mencari username dan password pada tabel user
            // Tanda ? digunakan sebagai parameter untuk mencegah SQL Injection
            $sql = "SELECT username, password FROM user WHERE username = ?";

            // Menyiapkan query SQL sebelum dijalankan
            $query = $this->mysqli->prepare($sql);

            // Mengikat nilai username ke parameter query dengan tipe data string
            $query->bind_param("s", $user);

            // Menjalankan query untuk mencari data pengguna
            $query->execute();

            // Mengambil hasil query yang telah dijalankan
            $result = $query->get_result();

            // Memeriksa apakah terdapat tepat satu data pengguna yang ditemukan
            if ($result->num_rows == 1) {

                // Mengambil data pengguna dari hasil query dalam bentuk array asosiatif
                $row = $result->fetch_assoc();

                // Memeriksa apakah password yang dimasukkan sesuai dengan password hash di database
                if (password_verify($pass, $row['password'])) {

                    // Membuat ulang session ID untuk meningkatkan keamanan session setelah login
                    session_regenerate_id(true);

                    // Menyimpan username pengguna ke dalam session
                    $_SESSION['username'] = $user;

                    // Menampilkan pesan login berhasil dan mengarahkan pengguna ke halaman utama
                    echo "<script>
                        alert('Login Berhasil');
                        window.location.href = '../index.php';
                        </script>";

                    // Menghentikan proses PHP setelah login berhasil
                    exit;
                } else {

                    // Menampilkan pesan jika password yang dimasukkan salah
                    echo "<script>alert('Username atau password salah');</script>";
                }
            } else {

                // Menampilkan pesan jika username tidak ditemukan di database
                echo "<script>alert('Username tidak terdaftar');</script>";
            }
        }
    }
}

?>