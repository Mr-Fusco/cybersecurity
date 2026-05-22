<?php $pageTitle = "Infrastrutture Critiche"; $pageActive = "infra"; include 'header.php'; ?>

<div class="page-header">
  <span class="tag tag-green">🟢 Alto Impatto Sociale</span>
  <h2>Attacchi a Infrastrutture Critiche</h2>
  <p class="lead">Le infrastrutture critiche sono l'ossatura digitale e fisica di uno Stato moderno: reti elettriche, acquedotti, sistemi di trasporto, ospedali e reti di telecomunicazione. Un attacco riuscito non causa solo danni economici, ma può mettere in pericolo direttamente vite umane e destabilizzare interi Paesi.</p>
</div>

<div class="page-grid">
  <div>

    <div class="content-panel">
      <h3 style="color:var(--accent3)">Perché sono bersagli privilegiati</h3>
      <p style="color:var(--text-muted); margin-bottom:1rem; font-size:.95rem;">
        Le infrastrutture critiche operano spesso con sistemi <strong style="color:var(--text)">OT (Operational Technology)</strong> e <strong style="color:var(--text)">ICS/SCADA</strong> (Industrial Control Systems / Supervisory Control and Data Acquisition) progettati decenni fa, quando la cybersecurity non era una priorità e la connettività a Internet era assente. La progressiva convergenza tra reti IT tradizionali e reti OT ha aperto enormi superfici d'attacco precedentemente inesistenti.
      </p>
      <p style="color:var(--text-muted); font-size:.95rem;">
        A questo si aggiunge la <strong style="color:var(--text)">pressione sociale</strong>: un gestore idrico o un ospedale non può permettersi di rimanere offline per settimane. Questa urgenza aumenta la probabilità che l'ente colpito ceda alle richieste degli attaccanti, rendendo il settore particolarmente redditizio per i gruppi criminali e per gli attori statali che puntano alla destabilizzazione.
      </p>
    </div>

    <div class="content-panel">
      <h3 style="color:var(--accent3)">Settori a rischio e impatti</h3>
      <ul class="fancy-list">
        <li>
          <span class="bullet" style="background:rgba(0,255,179,0.12);color:var(--accent3)">⚡</span>
          <span><strong style="color:var(--text)">Reti elettriche:</strong> un blackout prolungato blocca ospedali, riscaldamento, comunicazioni e sistemi di pagamento. L'attacco alla rete elettrica ucraina del 2015 (BlackEnergy) ha lasciato 230.000 persone senza corrente in pieno inverno.</span>
        </li>
        <li>
          <span class="bullet" style="background:rgba(0,255,179,0.12);color:var(--accent3)">💧</span>
          <span><strong style="color:var(--text)">Acquedotti e trattamento acque:</strong> nel 2021 un attaccante ha tentato di alterare i livelli di idrossido di sodio nell'acqua potabile di Oldsmar (Florida) tramite accesso remoto a un sistema SCADA mal configurato.</span>
        </li>
        <li>
          <span class="bullet" style="background:rgba(0,255,179,0.12);color:var(--accent3)">🚨</span>
          <span><strong style="color:var(--text)">Sanità:</strong> ospedali offline non possono accedere alle cartelle cliniche, somministrare farmaci correttamente o usare strumenti diagnostici digitali — con conseguenze potenzialmente letali per i pazienti in emergenza.</span>
        </li>
        <li>
          <span class="bullet" style="background:rgba(0,255,179,0.12);color:var(--accent3)">🚂</span>
          <span><strong style="color:var(--text)">Trasporti:</strong> sistemi di controllo ferroviario, segnaletica stradale e gestione del traffico aereo dipendono da reti digitali; una compromissione può causare incidenti fisici gravi.</span>
        </li>
      </ul>
    </div>

    <div class="content-panel">
      <h3 style="color:var(--accent3)">Gli attori dietro gli attacchi</h3>
      <p style="color:var(--text-muted); margin-bottom:1rem; font-size:.95rem;">
        A differenza dei ransomware criminali, gli attacchi alle infrastrutture critiche sono spesso opera di <strong style="color:var(--text)">gruppi APT (Advanced Persistent Threat)</strong> sponsorizzati da stati nazionali. Questi gruppi operano con risorse ingenti, pazienza e obiettivi geopolitici: non cercano denaro ma vogliono raccogliere intelligence, testare capacità offensive o prepararsi a colpi da sferrare in caso di conflitto.
      </p>
      <p style="color:var(--text-muted); font-size:.95rem;">
        Gruppi come <strong style="color:var(--text)">Sandworm</strong> (Russia), <strong style="color:var(--text)">Volt Typhoon</strong> (Cina) o <strong style="color:var(--text)">Lazarus</strong> (Corea del Nord) sono stati attributiti ad attacchi contro infrastrutture critiche occidentali, spesso rimanendo nascosti nelle reti per mesi prima di agire.
      </p>
    </div>

    <div class="content-panel">
      <h3 style="color:var(--accent3)">Strategie di difesa</h3>
      <ul class="fancy-list">
        <li>
          <span class="bullet" style="background:rgba(0,255,179,0.12);color:var(--accent3)">🔒</span>
          <span><strong style="color:var(--text)">Segmentazione di rete (air gap):</strong> isolare fisicamente o logicamente le reti OT dalle reti IT aziendali e da Internet, usando firewall industriali e zone DMZ dedicate.</span>
        </li>
        <li>
          <span class="bullet" style="background:rgba(0,255,179,0.12);color:var(--accent3)">👁</span>
          <span><strong style="color:var(--text)">Monitoraggio continuo (SOC/SIEM):</strong> implementare sistemi di rilevamento delle anomalie specifici per protocolli industriali (Modbus, DNP3, IEC 61850).</span>
        </li>
        <li>
          <span class="bullet" style="background:rgba(0,255,179,0.12);color:var(--accent3)">📋</span>
          <span><strong style="color:var(--text)">Piani di risposta agli incidenti (IRP):</strong> avere procedure documentate e testate per il ripristino manuale dei sistemi in caso di compromissione digitale.</span>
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
        <span class="label">Sistemi target</span>
        <span class="value">ICS / SCADA / OT</span>
      </div>
      <div class="info-row">
        <span class="label">Target tipico</span>
        <span class="value">Energia / Sanità</span>
      </div>
      <div class="info-row">
        <span class="label">Impatto sociale</span>
        <span class="value severity-high">Estremo</span>
      </div>
      <div class="info-row">
        <span class="label">Attori principali</span>
        <span class="value">Nation-state / APT</span>
      </div>
      <div class="info-row">
        <span class="label">Persistenza media</span>
        <span class="value severity-medium">200+ giorni</span>
      </div>
    </div>

    <div class="info-box" style="margin-top:1.5rem;">
      <p class="info-title">Casi storici noti</p>
      <div class="info-row"><span class="label">Ukraine Power Grid</span><span class="value">2015</span></div>
      <div class="info-row"><span class="label">Oldsmar Water (FL)</span><span class="value">2021</span></div>
      <div class="info-row"><span class="label">Colonial Pipeline</span><span class="value">2021</span></div>
      <div class="info-row"><span class="label">Stuxnet (Iran)</span><span class="value">2010</span></div>
    </div>
  </aside>
</div>

<?php include 'footer.php'; ?>
