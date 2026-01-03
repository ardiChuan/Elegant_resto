<?php
/**
 * Admin Logout
 * File: admin/logout.php
 */

require_once __DIR__ . '/../config/constants.php';

// Hapus semua session
session_destroy();

// Redirect ke halaman login
redirect('login.php');
?>