<?php $pageTitle = "Attacco Ransomware"; $pageActive = "ransomware"; include 'header.php'; ?>

<div class="page-header">
  <span class="tag tag-red">🔴 Minaccia Critica</span>
  <h2>Attacco Ransomware</h2>
  <p class="lead">Il ransomware è una delle minacce informatiche più devastanti degli ultimi anni. Cifra i file di un'organizzazione rendendoli completamente inaccessibili e richiede un pagamento — solitamente in criptovaluta — per ottenere la chiave di decifratura. Ospedali, enti pubblici e aziende manifatturiere sono i bersagli preferiti perché non possono permettersi lunghi tempi di inattività.</p>
</div>

<div class="page-grid">
  <div>

    <div class="content-panel">
      <h3 style="color:var(--danger)">Come funziona l'attacco</h3>
      <p style="color:var(--text-muted); margin-bottom:1rem; font-size:.95rem;">
        Un attacco ransomware si sviluppa tipicamente in più fasi, note come <strong style="color:var(--text)">kill chain</strong>. Tutto inizia con una fase di <em>accesso iniziale</em>: l'attaccante sfrutta un'email di phishing con allegato malevolo, una vulnerabilità su porte RDP esposte, oppure credenziali rubate acquistate nel dark web. Una volta all'interno del sistema, il malware si muove lateralmente nella rete — tecnica nota come <em>lateral movement</em> — compromettendo più macchine prima di attivarsi.
      </p>
      <p style="color:var(--text-muted); font-size:.95rem;">
        Nella fase conclusiva, il ransomware cifra i file con algoritmi asimmetrici (tipicamente RSA-2048 o AES-256), elimina le copie shadow di Windows per impedire il ripristino, e mostra la richiesta di riscatto. Alcune varianti moderne, come <strong style="color:var(--text)">LockBit</strong> o <strong style="color:var(--text)">BlackCat/ALPHV</strong>, adottano anche la <em>double extortion</em>: oltre a cifrare i dati, li esfiltra e minaccia di pubblicarli se il riscatto non viene pagato.
      </p>
    </div>

    <div class="content-panel">
      <h3 style="color:var(--danger)">Conseguenze principali</h3>
      <ul class="fancy-list">
        <li>
          <span class="bullet" style="background:rgba(255,77,109,0.15);color:var(--danger)">🏥</span>
          <span><strong style="color:var(--text)">Interruzione dei servizi sanitari:</strong> ospedali colpiti non possono accedere alle cartelle cliniche, rinviano interventi chirurgici e sono costretti a tornare a procedure manuali cartacee, con rischi diretti per i pazienti.</span>
        </li>
        <li>
          <span class="bullet" style="background:rgba(255,77,109,0.15);color:var(--danger)">💾</span>
          <span><strong style="color:var(--text)">Perdita di dati:</strong> senza backup offline aggiornati, la perdita può essere permanente. Anche pagando il riscatto, circa il 20% delle organizzazioni non recupera tutti i dati.</span>
        </li>
        <li>
          <span class="bullet" style="background:rgba(255,77,109,0.15);color:var(--danger)">💸</span>
          <span><strong style="color:var(--text)">Costi complessivi elevatissimi:</strong> il costo totale va ben oltre il riscatto — include forensics digitale, ripristino dell'infrastruttura, ore di fermo produttivo, sanzioni normative e danni reputazionali a lungo termine.</span>
        </li>
        <li>
          <span class="bullet" style="background:rgba(255,77,109,0.15);color:var(--danger)">⚖️</span>
          <span><strong style="color:var(--text)">Implicazioni legali:</strong> pagare il riscatto può violare le normative anti-riciclaggio se il gruppo criminale è soggetto a sanzioni internazionali (es. OFAC negli USA).</span>
        </li>
      </ul>
    </div>

    <div class="content-panel">
      <h3 style="color:var(--danger)">Come difendersi</h3>
      <ul class="fancy-list">
        <li>
          <span class="bullet" style="background:rgba(255,77,109,0.15);color:var(--danger)">🛡</span>
          <span>Strategia di backup <strong style="color:var(--text)">3-2-1</strong>: 3 copie dei dati, su 2 supporti diversi, di cui 1 offline e isolato dalla rete.</span>
        </li>
        <li>
          <span class="bullet" style="background:rgba(255,77,109,0.15);color:var(--danger)">🔐</span>
          <span>Autenticazione a più fattori (MFA) su tutti gli accessi remoti, in particolare RDP e VPN.</span>
        </li>
        <li>
          <span class="bullet" style="background:rgba(255,77,109,0.15);color:var(--danger)">🔄</span>
          <span>Patch management sistematico: la maggior parte degli attacchi sfrutta vulnerabilità note con patch già disponibile da settimane.</span>
        </li>
      </ul>
    </div>

    <a class="btn" href="index.php">← Torna alla Home</a>
  </div>

  <aside>
    <div class="info-box">
      <p class="info-title">Scheda tecnica</p>
      <div class="info-row">
        <span class="label">Severità</span>
        <span class="value severity-high">Critica</span>
      </div>
      <div class="info-row">
        <span class="label">Vettore iniziale</span>
        <span class="value">Phishing / RDP / VPN</span>
      </div>
      <div class="info-row">
        <span class="label">Cifratura</span>
        <span class="value">RSA-2048 + AES-256</span>
      </div>
      <div class="info-row">
        <span class="label">Target tipico</span>
        <span class="value">Sanità / PA / OT</span>
      </div>
      <div class="info-row">
        <span class="label">Riscatto medio 2024</span>
        <span class="value severity-high">$2.73M</span>
      </div>
      <div class="info-row">
        <span class="label">Downtime medio</span>
        <span class="value severity-medium">21 giorni</span>
      </div>
      <div class="info-row">
        <span class="label">Recupero senza pagare</span>
        <span class="value severity-low">~80%</span>
      </div>
    </div>

    <div class="info-box" style="margin-top:1.5rem;">
      <p class="info-title">Varianti notorie</p>
      <div class="info-row"><span class="label">LockBit 3.0</span><span class="value severity-high">Attivo</span></div>
      <div class="info-row"><span class="label">BlackCat / ALPHV</span><span class="value severity-medium">Dismesso</span></div>
      <div class="info-row"><span class="label">Cl0p</span><span class="value severity-high">Attivo</span></div>
      <div class="info-row"><span class="label">WannaCry</span><span class="value severity-low">2017</span></div>
    </div>
  </aside>
</div>

<?php include 'footer.php'; ?>
