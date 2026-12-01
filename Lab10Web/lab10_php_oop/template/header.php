<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Aplikasi Modular PHP</title>
    <link rel="stylesheet" href="<?php echo e(asset('css/style.css')); ?>">
</head>
<body>
<header><h1>Aplikasi Modular PHP</h1><p>PHP OOP, class library, dan front controller</p></header>
<div class="layout">
<?php include __DIR__ . "/sidebar.php"; ?>
<main>
<?php echo tampilFlash(); ?>
