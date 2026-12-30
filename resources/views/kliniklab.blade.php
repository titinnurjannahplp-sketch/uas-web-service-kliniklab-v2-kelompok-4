<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>KlinikLab - Dashboard Laboratorium</title>
  <style>
    :root {
      --bg-app: #f4f7fb;
      --bg-card: #ffffff;
      --sidebar-bg: #0f1c33;
      --sidebar-hover: #1b2e4d;
      --sidebar-active: #2563eb;
      --ink-main: #0f172a;
      --ink-muted: #64748b;
      --line: #e2e8f0;
      --radius-xl: 18px;
      --radius-md: 10px;
      --shadow-card: 0 2px 10px rgba(15, 23, 42, 0.04);
    }

    * { box-sizing: border-box; font-family: "Plus Jakarta Sans", "Segoe UI", system-ui, -apple-system, sans-serif; }

    body {
      margin: 0;
      background: var(--bg-app);
      color: var(--ink-main);
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    .top-header-bar {
      width: 100%;
      background: #0f1c33;
      color: #ffffff;
      padding: 16px 28px;
      border-bottom: 1px solid rgba(255, 255, 255, 0.08);
      display: flex;
      align-items: center;
      gap: 14px;
      position: sticky;
      top: 0;
      z-index: 50;
    }

    .top-header-icon {
      width: 44px;
      height: 44px;
      border-radius: 12px;
      background: rgba(56, 189, 248, 0.16);
      border: 1px solid rgba(56, 189, 248, 0.35);
      display: grid;
      place-items: center;
      color: #38bdf8;
      font-size: 20px;
      font-weight: 800;
      flex-shrink: 0;
    }

    .top-header-text {
      display: flex;
      align-items: baseline;
      gap: 12px;
      flex-wrap: wrap;
    }

    .top-header-title {
      font-size: 21px;
      font-weight: 800;
      color: #ffffff;
      line-height: 1.2;
    }

    .top-header-sub {
      font-size: 14px;
      color: #94a3b8;
    }

    .app-shell {
      display: flex;
      flex: 1;
      min-width: 0;
    }

    .sidebar {
      width: 244px;
      flex-shrink: 0;
      background: var(--sidebar-bg);
      color: #e2e8f0;
      padding: 20px 14px;
      display: flex;
      flex-direction: column;
      gap: 20px;
      position: sticky;
      top: 77px;
      min-height: calc(100vh - 77px);
      z-index: 40;
    }

    .nav-list { display: flex; flex-direction: column; gap: 6px; }
    .nav-item {
      width: 100%; border: none; background: transparent; color: #cbd5e1;
      padding: 11px 14px; border-radius: var(--radius-md); font-size: 13.5px; font-weight: 600;
      display: flex; align-items: center; gap: 11px; cursor: pointer; text-align: left;
      transition: background 0.15s ease, color 0.15s ease;
    }
    .nav-item:hover { background: var(--sidebar-hover); color: #ffffff; }
    .nav-item.active {
      background: var(--sidebar-active); color: #ffffff;
      box-shadow: 0 4px 12px rgba(37, 99, 235, 0.35);
    }

    .main-col { flex: 1; min-width: 0; display: flex; flex-direction: column; }

    .search-wrap { flex: 1; max-width: 440px; position: relative; }
    .search-input {
      width: 100%; padding: 10px 14px 10px 36px; border-radius: var(--radius-md);
      border: 1px solid var(--line); background: #f8fafc; font-size: 13.5px; color: var(--ink-main);
    }
    .search-glyph { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--ink-muted); font-size: 13px; pointer-events: none; }

    .workspace { padding: 24px 28px 36px; max-width: 1400px; width: 100%; }
    h1 { margin: 0 0 18px; font-size: 24px; font-weight: 800; letter-spacing: -0.02em; color: var(--ink-main); }

    .kpi-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 16px; margin-bottom: 22px; }
    .kpi-card {
      border-radius: var(--radius-xl); padding: 18px 20px; border: 1px solid var(--line);
      box-shadow: var(--shadow-card); display: flex; justify-content: space-between; align-items: flex-start; gap: 12px;
    }
    .kpi-indigo { background: linear-gradient(145deg, #ffffff 35%, #eef2ff 100%); border-color: #e0e7ff; }
    .kpi-amber  { background: linear-gradient(145deg, #ffffff 35%, #fffbeb 100%); border-color: #fef3c7; }
    .kpi-green  { background: linear-gradient(145deg, #ffffff 35%, #ecfdf5 100%); border-color: #d1fae5; }
    .kpi-rose   { background: linear-gradient(145deg, #ffffff 35%, #fff1f2 100%); border-color: #ffe4e6; }

    .kpi-label { font-size: 12.5px; font-weight: 600; color: #475569; }
    .kpi-value { font-size: 30px; font-weight: 800; margin: 6px 0 10px; line-height: 1.05; }
    .kpi-indigo .kpi-value { color: #3730a3; }
    .kpi-amber  .kpi-value { color: #b45309; }
    .kpi-green  .kpi-value { color: #047857; }
    .kpi-rose   .kpi-value { color: #be123c; }

    .kpi-chip { display: inline-block; font-size: 11px; font-weight: 700; padding: 4px 10px; border-radius: 999px; }
    .kpi-indigo .kpi-chip { background: #e0e7ff; color: #4338ca; }
    .kpi-amber  .kpi-chip { background: #fef3c7; color: #b45309; }
    .kpi-green  .kpi-chip { background: #d1fae5; color: #047857; }
    .kpi-rose   .kpi-chip { background: #ffe4e6; color: #be123c; }

    .kpi-badge-icon {
      width: 40px; height: 40px; border-radius: 12px; display: grid; place-items: center;
      font-size: 17px; font-weight: 700; flex-shrink: 0; color: #ffffff;
    }
    .kpi-indigo .kpi-badge-icon { background: #4f46e5; }
    .kpi-amber  .kpi-badge-icon { background: #d97706; }
    .kpi-green  .kpi-badge-icon { background: #059669; }
    .kpi-rose   .kpi-badge-icon { background: #e11d48; }

    .split-grid { display: grid; grid-template-columns: minmax(0, 1.75fr) minmax(300px, 1fr); gap: 18px; align-items: start; }

    .card {
      background: var(--bg-card); border: 1px solid var(--line); border-radius: var(--radius-xl);
      padding: 20px 22px; box-shadow: var(--shadow-card); margin-bottom: 18px;
    }

    .card-top { display: flex; justify-content: space-between; align-items: center; gap: 12px; margin-bottom: 16px; flex-wrap: wrap; }
    .card-heading { margin: 0; font-size: 16px; font-weight: 800; color: var(--ink-main); }

    .filter-select {
      padding: 7px 12px; border-radius: var(--radius-md); border: 1px solid var(--line);
      background: #f8fafc; font-size: 12.5px; font-weight: 600; color: #334155; cursor: pointer;
    }

    .table-wrap { width: 100%; overflow-x: auto; }
    table { width: 100%; border-collapse: collapse; font-size: 13px; }
    th, td { padding: 12px 10px; border-bottom: 1px solid #f1f5f9; text-align: left; vertical-align: middle; }
    th { font-size: 11px; font-weight: 700; letter-spacing: 0.04em; text-transform: uppercase; color: var(--ink-muted); border-bottom: 1px solid var(--line); }

    .req-code { color: #4f46e5; font-weight: 700; text-decoration: none; cursor: pointer; }
    .prio-pill { display: inline-block; padding: 4px 10px; border-radius: 999px; font-size: 11px; font-weight: 700; }
    .prio-rutin { background: #e0f2fe; color: #0369a1; }
    .prio-stat  { background: #ffe4e6; color: #be123c; }

    .badge { display: inline-block; padding: 3px 9px; border-radius: 999px; font-size: 11px; font-weight: 700; }
    .b-diterima { background: #e0f2fe; color: #0369a1; }
    .b-diproses { background: #fef3c7; color: #b45309; }
    .b-selesai  { background: #dcfce7; color: #15803d; }

    .btn-link { background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; border-radius: 8px; padding: 5px 10px; font-size: 12px; font-weight: 700; cursor: pointer; }

    .preview-kicker { font-size: 10.5px; font-weight: 800; letter-spacing: 0.06em; text-transform: uppercase; color: var(--ink-muted); margin-bottom: 6px; }
    .preview-patient { font-size: 15px; font-weight: 800; color: var(--ink-main); }
    .preview-sub { font-size: 12px; color: var(--ink-muted); margin-top: 2px; margin-bottom: 16px; }
    .biomarker-item { padding-top: 12px; margin-top: 12px; border-top: 1px solid #f1f5f9; }
    .biomarker-head { display: flex; justify-content: space-between; align-items: baseline; font-size: 13px; font-weight: 700; }
    .biomarker-status-ok { color: #059669; font-size: 11.5px; font-weight: 700; margin-top: 4px; }
    .biomarker-status-hi { color: #d97706; font-size: 11.5px; font-weight: 700; margin-top: 4px; }

    .form-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px 16px; }
    .form-group { display: flex; flex-direction: column; gap: 6px; }
    .form-group.full { grid-column: 1 / -1; }
    label { font-size: 12.5px; font-weight: 700; color: #334155; }
    input, select, textarea {
      width: 100%; padding: 9px 12px; border-radius: var(--radius-md); border: 1px solid #cbd5e1;
      background: #ffffff; font-size: 13.5px; color: var(--ink-main);
    }
    input[readonly] { background: #f1f5f9; color: #475569; }
    .btn-row { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 16px; }
    button.btn { border: none; border-radius: var(--radius-md); padding: 9px 15px; font-size: 13px; font-weight: 700; cursor: pointer; }
    .btn-primary { background: #2563eb; color: #ffffff; }
    .btn-warning { background: #fef3c7; color: #b45309; }
    .btn-success { background: #059669; color: #ffffff; }
    .btn-info    { background: #e0f2fe; color: #0369a1; }
    .btn-secondary { background: #f1f5f9; color: #0f172a; border: 1px solid var(--line); }

    .mono-box {
      background: #0f172a; color: #e2e8f0; border-radius: var(--radius-md);
      padding: 14px; font-family: Consolas, monospace; font-size: 12.5px;
      white-space: pre-wrap; word-break: break-word; margin: 0;
    }

    @media (max-width: 1080px) {
      .kpi-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
      .split-grid { grid-template-columns: 1fr; }
    }

    @media (max-width: 760px) {
      .app-shell { flex-direction: column; }
      .sidebar { width: 100%; min-height: auto; position: static; padding: 12px; }
      .nav-list { flex-direction: row; flex-wrap: wrap; }
      .nav-item { width: auto; flex: 1 1 auto; }
      .kpi-grid, .form-grid { grid-template-columns: 1fr; }
      .workspace { padding: 16px; }
    }
  </style>
</head>
<body>
  <div class="top-header-bar">
    <div class="top-header-icon">&#9879;</div>
    <div class="top-header-text">
      <span class="top-header-title">KlinikLab</span>
      <span class="top-header-sub">Sistem Laboratorium</span>
    </div>
  </div>

  <div class="app-shell">
    <aside class="sidebar">
      <nav class="nav-list" id="menuNav" aria-label="Menu Utama">
        <button type="button" id="nav-dashboard" class="nav-item active" onclick="return goMenu('dashboard');">
          <span>&#9638;</span> <span>Dashboard</span>
        </button>
        <button type="button" id="nav-permintaan" class="nav-item" onclick="return goMenu('permintaan');">
          <span>&#128196;</span> <span>Permintaan Lab</span>
        </button>
        <button type="button" id="nav-hasil" class="nav-item" onclick="return goMenu('hasil');">
          <span>&#128203;</span> <span>Hasil Lab</span>
        </button>
        <button type="button" id="nav-pasien" class="nav-item" onclick="return goMenu('pasien');">
          <span>&#128101;</span> <span>Pasien</span>
        </button>
        <button type="button" id="nav-pengaturan" class="nav-item" onclick="return goMenu('pengaturan');">
          <span>&#9881;</span> <span>Pengaturan</span>
        </button>
      </nav>
    </aside>

    <div class="main-col">
      <main class="workspace">
        <div style="display:flex;align-items:center;gap:10px;margin-bottom:14px;">
          <h1 id="pageTitle" style="margin:0;">Dashboard</h1>
        </div>

        <!-- PANEL 1: DASHBOARD -->
        <section id="panel-dashboard" style="display:block;">
          <div class="kpi-grid">
            <div class="kpi-card kpi-indigo">
              <div>
                <div class="kpi-label">Total Permintaan</div>
                <div class="kpi-value">-</div>
                <span class="kpi-chip">+12% dari sebelumnya</span>
              </div>
              <div class="kpi-badge-icon">&#128196;</div>
            </div>

            <div class="kpi-card kpi-amber">
              <div>
                <div class="kpi-label">Menunggu Proses</div>
                <div class="kpi-value">-</div>
                <span class="kpi-chip">Sedang antrean</span>
              </div>
              <div class="kpi-badge-icon">&#129514;</div>
            </div>

            <div class="kpi-card kpi-green">
              <div>
                <div class="kpi-label">Selesai Hari Ini</div>
                <div class="kpi-value">-</div>
                <span class="kpi-chip">86% target harian</span>
              </div>
              <div class="kpi-badge-icon">&#10003;</div>
            </div>

            <div class="kpi-card kpi-rose">
              <div>
                <div class="kpi-label">Sampel Kritis</div>
                <div class="kpi-value">-</div>
                <span class="kpi-chip">Butuh perhatian segera</span>
              </div>
              <div class="kpi-badge-icon">&#9888;</div>
            </div>
          </div>

          <div class="split-grid">
            <div class="card">
              <div class="card-top">
                <h2 class="card-heading">Daftar Permintaan Lab</h2>
                <select id="statusFilter" class="filter-select" onchange="filterDashboardRows()">
                  <option value="ALL">Semua Status</option>
                  <option value="RUTIN">Rutin</option>
                  <option value="STAT">URGENT / Kritis</option>
                </select>
              </div>

              <div class="table-wrap">
                <table>
                  <thead>
                    <tr>
                      <th>ID PERMINTAAN</th>
                      <th>NAMA PASIEN</th>
                      <th>JENIS PEMERIKSAAN</th>
                      <th>WAKTU</th>
                      <th>PRIORITAS</th>
                    </tr>
                  </thead>
                  <tbody id="dashboardTableBody">
                    <tr><td colspan="5">Memuat data permintaan lab...</td></tr>
                  </tbody>
                </table>
              </div>
            </div>

            <aside id="preview" class="card">
              <h2 class="card-heading" style="margin-bottom:14px;">Pratinjau Hasil &amp; Rentang Referensi</h2>
              <div class="preview-kicker">Pasien Terpilih</div>
              <div class="preview-patient" id="previewPatient">-</div>
              <div class="preview-sub" id="previewSub">Pilih baris permintaan pada tabel</div>

              <div id="previewBiomarkers"></div>
            </aside>
          </div>
        </section>

        <!-- PANEL 2: PERMINTAAN LAB -->
        <section id="panel-permintaan" style="display:none;">
          <div class="card">
            <div class="card-top">
              <h2 class="card-heading">Data Permintaan Laboratorium</h2>
              <div style="display:flex; gap:8px;">
                <button type="button" class="btn btn-primary" onclick="return goMenu('pasien');">+ Permintaan Baru</button>
                <button type="button" id="btnRefresh" class="btn btn-secondary" onclick="loadRequests()">Refresh Data</button>
              </div>
            </div>

            <div class="search-wrap" style="max-width: 100%; margin-bottom: 16px;">
              <span class="search-glyph">&#128269;</span>
              <input id="permintaanSearch" type="search" class="search-input" placeholder="Cari pasien, ID permintaan, atau tes..." oninput="filterPermintaanRows()" />
            </div>

            <div class="table-wrap">
              <table>
                <thead>
                  <tr>
                    <th>#</th>
                    <th>Request ID</th>
                    <th>Kode Pasien</th>
                    <th>Nama Pasien</th>
                    <th>Pemeriksaan</th>
                    <th>Dokter</th>
                    <th>Status</th>
                    <th>Aksi</th>
                  </tr>
                </thead>
                <tbody id="tableBody">
                  <tr><td colspan="8">Belum ada data.</td></tr>
                </tbody>
              </table>
            </div>
          </div>
        </section>

        <!-- PANEL 3: HASIL LAB -->
        <section id="panel-hasil" style="display:none;">
          <div class="card">
            <h2 class="card-heading" style="margin-bottom:14px;">Pemrosesan Sampel &amp; Input Hasil</h2>
            <div class="form-grid">
              <div class="form-group">
                <label for="target_patient">Kode Pasien</label>
                <input id="target_patient" type="text" placeholder="Otomatis terisi saat pilih dari daftar" readonly />
              </div>
              <div class="form-group">
                <label for="target_patient_name">Nama Pasien</label>
                <input id="target_patient_name" type="text" placeholder="Otomatis terisi saat pilih dari daftar" readonly />
              </div>
              <div class="form-group full">
                <label for="target_id">ID Permintaan (Request ID)</label>
                <input id="target_id" type="text" placeholder="Contoh: LABREQ-20260303-0001" />
              </div>
            </div>
            <div class="btn-row">
              <button type="button" class="btn btn-warning" onclick="updateStatus('DIPROSES')">Tandai DIPROSES</button>
              <button type="button" class="btn btn-success" onclick="updateStatus('SELESAI')">Tandai SELESAI</button>
              <button type="button" class="btn btn-info" onclick="getResults()">Ambil Hasil (GET)</button>
            </div>

            <hr style="border:0; border-top:1px solid var(--line); margin:20px 0;" />

            <h2 class="card-heading" style="margin-bottom:14px;">Kirim Hasil Pemeriksaan</h2>
            <div class="form-grid">
              <div class="form-group">
                <label for="res_param">Parameter</label>
                <input id="res_param" type="text" value="Hemoglobin" />
              </div>
              <div class="form-group">
                <label for="res_val">Nilai Hasil</label>
                <input id="res_val" type="text" value="14.2" />
              </div>
              <div class="form-group">
                <label for="res_unit">Satuan</label>
                <input id="res_unit" type="text" value="g/dL" />
              </div>
            </div>
            <div class="btn-row">
              <button type="button" id="btnKirimHasil" class="btn btn-primary" onclick="submitResult()">Kirim Hasil Lab</button>
              <button type="button" class="btn btn-secondary" onclick="goMenu('pengaturan')">Lihat Log API</button>
            </div>
            <div id="hasilFeedback" style="margin-top:12px; font-size:13.5px; font-weight:600; color:#0f172a;"></div>

            <hr style="border:0; border-top:1px solid var(--line); margin:20px 0;" />

            <h2 class="card-heading" style="margin-bottom:10px;">Ringkasan Hasil Tersimpan</h2>
            <pre id="resultSummaryBox" class="mono-box">Belum ada hasil pemeriksaan yang ditampilkan.</pre>
          </div>

          <div class="card" style="margin-top:18px;">
            <div class="card-top">
              <h2 class="card-heading">Tabel Hasil Pemeriksaan Terakhir</h2>
              <span id="resultReqBadge" style="font-size:12.5px;font-weight:700;color:#2563eb;">Belum ada Request ID dipilih</span>
            </div>
            <div class="table-wrap">
              <table>
                <thead>
                  <tr>
                    <th>Request ID</th>
                    <th>Pasien</th>
                    <th>Parameter</th>
                    <th>Nilai Hasil</th>
                    <th>Satuan</th>
                    <th>Status</th>
                  </tr>
                </thead>
                <tbody id="hasilTableBody">
                  <tr><td colspan="6">Belum ada data hasil pemeriksaan. Klik <strong>Kirim Hasil Lab</strong> atau <strong>Ambil Hasil (GET)</strong>.</td></tr>
                </tbody>
              </table>
            </div>
          </div>
        </section>

        <!-- PANEL 4: PASIEN -->
        <section id="panel-pasien" style="display:none;">
          <div class="card">
            <h2 class="card-heading" style="margin-bottom:14px;">Registrasi Pasien &amp; Permintaan Pemeriksaan</h2>
            <form id="formRequest">
              <div class="form-grid">
                <div class="form-group">
                  <label for="patient_code">Kode Pasien</label>
                  <input id="patient_code" name="patient_code" type="text" value="PSN-0001" readonly required />
                </div>
                <div class="form-group">
                  <label for="patient_name">Nama Pasien</label>
                  <input id="patient_name" name="patient_name" type="text" placeholder="Masukkan nama pasien" required />
                </div>
                <div class="form-group">
                  <label for="doctor_code">Kode Dokter</label>
                  <input id="doctor_code" name="doctor_code" type="text" value="DOK-002" required />
                </div>
                <div class="form-group">
                  <label for="test_code">Jenis Pemeriksaan</label>
                  <select id="test_code" name="test_code" required>
                    <option value="LAB-DARAH-01">LAB-DARAH-01 (Darah rutin)</option>
                    <option value="LAB-GULA-01">LAB-GULA-01 (Gula darah puasa)</option>
                    <option value="LAB-URIN-01">LAB-URIN-01 (Urinalisis lengkap)</option>
                    <option value="LAB-GOL-01">LAB-GOL-01 (Golongan darah)</option>
                    <option value="LAB-ASAM-01">LAB-ASAM-01 (Asam urat)</option>
                  </select>
                </div>
                <div class="form-group">
                  <label for="priority">Prioritas</label>
                  <select id="priority" name="priority">
                    <option value="NORMAL">NORMAL</option>
                    <option value="URGENT">URGENT</option>
                  </select>
                </div>
                <div class="form-group">
                  <label for="notes">Catatan</label>
                  <input id="notes" name="notes" type="text" value="Pemeriksaan rutin (simulasi)" />
                </div>
              </div>
              <div class="btn-row">
                <button type="submit" class="btn btn-primary">Kirim Permintaan</button>
              </div>
            </form>
          </div>
        </section>

        <!-- PANEL 5: PENGATURAN -->
        <section id="panel-pengaturan" style="display:none;">
          <div class="card">
            <div class="card-top">
              <h2 class="card-heading">Pengaturan &amp; Log Respons API</h2>
              <span id="httpStatus">Status: -</span>
            </div>
            <pre id="jsonLog" class="mono-box">Menunggu aktivitas API.</pre>
          </div>
        </section>
      </main>
    </div>
  </div>

  <script>
    const API_BASE = '/api/v1';
    const TOKEN = 'kliniklab-secret-token-2026';
    const resultsCache = {};

    const TEST_NAMES = {
      'LAB-DARAH-01': 'Darah rutin',
      'LAB-GULA-01': 'Gula darah puasa',
      'LAB-URIN-01': 'Urinalisis lengkap',
      'LAB-GOL-01': 'Golongan darah',
      'LAB-ASAM-01': 'Asam urat'
    };

    function resolveTestName(row) {
      const code = String(row?.test_code || '').trim();
      const rawName = String(row?.test_name || '').trim();
      if (!rawName || rawName.toLowerCase() === 'pemeriksaan laboratorium') {
        return TEST_NAMES[code] || rawName || code || '-';
      }
      return rawName;
    }

    const MENU_CONFIG = {
      dashboard:  { panel: 'panel-dashboard',  btn: 'nav-dashboard',  title: 'Dashboard' },
      permintaan: { panel: 'panel-permintaan', btn: 'nav-permintaan', title: 'Permintaan Lab' },
      hasil:      { panel: 'panel-hasil',      btn: 'nav-hasil',      title: 'Hasil Lab' },
      pasien:     { panel: 'panel-pasien',     btn: 'nav-pasien',     title: 'Pasien' },
      pengaturan: { panel: 'panel-pengaturan', btn: 'nav-pengaturan', title: 'Pengaturan' }
    };

    function goMenu(key) {
      const target = MENU_CONFIG[key] || MENU_CONFIG.dashboard;

      Object.keys(MENU_CONFIG).forEach(function (k) {
        const cfg = MENU_CONFIG[k];
        const sec = document.getElementById(cfg.panel);
        const btn = document.getElementById(cfg.btn);
        if (sec) sec.style.display = (k === key) ? 'block' : 'none';
        if (btn) btn.classList.toggle('active', k === key);
      });

      const h1 = document.getElementById('pageTitle');
      if (h1) h1.textContent = target.title;

      if (key === 'pasien') {
        const inp = document.getElementById('patient_name');
        if (inp) setTimeout(function () { inp.focus(); }, 20);
      }
      return false;
    }

    function extractResultRows(dataObj) {
      const resData = dataObj?.data?.result || dataObj?.data || dataObj?.result || dataObj;
      const rows = Array.isArray(resData) ? resData : (resData && typeof resData === 'object' ? [resData] : []);
      return rows.filter(r => r && (r.parameter !== undefined || r.value !== undefined || r.unit !== undefined));
    }

    function buildBiomarkerHtml(rows) {
      if (!Array.isArray(rows) || rows.length === 0) {
        return `
          <div class="biomarker-item">
            <div class="biomarker-head"><span>Menunggu data hasil pemeriksaan</span></div>
            <div class="preview-sub" style="margin-bottom:0;">Isi atau ambil hasil di menu Hasil Lab untuk melihat nilai biomarker.</div>
          </div>
        `;
      }
      return rows.map(r => {
        const isUnvalidated = r.validated === false;
        const statusCls = isUnvalidated ? 'biomarker-status-hi' : 'biomarker-status-ok';
        const statusTxt = isUnvalidated ? 'Belum Validasi' : 'Tercatat';
        return `
          <div class="biomarker-item">
            <div class="biomarker-head"><span>${r.parameter ?? 'Parameter'}: ${r.value ?? '-'} ${r.unit ?? ''}</span></div>
            <div class="${statusCls}">${statusTxt}</div>
          </div>
        `;
      }).join('');
    }

    async function selectPreview(patient, sub, bioHtml = '', reqId = '') {
      const pEl = document.getElementById('previewPatient');
      const sEl = document.getElementById('previewSub');
      const bioEl = document.getElementById('previewBiomarkers');
      if (pEl) pEl.textContent = patient;
      if (sEl) sEl.textContent = sub;
      if (!bioEl) return;

      if (bioHtml) {
        bioEl.innerHTML = bioHtml;
        return;
      }

      if (reqId && Array.isArray(resultsCache[reqId]) && resultsCache[reqId].length > 0) {
        bioEl.innerHTML = buildBiomarkerHtml(resultsCache[reqId]);
        return;
      }

      bioEl.innerHTML = buildBiomarkerHtml([]);

      if (reqId) {
        try {
          const res = await fetch(`${API_BASE}/lab-requests/${encodeURIComponent(reqId)}/results`, {
            headers: { 'Authorization': `Bearer ${TOKEN}`, 'Accept': 'application/json' }
          });
          if (!res.ok) return;
          const dataObj = await res.json();
          const validRows = extractResultRows(dataObj);
          if (validRows.length > 0) {
            resultsCache[reqId] = validRows;
            const currentSub = document.getElementById('previewSub')?.textContent || '';
            if (currentSub.includes(reqId)) {
              bioEl.innerHTML = buildBiomarkerHtml(validRows);
            }
          }
        } catch (e) {
          // Biarkan tampil pesan menunggu jika gagal mengambil hasil
        }
      }
    }

    function renderDashboardFromApi(items) {
      const list = Array.isArray(items) ? items : [];
      const totalEl = document.querySelector('.kpi-indigo .kpi-value');
      const pendingEl = document.querySelector('.kpi-amber .kpi-value');
      const doneEl = document.querySelector('.kpi-green .kpi-value');
      const critEl = document.querySelector('.kpi-rose .kpi-value');

      const pendingCount = list.filter(r => String(r.status || '').toUpperCase() !== 'SELESAI').length;
      const doneCount = list.filter(r => String(r.status || '').toUpperCase() === 'SELESAI').length;
      const critCount = list.filter(r => {
        const p = String(r.priority || '').toUpperCase();
        return p === 'URGENT' || p === 'CITO' || p.includes('STAT');
      }).length;

      if (totalEl) totalEl.textContent = String(list.length);
      if (pendingEl) pendingEl.textContent = String(pendingCount);
      if (doneEl) doneEl.textContent = String(doneCount);
      if (critEl) critEl.textContent = String(critCount);

      const tbody = document.getElementById('dashboardTableBody');
      if (!tbody) return;

      if (list.length === 0) {
        tbody.innerHTML = '<tr><td colspan="5">Belum ada data permintaan lab.</td></tr>';
        selectPreview('-', 'Belum ada data permintaan lab');
        return;
      }

      const apiRowsHtml = list.map(row => {
        const reqId = String(row.request_id ?? row.id ?? '');
        const pName = String(row.patient_name ?? '-');
        const pCode = String(row.patient_code ?? '-');
        const tName = resolveTestName(row);
        const prioRaw = String(row.priority || 'NORMAL').toUpperCase();
        const isUrgent = prioRaw === 'URGENT' || prioRaw === 'CITO' || prioRaw.includes('STAT');
        const prioClass = isUrgent ? 'prio-stat' : 'prio-rutin';
        const prioLabel = isUrgent ? 'URGENT / Kritis' : 'Rutin';
        const wkt = row.created_at ? String(row.created_at).slice(0, 16).replace('T', ' ') : 'Baru saja';
        const subText = `${reqId} • ${tName} (${pCode})`;
        const safeName = pName.replace(/'/g, '');
        const safeSub = subText.replace(/'/g, '');
        const safeReqId = reqId.replace(/'/g, '');

        return `
          <tr onclick="selectPreview('${safeName}', '${safeSub}', '', '${safeReqId}')" style="cursor:pointer;">
            <td><a href="javascript:void(0)" class="req-code" onclick="event.stopPropagation(); fillTarget('${safeReqId}', '${pCode.replace(/'/g, '')}', '${safeName}')">${reqId}</a></td>
            <td><strong>${pName}</strong></td>
            <td>${tName}</td>
            <td>${wkt}</td>
            <td><span class="prio-pill ${prioClass}">${prioLabel}</span></td>
          </tr>
        `;
      }).join('');

      tbody.innerHTML = apiRowsHtml;

      const first = list[0];
      const firstReqId = String(first.request_id ?? first.id ?? '');
      const firstName = String(first.patient_name ?? '-');
      const firstCode = String(first.patient_code ?? '-');
      const firstTest = resolveTestName(first);
      selectPreview(firstName, `${firstReqId} • ${firstTest} (${firstCode})`, '', firstReqId);

      filterDashboardRows();
    }

    function filterDashboardRows() {
      const prio = document.getElementById('statusFilter')?.value || 'ALL';
      document.querySelectorAll('#dashboardTableBody tr').forEach(function (tr) {
        const txt = tr.textContent.toLowerCase();
        const matchP = prio === 'ALL'
          || (prio === 'RUTIN' && txt.includes('rutin'))
          || (prio === 'STAT' && (txt.includes('urgent') || txt.includes('stat') || txt.includes('kritis')));
        tr.style.display = matchP ? '' : 'none';
      });
    }

    function filterPermintaanRows() {
      const q = (document.getElementById('permintaanSearch')?.value || '').toLowerCase().trim();
      document.querySelectorAll('#tableBody tr').forEach(function (tr) {
        if (tr.querySelector('td[colspan]')) return;
        const txt = tr.textContent.toLowerCase();
        tr.style.display = (!q || txt.includes(q)) ? '' : 'none';
      });
    }

    function setLog(statusCode, payload) {
      const st = document.getElementById('httpStatus');
      const box = document.getElementById('jsonLog');
      if (st) st.textContent = 'Status: ' + statusCode;
      if (box) box.textContent = typeof payload === 'string' ? payload : JSON.stringify(payload, null, 2);
    }

    function badgeClass(status) {
      if (status === 'SELESAI') return 'b-selesai';
      if (status === 'DIPROSES') return 'b-diproses';
      return 'b-diterima';
    }

    function formatNextCode(latestCode) {
      if (!latestCode) return 'PSN-0001';
      const match = String(latestCode).match(/(\d+)$/);
      if (!match) return 'PSN-0001';
      const nextNum = parseInt(match[1], 10) + 1;
      return 'PSN-' + String(nextNum).padStart(4, '0');
    }

    function applyNextPatientCode(code) {
      const input = document.getElementById('patient_code');
      if (input && code) input.value = code;
    }

    async function loadNextPatientCode() {
      try {
        const res = await fetch(`${API_BASE}/next-patient-code`, {
          headers: { 'Authorization': `Bearer ${TOKEN}`, 'Accept': 'application/json' }
        });
        const data = await res.json();
        if (res.ok && data?.data?.next_patient_code) {
          applyNextPatientCode(data.data.next_patient_code);
        }
      } catch (e) {
        // Fallback silently when offline or before API responds
      }
    }

    function fillTarget(reqId, patientCode, patientName) {
      document.getElementById('target_id').value = reqId;
      document.getElementById('target_patient').value = patientCode || '-';
      document.getElementById('target_patient_name').value = patientName || '-';
      goMenu('hasil');
    }

    async function loadRequests() {
      const tbody = document.getElementById('tableBody');
      if (!tbody) return;
      tbody.innerHTML = '<tr><td colspan="8">Memuat data...</td></tr>';
      try {
        const res = await fetch(`${API_BASE}/lab-requests`, {
          headers: { 'Authorization': `Bearer ${TOKEN}`, 'Accept': 'application/json' }
        });
        const data = await res.json();
        if (!window.__skipNextListLog) {
          setLog(res.status, data);
        }
        window.__skipNextListLog = false;

        const items = Array.isArray(data.data) ? data.data : (Array.isArray(data) ? data : []);
        renderDashboardFromApi(items);
        if (!items.length) {
          tbody.innerHTML = '<tr><td colspan="8">Belum ada permintaan lab.</td></tr>';
          return;
        }
        tbody.innerHTML = items.map((row, idx) => {
          const reqId = row.request_id ?? row.id ?? '';
          const pCode = row.patient_code ?? '-';
          const pName = row.patient_name ?? '-';
          const tName = resolveTestName(row);
          const dCode = row.doctor_code ?? '-';
          const st = row.status ?? 'DITERIMA';
          return `
            <tr>
              <td>${idx + 1}</td>
              <td><strong>${reqId}</strong></td>
              <td>${pCode}</td>
              <td>${pName}</td>
              <td>${tName}</td>
              <td>${dCode}</td>
              <td><span class="badge ${badgeClass(st)}">${st}</span></td>
              <td><button type="button" class="btn-link" onclick="fillTarget('${reqId}', '${pCode}', '${pName}')">Pilih</button></td>
            </tr>
          `;
        }).join('');
        filterPermintaanRows();
      } catch (err) {
        tbody.innerHTML = '<tr><td colspan="8">Data API belum terhubung (mode lokal aktif).</td></tr>';
      }
    }

    document.getElementById('formRequest')?.addEventListener('submit', async function (e) {
      e.preventDefault();
      const body = {
        patient_code: document.getElementById('patient_code').value.trim(),
        patient_name: document.getElementById('patient_name').value.trim(),
        doctor_code: document.getElementById('doctor_code').value.trim(),
        test_code: document.getElementById('test_code').value,
        priority: document.getElementById('priority').value,
        notes: document.getElementById('notes').value.trim()
      };

      try {
        const res = await fetch(`${API_BASE}/lab-requests`, {
          method: 'POST',
          headers: {
            'Authorization': `Bearer ${TOKEN}`,
            'Content-Type': 'application/json',
            'Accept': 'application/json'
          },
          body: JSON.stringify(body)
        });
        const data = await res.json();
        setLog(res.status, data);
        const createdId = data?.data?.request_id ?? data?.request_id;
        if (createdId) {
          document.getElementById('target_id').value = createdId;
          document.getElementById('target_patient').value = body.patient_code;
          document.getElementById('target_patient_name').value = body.patient_name;
        }
        applyNextPatientCode(data?.data?.next_patient_code || formatNextCode(body.patient_code));
        document.getElementById('patient_name').value = '';
        await loadRequests();
        await loadNextPatientCode();
        goMenu('permintaan');
      } catch (err) {
        setLog('LOKAL', { message: 'Permintaan dicatat di tampilan lokal', data: body });
        applyNextPatientCode(formatNextCode(body.patient_code));
      }
    });

    async function updateStatus(newStatus) {
      const reqId = document.getElementById('target_id').value.trim();
      if (!reqId) return alert('Isi ID Permintaan terlebih dahulu.');
      try {
        const res = await fetch(`${API_BASE}/lab-requests/${encodeURIComponent(reqId)}/status`, {
          method: 'PATCH',
          headers: {
            'Authorization': `Bearer ${TOKEN}`,
            'Content-Type': 'application/json',
            'Accept': 'application/json'
          },
          body: JSON.stringify({ status: newStatus })
        });
        const data = await res.json();
        setLog(res.status, data);
        await loadRequests();
        goMenu('pengaturan');
      } catch (err) {
        setLog('LOKAL', { request_id: reqId, status: newStatus });
      }
    }

    function setHasilFeedback(msg, isError) {
      const el = document.getElementById('hasilFeedback');
      if (!el) return;
      el.textContent = msg;
      el.style.color = isError ? '#b91c1c' : '#15803d';
    }

    function renderResultSummary(reqId, dataObj) {
      const box = document.getElementById('resultSummaryBox');
      const badge = document.getElementById('resultReqBadge');
      const tbody = document.getElementById('hasilTableBody');
      const pCode = document.getElementById('target_patient')?.value || dataObj?.data?.patient_code || '-';
      const pName = document.getElementById('target_patient_name')?.value || dataObj?.data?.patient_name || '-';
      const resData = dataObj?.data?.result || dataObj?.result || dataObj;
      const summary = {
        request_id: reqId,
        patient_code: pCode,
        patient_name: pName,
        status: dataObj?.data?.status || 'SELESAI',
        result: resData
      };
      if (box) box.textContent = JSON.stringify(summary, null, 2);
      if (badge) badge.textContent = `Request ID: ${reqId}`;

      const validRows = extractResultRows(dataObj);
      if (validRows.length > 0 && reqId) {
        resultsCache[reqId] = validRows;
        const bioEl = document.getElementById('previewBiomarkers');
        const currentSub = document.getElementById('previewSub')?.textContent || '';
        if (bioEl && currentSub.includes(reqId)) {
          bioEl.innerHTML = buildBiomarkerHtml(validRows);
        }
      }

      if (tbody) {
        if (validRows.length === 0) {
          tbody.innerHTML = `<tr><td colspan="6">${dataObj?.message || 'Tidak ada detail parameter hasil pada respons ini.'}</td></tr>`;
        } else {
          tbody.innerHTML = validRows.map(r => `
            <tr>
              <td><strong>${reqId}</strong></td>
              <td>${pName} (${pCode})</td>
              <td>${r.parameter ?? '-'}</td>
              <td><strong>${r.value ?? '-'}</strong></td>
              <td>${r.unit ?? '-'}</td>
              <td><span class="badge b-selesai">${r.validated === false ? 'BELUM VALIDASI' : 'TERVALIDASI'}</span></td>
            </tr>
          `).join('');
        }
      }
    }

    async function submitResult() {
      const reqId = (document.getElementById('target_id')?.value || '').trim();
      const paramVal = (document.getElementById('res_param')?.value || '').trim();
      const valNum = (document.getElementById('res_val')?.value || '').trim();
      const unitVal = (document.getElementById('res_unit')?.value || '').trim();

      if (!reqId) {
        setHasilFeedback('Isi ID Permintaan (Request ID) terlebih dahulu.', true);
        return;
      }
      if (!paramVal || !valNum || !unitVal) {
        setHasilFeedback('Parameter, Nilai Hasil, dan Satuan wajib diisi.', true);
        return;
      }

      const payload = {
        parameter: paramVal,
        value: valNum,
        unit: unitVal,
        validated: true
      };

      const btn = document.getElementById('btnKirimHasil');
      if (btn) btn.disabled = true;
      setHasilFeedback('Mengirim hasil pemeriksaan ke server...', false);

      try {
        const res = await fetch(`${API_BASE}/lab-requests/${encodeURIComponent(reqId)}/results`, {
          method: 'POST',
          headers: {
            'Authorization': `Bearer ${TOKEN}`,
            'Content-Type': 'application/json',
            'Accept': 'application/json'
          },
          body: JSON.stringify(payload)
        });
        const rawText = await res.text();
        let data;
        try {
          data = JSON.parse(rawText);
        } catch (parseErr) {
          data = { raw_response: rawText };
        }
        window.__skipNextListLog = true;
        setLog(res.status, data);
        renderResultSummary(reqId, data);

        if (res.ok) {
          setHasilFeedback(`Berhasil disimpan (HTTP ${res.status}) untuk ${reqId}: ${paramVal} = ${valNum} ${unitVal}.`, false);
          await loadRequests();
          await getResults();
          return;
        } else {
          setHasilFeedback(`Gagal menyimpan (HTTP ${res.status}): ${data?.message || 'Periksa input atau status permintaan.'}`, true);
        }
        await loadRequests();
      } catch (err) {
        const fallback = { success: true, data: { request_id: reqId, status: 'SELESAI', result: payload } };
        setLog('LOKAL', fallback);
        renderResultSummary(reqId, fallback);
        setHasilFeedback(`Koneksi API gagal (${err?.message || 'error'}), dicatat ke tampilan lokal.`, true);
      } finally {
        if (btn) btn.disabled = false;
      }
    }

    async function getResults() {
      const reqId = (document.getElementById('target_id')?.value || '').trim();
      if (!reqId) {
        setHasilFeedback('Isi ID Permintaan (Request ID) terlebih dahulu.', true);
        return;
      }
      setHasilFeedback('Mengambil hasil pemeriksaan...', false);
      try {
        const res = await fetch(`${API_BASE}/lab-requests/${encodeURIComponent(reqId)}/results`, {
          headers: { 'Authorization': `Bearer ${TOKEN}`, 'Accept': 'application/json' }
        });
        const rawText = await res.text();
        let data;
        try {
          data = JSON.parse(rawText);
        } catch (parseErr) {
          data = { raw_response: rawText };
        }
        setLog(res.status, data);
        renderResultSummary(reqId, data);
        if (res.ok) {
          setHasilFeedback(`Hasil ditemukan (HTTP ${res.status}) untuk ${reqId}.`, false);
        } else {
          setHasilFeedback(`Belum ada hasil (HTTP ${res.status}): ${data?.message || 'Hasil belum tersedia.'}`, true);
        }
      } catch (err) {
        const fallback = { request_id: reqId, info: 'Mode pratinjau lokal' };
        setLog('LOKAL', fallback);
        renderResultSummary(reqId, fallback);
        setHasilFeedback('Mode pratinjau lokal aktif.', true);
      }
    }

    goMenu('dashboard');
    loadRequests();
    loadNextPatientCode();
  </script>
</body>
</html>
