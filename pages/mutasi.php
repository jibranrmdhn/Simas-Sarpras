<?php
$simasPage = 'mutasi';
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
  <title>SIMAS - Mutasi &amp; Perpindahan Sarana Aset</title>
  <meta name="description" content="Pencatatan pemindahan lokasi fisik aset, peralihan wewenang penanggung jawab (PIC), dan riwayat Berita Acara Serah Terima (BAST).">

  <!-- Google Fonts: Plus Jakarta Sans -->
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
            navy: {
              DEFAULT: '#0f2a71',
              dark: '#091a48',
              light: '#16428c',
            },
            canvas: '#f4f7fb',
            softblue: '#edf4fe',
          }
        }
      }
    };
  </script>

  <link rel="stylesheet" href="../css/mutasi.css">
  <link rel="stylesheet" href="../css/responsive.css">
</head>
<body class="bg-[#f4f7fb] text-slate-800 antialiased min-h-screen">

<div class="flex min-h-screen w-full relative">

  <!-- ================= 1. SIDEBAR NAVIGASI ================= -->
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
        <!-- Rendered dynamically by mutasi.js -->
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
        <a href="#" class="text-[11px] font-bold text-[#0f2a71] hover:underline">Bantuan</a>
      </div>
    </div>
  </aside>

  <!-- ================= 2. MAIN CONTENT ================= -->
  <div class="flex-1 min-w-0 flex flex-col">

    <!-- Top Header Bar -->
    <header class="h-14 bg-white/95 backdrop-blur border-b border-slate-200/80 sticky top-0 z-30 px-6 flex items-center justify-between gap-4">
      <!-- Breadcrumb & Search Bar -->
      <div class="flex items-center gap-6 flex-1 max-w-2xl min-w-0">
        <nav class="flex items-center text-xs font-medium text-slate-500 shrink-0">
          <a href="dashboard" class="hover:text-slate-800 transition">SIMAS</a>
          <span class="mx-1.5 text-slate-400 font-normal">&gt;</span>
          <span class="text-slate-900 font-bold">Workspace</span>
        </nav>

        <!-- Search Bar with Shortcut -->
        <label class="relative flex-1 max-w-md">
          <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2"></i>
          <input 
            type="text" 
            placeholder="Cari aset, tiket, ruangan, kode QR... (Ctrl + K)" 
            class="w-full h-8 rounded-lg bg-[#edf3fb] border border-transparent pl-9 pr-3 text-xs text-slate-700 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:bg-white focus:border-blue-400 transition"
          >
        </label>
      </div>

      <!-- Action Buttons & User Profile -->
      <div class="flex items-center gap-4 shrink-0">
        <!-- Notification Bell with Red Indicator -->
        <button id="btn-header-notif" class="relative text-slate-700 hover:text-slate-900 p-1.5 transition">
          <i data-lucide="bell" class="w-[18px] h-[18px]"></i>
          <span class="absolute top-1 right-1 w-2.5 h-2.5 rounded-full bg-rose-600 ring-2 ring-white"></span>
        </button>

        <!-- User Profile Dropdown -->
        <div id="btn-header-profile" class="flex items-center gap-2 select-none">
          <img 
            id="header-user-avatar"
            src="../assets/avatar_bambang.jpg" 
            onerror="this.src='https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=96&q=80'" 
            alt="User Avatar" 
            class="w-7 h-7 rounded-full object-cover ring-1 ring-slate-200"
          >
          <div class="text-left leading-tight hidden sm:block">
            <div id="header-user-name" class="text-xs font-bold text-slate-900 truncate max-w-[150px]"><?= simas_e($simasUser['nama'] ?? $simasUser['username'] ?? '') ?></div>
            <div id="header-user-role" class="text-[10px] font-medium text-slate-500 truncate"><?= simas_e($simasUser['roleLabel'] ?? '') ?></div>
          </div>
        </div>
        <script>
          if (window.__SIMAS_USER__) {
            var _un = document.getElementById('header-user-name');
            var _ur = document.getElementById('header-user-role');
            var _ua = document.getElementById('header-user-avatar');
            if (_un) _un.textContent = window.__SIMAS_USER__.nama || window.__SIMAS_USER__.username || '';
            if (_ur) _ur.textContent = window.__SIMAS_USER__.roleLabel || window.__SIMAS_USER__.role || '';
            if (_ua && window.__SIMAS_USER__.avatar) _ua.src = window.__SIMAS_USER__.avatar;
          }
        </script>
        <!-- Tombol Logout ke Halaman Login -->
        <a href="/logout" title="Keluar / Logout" class="text-slate-400 hover:text-rose-600 p-1.5 rounded-lg hover:bg-rose-50 transition flex items-center gap-1">
          <i data-lucide="log-out" class="w-4 h-4"></i>
        </a>
      </div>
    </header>

    <!-- Main Workspace Container -->
    <main class="p-5 space-y-4 flex-1">

      <!-- ================= PAGE TITLE ROW ================= -->
      <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
        <div>
          <!-- Breadcrumb Tag -->
          <div class="text-[10px] font-extrabold text-slate-600 tracking-wider mb-0.5">
            SIMAS <span class="text-slate-400">&gt;</span> Transaksi &amp; Logistik <span class="text-slate-400">&gt;</span> <span class="text-[#0f2a71] font-bold">Mutasi Aset</span>
          </div>
          <!-- Title -->
          <h1 class="text-xl font-extrabold text-slate-900 tracking-tight leading-tight">
            Mutasi &amp; Perpindahan Sarana Aset
          </h1>
          <!-- Subtitle -->
          <p class="text-[11px] text-slate-500 mt-0.5 max-w-2xl leading-relaxed">
            Pencatatan pemindahan lokasi fisik aset, peralihan wewenang penanggung jawab (PIC), dan riwayat Berita Acara Serah Terima (BAST).
          </p>
        </div>

        <!-- Right Header Action Buttons -->
        <div class="flex items-center gap-2 shrink-0">
          <!-- Export Riwayat Mutasi Button -->
          <button 
            onclick="exportMutasiCSV()"
            class="bg-[#e0eefc] hover:bg-[#d0e5fb] text-[#16428c] border border-blue-200/80 px-3 py-1.5 rounded-lg text-xs font-bold flex items-center gap-1.5 shadow-2xs transition"
          >
            <i data-lucide="download" class="w-3.5 h-3.5 text-[#16428c]"></i>
            <span>Export Riwayat Mutasi</span>
          </button>

          <!-- Cetak BAST Terpilih Button -->
          <button 
            onclick="printSelectedBAST()"
            class="bg-[#e0eefc] hover:bg-[#d0e5fb] text-[#16428c] border border-blue-200/80 px-3 py-1.5 rounded-lg text-xs font-bold flex items-center gap-1.5 shadow-2xs transition"
          >
            <i data-lucide="printer" class="w-3.5 h-3.5 text-[#16428c]"></i>
            <span>Cetak BAST Terpilih</span>
          </button>

          <!-- + Buat Pengajuan Mutasi Baru Button -->
          <button 
            onclick="openModalMutasiBaru()"
            class="bg-[#0f2a71] hover:bg-[#0a1e54] text-white px-3.5 py-1.5 rounded-lg text-xs font-bold flex items-center gap-2 shadow-sm transition"
          >
            <i data-lucide="plus-circle" class="w-3.5 h-3.5 text-white"></i>
            <span>+ Buat Pengajuan Mutasi Baru</span>
          </button>
        </div>
      </div>

      <!-- ================= 4 KPI STATS CARDS ================= -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-3.5">

        <!-- Card 1: TOTAL MUTASI BULAN INI -->
        <div class="bg-white rounded-xl border border-slate-200/80 p-3.5 card-shadow flex flex-col justify-between">
          <div>
            <div class="flex items-center justify-between">
              <span class="text-[9px] font-bold text-slate-400 uppercase tracking-wider">TOTAL MUTASI BULAN INI</span>
              <div class="w-7 h-7 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center">
                <i data-lucide="arrow-left-right" class="w-3.5 h-3.5"></i>
              </div>
            </div>
            <div class="flex items-baseline gap-1 mt-1">
              <span class="text-2xl font-extrabold text-slate-900 leading-none">28</span>
              <span class="text-xs font-bold text-slate-700">Transaksi</span>
            </div>
          </div>
          <div class="text-[10px] font-bold text-emerald-600 flex items-center gap-1 mt-2.5">
            <i data-lucide="trending-up" class="w-3 h-3"></i>
            <span>+12% perputaran aset per semester</span>
          </div>
        </div>

        <!-- Card 2: SELESAI & BAST TERBIT -->
        <div class="bg-white rounded-xl border border-slate-200/80 p-3.5 card-shadow flex flex-col justify-between">
          <div>
            <div class="flex items-center justify-between">
              <span class="text-[9px] font-bold text-slate-400 uppercase tracking-wider">SELESAI &amp; BAST TERBIT</span>
              <div class="w-7 h-7 rounded-lg bg-teal-50 text-teal-600 flex items-center justify-center">
                <i data-lucide="shield-check" class="w-3.5 h-3.5"></i>
              </div>
            </div>
            <div class="flex items-baseline gap-1 mt-1">
              <span class="text-2xl font-extrabold text-slate-900 leading-none">24</span>
              <span class="text-xs font-bold text-slate-700">Dokumen</span>
            </div>
          </div>
          <div class="text-[10px] font-semibold text-slate-500 flex items-center gap-1 mt-2.5">
            <i data-lucide="check" class="w-3 h-3 text-emerald-600 stroke-[3]"></i>
            <span>Telah tervalidasi kedua belah pihak</span>
          </div>
        </div>

        <!-- Card 3: SEDANG PROSES FISIK -->
        <div class="bg-white rounded-xl border border-slate-200/80 p-3.5 card-shadow flex flex-col justify-between">
          <div>
            <div class="flex items-center justify-between">
              <span class="text-[9px] font-bold text-slate-400 uppercase tracking-wider">SEDANG PROSES FISIK</span>
              <div class="w-7 h-7 rounded-lg bg-blue-50 text-blue-700 flex items-center justify-center">
                <i data-lucide="truck" class="w-3.5 h-3.5"></i>
              </div>
            </div>
            <div class="flex items-baseline gap-1 mt-1">
              <span class="text-2xl font-extrabold text-slate-900 leading-none">3</span>
              <span class="text-xs font-bold text-slate-700">Mutasi</span>
            </div>
          </div>
          <div class="text-[10px] font-semibold text-slate-500 flex items-center gap-1 mt-2.5">
            <i data-lucide="refresh-cw" class="w-3 h-3 text-blue-600"></i>
            <span>Proses relokasi &amp; instalasi teknis</span>
          </div>
        </div>

        <!-- Card 4: MENUNGGU OTORISASI -->
        <div class="bg-white rounded-xl border border-slate-200/80 p-3.5 card-shadow flex flex-col justify-between">
          <div>
            <div class="flex items-center justify-between">
              <span class="text-[9px] font-bold text-slate-400 uppercase tracking-wider">MENUNGGU OTORISASI</span>
              <div class="w-7 h-7 rounded-lg bg-rose-50 text-rose-600 flex items-center justify-center relative">
                <i data-lucide="file-check-2" class="w-3.5 h-3.5"></i>
                <span class="absolute top-1 right-1 w-1.5 h-1.5 rounded-full bg-rose-500"></span>
              </div>
            </div>
            <div class="flex items-baseline gap-1 mt-1">
              <span class="text-2xl font-extrabold text-slate-900 leading-none">1</span>
              <span class="text-xs font-bold text-slate-700">Pengajuan</span>
            </div>
          </div>
          <div class="text-[10px] font-bold text-rose-600 flex items-center gap-1 mt-2.5">
            <i data-lucide="clock" class="w-3 h-3"></i>
            <span>Persetujuan Kabag Sarpras</span>
          </div>
        </div>

      </div>

      <!-- ================= FILTER SEARCH & DROPDOWN ROW ================= -->
      <div class="flex flex-wrap items-center gap-2.5">
        <!-- Search Input -->
        <div class="relative flex-1 min-w-[280px]">
          <i data-lucide="search" class="w-3.5 h-3.5 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2"></i>
          <input 
            id="search-mutasi-input" 
            type="text" 
            placeholder="Cari no. mutasi, kode aset (NUP), nama bar..." 
            class="w-full bg-white border border-slate-200/80 rounded-xl pl-9 pr-3 py-2 text-xs text-slate-700 placeholder-slate-400 focus:outline-none focus:ring-1 focus:ring-blue-600 shadow-2xs transition"
          >
        </div>

        <!-- Dropdown Status -->
        <div class="bg-white border border-slate-200/80 rounded-xl px-3 py-1.5 min-w-[150px] shadow-2xs">
          <select id="filter-status" class="w-full text-xs font-semibold text-slate-800 bg-transparent outline-none cursor-pointer">
            <option value="all">Selesai BAST</option>
            <option value="selesai">Selesai Terverifikasi</option>
            <option value="proses">Dalam Proses</option>
          </select>
        </div>

        <!-- Dropdown Kategori -->
        <div class="bg-white border border-slate-200/80 rounded-xl px-3 py-1.5 min-w-[150px] shadow-2xs">
          <select id="filter-category" class="w-full text-xs font-semibold text-slate-800 bg-transparent outline-none cursor-pointer">
            <option value="all">Kategori Sarana</option>
            <option value="alat">Alat Laboratorium</option>
            <option value="it">Perangkat TI</option>
            <option value="mekanikal">Mekanikal &amp; Kelistrikan</option>
            <option value="meubelair">Meubelair / Perabot</option>
          </select>
        </div>

        <!-- Date / Month Selector -->
        <div class="bg-white border border-slate-200/80 rounded-xl px-3 py-1.5 flex items-center gap-1.5 min-w-[140px] shadow-2xs text-xs font-semibold text-slate-800 cursor-pointer">
          <i data-lucide="calendar" class="w-3.5 h-3.5 text-blue-600"></i>
          <span>Maret 2025</span>
        </div>

        <!-- Reset Button -->
        <button id="btn-reset-filter" class="w-9 h-9 rounded-xl bg-white border border-slate-200/80 flex items-center justify-center text-slate-600 hover:bg-slate-50 shadow-2xs transition">
          <i data-lucide="rotate-ccw" class="w-3.5 h-3.5 text-slate-500"></i>
        </button>
      </div>

      <!-- ================= TABLE CARD ================= -->
      <div class="bg-white rounded-xl border border-slate-200/80 p-4 card-shadow space-y-3">
        <!-- Table Wrapper -->
        <div class="overflow-x-auto">
          <table class="w-full text-left border-collapse">
            <thead>
              <tr class="border-b border-slate-200/90 text-[10px] font-bold text-slate-400 uppercase tracking-wider">
                <th class="py-2.5 px-3 text-center w-8">
                  <input id="master-checkbox" type="checkbox" onchange="toggleSelectAll(this.checked)" class="rounded text-blue-900 focus:ring-0">
                </th>
                <th class="py-2.5 px-3">No. BAST &amp; Tanggal</th>
                <th class="py-2.5 px-3">Aset &amp; NUP</th>
                <th class="py-2.5 px-3">Lokasi &amp; PIC Asal</th>
                <th class="py-2.5 px-3">Lokasi &amp; PIC Tujuan</th>
                <th class="py-2.5 px-3">Keperluan Mutasi</th>
                <th class="py-2.5 px-3">Dokumen BAST</th>
                <th class="py-2.5 px-3 text-right">Status</th>
              </tr>
            </thead>
            <tbody id="mutasi-table-body">
              <!-- Rendered dynamically by mutasi.js -->
            </tbody>
          </table>
        </div>

        <!-- Pagination Footer -->
        <div class="pt-3 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 text-[11px] text-slate-500">
          <div>
            <span>Menampilkan <strong class="text-slate-800">1 - 4</strong> dari <strong class="text-slate-800">28</strong> riwayat mutasi</span>
          </div>

          <!-- Pagination Controls -->
          <div class="flex items-center gap-1 self-end sm:self-center">
            <button class="w-6 h-6 rounded border border-slate-200 flex items-center justify-center text-slate-400 hover:bg-slate-50 transition text-[10px]">
              |&lt;
            </button>
            <button class="w-6 h-6 rounded border border-slate-200 flex items-center justify-center text-slate-400 hover:bg-slate-50 transition text-[10px]">
              &lt;
            </button>
            <button class="w-6 h-6 rounded bg-[#0f2a71] text-white font-bold flex items-center justify-center text-[11px] shadow-2xs">
              1
            </button>
            <button class="w-6 h-6 rounded border border-slate-200 flex items-center justify-center text-slate-700 hover:bg-slate-50 font-semibold text-[11px] transition">
              2
            </button>
            <button class="w-6 h-6 rounded border border-slate-200 flex items-center justify-center text-slate-700 hover:bg-slate-50 font-semibold text-[11px] transition">
              3
            </button>
            <span class="px-0.5 text-slate-400 text-[11px]">...</span>
            <button class="w-6 h-6 rounded border border-slate-200 flex items-center justify-center text-slate-700 hover:bg-slate-50 font-semibold text-[11px] transition">
              7
            </button>
            <button class="w-6 h-6 rounded border border-slate-200 flex items-center justify-center text-slate-400 hover:bg-slate-50 transition text-[10px]">
              &gt;
            </button>
            <button class="w-6 h-6 rounded border border-slate-200 flex items-center justify-center text-slate-400 hover:bg-slate-50 transition text-[10px]">
              &gt;|
            </button>
          </div>
        </div>
      </div>

      <!-- ================= BOTTOM INFO BANNER ================= -->
      <div class="bg-[#eef4ff] border border-blue-200/70 rounded-2xl p-4 flex flex-col md:flex-row md:items-center justify-between gap-3 card-shadow">
        <div class="flex items-start gap-3">
          <div class="w-7 h-7 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center shrink-0 mt-0.5">
            <i data-lucide="info" class="w-4 h-4"></i>
          </div>
          <div>
            <h4 class="text-xs font-black text-slate-900">Ketentuan Penerbitan BAST Resmi</h4>
            <p class="text-[11px] text-slate-600 mt-0.5 leading-relaxed">
              Peralihan PIC secara sistem otomatis mengalihkan beban inventarisasi dan tanggung jawab fisik aset setelah kedua pihak melakukan otentikasi tanda tangan digital pada dokumen BAST.
            </p>
          </div>
        </div>
      </div>

    </main>
  </div>
</div>

<!-- ================= 3. MODAL PREVIEW BAST ================= -->
<div id="modal-bast-preview" class="fixed inset-0 z-50 bg-slate-900/40 backdrop-blur-xs hidden items-center justify-center p-4">
  <div class="bg-white rounded-2xl border border-slate-200 shadow-2xl w-full max-w-lg p-6 space-y-4">
    <div class="flex items-center justify-between pb-3 border-b border-slate-100">
      <div class="flex items-center gap-2">
        <div class="w-8 h-8 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center">
          <i data-lucide="file-text" class="w-4 h-4"></i>
        </div>
        <div>
          <h3 id="modal-bast-title" class="text-sm font-extrabold text-slate-900">Pratinjau Dokumen BAST</h3>
          <p class="text-[10px] text-slate-400">Berita Acara Serah Terima Aset Digital</p>
        </div>
      </div>
      <button onclick="closeModalBAST()" class="w-7 h-7 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 flex items-center justify-center transition">
        <i data-lucide="x" class="w-4 h-4"></i>
      </button>
    </div>

    <div class="p-4 rounded-xl border border-slate-200 bg-[#f8fafc] text-xs text-slate-700 space-y-3">
      <div class="flex items-center justify-between pb-2 border-b border-slate-200/80">
        <span class="font-bold text-slate-900">Status Keabsahan Digital:</span>
        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">Tervalidasi BSrE</span>
      </div>
      <p id="modal-bast-desc" class="leading-relaxed text-slate-600">
        Dokumen BAST telah ditandatangani secara digital oleh penanggung jawab pihak pertama dan pihak kedua.
      </p>
    </div>

    <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100">
      <button onclick="closeModalBAST()" class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50 transition">
        Tutup
      </button>
      <button onclick="window.print(); closeModalBAST();" class="px-4 py-2 rounded-xl bg-[#0f2a71] hover:bg-[#0a1e54] text-white text-xs font-bold shadow-sm transition flex items-center gap-1.5">
        <i data-lucide="printer" class="w-3.5 h-3.5"></i>
        <span>Cetak Berkas BAST</span>
      </button>
    </div>
  </div>
</div>

<!-- ================= 4. MODAL BUAT MUTASI BARU ================= -->
<div id="modal-mutasi-baru" class="fixed inset-0 z-50 bg-slate-900/40 backdrop-blur-xs hidden items-center justify-center p-4">
  <div class="bg-white rounded-2xl border border-slate-200 shadow-2xl w-full max-w-lg p-5 space-y-3.5">
    <div class="flex items-center justify-between pb-2.5 border-b border-slate-100">
      <div class="flex items-center gap-2">
        <div class="w-7 h-7 rounded-lg bg-blue-50 text-blue-700 flex items-center justify-center">
          <i data-lucide="arrow-left-right" class="w-4 h-4"></i>
        </div>
        <div>
          <h3 class="text-xs font-extrabold text-slate-900">Form Pengajuan Mutasi Aset Baru</h3>
          <p class="text-[10px] text-slate-400">Lengkapi formulir pemindahan fisik &amp; peralihan PIC</p>
        </div>
      </div>
      <button onclick="closeModalMutasiBaru()" class="w-7 h-7 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 flex items-center justify-center transition">
        <i data-lucide="x" class="w-3.5 h-3.5"></i>
      </button>
    </div>

    <form onsubmit="handleMutasiSubmit(event)" class="space-y-3">
      <div class="grid grid-cols-2 gap-2.5">
        <div>
          <label class="block text-[11px] font-bold text-slate-700 mb-0.5">Nama Aset / Sarana</label>
          <input id="form-nama-aset" type="text" required placeholder="Contoh: Laptop ThinkPad L14" class="w-full text-xs border border-slate-200 rounded-lg px-2.5 py-1.5 outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600">
        </div>
        <div>
          <label class="block text-[11px] font-bold text-slate-700 mb-0.5">Jumlah Unit</label>
          <input id="form-jumlah" type="number" required placeholder="Contoh: 5" class="w-full text-xs border border-slate-200 rounded-lg px-2.5 py-1.5 outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600">
        </div>
      </div>

      <div class="grid grid-cols-2 gap-2.5">
        <div>
          <label class="block text-[11px] font-bold text-slate-700 mb-0.5">Lokasi Asal</label>
          <input id="form-lok-asal" type="text" required placeholder="Contoh: Lab Komputer 1" class="w-full text-xs border border-slate-200 rounded-lg px-2.5 py-1.5 outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600">
        </div>
        <div>
          <label class="block text-[11px] font-bold text-slate-700 mb-0.5">PIC Asal</label>
          <input id="form-pic-asal" type="text" required placeholder="Contoh: Dr. Retno W." class="w-full text-xs border border-slate-200 rounded-lg px-2.5 py-1.5 outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600">
        </div>
      </div>

      <div class="grid grid-cols-2 gap-2.5">
        <div>
          <label class="block text-[11px] font-bold text-slate-700 mb-0.5">Lokasi Tujuan</label>
          <input id="form-lok-tujuan" type="text" required placeholder="Contoh: R. Dosen Gedung B" class="w-full text-xs border border-slate-200 rounded-lg px-2.5 py-1.5 outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600">
        </div>
        <div>
          <label class="block text-[11px] font-bold text-slate-700 mb-0.5">PIC Tujuan</label>
          <input id="form-pic-tujuan" type="text" required placeholder="Contoh: Ir. Bambang S." class="w-full text-xs border border-slate-200 rounded-lg px-2.5 py-1.5 outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600">
        </div>
      </div>

      <div>
        <label class="block text-[11px] font-bold text-slate-700 mb-0.5">Keperluan Mutasi</label>
        <textarea id="form-keperluan" rows="2" required placeholder="Jelaskan alasan dan keperluan pemindahan aset..." class="w-full text-xs border border-slate-200 rounded-lg px-2.5 py-1.5 outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600"></textarea>
      </div>

      <div class="flex items-center justify-end gap-2 pt-2.5 border-t border-slate-100">
        <button type="button" onclick="closeModalMutasiBaru()" class="px-3.5 py-1.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50 transition">
          Batal
        </button>
        <button type="submit" class="px-3.5 py-1.5 rounded-xl bg-[#0f2a71] hover:bg-[#0a1e54] text-white text-xs font-bold shadow-sm transition">
          Kirim Pengajuan Mutasi
        </button>
      </div>
    </form>
  </div>
</div>

<!-- RBAC & Navigation Scripts -->
<script src="../js/auth.js"></script>
<script src="../js/rbac.js"></script>
<script src="../js/navigation.js"></script>
<script src="../js/api.js"></script>
<!-- Scripts -->
<script src="../js/mutasi.js"></script>
</body>
</html>
