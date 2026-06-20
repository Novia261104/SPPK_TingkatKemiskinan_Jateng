<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SPK Tingkat Kemiskinan Jawa Tengah – Upload Data</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<style>
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  :root {
    --navy:    #1e3a5f;
    --navy2:   #16305a;
    --blue:    #2563eb;
    --blue-lt: #dbeafe;
    --accent:  #f59e0b;
    --red:     #dc2626;
    --green:   #16a34a;
    --gray:    #64748b;
    --border:  #e2e8f0;
    --bg:      #f0f4f8;
    --white:   #ffffff;
    --radius:  14px;
    --shadow:  0 8px 32px rgba(30,58,95,0.12);
  }

  body {
    font-family: 'Inter', sans-serif;
    background: var(--bg);
    min-height: 100vh;
    display: flex;
    flex-direction: column;
  }

  /* ── HEADER ── */
  header {
    background: linear-gradient(135deg, var(--navy) 0%, #2d5282 100%);
    color: var(--white);
    padding: 0 2rem;
    box-shadow: 0 2px 12px rgba(0,0,0,0.2);
    position: sticky;
    top: 0;
    z-index: 100;
  }
  .header-inner {
    max-width: 1200px;
    margin: 0 auto;
    height: 70px;
    display: flex;
    align-items: center;
    gap: 1rem;
  }
  .header-icon {
    width: 42px; height: 42px;
    background: var(--accent);
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-size: 22px;
    flex-shrink: 0;
  }
  .header-text h1 { font-size: 1.1rem; font-weight: 700; }
  .header-text p  { font-size: 0.78rem; opacity: 0.75; }

  .badge-metode {
    margin-left: auto;
    background: rgba(255,255,255,0.12);
    border: 1px solid rgba(255,255,255,0.2);
    padding: 4px 12px;
    border-radius: 999px;
    font-size: 0.75rem;
    font-weight: 600;
    letter-spacing: 0.5px;
  }

  /* ── MAIN ── */
  main {
    flex: 1;
    max-width: 800px;
    width: 100%;
    margin: 3rem auto;
    padding: 0 1rem;
  }

  /* ── STEP INDICATOR ── */
  .steps {
    display: flex;
    align-items: center;
    gap: 0;
    margin-bottom: 2.5rem;
  }
  .step {
    display: flex;
    align-items: center;
    gap: 8px;
    flex: 1;
  }
  .step-num {
    width: 32px; height: 32px;
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-weight: 700;
    font-size: 0.85rem;
    flex-shrink: 0;
  }
  .step.active   .step-num { background: var(--blue); color: var(--white); }
  .step.inactive .step-num { background: var(--border); color: var(--gray); }
  .step-label { font-size: 0.85rem; font-weight: 500; }
  .step.active   .step-label { color: var(--blue); }
  .step.inactive .step-label { color: var(--gray); }
  .step-line {
    flex: 1;
    height: 2px;
    background: var(--border);
    margin: 0 8px;
    max-width: 60px;
  }

  /* ── CARD ── */
  .card {
    background: var(--white);
    border-radius: var(--radius);
    box-shadow: var(--shadow);
    overflow: hidden;
  }
  .card-header {
    background: linear-gradient(135deg, var(--navy) 0%, #2d5282 100%);
    color: var(--white);
    padding: 1.5rem 2rem;
  }
  .card-header h2 { font-size: 1.2rem; font-weight: 700; }
  .card-header p  { font-size: 0.85rem; opacity: 0.8; margin-top: 3px; }
  .card-body { padding: 2rem; }

  /* ── DROP ZONE ── */
  .drop-zone {
    border: 2.5px dashed var(--border);
    border-radius: 12px;
    padding: 3rem 2rem;
    text-align: center;
    cursor: pointer;
    transition: all .2s;
    position: relative;
    background: #fafcff;
  }
  .drop-zone.dragover,
  .drop-zone:hover {
    border-color: var(--blue);
    background: var(--blue-lt);
  }
  .drop-zone.has-file {
    border-color: var(--green);
    background: #f0fdf4;
  }
  .drop-zone input[type="file"] {
    position: absolute; inset: 0;
    opacity: 0; cursor: pointer; width: 100%; height: 100%;
  }
  .drop-icon {
    width: 64px; height: 64px;
    background: var(--blue-lt);
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    margin: 0 auto 1rem;
    font-size: 28px;
    transition: background .2s;
  }
  .drop-zone.has-file .drop-icon { background: #dcfce7; }
  .drop-zone h3  { font-size: 1rem; font-weight: 600; color: #1e293b; margin-bottom: 6px; }
  .drop-zone p   { font-size: 0.82rem; color: var(--gray); }
  .drop-zone .btn-browse {
    display: inline-block;
    margin-top: 1rem;
    padding: 8px 20px;
    background: var(--blue);
    color: var(--white);
    border-radius: 8px;
    font-size: 0.85rem;
    font-weight: 600;
    pointer-events: none;
  }

  /* File preview */
  .file-preview {
    display: none;
    align-items: center;
    gap: 12px;
    background: #f0fdf4;
    border: 1.5px solid #86efac;
    border-radius: 10px;
    padding: 14px 16px;
    margin-top: 1rem;
  }
  .file-preview.show { display: flex; }
  .file-preview-icon { font-size: 28px; }
  .file-preview-info p:first-child { font-weight: 600; font-size: 0.9rem; }
  .file-preview-info p:last-child  { font-size: 0.78rem; color: var(--gray); }
  .file-remove {
    margin-left: auto;
    background: none;
    border: none;
    color: var(--red);
    cursor: pointer;
    font-size: 18px;
    line-height: 1;
    padding: 4px;
  }

  /* ── FORMAT INFO ── */
  .format-info {
    background: #fffbeb;
    border: 1px solid #fde68a;
    border-radius: 10px;
    padding: 14px 16px;
    margin-top: 1.5rem;
  }
  .format-info h4 { font-size: 0.85rem; font-weight: 600; color: #92400e; margin-bottom: 8px; }
  .format-cols {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    gap: 6px;
  }
  .format-col-item {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 0.78rem;
    color: #78350f;
  }
  .badge-type {
    padding: 2px 6px;
    border-radius: 4px;
    font-size: 0.65rem;
    font-weight: 700;
    letter-spacing: 0.3px;
  }
  .badge-cost    { background: #fee2e2; color: #dc2626; }
  .badge-benefit { background: #dcfce7; color: #16a34a; }

  /* ── ERRORS ── */
  .error-box {
    background: #fef2f2;
    border: 1px solid #fecaca;
    border-radius: 10px;
    padding: 12px 16px;
    color: var(--red);
    font-size: 0.85rem;
    margin-bottom: 1.5rem;
    display: flex;
    align-items: center;
    gap: 8px;
  }

  /* ── BUTTON ── */
  .btn-proses {
    width: 100%;
    margin-top: 1.5rem;
    padding: 14px;
    background: linear-gradient(135deg, var(--blue) 0%, #1d4ed8 100%);
    color: var(--white);
    border: none;
    border-radius: 10px;
    font-size: 1rem;
    font-weight: 700;
    cursor: pointer;
    transition: all .2s;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    box-shadow: 0 4px 12px rgba(37,99,235,0.35);
  }
  .btn-proses:hover:not(:disabled) {
    transform: translateY(-1px);
    box-shadow: 0 6px 20px rgba(37,99,235,0.45);
  }
  .btn-proses:disabled {
    opacity: 0.6;
    cursor: not-allowed;
    transform: none;
  }

  /* ── LOADING OVERLAY ── */
  .loading-overlay {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(15,23,42,0.7);
    z-index: 9999;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 20px;
  }
  .loading-overlay.show { display: flex; }
  .loading-card {
    background: var(--white);
    border-radius: 16px;
    padding: 2.5rem 3rem;
    text-align: center;
    box-shadow: 0 20px 60px rgba(0,0,0,0.3);
    min-width: 320px;
  }
  .spinner {
    width: 56px; height: 56px;
    border: 5px solid var(--blue-lt);
    border-top-color: var(--blue);
    border-radius: 50%;
    animation: spin 0.8s linear infinite;
    margin: 0 auto 1.2rem;
  }
  @keyframes spin { to { transform: rotate(360deg); } }
  .loading-card h3 { font-size: 1.1rem; font-weight: 700; color: #1e293b; }
  .loading-steps { margin-top: 1rem; }
  .loading-step-item {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 5px 0;
    font-size: 0.83rem;
    color: var(--gray);
    transition: color .3s;
  }
  .loading-step-item.done  { color: var(--green); }
  .loading-step-item.active{ color: var(--blue); font-weight: 600; }
  .ls-dot {
    width: 8px; height: 8px;
    border-radius: 50%;
    background: var(--border);
    flex-shrink: 0;
    transition: background .3s;
  }
  .loading-step-item.done   .ls-dot { background: var(--green); }
  .loading-step-item.active .ls-dot { background: var(--blue); animation: pulse 1s infinite; }
  @keyframes pulse { 0%,100%{opacity:1} 50%{opacity:.4} }

  /* ── FOOTER ── */
  footer {
    text-align: center;
    padding: 1.5rem;
    color: var(--gray);
    font-size: 0.78rem;
    border-top: 1px solid var(--border);
    background: var(--white);
    margin-top: auto;
  }
</style>
</head>
<body>

<header>
  <div class="header-inner">
    <div class="header-icon">📊</div>
    <div class="header-text">
      <h1>SPK Tingkat Kemiskinan Jawa Tengah</h1>
      <p>Sistem Penunjang Keputusan berbasis AHP & TOPSIS</p>
    </div>
    <div class="badge-metode">AHP · TOPSIS</div>
  </div>
</header>

<main>
  <!-- Steps -->
  <div class="steps">
    <div class="step active">
      <div class="step-num">1</div>
      <span class="step-label">Upload Data</span>
    </div>
    <div class="step-line"></div>
    <div class="step inactive">
      <div class="step-num">2</div>
      <span class="step-label">Proses AHP-TOPSIS</span>
    </div>
    <div class="step-line"></div>
    <div class="step inactive">
      <div class="step-num">3</div>
      <span class="step-label">Hasil Perangkingan</span>
    </div>
  </div>

  <div class="card">
    <div class="card-header">
      <h2>📁 Upload Dataset</h2>
      <p>Unggah file Excel atau CSV yang berisi data kemiskinan Kabupaten/Kota Jawa Tengah</p>
    </div>
    <div class="card-body">

      @if ($errors->any())
        <div class="error-box">
          <span>⚠️</span>
          <div>{{ $errors->first() }}</div>
        </div>
      @endif

      <form action="{{ route('proses') }}" method="POST" enctype="multipart/form-data" id="uploadForm">
        @csrf

        <!-- Drop Zone -->
        <div class="drop-zone" id="dropZone">
          <input type="file" name="file" id="fileInput" accept=".xlsx,.xls,.csv">
          <div class="drop-icon" id="dropIcon">📂</div>
          <h3 id="dropTitle">Drag & Drop file di sini</h3>
          <p id="dropSubtitle">atau klik tombol di bawah untuk memilih file</p>
          <span class="btn-browse">Pilih File</span>
        </div>

        <!-- File Preview -->
        <div class="file-preview" id="filePreview">
          <span class="file-preview-icon" id="previewIcon">📊</span>
          <div class="file-preview-info">
            <p id="previewName">–</p>
            <p id="previewSize">–</p>
          </div>
          <button type="button" class="file-remove" id="removeFile" title="Hapus file">✕</button>
        </div>

        <!-- Format Info -->
        <div class="format-info">
            <h4>⚠️ Format Kolom yang Dibutuhkan:</h4>
            <p style="font-size:0.78rem;color:#92400e;margin-bottom:10px;">
                ⚠️ Pastikan urutan kolom di file Excel/CSV sesuai dengan urutan berikut:
            </p>
            <div style="display:flex;flex-direction:column;gap:6px;">
                <div class="format-col-item">
                    <span style="width:20px;font-weight:700;color:#92400e;">1.</span>
                    <span>📍</span> Kabupaten/Kota
                </div>
                <div class="format-col-item">
                    <span style="width:20px;font-weight:700;color:#92400e;">2.</span>
                    <span class="badge-type badge-cost">COST</span> Jumlah Penduduk
                </div>
                <div class="format-col-item">
                    <span style="width:20px;font-weight:700;color:#92400e;">3.</span>
                    <span class="badge-type badge-benefit">BENEFIT</span> Tingkat Pengangguran
                </div>
                <div class="format-col-item">
                    <span style="width:20px;font-weight:700;color:#92400e;">4.</span>
                    <span class="badge-type badge-cost">COST</span> Upah Minimum
                </div>
                <div class="format-col-item">
                    <span style="width:20px;font-weight:700;color:#92400e;">5.</span>
                    <span class="badge-type badge-cost">COST</span> PDRB
                </div>
                <div class="format-col-item">
                    <span style="width:20px;font-weight:700;color:#92400e;">6.</span>
                    <span class="badge-type badge-cost">COST</span> Garis Kemiskinan
                </div>
                <div class="format-col-item">
                    <span style="width:20px;font-weight:700;color:#92400e;">7.</span>
                    <span class="badge-type badge-benefit">BENEFIT</span> Jumlah Penduduk Miskin
                </div>
             </div>
        </div>

        <button type="submit" class="btn-proses" id="btnProses" disabled>
          <span id="btnIcon">⚙️</span>
          <span id="btnText">Proses AHP & TOPSIS</span>
        </button>
      </form>
    </div>
  </div>
</main>

<!-- Loading Overlay -->
<div class="loading-overlay" id="loadingOverlay">
  <div class="loading-card">
    <div class="spinner"></div>
    <h3>Memproses Data…</h3>
    <div class="loading-steps">
      <div class="loading-step-item" id="ls1">
        <div class="ls-dot"></div> Membaca dataset Excel
      </div>
      <div class="loading-step-item" id="ls2">
        <div class="ls-dot"></div> Membangun matriks AHP
      </div>
      <div class="loading-step-item" id="ls3">
        <div class="ls-dot"></div> Menghitung bobot kriteria
      </div>
      <div class="loading-step-item" id="ls4">
        <div class="ls-dot"></div> Normalisasi matriks TOPSIS
      </div>
      <div class="loading-step-item" id="ls5">
        <div class="ls-dot"></div> Menghitung jarak solusi ideal
      </div>
      <div class="loading-step-item" id="ls6">
        <div class="ls-dot"></div> Perangkingan hasil akhir
      </div>
    </div>
  </div>
</div>

<footer>
  &copy; {{ date('Y') }} &nbsp;·&nbsp; SPK Kemiskinan Jawa Timur &nbsp;·&nbsp; AHP-TOPSIS
</footer>

<script>
const dropZone   = document.getElementById('dropZone');
const fileInput  = document.getElementById('fileInput');
const btnProses  = document.getElementById('btnProses');
const filePreview= document.getElementById('filePreview');
const previewName= document.getElementById('previewName');
const previewSize= document.getElementById('previewSize');
const previewIcon= document.getElementById('previewIcon');
const dropIcon   = document.getElementById('dropIcon');
const dropTitle  = document.getElementById('dropTitle');
const dropSub    = document.getElementById('dropSubtitle');
const removeBtn  = document.getElementById('removeFile');
const uploadForm = document.getElementById('uploadForm');
const overlay    = document.getElementById('loadingOverlay');

function formatBytes(b) {
  if (b < 1024) return b + ' B';
  if (b < 1048576) return (b/1024).toFixed(1) + ' KB';
  return (b/1048576).toFixed(1) + ' MB';
}

function setFile(file) {
  if (!file) return;
  const ext = file.name.split('.').pop().toLowerCase();
  const allowed = ['xlsx','xls','csv'];
  if (!allowed.includes(ext)) {
    alert('Format file tidak didukung. Gunakan .xlsx, .xls, atau .csv');
    return;
  }
  dropZone.classList.add('has-file');
  dropIcon.textContent = ext === 'csv' ? '📄' : '📊';
  dropTitle.textContent = 'File siap diproses';
  dropSub.textContent  = 'Klik "Proses" untuk melanjutkan';
  previewName.textContent = file.name;
  previewSize.textContent = formatBytes(file.size) + ' · ' + ext.toUpperCase();
  previewIcon.textContent = ext === 'csv' ? '📄' : '📊';
  filePreview.classList.add('show');
  btnProses.disabled = false;
}

fileInput.addEventListener('change', () => setFile(fileInput.files[0]));

removeBtn.addEventListener('click', () => {
  fileInput.value = '';
  dropZone.classList.remove('has-file');
  dropIcon.textContent = '📂';
  dropTitle.textContent = 'Drag & Drop file di sini';
  dropSub.textContent   = 'atau klik tombol di bawah untuk memilih file';
  filePreview.classList.remove('show');
  btnProses.disabled = true;
});

// Drag & drop
['dragenter','dragover'].forEach(e => {
  dropZone.addEventListener(e, ev => { ev.preventDefault(); dropZone.classList.add('dragover'); });
});
['dragleave','drop'].forEach(e => {
  dropZone.addEventListener(e, ev => {
    ev.preventDefault(); dropZone.classList.remove('dragover');
    if (e === 'drop' && ev.dataTransfer.files.length) {
      const dt = new DataTransfer();
      dt.items.add(ev.dataTransfer.files[0]);
      fileInput.files = dt.files;
      setFile(ev.dataTransfer.files[0]);
    }
  });
});

// Submit + loading animation
uploadForm.addEventListener('submit', () => {
  overlay.classList.add('show');
  const steps = ['ls1','ls2','ls3','ls4','ls5','ls6'];
  const delays = [300, 1000, 2200, 3600, 5000, 7000];
  steps.forEach((id, i) => {
    setTimeout(() => {
      if (i > 0) document.getElementById(steps[i-1]).classList.replace('active','done');
      document.getElementById(id).classList.add('active');
    }, delays[i]);
  });
});
</script>
</body>
</html>
