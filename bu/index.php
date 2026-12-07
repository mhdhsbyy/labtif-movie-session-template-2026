<?php

require_once "auth/Session.php";

// Membuat objek Session untuk memeriksa login
$session = new Session();

?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Data Film - Labtif Movie</title>

  <style>
    * {
      box-sizing: border-box;
    }

    body {
      font-family: Arial, sans-serif;
      background-color: #f5f5f5;
      color: #333;
      margin: 0;
      padding: 40px 20px;
    }

    .container {
      max-width: 1100px;
      margin: auto;
    }

    .header {
      margin-bottom: 25px;
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      gap: 20px;
    }

    .header-content {
      flex: 1;
    }

    .judul-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 20px;
    }

    h1 {
      margin-top: 0;
      margin-bottom: 10px;
      font-size: 28px;
    }

    .welcome {
      color: #333;
      font-size: 16px;
      font-weight: 600;
      margin-bottom: 15px;
    }

    .header p {
      color: #777;
      font-size: 14px;
      line-height: 1.6;
    }

    .form-logout {
      margin: 0;
      display: block;
    }

    .logout {
      background-color: #fce8e8;
      color: #c0392b;
      padding: 10px 15px;
      border: none;
      border-radius: 5px;
      font-size: 14px;
      cursor: pointer;
    }

    .logout:hover {
      background-color: #f5d5d5;
    }

    .tambah {
      display: inline-block;
      background-color: #333;
      color: white;
      text-decoration: none;
      padding: 10px 15px;
      border-radius: 5px;
      font-size: 14px;
      margin-top: 10px;
    }

    .tambah:hover {
      background-color: #555;
    }

    .table-container {
      background-color: white;
      border: 1px solid #e5e5e5;
      border-radius: 8px;
      overflow-x: auto;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      min-width: 750px;
    }

    th {
      background-color: #f0f0f0;
      font-size: 14px;
      font-weight: 600;
      color: #444;
    }

    th,
    td {
      padding: 14px;
      border-bottom: 1px solid #eee;
      text-align: center;
    }

    td {
      font-size: 14px;
    }

    tr:last-child td {
      border-bottom: none;
    }

    img {
      width: 65px;
      border-radius: 4px;
    }

    .deskripsi {
      text-align: left;
      line-height: 1.5;
      max-width: 300px;
    }

    .aksi {
      white-space: nowrap;
    }

    button {
      padding: 7px 11px;
      border: none;
      border-radius: 4px;
      font-size: 13px;
      cursor: pointer;
    }

    .edit {
      background-color: #eee;
      color: #333;
    }

    .edit:hover {
      background-color: #ddd;
    }

    .hapus {
      background-color: #fce8e8;
      color: #c0392b;
    }

    .hapus:hover {
      background-color: #f5d5d5;
    }

    .aksi form {
      display: inline;
    }

    @media (max-width: 600px) {
      .judul-header {
        align-items: flex-start;
      }

      h1 {
        font-size: 23px;
      }

      .logout {
        white-space: nowrap;
      }
    }
  </style>
</head>

<body>

  <div class="container">

    <div class="header">

      <div class="header-content">

        <!-- Ucapan Selamat Datang -->
        <div class="welcome">
          Selamat Datang, <?= htmlspecialchars($session->login_user) ?>!
        </div>

        <div class="judul-header">

          <h1>Data Film Labtif Movie</h1>

          <!-- Tombol Logout -->
          <form method="post" class="form-logout" onsubmit="return confirm('ya keluar')">
            <button type="submit" name="logout" class="logout">
              Logout
            </button>
          </form>

        </div>

        <p>
          Kelola koleksi film Labtif Movie di sini.
          Tambahkan film baru, ubah informasinya,
          atau hapus film yang sudah tidak ditayangkan.
        </p>

        <a href="crud/form.php" class="tambah">+ Tambah Film</a>

      </div>

    </div>

    <div class="table-container">

      <table>

        <thead>
          <tr>
            <th>No</th>
            <th>Gambar</th>
            <th>Judul</th>
            <th>Genre</th>
            <th>Deskripsi</th>
            <th>Aksi</th>
          </tr>
        </thead>

        <tbody>

          <?php
          require_once "controller/movie.php";

          $movie = new Movie();

          $datas = $movie->getAllMovies();

          $i = 1;

          foreach ($datas as $data) {
          ?>

            <tr>

              <td>
                <?= $i++ ?>
              </td>

              <td>
                <img src="images/<?= htmlspecialchars($data['cover']) ?>" alt="Poster Film">
              </td>

              <td>
                <?= htmlspecialchars($data['title']) ?>
              </td>

              <td>
                <?= htmlspecialchars($data['genre']) ?>
              </td>

              <td class="deskripsi">
                <?= htmlspecialchars($data['description']) ?>
              </td>

              <td class="aksi">

                <a href="crud/form.php?id=<?= $data['id'] ?>">
                  <button type="button" class="edit">
                    Edit
                  </button>
                </a>

                <form action="crud/delete.php" method="post"
                  onsubmit="return confirm('Yakin ingin menghapus film ini?')">

                  <input type="hidden" name="id" value="<?= $data['id'] ?>">

                  <button type="submit" class="hapus">
                    Hapus
                  </button>

                </form>

              </td>

            </tr>

          <?php
          }
          ?>

        </tbody>

      </table>

    </div>

  </div>

</body>

</html>