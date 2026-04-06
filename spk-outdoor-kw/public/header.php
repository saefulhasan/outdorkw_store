<?php
require_once __DIR__ . '/../config.php';
?><!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= APP_NAME ?></title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="topbar">
  <div class="container">
    <h1><?= APP_NAME ?></h1>
    <nav>
      <a href="index.php">Dashboard</a>
      <a href="criteria.php">Kriteria</a>
      <a href="alternatives.php">Alternatif</a>
      <a href="pairwise_criteria.php">AHP: Perbandingan Kriteria</a>
      <a href="pairwise_alternatives.php">AHP: Perbandingan Alternatif</a>
      <a href="renter_needs.php">Kebutuhan Penyewa → Bobot</a>
      <a href="compare.php">Bandingkan SAW &amp; AHP</a>
    </nav>
  </div>
</header>
<main class="container">
