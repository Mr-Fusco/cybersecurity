<?php if (!isset($pageTitle)) $pageTitle = "Cybersecurity"; ?>
<?php if (!isset($pageActive)) $pageActive = "home"; ?>
<!DOCTYPE html>
<html lang="it">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($pageTitle) ?> — CyberWatch</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
  <div class="container inner">
    <div class="logo">
      <div class="logo-icon">🛡</div>
      <h1>CyberWatch<span>Incidenti Informatici</span></h1>
    </div>
    <nav>
      <a href="index.php" <?= $pageActive==="home"?"class='active'":"" ?>>Home</a>
      <a href="ransomware.php" <?= $pageActive==="ransomware"?"class='active'":"" ?>>Ransomware</a>
      <a href="data-breach.php" <?= $pageActive==="breach"?"class='active'":"" ?>>Data Breach</a>
      <a href="infrastrutture-critiche.php" <?= $pageActive==="infra"?"class='active'":"" ?>>Infrastrutture</a>
    </nav>
  </div>
</header>

<main class="container">
