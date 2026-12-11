<?php
$simasPage = 'dashboard';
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
  <title>SIMAS - Dashboard Eksekutif Sarana & Prasarana</title>
  
  <!-- Google Fonts: Plus Jakarta Sans -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet">
  
  <!-- Custom Stylesheet -->
  <link rel="stylesheet" href="../css/style.css">
  
  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  
  <!-- Lucide Icons -->
  <script src="https://unpkg.com/lucide@latest"></script>

  <!-- Chart.js CDN for Client-Side Dynamic Data Visualizations -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            sans: ['"Plus Jakarta Sans"', 'sans-serif'],
          },
          colors: {
            brand: {
              50: '#eff6ff',
              100: '#dbeafe',
              200: '#bfdbfe',
              500: '#3b82f6',
              600: '#2563eb',
              700: '#1d4ed8',
              800: '#1e40af',
              900: '#1e3a8a',
              950: '#0f2359',
            },
            canvas: '#f4f7fb',
          }
        }
      }
    }
  </script>

  <style>
    body {
      font-family: 'Plus Jakarta Sans', sans-serif;
      background-color: #f4f7fb;
      -webkit-font-smoothing: antialiased;
      -moz-osx-font-smoothing: grayscale;
    }
    
    /* Clean custom scrollbar */
    ::-webkit-scrollbar {
      width: 5px;
      height: 5px;
    }
    ::-webkit-scrollbar-track {
      background: transparent;
    }
    ::-webkit-scrollbar-thumb {
      background: #cbd5e1;
      border-radius: 9999px;
    }
    ::-webkit-scrollbar-thumb:hover {
      background: #94a3b8;
    }

    .card-shadow {
      box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.03), 0 1px 2px -1px rgba(0, 0, 0, 0.03);
    }

    @media print {
      aside, header, #sidebar-overlay, .no-print, button:not(.print-include) {
        display: none !important;
      }
      body {
        background-color: #ffffff !important;
        color: #000000 !important;
      }
      .card-shadow {
        box-shadow: none !important;
        border: 1px solid #cbd5e1 !important;
      }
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
        <!-- Rendered dynamically by app.js -->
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

  <!-- ================= MAIN WRAPPER ================= -->
  <div class="flex-1 flex flex-col min-w-0">

    <!-- TOP HEADER NAVBAR -->
    <header class="h-14 bg-white/95 backdrop-blur border-b border-slate-200/80 sticky top-0 z-30 px-6 flex items-center justify-between gap-4">
      <!-- Breadcrumb & Search Bar -->
      <div class="flex items-center gap-4 flex-1 max-w-2xl min-w-0">
        <!-- Mobile Sidebar Toggle Hamburger Button -->
        <button onclick="toggleSidebar()" class="md:hidden p-1.5 rounded-lg text-slate-600 hover:bg-slate-100 transition shrink-0" aria-label="Toggle Sidebar">
          <i data-lucide="menu" class="w-5 h-5"></i>
        </button>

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

    <!-- ================= DASHBOARD MAIN CONTENT ================= -->
    <main class="p-6 space-y-6 flex-1">

      <!-- DASHBOARD TITLE & FILTER ROW -->
      <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
          <!-- Tags -->
          <div class="flex items-center gap-2 mb-1.5">
            <span class="px-2.5 py-0.5 rounded-full bg-blue-100/80 text-blue-700 text-[10px] font-bold tracking-wide uppercase">
              RINGKASAN EKSEKUTIF
            </span>
            <span class="text-slate-300">•</span>
            <span class="flex items-center gap-1.5 text-xs text-slate-500 font-medium">
              <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
              Real-time Sinkronisasi
            </span>
          </div>
          <!-- Title & Subtitle -->
          <h2 class="text-2xl font-bold text-slate-900 tracking-tight">Dashboard Eksekutif Sarana & Prasarana</h2>
          <p class="text-xs text-slate-500 mt-1">Ringkasan inventaris aset, utilisasi ruangan, peminjaman aktif, dan pemeliharaan terkini se-lingkungan institusi.</p>
        </div>

        <!-- Filter & Action Controls -->
        <div class="flex items-center gap-2 shrink-0">
          <!-- Ekspor Laporan Button (Print / Export) -->
          <button onclick="handlePrintReport()" class="bg-blue-50 hover:bg-blue-100/80 text-blue-700 border border-blue-200 px-3.5 py-2 rounded-lg text-xs font-bold flex items-center gap-1.5 card-shadow transition">
            <i data-lucide="printer" class="w-4 h-4"></i>
            <span>Cetak / Ekspor Laporan</span>
          </button>

          <!-- Refresh Button -->
          <button onclick="window.location.reload()" class="bg-white border border-slate-200 hover:bg-slate-50 text-slate-600 p-2 rounded-lg card-shadow transition" title="Muat Ulang Data Dashboard">
            <i data-lucide="refresh-cw" class="w-4 h-4"></i>
          </button>
        </div>
      </div>

      <!-- ================= ROW 1: 5 STAT CARDS (Rendered via Array: statCardsData) ================= -->
      <div id="stat-cards-container" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
        <!-- Rendered by app.js -->
      </div>

      <!-- ================= ROW 2: CHARTS ROW (Chart.js Dynamic Visualizations) ================= -->
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

        <!-- Left: Tren Peminjaman & Reservasi (8 cols) -->
        <div class="lg:col-span-8 bg-white p-5 rounded-xl border border-slate-200/90 card-shadow flex flex-col justify-between">
          <div>
            <!-- Header -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
              <div>
                <h3 class="text-base font-bold text-slate-900">Tren Peminjaman &amp; Reservasi</h3>
                <p class="text-xs text-slate-400 mt-0.5">Frekuensi transaksi sarana Q1 2025 (Interaktif via Chart.js)</p>
              </div>
              <div class="flex items-center gap-4 text-xs font-medium">
                <div class="flex items-center gap-1.5">
                  <span class="w-2.5 h-2.5 rounded-full bg-[#102f86]"></span>
                  <span class="text-slate-600 text-xs font-medium">Aset Bergerak</span>
                </div>
                <div class="flex items-center gap-1.5">
                  <span class="w-2.5 h-2.5 rounded-full bg-[#0d9488]"></span>
                  <span class="text-slate-600 text-xs font-medium">Ruangan</span>
                </div>
              </div>
            </div>

            <!-- Client-Side Chart.js Canvas -->
            <div class="mt-4 relative h-60 w-full">
              <canvas id="trendChart"></canvas>
            </div>
          </div>

          <!-- Bottom Metric Bar Strip (Rendered via Array: trendMetricsData) -->
          <div id="trend-metrics-container" class="mt-4 p-3 bg-slate-50/80 rounded-xl border border-slate-100 grid grid-cols-3 gap-4">
            <!-- Rendered by app.js -->
          </div>
        </div>

        <!-- Right: Kondisi Fisik Inventaris (4 cols) -->
        <div class="lg:col-span-4 bg-white p-5 rounded-xl border border-slate-200/90 card-shadow flex flex-col justify-between">
          <div>
            <!-- Header -->
            <div class="flex items-start justify-between">
              <div>
                <h3 class="text-base font-bold text-slate-900">Kondisi Fisik Inventaris</h3>
                <p class="text-xs text-slate-500 mt-0.5">Hasil verifikasi sensus fisik per Maret 2025</p>
              </div>
            </div>

            <!-- Donut Chart & Legend Flex Container -->
            <div class="mt-5 flex items-center justify-between gap-4">
              <!-- Donut Chart.js Canvas -->
              <div class="relative w-36 h-36 shrink-0 flex items-center justify-center">
                <canvas id="conditionChart"></canvas>
                <!-- Center Text -->
                <div class="absolute inset-0 flex flex-col items-center justify-center text-center pointer-events-none">
                  <span class="text-xl font-extrabold text-slate-900 leading-tight">82%</span>
                  <span class="text-[9px] text-slate-400 font-semibold tracking-tight">Layak Penuh</span>
                </div>
              </div>

              <!-- Legend Breakdown List (Rendered via Array: inventoryConditionsData) -->
              <div id="inventory-legend-container" class="space-y-2 text-xs flex-1">
                <!-- Rendered by app.js -->
              </div>
            </div>
          </div>

          <!-- Card Footer Note -->
          <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
            <span class="text-slate-500 text-[11px]">Jadwal Opname Semester 1:</span>
            <span class="font-bold text-blue-700 text-[11px]">15 Mei 2025</span>
          </div>
        </div>

      </div>

      <!-- ================= ROW 3: THREE STATUS CARDS ================= -->
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Card 1: Okupansi Ruangan & Gedung -->
        <div class="bg-white p-5 rounded-xl border border-slate-200/90 card-shadow flex flex-col justify-between">
          <div>
            <!-- Header -->
            <div class="flex items-start justify-between">
              <div>
                <h3 class="text-base font-bold text-slate-900">Okupansi Ruangan & Gedung</h3>
                <p class="text-xs text-slate-400 mt-0.5">Tingkat penggunaan kapasitas aktif</p>
              </div>
              <div class="text-slate-400">
                <i data-lucide="building" class="w-4 h-4"></i>
              </div>
            </div>

            <!-- Progress Bars List (Rendered via Array: occupancyData) -->
            <div id="occupancy-list" class="mt-5 space-y-4">
              <!-- Rendered by app.js -->
            </div>
          </div>

          <!-- Bottom Button -->
          <button onclick="window.location.href='gedung'" class="mt-6 w-full py-2.5 bg-blue-50 hover:bg-blue-100/80 text-blue-700 rounded-lg text-xs font-bold flex items-center justify-center gap-1.5 transition">
            <span>Lihat Denah & Jadwal Ruangan</span>
            <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
          </button>
        </div>

        <!-- Card 2: Antrean Persetujuan -->
        <div class="bg-white p-5 rounded-xl border border-slate-200/90 card-shadow flex flex-col justify-between">
          <div>
            <!-- Header -->
            <div class="flex items-start justify-between">
              <div>
                <h3 class="text-base font-bold text-slate-900">Antrean Persetujuan</h3>
                <p class="text-xs text-slate-400 mt-0.5">Permohonan peminjaman butuh validasi pejabat sarpras</p>
              </div>
              <div class="flex items-center gap-1.5 shrink-0">
                <span class="px-2 py-0.5 rounded-full bg-rose-50 text-rose-500 text-[10px] font-bold border border-rose-100">3 Urgent</span>
                <span onclick="window.location.href='peminjaman'" class="text-[10px] text-slate-400 hover:text-slate-600 cursor-pointer">Semua (4)</span>
              </div>
            </div>

            <!-- List of Approvals (Rendered via Array: approvalQueueData) -->
            <div id="approval-list" class="mt-4 space-y-2.5">
              <!-- Rendered by app.js -->
            </div>
          </div>
        </div>

        <!-- Card 3: Tiket & Garansi Kritis -->
        <div class="bg-white p-5 rounded-xl border border-slate-200/90 card-shadow flex flex-col justify-between">
          <div>
            <!-- Header -->
            <div class="flex items-start justify-between">
              <div>
                <h3 class="text-base font-bold text-slate-900">Tiket & Garansi Kritis</h3>
                <p class="text-xs text-slate-400 mt-0.5">Jatuh tempo pemeliharaan & proteksi aset</p>
              </div>
              <div class="w-6 h-6 rounded-lg bg-rose-50 text-rose-500 flex items-center justify-center">
                <i data-lucide="alert-octagon" class="w-4 h-4"></i>
              </div>
            </div>

            <!-- Content Area (Rendered via Array: criticalTicketsData) -->
            <div class="mt-4 space-y-3">
              <div id="tickets-list" class="space-y-3">
                <!-- Rendered by app.js -->
              </div>

              <!-- Warranty Notice Alert Box -->
              <div class="p-3 bg-blue-50/70 border border-blue-200/80 rounded-xl flex items-start gap-2.5 mt-3">
                <div class="text-blue-700 shrink-0 mt-0.5">
                  <i data-lucide="shield-alert" class="w-4 h-4"></i>
                </div>
                <div>
                  <div class="text-xs font-bold text-slate-900">Garansi &lt; 30 Hari (12 Unit)</div>
                  <p class="text-[11px] text-slate-600 mt-0.5 leading-relaxed">
                    Termasuk 8 Server Dell PowerEdge & 4 Smart Display. Ajukan perpanjangan kontrak vendor.
                  </p>
                </div>
              </div>
            </div>
          </div>

          <!-- Bottom Button -->
          <a href="tiket" class="mt-6 w-full py-2.5 bg-blue-50 hover:bg-blue-100/80 text-blue-700 rounded-lg text-xs font-bold flex items-center justify-center transition">
            Buka Modul Pemeliharaan
          </a>
        </div>

      </div>

      <!-- ================= ROW 4: DATA TABLE ================= -->
      <div class="bg-white p-5 rounded-xl border border-slate-200/90 card-shadow">
        <!-- Header & Search/Filter Controls -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
          <div>
            <h3 class="text-base font-bold text-slate-900">Log Aktivitas & Mutasi Terakhir</h3>
            <p class="text-xs text-slate-400 mt-0.5">Catatan audit riwayat transaksi fisik dan pemindahan sarana secara kronologis</p>
          </div>
          <div class="flex items-center gap-2">
            <input 
              id="table-search-input"
              type="text" 
              placeholder="Cari nama barang, kode aset, atau PIC..." 
              class="bg-slate-50 border border-slate-200 rounded-lg px-3.5 py-2 text-xs text-slate-700 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-600 w-64"
            >
          </div>
        </div>

        <!-- Responsive Table Container -->
        <div class="overflow-x-auto">
          <table class="w-full text-left border-collapse">
            <thead>
              <tr class="border-b border-slate-100 text-[11px] font-bold text-slate-400">
                <th class="py-3 px-3">Waktu</th>
                <th class="py-3 px-3">Kode Aset (NUP)</th>
                <th class="py-3 px-3">Nama Sarana / Prasarana</th>
                <th class="py-3 px-3">Jenis Transaksi</th>
                <th class="py-3 px-3">Pelaksana / Penanggung Jawab</th>
                <th class="py-3 px-3">Status</th>
                <th class="py-3 px-2 text-right">Aksi</th>
              </tr>
            </thead>
            <!-- Dynamic Table Body (Rendered via Array: activityLogsData) -->
            <tbody id="activity-table-body" class="text-xs divide-y divide-slate-100">
              <!-- Rendered by app.js -->
            </tbody>
          </table>
        </div>

        <!-- Table Footer: Pagination & Count -->
        <div class="mt-4 pt-3 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
          <div id="activity-pagination-info" class="text-slate-400 text-[11px]">
            Menampilkan 1 - 4 dari 4 transaksi sistem terverifikasi
          </div>
          <div id="activity-pagination-buttons" class="flex items-center gap-1">
            <!-- Rendered dynamically by app.js -->
          </div>
        </div>

      </div>

    </main>
  </div>

  <!-- RBAC & Navigation Scripts -->
  <script src="../js/auth.js"></script>
  <script src="../js/rbac.js"></script>
  <script src="../js/navigation.js"></script>
  <script src="../js/api.js"></script>
  <!-- Main JavaScript with Array Data & DOM Rendering -->
  <script src="../js/app.js"></script>
</body>
</html>
