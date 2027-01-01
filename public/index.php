<?php
declare(strict_types=1);
require dirname(__DIR__) . '/config/bootstrap.php';
?><!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= htmlspecialchars($config['app']['name'] ?? 'YUMEX MIS Ticketing', ENT_QUOTES, 'UTF-8') ?></title>
<link rel="stylesheet" href="assets/app.css">
</head>
<body>
<main class="shell">
  <header><span class="brand">YUMEX</span><span class="subbrand">MIS TICKETING</span></header>
  <section class="welcome">
    <p class="eyebrow">NEW SYSTEM FOUNDATION</p>
    <h1>IT support, organized.</h1>
    <p>The new ticketing platform is being built with a fresh application and database.</p>
    <p class="notice">Initial development scaffold — authentication and ticket processing are not yet enabled.</p>
  </section>
</main>
</body>
</html>
