<?php use App\Support\View; ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= View::e($title ?? 'Mini SPMS') ?></title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<header class="topbar">
  <h1>Mini SPMS</h1>
  <nav><a href="./">Home</a></nav>
</header>

<main>