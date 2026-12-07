
<?php

require_once __DIR__ . "/../controller/movie.php";
$movie = new Movie();
$id = isset($_GET['id']) ? $_GET['id'] : null;
$isEdit = !empty($id);
$film = null;
if ($isEdit) {
    $result = $movie->getMovieById($id);
    $film = $result[0];
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $isEdit ? 'Edit Film' : 'Tambah Film' ?> - Labtif Movie</title>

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
            max-width: 650px;
            margin: auto;
            background-color: white;
            padding: 30px;
            border: 1px solid #e5e5e5;
            border-radius: 8px;
        }

        h1 {
            margin-top: 0;
            font-size: 26px;
        }

        .subtitle {
            color: #777;
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: bold;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 11px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-family: Arial, sans-serif;
            font-size: 14px;
        }

        input:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: #888;
        }

        textarea {
            resize: vertical;
            min-height: 120px;
        }

        .button-group {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }

        button,
        .kembali {
            padding: 10px 16px;
            border: none;
            border-radius: 5px;
            font-size: 14px;
            cursor: pointer;
            text-decoration: none;
        }

        .simpan {
            background-color: #333;
            color: white;
        }

        .simpan:hover {
            background-color: #555;
        }

        .kembali {
            background-color: #eee;
            color: #333;
        }

        .kembali:hover {
            background-color: #ddd;
        }

        .poster-preview {
            width: 130px;
            margin-bottom: 10px;
            border-radius: 5px;
        }
    </style>
</head>

<body>

    <div class="container">

        <h1><?= $isEdit ? 'Edit Film' : 'Tambah Film' ?></h1>

        <p class="subtitle">
            <?= $isEdit
                ? 'Perbarui informasi film yang sudah tersedia di koleksi Labtif Movie.'
                : 'Masukkan informasi film baru untuk menambahkan film ke koleksi Labtif Movie.' ?>
        </p>

        <form method="post" enctype="multipart/form-data">

            <div class="form-group">
                <label for="title">Judul Film</label>
                <input type="text" id="title" name="title"
                    placeholder="Masukkan judul film"
                    value="<?= htmlspecialchars($film['title'] ?? '') ?>" required>
            </div>

            <div class="form-group">
                <label for="genre">Genre</label>
                <input type="text" id="genre" name="genre"
                    placeholder="Masukkan genre film"
                    value="<?= htmlspecialchars($film['genre'] ?? '') ?>" required>
            </div>

            <div class="form-group">
                <label for="description">Deskripsi</label>
                <textarea id="description" name="description"
                    placeholder="Masukkan deskripsi film"
                required><?= htmlspecialchars($film['description'] ?? '') ?></textarea>
            </div>

            <div class="form-group">
                <label for="cover">Poster Film</label>

            <?php if ($isEdit): ?>
                <?php
                ?>
                <p>Poster saat ini:</p>
                <img src="../images/<?= htmlspecialchars($film['cover']) ?>"
                    alt="Poster film"
                    class="poster-preview">

                <p class="subtitle">Kosongkan jika tidak ingin mengganti poster.</p>
            <?php endif; ?>

                <input type="file" id="cover" name="cover"
                    accept="image/*" <?= $isEdit ? '' : 'required' ?>>
            </div>

            <div class="button-group">
                <button type="submit"
                    name="<?= $isEdit ? 'update' : 'submit' ?>"
                    class="simpan">
                    <?= $isEdit ? 'Update Film' : 'Simpan Film' ?>
                </button>

                <a href="../index.php" class="kembali">Kembali</a>
            </div>

        </form>

        <?php
        $movie = new Movie();

        if (isset($_POST['submit'])) {
            $title = $_POST['title'];
            $genre = $_POST['genre'];
            $description = $_POST['description'];
            $cover = $_FILES['cover']['name'];
            $path = "../images/" . basename($cover);
            move_uploaded_file($_FILES['cover']['tmp_name'], $path);
            $data = [
                'title' => $title,
                'genre' => $genre,
                'description' => $description,
                'cover' => $cover
            ];

            if ($movie->addMovie($data)) {
                echo "<script>alert('Data berhasil disimpan'); window.location.href='../index.php';</script>";
            }
        }
        if (isset($_POST['update'])) {
            $title = $_POST['title'];
            $genre = $_POST['genre'];
            $description = $_POST['description'];
            $cover = $film['cover'];
            if (!empty($_FILES['cover']['name'])) {
                $cover = $_FILES['cover']['name'];
                $path = "../images/" . basename($cover);
                move_uploaded_file($_FILES['cover']['tmp_name'], $path);
            }
            $data = [
                'title' => $title,
                'genre' => $genre,
                'description' => $description,
                'cover' => $cover
            ];
            if ($movie->updateMovie($id, $data)) {
                echo "<script>alert('Data berhasil diperbarui'); window.location.href='../index.php';</script>";
            }
        }
        ?>

    </div>

</body>

</html>
