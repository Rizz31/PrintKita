<?php
/**
 * admin/logout.php
 * Hancurkan session dan redirect ke halaman login
 */
require_once __DIR__ . '/../config.php';
session_destroy();
header('Location: /admin/login.php');
exit;
