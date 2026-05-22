<?php $pageTitle = "Violazione di Dati"; $pageActive = "breach"; include 'header.php'; ?>

<div class="page-header">
  <span class="tag tag-yellow">🟡 Rischio Elevato</span>
  <h2>Violazione di Dati &amp; SQL Injection</h2>
  <p class="lead">Un data breach avviene quando dati sensibili vengono esposti, rubati o consultati senza autorizzazione. Uno dei vettori tecnici più sfruttati per causare una violazione è la <strong style="color:var(--warning)">SQL Injection</strong>: un attacco che manipola il database di un'applicazione web per estrarne il contenuto in modo illecito.</p>
</div>

<div class="page-grid">
  <div>

    <div class="content-panel">
      <h3 style="color:var(--warning)">Cos'è la SQL Injection</h3>
      <p style="color:var(--text-muted); margin-bottom:1rem; font-size:.95rem;">
        La SQL Injection (SQLi) è una tecnica di attacco che sfrutta la mancata validazione degli input dell'utente in un'applicazione web. Quando un'applicazione costruisce query SQL concatenando direttamente i dati forniti dall'utente, un attaccante può inserire del codice SQL arbitrario che il database eseguirà come se fosse una query legittima.
      </p>
      <p style="color:var(--text-muted); margin-bottom:1.2rem; font-size:.95rem;">
        Immagina un form di login che, lato server, esegue questa query:
      </p>
      <div class="code-block">
        <div class="code-label">PHP — query vulnerabile</div>
        <pre><code><span class="c-kw">$query</span> = <span class="c-str">"SELECT * FROM utenti
  WHERE username = '"</span> . <span class="c-kw">$_POST</span>[<span class="c-str">'user'</span>] . <span class="c-str">"'
  AND password = '"</span> . <span class="c-kw">$_POST</span>[<span class="c-str">'pass'</span>] . <span class="c-str">"'"</span>;</code></pre>
      </div>
      <p style="color:var(--text-muted); margin-top:1rem; margin-bottom:1.2rem; font-size:.95rem;">
        Se l'attaccante inserisce nel campo username il valore <code class="inline-code">admin' --</code>, la query diventa:
      </p>
      <div class="code-block code-block--danger">
        <div class="code-label">SQL risultante — iniettato</div>
        <pre><code>SELECT * FROM utenti
  WHERE username = <span class="c-danger">'admin' --</span>
  AND password = ''</code></pre>
      </div>
      <p style="color:var(--text-muted); margin-top:1rem; font-size:.95rem;">
        Il doppio trattino <code class="inline-code">--</code> è il simbolo di commento in SQL: tutto ciò che segue viene ignorato dal database. Il controllo sulla password scompare del tutto e l'attaccante accede come amministratore <strong style="color:var(--text)">senza conoscere la password</strong>.
      </p>
    </div>

    <div class="content-panel">
      <h3 style="color:var(--warning)">Cosa può fare un attaccante</h3>
      <ul class="fancy-list">
        <li>
          <span class="bullet" style="background:rgba(255,201,60,0.15);color:var(--warning)">🗄</span>
          <span><strong style="color:var(--text)">Dump dell'intero database:</strong> usando la clausola <code class="inline-code">UNION SELECT</code> l'attaccante può leggere tutte le tabelle, incluse quelle con utenti, password e dati sensibili.</span>
        </li>
        <li>
          <span class="bullet" style="background:rgba(255,201,60,0.15);color:var(--warning)">✏️</span>
          <span><strong style="color:var(--text)">Modifica o cancellazione dei dati:</strong> query come <code class="inline-code">DROP TABLE</code> o <code class="inline-code">UPDATE</code> possono distruggere o alterare i record del database.</span>
        </li>
        <li>
          <span class="bullet" style="background:rgba(255,201,60,0.15);color:var(--warning)">🔓</span>
          <span><strong style="color:var(--text)">Bypass dell'autenticazione:</strong> come nell'esempio sopra, è possibile accedere a qualsiasi account, incluso quello amministratore, senza credenziali valide.</span>
        </li>
        <li>
          <span class="bullet" style="background:rgba(255,201,60,0.15);color:var(--warning)">🖥</span>
          <span><strong style="color:var(--text)">Esecuzione di comandi OS:</strong> su database configurati in modo insicuro (es. MySQL con <code class="inline-code">xp_cmdshell</code> su MSSQL) è possibile eseguire comandi direttamente sul sistema operativo del server.</span>
        </li>
      </ul>
    </div>

    <div class="content-panel">
      <h3 style="color:var(--warning)">Come prevenire la SQL Injection</h3>
      <p style="color:var(--text-muted); margin-bottom:1.2rem; font-size:.95rem;">
        La soluzione principale è usare le <strong style="color:var(--text)">prepared statements</strong> (o query parametrizzate): il codice SQL e i dati dell'utente vengono inviati al database separatamente, rendendo impossibile l'iniezione.
      </p>
      <div class="code-block code-block--safe">
        <div class="code-label">PHP — query sicura con PDO</div>
        <pre><code><span class="c-kw">$stmt</span> = <span class="c-kw">$pdo</span>-><span class="c-fn">prepare</span>(
  <span class="c-str">"SELECT * FROM utenti
   WHERE username = ? AND password = ?"</span>
);
<span class="c-kw">$stmt</span>-><span class="c-fn">execute</span>([<span class="c-kw">$_POST</span>[<span class="c-str">'user'</span>], <span class="c-kw">$_POST</span>[<span class="c-str">'pass'</span>]]);</code></pre>
      </div>
      <ul class="fancy-list" style="margin-top:1.2rem;">
        <li>
          <span class="bullet" style="background:rgba(255,201,60,0.15);color:var(--warning)">✅</span>
          <span>Usare sempre <strong style="color:var(--text)">prepared statements</strong> con PDO o MySQLi — non concatenare mai input utente nelle query.</span>
        </li>
        <li>
          <span class="bullet" style="background:rgba(255,201,60,0.15);color:var(--warning)">✅</span>
          <span><strong style="color:var(--text)">Validare e sanificare</strong> tutti gli input lato server, non solo lato client (JavaScript può essere aggirato).</span>
        </li>
        <li>
          <span class="bullet" style="background:rgba(255,201,60,0.15);color:var(--warning)">✅</span>
          <span>Applicare il <strong style="color:var(--text)">principio del minimo privilegio</strong>: l'utente del database usato dall'applicazione non dovrebbe avere permessi DROP o ALTER.</span>
        </li>
      </ul>
    </div>

    <div class="content-panel">
      <h3 style="color:var(--warning)">Tipologie di dati esposti nei breach</h3>
      <ul class="fancy-list">
        <li>
          <span class="bullet" style="background:rgba(255,201,60,0.15);color:var(--warning)">👤</span>
          <span><strong style="color:var(--text)">Dati personali (PII):</strong> nome, indirizzo, codice fiscale, data di nascita — sufficienti per il furto d'identità e frodi documentali.</span>
        </li>
        <li>
          <span class="bullet" style="background:rgba(255,201,60,0.15);color:var(--warning)">🔑</span>
          <span><strong style="color:var(--text)">Credenziali di accesso:</strong> username e password (spesso in hash debole MD5 o SHA1 facilmente craccabile con rainbow table), token di sessione e API key.</span>
        </li>
        <li>
          <span class="bullet" style="background:rgba(255,201,60,0.15);color:var(--warning)">💳</span>
          <span><strong style="color:var(--text)">Dati finanziari:</strong> numeri di carta di credito, IBAN, storico transazioni — immediatamente monetizzabili nei marketplace del dark web.</span>
        </li>
        <li>
          <span class="bullet" style="background:rgba(255,201,60,0.15);color:var(--warning)">🏥</span>
          <span><strong style="color:var(--text)">Dati sanitari (PHI):</strong> tra i più preziosi nel mercato nero, valgono fino a 250$ per record poiché non sono revocabili come una carta di credito.</span>
        </li>
      </ul>
    </div>

    <div class="content-panel">
      <h3 style="color:var(--warning)">Impatti legali e reputazionali</h3>
      <p style="color:var(--text-muted); font-size:.95rem;">
        Il <strong style="color:var(--text)">GDPR</strong> impone la notifica alle autorità entro 72 ore dalla scoperta del breach e sanzioni fino al 4% del fatturato globale annuo. Nel caso di dati sanitari, si aggiungono le normative specifiche del settore. Oltre alla multa, il danno reputazionale è spesso quello più duraturo: studi indicano che le aziende colpite perdono in media il 7,5% del valore azionario nel mese successivo alla divulgazione pubblica del breach.
      </p>
    </div>

    <a class="btn" href="index.php">← Torna alla Home</a>
  </div>

  <aside>
    <div class="info-box">
      <p class="info-title">Scheda tecnica</p>
      <div class="info-row">
        <span class="label">Severità</span>
        <span class="value severity-medium">Elevata</span>
      </div>
      <div class="info-row">
        <span class="label">Vettore #1</span>
        <span class="value">SQL Injection</span>
      </div>
      <div class="info-row">
        <span class="label">Vettore #2</span>
        <span class="value">Insider threat</span>
      </div>
      <div class="info-row">
        <span class="label">Target tipico</span>
        <span class="value">E-commerce / Finance</span>
      </div>
      <div class="info-row">
        <span class="label">Costo medio 2024</span>
        <span class="value severity-medium">$4.88M</span>
      </div>
      <div class="info-row">
        <span class="label">Rilevamento medio</span>
        <span class="value severity-medium">194 giorni</span>
      </div>
      <div class="info-row">
        <span class="label">Notifica GDPR</span>
        <span class="value severity-high">entro 72h</span>
      </div>
    </div>

    <div class="info-box" style="margin-top:1.5rem;">
      <p class="info-title">SQLi — Tipi</p>
      <div class="info-row"><span class="label">In-band Classic</span><span class="value severity-high">Più comune</span></div>
      <div class="info-row"><span class="label">Blind Boolean</span><span class="value severity-medium">Silenzioso</span></div>
      <div class="info-row"><span class="label">Time-based</span><span class="value severity-medium">Lento</span></div>
      <div class="info-row"><span class="label">Out-of-band</span><span class="value severity-low">Raro</span></div>
    </div>
  </aside>
</div>

<?php include 'footer.php'; ?>
