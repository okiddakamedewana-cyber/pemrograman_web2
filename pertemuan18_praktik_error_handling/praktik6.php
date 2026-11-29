<?php
// Praktik 6: Memeriksa hasil upload file
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (isset($_FILES["file"]) && $_FILES["file"]["error"] === UPLOAD_ERR_OK) {
        echo "File berhasil diupload: " .
             htmlspecialchars(basename($_FILES["file"]["name"]));
    } elseif (isset($_FILES["file"]) && $_FILES["file"]["error"] === UPLOAD_ERR_INI_SIZE) {
        echo "Upload gagal: ukuran file melebihi upload_max_filesize.";
    } elseif (isset($_FILES["file"]) && $_FILES["file"]["error"] === UPLOAD_ERR_FORM_SIZE) {
        echo "Upload gagal: ukuran file melebihi batas form.";
    } else {
        echo "Upload gagal. Periksa file dan pengaturan PHP.";
    }
}
?>

<form method="POST" enctype="multipart/form-data">
    <label>Pilih file:</label>
    <input type="file" name="file" required>
    <button type="submit">Upload</button>
</form>
