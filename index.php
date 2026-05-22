<?php $pageTitle = "Home"; $pageActive = "home"; include 'header.php'; ?>

<section class="hero">
  <span class="hero-badge">⚡ Panoramica Minacce 2026</span>
  <h2>Principali Incidenti di<br><em>Cybersecurity</em></h2>
  <p>Esplora tre tipologie di attacchi informatici che hanno colpito organizzazioni pubbliche e private in tutto il mondo.</p>

  <div class="hero-stats">
    <div class="stat">
      <span class="stat-num">+38%</span>
      <span class="stat-label">Attacchi 2025</span>
    </div>
    <div class="stat">
      <span class="stat-num">4.8M</span>
      <span class="stat-label">Costo medio breach</span>
    </div>
    <div class="stat">
      <span class="stat-num">277d</span>
      <span class="stat-label">Tempo rilevamento</span>
    </div>
  </div>
</section>

<p class="section-title">Tipologie di attacco</p>

<section class="cards">
  <a class="card" href="ransomware.php" data-type="ransomware">
    <div class="card-icon">🔒</div>
    <h3>Attacco Ransomware</h3>
    <p>Cifra i file di un'organizzazione e richiede un riscatto. Ospedali e pubblica amministrazione sono i bersagli più colpiti.</p>
    <div class="card-arrow">→</div>
  </a>

  <a class="card" href="data-breach.php" data-type="breach">
    <div class="card-icon">⚠️</div>
    <h3>Violazione di Dati</h3>
    <p>Esposizione o furto di informazioni sensibili: dati personali, credenziali e informazioni finanziarie nel mirino.</p>
    <div class="card-arrow">→</div>
  </a>

  <a class="card" href="infrastrutture-critiche.php" data-type="infra">
    <div class="card-icon">⚡</div>
    <h3>Infrastrutture Critiche</h3>
    <p>Attacchi a reti elettriche, acquedotti, trasporti e ospedali con impatto diretto sulla sicurezza pubblica.</p>
    <div class="card-arrow">→</div>
  </a>
</section>

<?php include 'footer.php'; ?>
