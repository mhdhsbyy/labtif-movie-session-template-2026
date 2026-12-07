<?php
require_once __DIR__ . "/../controller/movie.php";
$movie = new Movie();

if (isset($_POST['id'])) {
    $id = $_POST['id'];
    $movie->deleteMovie($id);
    echo "<script>
        alert('Data film berhasil dihapus');
        window.location.href='../index.php';
    </script>";

} else {
    echo "<script>
        alert('ID film tidak ditemukan');
        window.location.href='../index.php';
    </script>";
}
?>