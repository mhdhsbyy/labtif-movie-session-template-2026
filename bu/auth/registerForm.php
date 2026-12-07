

<?php

// Menghubungkan file Register.php yang berisi class Register.
require_once "Register.php";

// Memeriksa apakah halaman menerima data menggunakan metode POST.
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Membuat objek dari class Register.
    $reg = new Register();

    // Memanggil method register() untuk memproses data registrasi.
    $reg->register();
}

?>


<?php

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register - Labtif Movie</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            color: #333;
            margin: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .container {
            width: 100%;
            max-width: 450px;
            background-color: white;
            border: 1px solid #e5e5e5;
            border-radius: 8px;
            padding: 30px;
        }

        h1 {
            margin-top: 0;
            margin-bottom: 10px;
            font-size: 28px;
        }

        .subtitle {
            color: #777;
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        input {
            width: 100%;
            padding: 11px 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
            font-family: Arial, sans-serif;
        }

        input:focus {
            outline: none;
            border-color: #777;
        }

        button {
            width: 100%;
            padding: 11px;
            background-color: #333;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 14px;
            cursor: pointer;
        }

        button:hover {
            background-color: #555;
        }

        .link {
            text-align: center;
            font-size: 14px;
            color: #777;
            margin-top: 25px;
            margin-bottom: 0;
        }

        .link a {
            color: #333;
            text-decoration: none;
            font-weight: 600;
        }

        .link a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

    <div class="container">

        <h1>Register</h1>

        <p class="subtitle">
            Buat akun baru untuk mengakses Labtif Movie.
        </p>

        <form action="" method="post">

            <div class="form-group">
                <label for="nama">Nama</label>
                <input type="text" id="nama" name="nama"
                    placeholder="Masukkan nama lengkap" required>
            </div>

            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username"
                    placeholder="Masukkan username" required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password"
                    placeholder="Masukkan password" required>
            </div>

            <button type="submit" name="register">
                Register
            </button>

        </form>

        <p class="link">
            Sudah punya akun? <a href="loginForm.php">Login</a>
        </p>

    </div>

</body>

</html>
