<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Hasil Perangkingan – SPK Kemiskinan Jawa Timur</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<style>
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  :root {
    --navy:    #1e3a5f;
    --blue:    #2563eb;
    --blue-lt: #dbeafe;
    --accent:  #f59e0b;
    --red:     #dc2626;
    --green:   #16a34a;
    --orange:  #ea580c;
    --gray:    #64748b;
    --border:  #e2e8f0;
    --bg:      #f0f4f8;
    --white:   #ffffff;
    --radius:  14px;
    --shadow:  0 4px 20px rgba(30,58,95,0.10);
  }

  body { font-family: 'Inter', sans-serif; background: var(--bg); min-height: 100vh; }

  /* ── HEADER ── */
  header {
    background: linear-gradient(135deg, var(--navy) 0%, #2d5282 100%);
    color: var(--white);
    padding: 0 2rem;
    box-shadow: 0 2px 12px rgba(0,0,0,0.2);
    position: sticky; top: 0; z-index: 100;
  }
  .header-inner {
    max-width: 1400px; margin: 0 auto;
    height: 70px; display: flex; align-items: center; gap: 1rem;
  }
  .header-icon { width:42px;height:42px;background:var(--accent);border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:22px;flex-shrink:0; }
  .header-text h1 { font-size:1.1rem;font-weight:700; }
  .header-text p  { font-size:0.78rem;opacity:.75; }
  .header-actions { margin-left:auto;display:flex;gap:10px; }

  .btn {
    padding: 8px 18px;
    border-radius: 8px;
    font-size: 0.83rem;
    font-weight: 600;
    cursor: pointer;
    border: none;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    text-decoration: none;
    transition: all .15s;
  }
  .btn-outline {
    background: rgba(255,255,255,.12);
    border: 1.5px solid rgba(255,255,255,.3);
    color: var(--white);
  }
  .btn-outline:hover { background: rgba(255,255,255,.2); }
  .btn-success {
    background: linear-gradient(135deg,#16a34a,#15803d);
    color: var(--white);
    box-shadow: 0 3px 10px rgba(22,163,74,.35);
  }
  .btn-success:hover { transform: translateY(-1px); box-shadow: 0 5px 16px rgba(22,163,74,.45); }

  /* ── MAIN ── */
  main { max-width: 1400px; margin: 0 auto; padding: 2rem 1rem 3rem; }

  /* ── SUMMARY CARDS ── */
  .summary-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 1rem;
    margin-bottom: 1.5rem;
  }
  @media (max-width: 900px) { .summary-grid { grid-template-columns: repeat(2,1fr); } }
  @media (max-width: 500px) { .summary-grid { grid-template-columns: 1fr; } }

  .stat-card {
    background: var(--white);
    border-radius: var(--radius);
    padding: 1.25rem 1.5rem;
    box-shadow: var(--shadow);
    display: flex;
    align-items: center;
    gap: 14px;
  }
  .stat-icon {
    width: 46px; height: 46px;
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-size: 20px;
    flex-shrink: 0;
  }
  .stat-body p:first-child  { font-size: 0.75rem; color: var(--gray); text-transform: uppercase; letter-spacing: .5px; }
  .stat-body p:last-child   { font-size: 1.4rem; font-weight: 800; color: #1e293b; margin-top: 2px; }

  /* ── AHP PANEL ── */
  .ahp-panel {
    background: var(--white);
    border-radius: var(--radius);
    box-shadow: var(--shadow);
    margin-bottom: 1.5rem;
    overflow: hidden;
  }
  .ahp-toggle {
    width: 100%;
    background: none;
    border: none;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 1rem 1.5rem;
    cursor: pointer;
    font-family: inherit;
    font-weight: 600;
    font-size: 0.95rem;
    color: var(--navy);
    border-bottom: 1px solid var(--border);
    transition: background .15s;
  }
  .ahp-toggle:hover { background: #f8fafc; }
  .ahp-toggle-icon { transition: transform .25s; }
  .ahp-toggle.open .ahp-toggle-icon { transform: rotate(180deg); }
  .ahp-body {
    padding: 1.5rem;
    display: none;
  }
  .ahp-body.open { display: block; }

  .ahp-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; }
  @media (max-width: 700px) { .ahp-grid { grid-template-columns: 1fr; } }

  .ahp-section h4 {
    font-size: 0.85rem;
    text-transform: uppercase;
    letter-spacing: .6px;
    color: var(--gray);
    margin-bottom: 1rem;
  }

  .bobot-row {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 10px;
  }
  .bobot-label { font-size: 0.82rem; width: 200px; flex-shrink: 0; }
  .bobot-bar-wrap {
    flex: 1;
    height: 8px;
    background: var(--border);
    border-radius: 999px;
    overflow: hidden;
  }
  .bobot-bar { height: 100%; background: var(--blue); border-radius: 999px; transition: width 1s; }
  .bobot-pct { font-size: 0.8rem; font-weight: 700; color: var(--blue); width: 42px; text-align: right; }

  .cr-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 8px 14px;
    border-radius: 8px;
    font-size: 0.85rem;
    font-weight: 600;
    margin-top: 10px;
  }
  .cr-ok  { background: #dcfce7; color: #16a34a; }
  .cr-bad { background: #fef2f2; color: #dc2626; }

  /* ── FILTER BAR ── */
  .filter-bar {
    background: var(--white);
    border-radius: var(--radius);
    padding: 1rem 1.5rem;
    box-shadow: var(--shadow);
    margin-bottom: 1.5rem;
    display: flex;
    align-items: center;
    gap: 1rem;
    flex-wrap: wrap;
  }
  .filter-bar label { font-size: 0.83rem; font-weight: 600; color: var(--gray); }
  .filter-bar input, .filter-bar select {
    padding: 7px 12px;
    border: 1.5px solid var(--border);
    border-radius: 8px;
    font-size: 0.83rem;
    font-family: inherit;
    outline: none;
    transition: border .15s;
  }
  .filter-bar input:focus, .filter-bar select:focus { border-color: var(--blue); }
  .filter-bar input { flex: 1; min-width: 200px; }
  .result-count { margin-left: auto; font-size: 0.82rem; color: var(--gray); }

  /* ── TABLE ── */
  .table-wrap {
    background: var(--white);
    border-radius: var(--radius);
    box-shadow: var(--shadow);
    overflow: hidden;
  }
  .table-header {
    padding: 1rem 1.5rem;
    border-bottom: 1px solid var(--border);
    display: flex;
    align-items: center;
    gap: 10px;
  }
  .table-header h2 { font-size: 1rem; font-weight: 700; color: #1e293b; }

  .table-scroll { overflow-x: auto; }
  table { width: 100%; border-collapse: collapse; font-size: 0.82rem; }
  thead th {
    background: linear-gradient(180deg, #1e3a5f 0%, #243f6b 100%);
    color: var(--white);
    padding: 12px 14px;
    text-align: left;
    font-weight: 600;
    white-space: nowrap;
    position: sticky;
    top: 0;
    cursor: pointer;
    user-select: none;
    transition: background .15s;
  }
  thead th:hover { background: #2d5282; }
  thead th .sort-icon { opacity: .5; margin-left: 4px; }
  thead th.sorted-asc  .sort-icon::after { content: ' ↑'; opacity: 1; }
  thead th.sorted-desc .sort-icon::after { content: ' ↓'; opacity: 1; }
  thead th.sorted-asc  { background: #2d5282; }
  thead th.sorted-desc { background: #2d5282; }

  tbody tr { border-bottom: 1px solid var(--border); transition: background .1s; }
  tbody tr:hover { background: #f8fafc; }
  tbody td { padding: 11px 14px; vertical-align: middle; }

  td.rank-col {
    font-size: 1rem;
    font-weight: 800;
    text-align: center;
    min-width: 50px;
  }
  .rank-top3 { color: var(--accent); }
  .rank-normal { color: var(--gray); }

  td.kabupaten-col { font-weight: 600; color: #1e293b; white-space: nowrap; }

  td.num-col { text-align: right; color: #334155; font-variant-numeric: tabular-nums; }

  td.skor-col {
    text-align: center;
    font-weight: 700;
    font-size: 0.9rem;
  }

  /* Skor bar */
  .skor-bar-wrap {
    display: flex;
    align-items: center;
    gap: 8px;
  }
  .skor-mini-bar {
    flex: 1;
    height: 6px;
    background: var(--border);
    border-radius: 999px;
    overflow: hidden;
    min-width: 60px;
  }
  .skor-mini-fill { height: 100%; border-radius: 999px; }

  /* Kategori badges */
  .badge {
    display: inline-block;
    padding: 3px 10px;
    border-radius: 999px;
    font-size: 0.74rem;
    font-weight: 700;
    white-space: nowrap;
  }
  .badge-danger  { background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; }
  .badge-warning { background: #fffbeb; color: #d97706; border: 1px solid #fde68a; }
  .badge-info    { background: #eff6ff; color: #2563eb; border: 1px solid #bfdbfe; }
  .badge-success { background: #f0fdf4; color: #16a34a; border: 1px solid #bbf7d0; }

  /* Empty state */
  .empty-state { text-align: center; padding: 3rem; color: var(--gray); }
  .empty-state p { margin-top: 8px; font-size: 0.85rem; }

  /* ── LEGEND ── */
  .legend {
    display: flex;
    gap: 1rem;
    flex-wrap: wrap;
    padding: 1rem 1.5rem;
    border-top: 1px solid var(--border);
    background: #f8fafc;
    font-size: 0.78rem;
  }
  .legend-item { display: flex; align-items: center; gap: 6px; }

  /* ── FOOTER ── */
  footer {
    text-align: center;
    padding: 1.5rem;
    color: var(--gray);
    font-size: 0.78rem;
    border-top: 1px solid var(--border);
    background: var(--white);
    margin-top: 2rem;
  }
</style>
</head>
<body>

<header>
  <div class="header-inner">
    <div class="header-icon">📊</div>
    <div class="header-text">
      <h1>SPK Tingkat Kemiskinan Jawa Timur</h1>
      <p>Metode AHP-TOPSIS — {{ count($hasil) }} wilayah dianalisis</p>
    </div>
    <div class="header-actions">
      <a href="{{ route('upload') }}" class="btn btn-outline">← Upload Ulang</a>
      <a href="{{ route('download') }}" class="btn btn-success">⬇ Unduh Excel</a>
    </div>
  </div>
</header>

<main>

  <!-- Summary Cards -->
  <div class="summary-grid">
    @php
      $sangat_tinggi = collect($hasil)->where('kategori','Sangat Tinggi')->count();
      $tinggi        = collect($hasil)->where('kategori','Tinggi')->count();
      $sedang        = collect($hasil)->where('kategori','Sedang')->count();
      $rendah        = collect($hasil)->where('kategori','Rendah')->count();
      $top1          = $hasil[0] ?? null;
    @endphp

    <div class="stat-card">
      <div class="stat-icon" style="background:#fef2f2;">🗺️</div>
      <div class="stat-body">
        <p>Total Wilayah</p>
        <p>{{ count($hasil) }}</p>
      </div>
    </div>
    <div class="stat-card">
      <div class="stat-icon" style="background:#fef2f2;">🔴</div>
      <div class="stat-body">
        <p>Sangat Tinggi</p>
        <p style="color:#dc2626;">{{ $sangat_tinggi }}</p>
      </div>
    </div>
    <div class="stat-card">
      <div class="stat-icon" style="background:#fffbeb;">🟡</div>
      <div class="stat-body">
        <p>Tinggi</p>
        <p style="color:#d97706;">{{ $tinggi }}</p>
      </div>
    </div>
    <div class="stat-card">
      <div class="stat-icon" style="background:#f0fdf4;">🟢</div>
      <div class="stat-body">
        <p>Sedang + Rendah</p>
        <p style="color:#16a34a;">{{ $sedang + $rendah }}</p>
      </div>
    </div>
  </div>

  <!-- AHP Panel -->
  <div class="ahp-panel">
    <button class="ahp-toggle" id="ahpToggle" onclick="toggleAhp()">
      <span>📐 Detail Bobot AHP & Uji Konsistensi</span>
      <span class="ahp-toggle-icon">▼</span>
    </button>
    <div class="ahp-body" id="ahpBody">
      <div class="ahp-grid">

        <!-- Bobot Kriteria -->
        <div class="ahp-section">
          <h4>Bobot Kriteria</h4>
          @php $bobotArr = $ahp['bobot']; @endphp
          @foreach($kriteria as $key => $info)
          @php $pct = round($bobotArr[$key] * 100, 2); @endphp
          <div class="bobot-row">
            <div class="bobot-label">
              {{ $info['label'] }}
              <span style="font-size:0.7rem;padding:1px 5px;border-radius:4px;margin-left:4px;
                background:{{ $info['tipe']==='benefit' ? '#dcfce7' : '#fee2e2' }};
                color:{{ $info['tipe']==='benefit' ? '#16a34a' : '#dc2626' }};">
                {{ strtoupper($info['tipe']) }}
              </span>
            </div>
            <div class="bobot-bar-wrap">
              <div class="bobot-bar" style="width:{{ min($pct*4, 100) }}%;"></div>
            </div>
            <div class="bobot-pct">{{ $pct }}%</div>
          </div>
          @endforeach
        </div>

        <!-- Uji Konsistensi -->
        <div class="ahp-section">
          <h4>Uji Konsistensi</h4>
          <table style="width:100%;font-size:0.83rem;border-collapse:collapse;">
            <tr>
              <td style="padding:8px 0;color:var(--gray);">λ Max</td>
              <td style="padding:8px 0;font-weight:700;">{{ $ahp['lambdaMax'] }}</td>
            </tr>
            <tr>
              <td style="padding:8px 0;color:var(--gray);">CI (Consistency Index)</td>
              <td style="padding:8px 0;font-weight:700;">{{ $ahp['ci'] }}</td>
            </tr>
            <tr>
              <td style="padding:8px 0;color:var(--gray);">CR (Consistency Ratio)</td>
              <td style="padding:8px 0;font-weight:700;">{{ $ahp['cr'] }}</td>
            </tr>
            <tr>
              <td style="padding:8px 0;color:var(--gray);">Nilai RI (n=6)</td>
              <td style="padding:8px 0;font-weight:700;">1.24</td>
            </tr>
          </table>
          <div class="cr-badge {{ $ahp['konsisten'] ? 'cr-ok' : 'cr-bad' }}">
            {{ $ahp['konsisten'] ? '✓ Konsisten (CR < 0.1)' : '✗ Tidak Konsisten (CR ≥ 0.1)' }}
          </div>
          <p style="font-size:0.75rem;color:var(--gray);margin-top:10px;">
            CR &lt; 0.1 berarti penilaian perbandingan berpasangan dapat diterima dan bobot dianggap valid.
          </p>
        </div>
      </div>
    </div>
  </div>

  <!-- Filter Bar -->
  <div class="filter-bar">
    <label>Cari:</label>
    <input type="text" id="searchInput" placeholder="Nama kabupaten/kota..." oninput="filterTable()">
    <label>Kategori:</label>
    <select id="filterKategori" onchange="filterTable()">
      <option value="">Semua</option>
      <option value="Sangat Tinggi">Sangat Tinggi</option>
      <option value="Tinggi">Tinggi</option>
      <option value="Sedang">Sedang</option>
      <option value="Rendah">Rendah</option>
    </select>
    <span class="result-count" id="resultCount">{{ count($hasil) }} wilayah</span>
  </div>

  <!-- Table -->
  <div class="table-wrap">
    <div class="table-header">
      <span>📋</span>
      <h2>Hasil Perangkingan Tingkat Kemiskinan</h2>
      <span style="margin-left:auto;font-size:0.78rem;color:var(--gray);">Klik header untuk mengurutkan</span>
    </div>

    <div class="table-scroll">
      <table id="mainTable">
        <thead>
          <tr>
            <th onclick="sortTable(0)"   data-col="0">Rank<span class="sort-icon"></span></th>
            <th onclick="sortTable(1)"   data-col="1">Kabupaten/Kota<span class="sort-icon"></span></th>
            <th onclick="sortTable(2)"   data-col="2">Jml Penduduk<br><small style="font-weight:400;opacity:.7">(Ribu)</small><span class="sort-icon"></span></th>
            <th onclick="sortTable(3)"   data-col="3">Pengangguran<br><small style="font-weight:400;opacity:.7">(%)</small><span class="sort-icon"></span></th>
            <th onclick="sortTable(4)"   data-col="4">Upah Min<br><small style="font-weight:400;opacity:.7">(Rp)</small><span class="sort-icon"></span></th>
            <th onclick="sortTable(5)"   data-col="5">PDRB<br><small style="font-weight:400;opacity:.7">(Rp)</small><span class="sort-icon"></span></th>
            <th onclick="sortTable(6)"   data-col="6">Garis Kemiskinan<br><small style="font-weight:400;opacity:.7">(Rp)</small><span class="sort-icon"></span></th>
            <th onclick="sortTable(7)"   data-col="7">Pddk Miskin<br><small style="font-weight:400;opacity:.7">(Ribu Jiwa)</small><span class="sort-icon"></span></th>
            <th onclick="sortTable(8)"   data-col="8">Skor TOPSIS<span class="sort-icon"></span></th>
            <th onclick="sortTable(9)"   data-col="9">Kategori<span class="sort-icon"></span></th>
          </tr>
        </thead>
        <tbody id="tableBody">
          @foreach($hasil as $item)
          <tr data-kategori="{{ $item['kategori'] }}" data-kabupaten="{{ strtolower($item['kabupaten']) }}">
            <td class="rank-col">
              <span class="{{ $item['ranking'] <= 3 ? 'rank-top3' : 'rank-normal' }}">
                {{ $item['ranking'] <= 3 ? ['🥇','🥈','🥉'][$item['ranking']-1] : '#'.$item['ranking'] }}
              </span>
            </td>
            <td class="kabupaten-col">{{ $item['kabupaten'] }}</td>
            <td class="num-col">{{ number_format($item['jumlah_penduduk'], 2) }}</td>
            <td class="num-col">{{ number_format($item['tingkat_pengangguran'], 2) }}%</td>
            <td class="num-col">{{ 'Rp '.number_format($item['upah_minimum'], 0, ',', '.') }}</td>
            <td class="num-col">{{ 'Rp '.number_format($item['pdrb'], 0, ',', '.') }}</td>
            <td class="num-col">{{ 'Rp '.number_format($item['garis_kemiskinan'], 0, ',', '.') }}</td>
            <td class="num-col">{{ number_format($item['penduduk_miskin'], 2) }}</td>
            <td class="skor-col" data-skor="{{ $item['skor'] }}">
              <div class="skor-bar-wrap">
                @php
                  $skor = $item['skor'];
                  $color = match($item['kategori']) {
                    'Sangat Tinggi' => '#dc2626',
                    'Tinggi'        => '#f59e0b',
                    'Sedang'        => '#3b82f6',
                    default         => '#16a34a',
                  };
                @endphp
                <div class="skor-mini-bar">
                  <div class="skor-mini-fill" style="width:{{ round($skor*100, 1) }}%;background:{{ $color }};"></div>
                </div>
                <span style="color:{{ $color }};min-width:52px;text-align:right;">{{ number_format($skor, 4) }}</span>
              </div>
            </td>
            <td>
              <span class="badge badge-{{ $item['kategori_class'] }}">{{ $item['kategori'] }}</span>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>

      <div class="empty-state" id="emptyState" style="display:none;">
        🔍
        <p>Tidak ada data yang cocok dengan pencarian.</p>
      </div>
    </div>

    <!-- Legend -->
    <div class="legend">
      <strong style="font-size:0.78rem;color:#1e293b;">Kategori:</strong>
      <div class="legend-item"><span class="badge badge-danger">Sangat Tinggi</span> Skor ≥ 0.65</div>
      <div class="legend-item"><span class="badge badge-warning">Tinggi</span> 0.50 – 0.64</div>
      <div class="legend-item"><span class="badge badge-info">Sedang</span> 0.35 – 0.49</div>
      <div class="legend-item"><span class="badge badge-success">Rendah</span> &lt; 0.35</div>
    </div>
  </div>

</main>

<footer>
  &copy; {{ date('Y') }} &nbsp;·&nbsp; SPK Kemiskinan Jawa Timur &nbsp;·&nbsp; AHP-TOPSIS &nbsp;·&nbsp;
  Diproses pada {{ now()->format('d/m/Y H:i') }}
</footer>

<script>
// ── AHP Toggle ──
function toggleAhp() {
  const body   = document.getElementById('ahpBody');
  const toggle = document.getElementById('ahpToggle');
  const isOpen = body.classList.toggle('open');
  toggle.classList.toggle('open', isOpen);
}

// ── Filter ──
function filterTable() {
  const q   = document.getElementById('searchInput').value.toLowerCase();
  const kat = document.getElementById('filterKategori').value;
  const rows = document.querySelectorAll('#tableBody tr');
  let visible = 0;

  rows.forEach(row => {
    const kabMatch = row.dataset.kabupaten.includes(q);
    const katMatch = !kat || row.dataset.kategori === kat;
    if (kabMatch && katMatch) { row.style.display = ''; visible++; }
    else                      { row.style.display = 'none'; }
  });

  document.getElementById('resultCount').textContent = visible + ' wilayah';
  document.getElementById('emptyState').style.display = visible === 0 ? 'block' : 'none';
}

// ── Sort ──
let sortState = { col: -1, dir: 'asc' };

function sortTable(col) {
  const tbody = document.getElementById('tableBody');
  const rows  = Array.from(tbody.querySelectorAll('tr'));

  // Update state
  if (sortState.col === col) {
    sortState.dir = sortState.dir === 'asc' ? 'desc' : 'asc';
  } else {
    sortState.col = col;
    sortState.dir = 'asc';
  }

  // Update header UI
  document.querySelectorAll('thead th').forEach((th, i) => {
    th.classList.remove('sorted-asc','sorted-desc');
    if (i === col) th.classList.add('sorted-' + sortState.dir);
  });

  rows.sort((a, b) => {
    const aVal = a.cells[col]?.textContent?.trim() || '';
    const bVal = b.cells[col]?.textContent?.trim() || '';

    // Numeric columns
    const numCols = [0, 2, 3, 8];
    let cmp;
    if (numCols.includes(col)) {
      cmp = parseFloat(aVal.replace(/[^0-9.-]/g,'')) - parseFloat(bVal.replace(/[^0-9.-]/g,''));
    } else {
      cmp = aVal.localeCompare(bVal, 'id');
    }
    return sortState.dir === 'asc' ? cmp : -cmp;
  });

  rows.forEach(r => tbody.appendChild(r));
}

// Animate bobot bars on load
window.addEventListener('load', () => {
  document.querySelectorAll('.bobot-bar').forEach(bar => {
    const w = bar.style.width;
    bar.style.width = '0';
    setTimeout(() => bar.style.width = w, 100);
  });
});
</script>
</body>
</html>
