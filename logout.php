<?php
session_start();

// Unset semua variabel session
session_unset();

// Hapus session
session_destroy();

// Redirect ke halaman login
header("Location: index.php");
exit();
