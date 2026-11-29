PRAKTIK ERROR HANDLING PHP - PERTEMUAN 18

ISI FOLDER
- praktik1.php : memperbaiki struktur IF ELSE dan tanda titik koma.
- function.php : fungsi jumlah($a, $b).
- praktik2.php : mengatasi undefined function dengan include.
- praktik3.php : memperbaiki kurung kurawal yang kurang.
- praktik4.php : menangani undefined variable dan undefined index menggunakan isset().
- praktik5.php : contoh script yang berjalan selama 5 detik.
- praktik6.php : memeriksa error saat upload file.

CARA MENJALANKAN
1. Ekstrak folder praktik_error_handling ke C:\xampp\htdocs\
2. Buka XAMPP, lalu jalankan Apache.
3. Buka browser dan akses:
   http://localhost/praktik_error_handling/praktik1.php
   http://localhost/praktik_error_handling/praktik2.php
   http://localhost/praktik_error_handling/praktik3.php
   http://localhost/praktik_error_handling/praktik4.php
   http://localhost/praktik_error_handling/praktik5.php
   http://localhost/praktik_error_handling/praktik6.php

CATATAN PENGATURAN PHP.INI
Untuk praktik batas waktu eksekusi (materi PPT):
- Buka XAMPP > Apache > Config > PHP (php.ini)
- Cari max_execution_time dan sesuaikan, misalnya:
  max_execution_time = 60
- Simpan, lalu restart Apache.

Untuk praktik batas upload (materi PPT):
- Cari dan sesuaikan:
  upload_max_filesize = 80M
  post_max_size = 80M
- Simpan, lalu restart Apache.

Catatan:
- Praktik 5 menggunakan sleep(5) untuk simulasi proses selama 5 detik.
- Untuk menguji batas upload, pilih file yang ukurannya melebihi batas konfigurasi.
- Jangan menaikkan batas upload atau waktu eksekusi terlalu tinggi pada server produksi.
