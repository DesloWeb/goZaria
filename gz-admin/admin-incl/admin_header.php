<?php
// admin_header.php - include on top of admin pages
if (session_status() === PHP_SESSION_NONE) session_start();
require_once '../admin-contrl/db.php'; // adapt to your path
require_once '../admin-contrl/csrf.php';
$CSRF_TOKEN = generate_csrf_token();
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>goZaria Admin</title>
<link rel="stylesheet" href="admin_style.css">
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
<div class="admin-container">
<?php include 'sidebar.php'; ?>
<main class="admin-main">