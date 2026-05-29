<?php
// Sederhanakan root website agar InfinityFree menampilkan halaman publik,
// bukan Laravel admin. Halaman utama akan diarahkan ke index.html.
header('Location: index.html');
exit;
