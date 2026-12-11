<?php
$simasPage = 'form';
require __DIR__ . '/../partials/page-bootstrap.php';
?><!DOCTYPE html>
<html lang="id">
<head>
  <!-- Early User Session Sync (Mencegah Flash Role saat Load) -->
  <script>
    window.__SIMAS_USER__ = <?= $simasUserJson ?>;
    try {
      if (window.__SIMAS_USER__) {
        localStorage.setItem('simas_current_user', JSON.stringify(window.__SIMAS_USER__));
      } else {
        window.__SIMAS_USER__ = JSON.parse(localStorage.getItem('simas_current_user') || 'null');
      }
    } catch (e) {
      window.__SIMAS_USER__ = null;
    }
  </script>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SIMAS - Form Input &amp; Edit Inventaris Aset</title>
  <meta name="description" content="Formulir interaktif manipulasi data inventaris sarana dan prasarana institusi dengan validasi JavaScript murni.">

  <!-- Google Fonts: Plus Jakarta Sans & JetBrains Mono -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">

  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- Lucide Icons -->
  <script src="https://unpkg.com/lucide@latest"></script>

  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            sans: ['"Plus Jakarta Sans"', 'sans-serif'],
            mono: ['"JetBrains Mono"', 'monospace'],
          },
          colors: {
            navy: { DEFAULT: '#0f2a71', dark: '#091a48', light: '#16428c' },
            canvas: '#f4f7fb',
            softblue: '#edf4fe',
          }
        }
      }
    };
  </script>

  <style>
    body {
      font-family: 'Plus Jakarta Sans', sans-serif;
      background-color: #f4f7fb;
      -webkit-font-smoothing: antialiased;
    }
    .card-shadow {
      box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.03), 0 1px 2px -1px rgba(0, 0, 0, 0.03);
    }
  </style>
  <link rel="stylesheet" href="../css/responsive.css">
</head>
<body class="bg-[#f4f7fb] text-slate-800 antialiased min-h-screen flex flex-col md:flex-row">

  <!-- Mobile Sidebar Backdrop Overlay -->
  <div id="sidebar-overlay" onclick="toggleSidebar()" class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs z-30 hidden md:hidden"></div>

  <!-- ================= LEFT SIDEBAR ================= -->
  <aside id="main-sidebar" class="w-60 shrink-0 bg-[#f0f5fc] border-r border-slate-200/80 flex flex-col fixed md:sticky top-0 h-screen z-40 -translate-x-full md:translate-x-0 transition-transform duration-300">
    <!-- Brand / Logo Area -->
    <div class="px-5 pt-5 pb-3">
      <div class="flex items-center justify-between">
        <a href="dashboard" class="flex items-center gap-3">
          <!-- Brand Cube Icon -->
          <div class="w-9 h-9 rounded-xl bg-[#1342b8] flex items-center justify-center text-white shadow-sm shadow-blue-700/25">
            <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
              <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </div>
          <div>
            <h1 class="text-[15px] font-extrabold tracking-tight text-[#0f2a71] leading-none">SIMAS</h1>
            <p class="text-[10px] text-slate-500 font-medium mt-1">Sistem Sarana &amp; Prasarana</p>
          </div>
        </a>
        <button onclick="toggleSidebar()" class="md:hidden p-1.5 rounded-lg text-slate-400 hover:text-slate-700">
          <i data-lucide="x" class="w-4 h-4"></i>
        </button>
      </div>

      <!-- Active Role Info Badge (Static Indicator) -->
      <div id="role-badge" class="mt-3.5 w-full px-3 py-2.5 bg-[#dbe8fb] rounded-xl flex items-center justify-between text-left select-none">
        <div class="flex items-center gap-2.5 min-w-0">
          <i data-lucide="shield-check" class="w-4 h-4 text-[#0f2a71] shrink-0"></i>
          <div class="leading-tight truncate">
            <span class="text-[10px] text-slate-600 font-semibold block">Peran Aktif</span>
            <span id="sidebar-role-label" class="text-xs font-bold text-[#0f2a71] truncate block"><?= simas_e($simasUser['roleLabel'] ?? '') ?></span>
          </div>
        </div>
      </div>
      <script>
        if (window.__SIMAS_USER__) {
          var _r = document.getElementById('sidebar-role-label');
          if (_r) _r.textContent = window.__SIMAS_USER__.roleLabel || window.__SIMAS_USER__.role || '';
        }
      </script>
    </div>

    <!-- Navigation Menu Items -->
    <nav class="px-3 mt-2 flex-1 overflow-y-auto">
      <div class="px-3 pb-2 text-[10px] font-bold uppercase tracking-[0.12em] text-slate-500">
        Menu Operasional
      </div>
      <div id="sidebar-menu-list" class="space-y-1">
        <!-- Rendered dynamically by form.js -->
      </div>
    </nav>

        <!-- Footer System Info -->
    <div class="p-3 mt-auto space-y-1.5">
      <!-- Tombol Logout Sidebar -->
      <a href="/logout" title="Keluar / Logout" class="flex items-center gap-2 px-3 py-2 rounded-xl text-xs font-semibold text-rose-600 hover:bg-rose-50 transition group">
        <i data-lucide="log-out" class="w-4 h-4 text-rose-500 group-hover:text-rose-700 transition"></i>
        <span>Keluar dari Sistem</span>
      </a>
      <div class="flex items-center justify-between px-3 py-2 rounded-xl bg-[#dbe8fb]">
        <div class="flex items-center gap-1.5 text-[11px] font-semibold text-slate-700">
          <i data-lucide="badge-check" class="w-3.5 h-3.5 text-teal-600"></i>
          <span>v2.4.0 (Enterprise)</span>
        </div>
        <a href="aset" class="text-[11px] font-bold text-[#0f2a71] hover:underline">Tabel Master</a>
      </div>
    </div>
  </aside>

  <!-- ================= MAIN WRAPPER ================= -->
  <div class="flex-1 flex flex-col min-w-0">

    <!-- Top Header Bar -->
    <header class="h-14 bg-white/95 backdrop-blur border-b border-slate-200/80 sticky top-0 z-30 px-6 flex items-center justify-between gap-4">
      <div class="flex items-center gap-4 flex-1 max-w-2xl min-w-0">
        <button onclick="toggleSidebar()" class="md:hidden p-1.5 rounded-lg text-slate-600 hover:bg-slate-100 transition shrink-0">
          <i data-lucide="menu" class="w-5 h-5"></i>
        </button>

        <nav class="flex items-center text-xs font-medium text-slate-500 shrink-0">
          <a href="dashboard" class="hover:text-slate-800 transition">SIMAS</a>
          <span class="mx-1.5 text-slate-400 font-normal">&gt;</span>
          <a href="aset" class="hover:text-slate-800 transition">Manajemen Aset</a>
          <span class="mx-1.5 text-slate-400 font-normal">&gt;</span>
          <span class="text-slate-900 font-bold">Form Input / Edit</span>
        </nav>
      </div>

      <div class="flex items-center gap-3 shrink-0">
        <a href="aset" class="h-8 px-3.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold flex items-center gap-1.5 shadow-2xs transition">
          <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
          <span>Kembali ke Tabel Aset</span>
        </a>
        <!-- Tombol Logout ke Halaman Login -->
        <a href="/logout" title="Keluar / Logout" class="text-slate-400 hover:text-rose-600 p-1.5 rounded-lg hover:bg-rose-50 transition flex items-center gap-1">
          <i data-lucide="log-out" class="w-4 h-4"></i>
        </a>
      </div>
    </header>

    <!-- Main Workspace Container -->
    <main class="p-6 max-w-5xl mx-auto w-full space-y-6 flex-1">

      <!-- ================= PAGE TITLE ROW ================= -->
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
          <div class="flex items-center gap-2 mb-1">
            <span id="badge-page-mode" class="px-2.5 py-0.5 rounded-full bg-blue-100 text-blue-800 text-[10px] font-extrabold uppercase tracking-wider">
              Mode: Tambah Aset Baru
            </span>
            <span class="text-xs text-slate-400 font-semibold">• Milestone 3 Form Interaktif</span>
          </div>
          <h1 id="page-title" class="text-2xl font-black text-slate-900 tracking-tight">Formulir Manipulasi Data Aset</h1>
          <p class="text-xs text-slate-500 mt-1 max-w-2xl leading-relaxed">
            Halaman form mandiri untuk penambahan data aset baru maupun pembaruan (edit) inventaris dengan sistem validasi input JavaScript client-side murni.
          </p>
        </div>

        <!-- Mode Toggle Switcher -->
        <div class="inline-flex p-1 bg-slate-200/80 rounded-xl shrink-0">
          <button type="button" id="tab-mode-add" onclick="switchFormMode('add')" class="px-3.5 py-1.5 rounded-lg text-xs font-bold transition bg-white text-slate-900 shadow-xs flex items-center gap-1.5">
            <i data-lucide="plus-circle" class="w-3.5 h-3.5 text-blue-700"></i>
            <span>Tambah Baru</span>
          </button>
          <button type="button" id="tab-mode-edit" onclick="switchFormMode('edit')" class="px-3.5 py-1.5 rounded-lg text-xs font-bold transition text-slate-600 hover:text-slate-900 flex items-center gap-1.5">
            <i data-lucide="edit-3" class="w-3.5 h-3.5 text-slate-500"></i>
            <span>Edit Data</span>
          </button>
        </div>
      </div>

      <!-- Quick Selector for Edit Mode -->
      <div id="edit-selector-card" class="bg-amber-50/80 border border-amber-200 rounded-xl p-4 hidden">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
          <div class="flex items-center gap-2.5 text-amber-900">
            <i data-lucide="info" class="w-5 h-5 text-amber-600 shrink-0"></i>
            <span class="text-xs font-semibold">Pilih data aset terdaftar yang ingin diedit informasinya:</span>
          </div>
          <select id="edit-asset-selector" onchange="loadAssetForEdit(this.value)" class="text-xs border border-amber-300 rounded-lg px-3 py-1.5 bg-white font-bold text-slate-800 outline-none focus:ring-2 focus:ring-amber-500 cursor-pointer">
            <!-- Populated by form.js -->
          </select>
        </div>
      </div>

      <!-- ================= THE INTERACTIVE FORM ================= -->
      <div class="bg-white rounded-2xl border border-slate-200/90 card-shadow p-6 sm:p-8">
        <form id="standalone-asset-form" onsubmit="handleFormSubmit(event)" novalidate class="space-y-6">

          <!-- SECTION 1: Identifikasi Inventaris -->
          <div class="space-y-4">
            <div class="flex items-center gap-2 pb-2 border-b border-slate-100">
              <span class="w-6 h-6 rounded-lg bg-blue-50 text-blue-700 text-xs font-bold flex items-center justify-center">1</span>
              <h2 class="text-xs font-extrabold uppercase tracking-wider text-slate-900">Identifikasi Inventaris &amp; Kode</h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <!-- Kode Aset (NUP) -->
              <div>
                <label for="form-kode" class="block text-xs font-bold text-slate-700 mb-1.5">
                  Kode Aset (NUP) <span class="text-rose-500">*</span>
                </label>
                <div class="relative">
                  <input 
                    type="text" 
                    id="form-kode" 
                    placeholder="Contoh: SAR/2025/0105" 
                    class="w-full text-xs font-mono font-bold border border-slate-200 rounded-xl px-3.5 py-2.5 outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition"
                  >
                </div>
                <p id="err-kode" class="text-[11px] text-rose-600 font-semibold hidden mt-1.5"></p>
                <p class="text-[10px] text-slate-400 mt-1">Format resmi institusi: SAR/YYYY/XXXX (contoh: SAR/2025/0105)</p>
              </div>

              <!-- Nomor Seri -->
              <div>
                <label for="form-serial" class="block text-xs font-bold text-slate-700 mb-1.5">
                  Nomor Seri Pabrik (Serial Number) <span class="text-rose-500">*</span>
                </label>
                <input 
                  type="text" 
                  id="form-serial" 
                  placeholder="Contoh: PF3K9820-T14" 
                  class="w-full text-xs border border-slate-200 rounded-xl px-3.5 py-2.5 outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition"
                >
                <p id="err-serial" class="text-[11px] text-rose-600 font-semibold hidden mt-1.5"></p>
                <p class="text-[10px] text-slate-400 mt-1">S/N tercantum pada bodi fisik perangkat atau stiker manufaktur</p>
              </div>
            </div>
          </div>

          <!-- SECTION 2: Rincian Barang & Spesifikasi -->
          <div class="space-y-4 pt-2">
            <div class="flex items-center gap-2 pb-2 border-b border-slate-100">
              <span class="w-6 h-6 rounded-lg bg-blue-50 text-blue-700 text-xs font-bold flex items-center justify-center">2</span>
              <h2 class="text-xs font-extrabold uppercase tracking-wider text-slate-900">Deskripsi Barang &amp; Spesifikasi Teknis</h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
              <!-- Nama Sarana -->
              <div class="sm:col-span-2">
                <label for="form-nama" class="block text-xs font-bold text-slate-700 mb-1.5">
                  Nama Sarana / Barang <span class="text-rose-500">*</span>
                </label>
                <input 
                  type="text" 
                  id="form-nama" 
                  placeholder="Contoh: Interactive Smart Display 75 Inch UHD" 
                  class="w-full text-xs font-semibold border border-slate-200 rounded-xl px-3.5 py-2.5 outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition"
                >
                <p id="err-nama" class="text-[11px] text-rose-600 font-semibold hidden mt-1.5"></p>
              </div>

              <!-- Kategori -->
              <div>
                <label for="form-kategori" class="block text-xs font-bold text-slate-700 mb-1.5">
                  Kategori Aset <span class="text-rose-500">*</span>
                </label>
                <select 
                  id="form-kategori" 
                  class="w-full text-xs border border-slate-200 rounded-xl px-3 py-2.5 outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 bg-white cursor-pointer font-medium"
                >
                  <option value="">Pilih Kategori</option>
                  <option value="Elektronik">Elektronik</option>
                  <option value="Alat Lab">Alat Lab</option>
                  <option value="Utilitas">Utilitas</option>
                  <option value="Mebel">Mebel</option>
                </select>
                <p id="err-kategori" class="text-[11px] text-rose-600 font-semibold hidden mt-1.5"></p>
              </div>
            </div>

            <!-- Jumlah Unit Fisik -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
              <div>
                <label for="form-jumlah" class="block text-xs font-bold text-slate-700 mb-1.5">
                  Jumlah Unit Fisik <span class="text-rose-500">*</span>
                </label>
                <input
                  type="number"
                  id="form-jumlah"
                  min="1"
                  max="100"
                  step="1"
                  value="1"
                  class="w-full text-xs font-semibold border border-slate-200 rounded-xl px-3.5 py-2.5 outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition"
                >
                <p id="err-jumlah" class="text-[11px] text-rose-600 font-semibold hidden mt-1.5"></p>
              </div>
              <div class="sm:col-span-2 flex items-end">
                <p class="text-[11px] leading-relaxed text-slate-500 bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 w-full">
                  Jumlah lebih dari 1 akan membuat nomor unit otomatis (Unit 01, Unit 02, dst). Setiap unit dapat dipinjam terpisah dan tidak dapat dipinjam ganda.
                </p>
              </div>
            </div>

            <!-- Spesifikasi Teknis -->
            <div>
              <label for="form-spesifikasi" class="block text-xs font-bold text-slate-700 mb-1.5">
                Spesifikasi Teknis &amp; Kelengkapan <span class="text-rose-500">*</span>
              </label>
              <textarea 
                id="form-spesifikasi" 
                rows="3" 
                placeholder="Contoh: Layar 4K UHD 60Hz, Multi-touch 20 Points, Built-in OS Android 12, OPS PC Slot Intel Core i5, Kabel Power & Stylus Pen." 
                class="w-full text-xs border border-slate-200 rounded-xl p-3 outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition resize-none leading-relaxed"
              ></textarea>
              <p id="err-spesifikasi" class="text-[11px] text-rose-600 font-semibold hidden mt-1.5"></p>
            </div>
          </div>

          <!-- SECTION 3: Lokasi Fisik & Penempatan -->
          <div class="space-y-4 pt-2">
            <div class="flex items-center gap-2 pb-2 border-b border-slate-100">
              <span class="w-6 h-6 rounded-lg bg-blue-50 text-blue-700 text-xs font-bold flex items-center justify-center">3</span>
              <h2 class="text-xs font-extrabold uppercase tracking-wider text-slate-900">Lokasi Fisik &amp; Penanggung Jawab</h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <!-- Gedung -->
              <div>
                <label for="form-gedung" class="block text-xs font-bold text-slate-700 mb-1.5">
                  Gedung / Kampus <span class="text-rose-500">*</span>
                </label>
                <select 
                  id="form-gedung" 
                  class="w-full text-xs border border-slate-200 rounded-xl px-3 py-2.5 outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 bg-white cursor-pointer font-medium"
                >
                  <option value="">Pilih Gedung</option>
                  <option value="Gedung A, Lt. 1">Gedung A, Lt. 1</option>
                  <option value="Gedung A, Lt. 3">Gedung A, Lt. 3</option>
                  <option value="Gedung B, Lt. 2">Gedung B, Lt. 2</option>
                  <option value="GKB, Lt. 1">GKB, Lt. 1</option>
                  <option value="Lab Terpadu">Lab Terpadu</option>
                  <option value="Gedung Rektorat">Gedung Rektorat</option>
                </select>
                <p id="err-gedung" class="text-[11px] text-rose-600 font-semibold hidden mt-1.5"></p>
              </div>

              <!-- Nama Ruang -->
              <div>
                <label for="form-ruang" class="block text-xs font-bold text-slate-700 mb-1.5">
                  Nama Ruangan Spesifik <span class="text-rose-500">*</span>
                </label>
                <input 
                  type="text" 
                  id="form-ruang" 
                  placeholder="Contoh: R. 302 - Staf Keuangan" 
                  class="w-full text-xs border border-slate-200 rounded-xl px-3.5 py-2.5 outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition"
                >
                <p id="err-ruang" class="text-[11px] text-rose-600 font-semibold hidden mt-1.5"></p>
              </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
              <!-- Kondisi Fisik -->
              <div>
                <label for="form-kondisi" class="block text-xs font-bold text-slate-700 mb-1.5">
                  Kondisi Fisik <span class="text-rose-500">*</span>
                </label>
                <select 
                  id="form-kondisi" 
                  class="w-full text-xs border border-slate-200 rounded-xl px-3 py-2.5 outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 bg-white cursor-pointer font-medium"
                >
                  <option value="Baik">Baik (Prima)</option>
                  <option value="Cukup">Cukup (Terawat)</option>
                  <option value="Rusak Ringan">Rusak Ringan</option>
                </select>
              </div>

              <!-- Status Inventaris -->
              <div>
                <label for="form-status" class="block text-xs font-bold text-slate-700 mb-1.5">
                  Status Operasional <span class="text-rose-500">*</span>
                </label>
                <select 
                  id="form-status" 
                  class="w-full text-xs border border-slate-200 rounded-xl px-3 py-2.5 outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 bg-white cursor-pointer font-medium"
                >
                  <option value="Tersedia">Tersedia (Ready)</option>
                  <option value="Dipinjam">Sedang Dipinjam</option>
                  <option value="Perawatan">Dalam Perawatan</option>
                </select>
              </div>

              <!-- Penanggung Jawab -->
              <div>
                <label for="form-pj" class="block text-xs font-bold text-slate-700 mb-1.5">
                  Penanggung Jawab (PJ) <span class="text-rose-500">*</span>
                </label>
                <input 
                  type="text" 
                  id="form-pj" 
                  placeholder="Contoh: Bambang Irawan" 
                  class="w-full text-xs font-semibold border border-slate-200 rounded-xl px-3.5 py-2.5 outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition"
                >
                <p id="err-pj" class="text-[11px] text-rose-600 font-semibold hidden mt-1.5"></p>
              </div>
            </div>
          </div>

          <!-- SECTION 4: Feedback Banner & Action Buttons -->
          <div class="pt-4 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-center gap-2 text-xs text-slate-500">
              <i data-lucide="shield-check" class="w-4 h-4 text-emerald-600 shrink-0"></i>
              <span>Validasi client-side JavaScript aktif (Pengecekan tanpa reload halaman).</span>
            </div>

            <div class="flex items-center gap-2.5 self-end sm:self-auto">
              <button 
                type="button" 
                onclick="resetFormInputs()" 
                class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50 transition"
              >
                Reset Isian
              </button>
              <button 
                type="submit" 
                id="btn-submit-form"
                class="px-5 py-2.5 rounded-xl bg-[#0f2a71] hover:bg-[#0a1e54] text-white text-xs font-bold shadow-sm transition flex items-center gap-2"
              >
                <i data-lucide="save" class="w-4 h-4"></i>
                <span id="btn-submit-label">Simpan Data Aset</span>
              </button>
            </div>
          </div>

        </form>
      </div>

    </main>
  </div>

  <!-- Toast Notification Container -->
  <div id="toast-container" class="fixed bottom-5 right-5 z-50 flex flex-col gap-2 pointer-events-none"></div>

  <!-- RBAC & Navigation Scripts -->
  <script src="../js/auth.js"></script>
  <script src="../js/rbac.js"></script>
  <script src="../js/navigation.js"></script>
  <script src="../js/api.js"></script>
  <script src="../js/form.js"></script>
</body>
</html>
