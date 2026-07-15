<?php

// Waktu Proses Logout Admin dan otomatis session habis dan redirect ke halaman login
require_once __DIR__ . '/../config.php';
session_destroy();
header('Location: ' . BASE_URL . 'admin/login.php');
exit;
