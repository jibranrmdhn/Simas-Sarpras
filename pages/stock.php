<?php
$simasPage = 'stock';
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
  <title>SIMAS - Stock Opname &amp; Sensus Inventaris Fisik</title>
  <meta name="description" content="Sesi audit verifikasi keberadaan fisik, pencocokan kode barcode/QR, evaluasi kondisi aktual, serta rekonsiliasi selisih aset institusi secara terpusat.">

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

  <link rel="stylesheet" href="../css/stock.css">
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
        <!-- Rendered dynamically by stock.js -->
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
            SIMAS <span class="text-slate-400">&gt;</span> Pengawasan &amp; Audit <span class="text-slate-400">&gt;</span> <span class="text-[#0f2a71] font-bold">Stock Opname</span>
          </div>
          <!-- Title -->
          <h1 class="text-xl font-extrabold text-slate-900 tracking-tight leading-tight">
            Stock Opname &amp; Sensus Inventaris Fisik
          </h1>
          <!-- Subtitle -->
          <p class="text-[11px] text-slate-500 mt-0.5 max-w-2xl leading-relaxed">
            Sesi audit verifikasi keberadaan fisik, pencocokan kode barcode/QR, evaluasi kondisi aktual, serta rekonsiliasi selisih aset institusi secara terpusat.
          </p>
        </div>

        <!-- Right Header Action Buttons -->
        <div class="flex items-center gap-2 shrink-0">
          <!-- Unduh Laporan (BA) Button -->
          <button 
            onclick="exportAuditCSV()"
            class="bg-[#e0eefc] hover:bg-[#d0e5fb] text-[#16428c] border border-blue-200/80 px-3 py-1.5 rounded-lg text-xs font-bold flex items-center gap-1.5 shadow-2xs transition"
          >
            <i data-lucide="download" class="w-3.5 h-3.5 text-[#16428c]"></i>
            <span>Unduh Laporan (BA)</span>
          </button>

          <!-- Scan Barcode Mobile Button -->
          <button 
            onclick="openMobileScanner()"
            class="bg-[#e0eefc] hover:bg-[#d0e5fb] text-[#16428c] border border-blue-200/80 px-3 py-1.5 rounded-lg text-xs font-bold flex items-center gap-1.5 shadow-2xs transition"
          >
            <i data-lucide="qr-code" class="w-3.5 h-3.5 text-[#16428c]"></i>
            <span>Scan Barcode Mobile</span>
          </button>

          <!-- + Buka Sesi Baru Button -->
          <button 
            onclick="openModalNewSession()"
            class="bg-[#0f2a71] hover:bg-[#0a1e54] text-white px-3.5 py-1.5 rounded-lg text-xs font-bold flex items-center gap-2 shadow-sm transition"
          >
            <i data-lucide="plus-circle" class="w-3.5 h-3.5 text-white"></i>
            <span>+ Buka Sesi Baru</span>
          </button>
        </div>
      </div>

      <!-- ================= ACTIVE AUDIT SESSION BANNER ================= -->
      <div class="bg-white rounded-xl border border-slate-200/80 p-4 card-shadow space-y-3">
        <!-- Top row: Status tag, Session code & action buttons -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5">
          <div class="flex items-center gap-2">
            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-[#ccfbf1] text-[#0f766e]">
              <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
              <span>SESI AKTIF</span>
            </span>
            <span class="text-xs font-mono font-bold text-slate-500">Kode: SO-2025-TW1-REK</span>
          </div>

          <div class="flex items-center gap-2">
            <button onclick="showToast('Sesi audit ditutup. Menyiapkan draf Berita Acara Rekonsiliasi...', 'info')" class="px-3 py-1.5 rounded-lg border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-semibold flex items-center gap-1.5 transition">
              <i data-lucide="lock" class="w-3.5 h-3.5 text-slate-500"></i>
              <span>Tutup &amp; Rekonsiliasi Sesi</span>
            </button>
            <button onclick="showToast('Memulai modul pemindaian mobile live...', 'info')" class="px-3 py-1.5 rounded-lg bg-[#0f2a71] hover:bg-[#0a1e54] text-white text-xs font-bold flex items-center gap-1.5 shadow-sm transition">
              <i data-lucide="scan" class="w-3.5 h-3.5 text-white"></i>
              <span>Lanjutkan Pemindaian Lapangan</span>
            </button>
          </div>
        </div>

        <!-- Session Title -->
        <div>
          <h2 class="text-base font-black text-slate-900 leading-tight">
            Stock Opname Triwulan I 2025 - Kluster Gedung Rektorat &amp; Laboratorium
          </h2>
          <!-- Info row -->
          <div class="flex flex-wrap items-center gap-3 text-xs text-slate-500 mt-1">
            <span class="flex items-center gap-1">
              <i data-lucide="calendar" class="w-3.5 h-3.5 text-slate-400"></i>
              <span>15 Maret 2025 – 31 Maret 2025</span>
            </span>
            <span class="px-2 py-0.2 rounded-full text-[10px] font-bold bg-rose-100 text-rose-800">
              Sisa 3 Hari Pelaksanaan
            </span>
            <span class="flex items-center gap-1">
              <i data-lucide="users" class="w-3.5 h-3.5 text-slate-400"></i>
              <span>4 Tim Auditor Aktif</span>
            </span>
            <span class="flex items-center gap-1">
              <i data-lucide="user-check" class="w-3.5 h-3.5 text-slate-400"></i>
              <span>PJ: Bambang Irawan (Admin Sarpras)</span>
            </span>
          </div>
        </div>

        <!-- Progress bar section -->
        <div class="pt-1 space-y-1.5">
          <div class="flex flex-col sm:flex-row sm:items-baseline justify-between gap-1">
            <div class="flex items-baseline gap-2">
              <span class="text-2xl font-black text-slate-900 leading-none">82.0%</span>
              <span class="text-xs font-bold text-slate-800">Fisik Terverifikasi</span>
              <span class="text-xs text-slate-500">(2.335 dari 2.845 unit aset telah dipindai)</span>
            </div>
            <div class="text-[11px] font-semibold text-slate-600">
              Target Selesai: 31 Mar 2025 23:59 WIB
            </div>
          </div>

          <!-- Multi-segment Progress Bar -->
          <div class="w-full h-2.5 rounded-full bg-slate-200 overflow-hidden flex">
            <!-- 82% verified (teal/emerald) -->
            <div class="h-full bg-teal-600" style="width: 82%;"></div>
            <!-- 3.4% location mismatch (amber) -->
            <div class="h-full bg-amber-400" style="width: 3.4%;"></div>
            <!-- 1.4% missing/damaged (rose) -->
            <div class="h-full bg-rose-500" style="width: 1.4%;"></div>
            <!-- Remaining 13.2% gray unverified -->
            <div class="h-full bg-slate-200" style="width: 13.2%;"></div>
          </div>

          <div class="flex items-center justify-between text-[10px] text-slate-400">
            <span>Mulai: 0 Unit</span>
            <span>Total Populasi Audit: 2.845 Unit</span>
          </div>
        </div>
      </div>

      <!-- ================= 4 KPI METRIC STAT CARDS ================= -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-3.5">

        <!-- Card 1: Aset Sesuai Fisik -->
        <div class="bg-white rounded-xl border border-slate-200/80 p-3.5 card-shadow flex items-center justify-between">
          <div>
            <div class="text-[10px] font-bold text-slate-500">Aset Sesuai Fisik</div>
            <div class="flex items-baseline gap-1 mt-0.5">
              <span class="text-2xl font-extrabold text-slate-900 leading-none">2.180</span>
              <span class="text-xs font-bold text-slate-700">Unit</span>
            </div>
            <div class="text-[10px] font-bold text-emerald-700 mt-1">
              93.4% dari total terverifikasi
            </div>
          </div>
          <div class="w-9 h-9 rounded-full bg-teal-100 text-teal-600 flex items-center justify-center shrink-0">
            <i data-lucide="check" class="w-5 h-5 stroke-[3]"></i>
          </div>
        </div>

        <!-- Card 2: Selisih Lokasi Fisik -->
        <div class="bg-white rounded-xl border border-slate-200/80 p-3.5 card-shadow flex items-center justify-between">
          <div>
            <div class="text-[10px] font-bold text-slate-500">Selisih Lokasi Fisik</div>
            <div class="flex items-baseline gap-1 mt-0.5">
              <span class="text-2xl font-extrabold text-slate-900 leading-none">98</span>
              <span class="text-xs font-bold text-slate-700">Unit</span>
            </div>
            <div class="text-[10px] font-bold text-blue-700 mt-1">
              Pindah tanpa otorisasi
            </div>
          </div>
          <div class="w-9 h-9 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center shrink-0">
            <i data-lucide="map-pin" class="w-4.5 h-4.5"></i>
          </div>
        </div>

        <!-- Card 3: Rusak / Rekomendasi -->
        <div class="bg-white rounded-xl border border-slate-200/80 p-3.5 card-shadow flex items-center justify-between">
          <div>
            <div class="text-[10px] font-bold text-slate-500">Rusak / Rekomendasi</div>
            <div class="flex items-baseline gap-1 mt-0.5">
              <span class="text-2xl font-extrabold text-slate-900 leading-none">43</span>
              <span class="text-xs font-bold text-slate-700">Unit</span>
            </div>
            <div class="text-[10px] font-semibold text-slate-600 mt-1">
              Perlu perbaikan/afkir
            </div>
          </div>
          <div class="w-9 h-9 rounded-full bg-slate-100 text-slate-600 flex items-center justify-center shrink-0">
            <i data-lucide="wrench" class="w-4.5 h-4.5"></i>
          </div>
        </div>

        <!-- Card 4: Belum Ditemukan / Hilang -->
        <div class="bg-white rounded-xl border border-slate-200/80 p-3.5 card-shadow flex items-center justify-between">
          <div>
            <div class="text-[10px] font-bold text-slate-500">Belum Ditemukan / Hilang</div>
            <div class="flex items-baseline gap-1 mt-0.5">
              <span class="text-2xl font-extrabold text-rose-600 leading-none">12</span>
              <span class="text-xs font-bold text-slate-700">Unit</span>
            </div>
            <div class="text-[10px] font-bold text-rose-600 mt-1">
              Pending investigasi tim
            </div>
          </div>
          <div class="w-9 h-9 rounded-full bg-rose-100 text-rose-600 flex items-center justify-center shrink-0">
            <i data-lucide="search-x" class="w-4.5 h-4.5"></i>
          </div>
        </div>

      </div>

      <!-- ================= TABS ROW ================= -->
      <div class="flex items-center gap-1.5 overflow-x-auto pb-0.5">
        <!-- Tab 1: Semua Aset dalam Sesi -->
        <button id="tab-semua-aset" class="flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-slate-600 hover:text-slate-900 hover:bg-slate-100/70 font-semibold text-xs transition">
          <span>Semua Aset dalam Sesi</span>
          <span class="px-1.5 py-0.2 rounded-full bg-slate-200 text-slate-700 text-[9px] font-bold">2.845</span>
        </button>

        <!-- Tab 2: Aset Selisih / Anomali (Active) -->
        <button id="tab-anomali" class="flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white border border-blue-200 text-blue-900 font-bold text-xs shadow-2xs transition">
          <i data-lucide="alert-triangle" class="w-3.5 h-3.5 text-blue-600"></i>
          <span>Aset Selisih / Anomali</span>
          <span class="px-1.5 py-0.2 rounded-full bg-blue-900 text-white text-[9px] font-bold">153</span>
        </button>

        <!-- Tab 3: Belum Diverifikasi -->
        <button id="tab-belum" class="flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-slate-600 hover:text-slate-900 hover:bg-slate-100/70 font-semibold text-xs transition">
          <span>Belum Diverifikasi</span>
          <span class="px-1.5 py-0.2 rounded-full bg-slate-200 text-slate-700 text-[9px] font-bold">512</span>
        </button>

        <!-- Tab 4: Riwayat Sesi Lampau -->
        <button id="tab-riwayat" class="flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-slate-500 hover:text-slate-800 hover:bg-slate-100/70 font-medium text-xs transition ml-auto">
          <i data-lucide="clock" class="w-3.5 h-3.5 text-slate-400"></i>
          <span>Riwayat Sesi Lampau</span>
        </button>
      </div>

      <!-- ================= FILTER CONTROLS ROW ================= -->
      <div class="flex flex-wrap items-center gap-2.5">
        <!-- Search Input -->
        <div class="relative flex-1 min-w-[280px]">
          <i data-lucide="search" class="w-3.5 h-3.5 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2"></i>
          <input 
            id="search-audit-input" 
            type="text" 
            placeholder="Cari kode register, nama barang, merk, atau nama auditor..." 
            class="w-full bg-white border border-slate-200/80 rounded-xl pl-9 pr-3 py-2 text-xs text-slate-700 placeholder-slate-400 focus:outline-none focus:ring-1 focus:ring-blue-600 shadow-2xs transition"
          >
        </div>

        <!-- Dropdown Lokasi Fisik -->
        <div class="bg-white border border-slate-200/80 rounded-xl px-3 py-1.5 min-w-[150px] shadow-2xs">
          <select id="filter-lokasi" class="w-full text-xs font-semibold text-slate-800 bg-transparent outline-none cursor-pointer">
            <option value="all">Semua Lokasi Fisik</option>
            <option value="lab">Lab Terpadu</option>
            <option value="rektorat">Gedung Rektorat</option>
            <option value="biologi">Lab Biologi</option>
          </select>
        </div>

        <!-- Dropdown Kondisi Aktual -->
        <div class="bg-white border border-slate-200/80 rounded-xl px-3 py-1.5 min-w-[150px] shadow-2xs">
          <select id="filter-kondisi" class="w-full text-xs font-semibold text-slate-800 bg-transparent outline-none cursor-pointer">
            <option value="all">Semua Kondisi Aktual</option>
            <option value="baik">Kondisi Baik</option>
            <option value="rusak">Rusak Ringan/Berat</option>
          </select>
        </div>

        <!-- Dropdown Status Anomali -->
        <div class="bg-white border border-slate-200/80 rounded-xl px-3 py-1.5 min-w-[150px] shadow-2xs">
          <select id="filter-status-anomali" class="w-full text-xs font-semibold text-slate-800 bg-transparent outline-none cursor-pointer">
            <option value="all">Semua Status Anomali</option>
            <option value="selisih">Selisih Lokasi</option>
            <option value="cocok">Cocok Sesuai Data</option>
            <option value="hilang">Belum Ditemukan (Hilang)</option>
          </select>
        </div>

        <!-- Reset Button -->
        <button id="btn-reset-filter" class="w-9 h-9 rounded-xl bg-white border border-slate-200/80 flex items-center justify-center text-slate-600 hover:bg-slate-50 shadow-2xs transition">
          <i data-lucide="rotate-ccw" class="w-3.5 h-3.5 text-slate-500"></i>
        </button>
      </div>

      <!-- ================= SUB-BAR ABOVE TABLE ================= -->
      <div class="flex items-center justify-between text-xs px-1">
        <span class="text-slate-600">
          Menampilkan <strong class="text-slate-900">153 aset anomali</strong> • Status: <span class="font-bold text-blue-900">Perlu Rekonsiliasi Lapangan</span>
        </span>
        <button onclick="batchReconcile()" class="font-bold text-blue-700 hover:underline flex items-center gap-1">
          <span>Aksi Massal Rekonsiliasi</span>
          <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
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
                <th class="py-2.5 px-3">KODE REGISTER &amp; SPESIFIKASI ASET</th>
                <th class="py-2.5 px-3">LOKASI TEMUAN FISIK VS MASTER DATA</th>
                <th class="py-2.5 px-3">STATUS FISIK AUDIT</th>
                <th class="py-2.5 px-3">KONDISI AKTUAL</th>
                <th class="py-2.5 px-3">AUDITOR &amp; BUKTI PINDAI</th>
                <th class="py-2.5 px-3">TINDAKAN REKONSILIASI</th>
              </tr>
            </thead>
            <tbody id="audit-table-body">
              <!-- Rendered dynamically by stock.js -->
            </tbody>
          </table>
        </div>

        <!-- Pagination Footer -->
        <div class="pt-3 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 text-[11px] text-slate-500">
          <div class="flex items-center gap-2">
            <span>Menampilkan <strong class="text-slate-800">1 - 4</strong> dari <strong class="text-slate-800">153</strong> aset anomali</span>
            <span>• Baris per halaman:</span>
            <select class="border border-slate-200 rounded-md px-1.5 py-0.5 text-[11px] font-semibold text-slate-700 bg-white outline-none">
              <option>25</option>
              <option>50</option>
              <option>100</option>
            </select>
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

      <!-- ================= 3 BOTTOM WIDGET CARDS ================= -->
      <div class="grid grid-cols-1 md:grid-cols-3 gap-3.5">

        <!-- Widget 1: Petugas Lapangan Teraktif -->
        <div class="bg-white rounded-xl border border-slate-200/80 p-4 card-shadow space-y-3 flex flex-col justify-between">
          <div class="space-y-2.5">
            <div class="flex items-center justify-between">
              <h3 class="text-xs font-black text-slate-900">Petugas Lapangan Teraktif</h3>
              <i data-lucide="clipboard-check" class="w-4 h-4 text-slate-400"></i>
            </div>

            <!-- Auditor 1 -->
            <div class="flex items-center justify-between p-2 rounded-lg bg-[#f8fafc] border border-slate-200/60">
              <div class="flex items-center gap-2.5">
                <div class="w-7 h-7 rounded-full bg-blue-100 text-blue-700 text-xs font-black flex items-center justify-center">
                  DA
                </div>
                <div>
                  <div class="text-xs font-bold text-slate-900">Dedi Ardiansyah</div>
                  <div class="text-[10px] text-slate-400">Tim Lab Terpadu</div>
                </div>
              </div>
              <div class="text-xs font-black text-blue-900">842 Scan</div>
            </div>

            <!-- Auditor 2 -->
            <div class="flex items-center justify-between p-2 rounded-lg bg-[#f8fafc] border border-slate-200/60">
              <div class="flex items-center gap-2.5">
                <div class="w-7 h-7 rounded-full bg-teal-100 text-teal-700 text-xs font-black flex items-center justify-center">
                  IK
                </div>
                <div>
                  <div class="text-xs font-bold text-slate-900">Irfan Kusuma</div>
                  <div class="text-[10px] text-slate-400">Tim Gedung Rektorat</div>
                </div>
              </div>
              <div class="text-xs font-black text-blue-900">760 Scan</div>
            </div>
          </div>

          <button onclick="showToast('Menampilkan beban kerja audit seluruh tim terpadu...', 'info')" class="w-full py-1.5 rounded-lg bg-[#f0f5fc] hover:bg-[#e4effc] text-blue-700 font-bold text-xs transition text-center">
            Lihat Beban Kerja Semua Tim
          </button>
        </div>

        <!-- Widget 2: Scan Cepat Barcode QR -->
        <div class="bg-white rounded-xl border border-slate-200/80 p-4 card-shadow space-y-2.5 flex flex-col justify-between">
          <div>
            <div class="flex items-center justify-between">
              <h3 class="text-xs font-black text-slate-900">Scan Cepat Barcode QR</h3>
              <i data-lucide="smartphone" class="w-4 h-4 text-slate-400"></i>
            </div>
            <p class="text-[11px] text-slate-500 mt-1 leading-relaxed">
              Auditor lapangan dapat menggunakan kamera ponsel untuk validasi batch tanpa instalasi aplikasi native melalui PWA Mobile Web SIMAS.
            </p>
          </div>

          <div class="p-2.5 rounded-xl bg-[#f0f5fc] border border-blue-100 flex items-center gap-3">
            <i data-lucide="qr-code" class="w-6 h-6 text-blue-700 shrink-0"></i>
            <div>
              <div class="text-[10px] font-bold text-slate-500 uppercase tracking-wider">Token PWA Aktif</div>
              <div class="text-xs font-mono font-bold text-slate-800">simas.audit/scan#tok-9821</div>
            </div>
          </div>
        </div>

        <!-- Widget 3: Prosedur Berita Acara (BA) -->
        <div class="bg-white rounded-xl border border-slate-200/80 p-4 card-shadow space-y-2.5 flex flex-col justify-between">
          <div>
            <div class="flex items-center justify-between">
              <h3 class="text-xs font-black text-slate-900">Prosedur Berita Acara (BA)</h3>
              <i data-lucide="scale" class="w-4 h-4 text-slate-400"></i>
            </div>
            <p class="text-[11px] text-slate-500 mt-1 leading-relaxed">
              Selisih inventaris yang tidak diselesaikan hingga 31 Maret 2025 otomatis masuk dalam Lampiran Berita Acara Rekonsiliasi Auditor BPK/Inspektorat.
            </p>
          </div>

          <div class="flex items-center justify-between text-xs pt-2 border-t border-slate-100">
            <span class="text-[10px] font-bold text-slate-500">Status Draf: <strong class="text-slate-800">Siap Sinkron</strong></span>
            <button onclick="showToast('Menyiapkan pratinjau Lampiran Berita Acara Rekonsiliasi...', 'info')" class="font-bold text-blue-700 hover:underline">
              Pratinjau Draft BA
            </button>
          </div>
        </div>

      </div>

    </main>
  </div>
</div>

<!-- ================= 3. MODAL PREVIEW BUKTI FOTO ================= -->
<div id="modal-photo-preview" class="fixed inset-0 z-50 bg-slate-900/40 backdrop-blur-xs hidden items-center justify-center p-4">
  <div class="bg-white rounded-2xl border border-slate-200 shadow-2xl w-full max-w-md p-5 space-y-3">
    <div class="flex items-center justify-between pb-2.5 border-b border-slate-100">
      <div class="flex items-center gap-2">
        <div class="w-7 h-7 rounded-lg bg-blue-50 text-blue-700 flex items-center justify-center">
          <i data-lucide="image" class="w-4 h-4"></i>
        </div>
        <div>
          <h3 id="modal-photo-title" class="text-xs font-extrabold text-slate-900">Bukti Pindai Aset</h3>
          <p class="text-[10px] text-slate-400">Verifikasi Kamera Auditor Lapangan</p>
        </div>
      </div>
      <button onclick="closeModalPhoto()" class="w-7 h-7 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 flex items-center justify-center transition">
        <i data-lucide="x" class="w-3.5 h-3.5"></i>
      </button>
    </div>

    <img src="../assets/mikroskop.jpg" alt="Bukti Pindai Fisik" class="w-full h-48 rounded-xl object-cover border border-slate-200">

    <p id="modal-photo-desc" class="text-xs text-slate-600 leading-relaxed"></p>

    <div class="flex items-center justify-end pt-2 border-t border-slate-100">
      <button onclick="closeModalPhoto()" class="px-4 py-1.5 rounded-xl bg-[#0f2a71] text-white text-xs font-bold hover:bg-[#0a1e54] transition">
        Tutup
      </button>
    </div>
  </div>
</div>

<!-- ================= 4. MODAL BUKA SESI AUDIT BARU ================= -->
<div id="modal-new-session" class="fixed inset-0 z-50 bg-slate-900/40 backdrop-blur-xs hidden items-center justify-center p-4">
  <div class="bg-white rounded-2xl border border-slate-200 shadow-2xl w-full max-w-lg p-5 space-y-3.5">
    <div class="flex items-center justify-between pb-2.5 border-b border-slate-100">
      <div class="flex items-center gap-2">
        <div class="w-7 h-7 rounded-lg bg-blue-50 text-blue-700 flex items-center justify-center">
          <i data-lucide="clipboard-list" class="w-4 h-4"></i>
        </div>
        <div>
          <h3 class="text-xs font-extrabold text-slate-900">Buka Sesi Stock Opname Baru</h3>
          <p class="text-[10px] text-slate-400">Inisialisasi jadwal sensus dan alokasi tim auditor</p>
        </div>
      </div>
      <button onclick="closeModalNewSession()" class="w-7 h-7 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 flex items-center justify-center transition">
        <i data-lucide="x" class="w-3.5 h-3.5"></i>
      </button>
    </div>

    <form onsubmit="handleSessionSubmit(event)" class="space-y-3">
      <div>
        <label class="block text-[11px] font-bold text-slate-700 mb-0.5">Nama Sesi Audit</label>
        <input id="form-session-name" type="text" required placeholder="Contoh: Stock Opname Triwulan II 2025" class="w-full text-xs border border-slate-200 rounded-lg px-2.5 py-1.5 outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600">
      </div>

      <div class="grid grid-cols-2 gap-2.5">
        <div>
          <label class="block text-[11px] font-bold text-slate-700 mb-0.5">Kluster / Lokasi Sasaran</label>
          <input type="text" required placeholder="Contoh: Kluster Gedung Kuliah Bersama" class="w-full text-xs border border-slate-200 rounded-lg px-2.5 py-1.5 outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600">
        </div>
        <div>
          <label class="block text-[11px] font-bold text-slate-700 mb-0.5">Target Selesai</label>
          <input type="date" required class="w-full text-xs border border-slate-200 rounded-lg px-2.5 py-1.5 outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600">
        </div>
      </div>

      <div class="flex items-center justify-end gap-2 pt-2.5 border-t border-slate-100">
        <button type="button" onclick="closeModalNewSession()" class="px-3.5 py-1.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50 transition">
          Batal
        </button>
        <button type="submit" class="px-3.5 py-1.5 rounded-xl bg-[#0f2a71] hover:bg-[#0a1e54] text-white text-xs font-bold shadow-sm transition">
          Inisialisasi Sesi
        </button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Scanner Barcode / QR Lapangan -->
<div id="modal-barcode-scanner" class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs z-50 hidden items-center justify-center p-4">
  <div class="bg-white rounded-2xl max-w-md w-full shadow-2xl border border-slate-200 overflow-hidden transform transition-all">
    <div class="p-4 border-b border-slate-100 flex items-center justify-between bg-slate-50">
      <div class="flex items-center gap-2">
        <div class="w-8 h-8 rounded-lg bg-teal-100 text-teal-700 flex items-center justify-center font-bold">
          <i data-lucide="scan-barcode" class="w-4 h-4"></i>
        </div>
        <div>
          <h3 class="text-xs font-bold text-slate-900">Simulasi Barcode / QR Scanner Lapangan</h3>
          <p class="text-[10px] text-slate-500">Pindai kode QR fisik aset untuk validasi sensus</p>
        </div>
      </div>
      <button onclick="closeBarcodeScanner()" class="text-slate-400 hover:text-slate-700 p-1 rounded-lg">
        <i data-lucide="x" class="w-4 h-4"></i>
      </button>
    </div>

    <form id="form-scan-asset" onsubmit="handleScanAssetSubmit(event)" class="p-4 space-y-3">
      <!-- Simulated Camera Viewfinder -->
      <div class="relative bg-slate-900 rounded-xl p-6 text-center text-white overflow-hidden flex flex-col items-center justify-center border-2 border-dashed border-teal-500/50">
        <div class="w-24 h-24 border-2 border-teal-400 rounded-lg flex items-center justify-center relative animate-pulse">
          <i data-lucide="qr-code" class="w-12 h-12 text-teal-400"></i>
        </div>
        <p class="text-[11px] text-slate-300 mt-2 font-mono">AR Finder: Arahkan ke Label Barcode</p>
      </div>

      <div>
        <label class="block text-[11px] font-bold text-slate-700 mb-0.5">Pilih Aset Terpindai (atau masukkan NUP)</label>
        <select id="scan-asset-select" onchange="autoFillScannedAsset(this.value)" class="w-full text-xs border border-slate-200 rounded-lg px-2.5 py-1.5 outline-none font-semibold">
          <option value="">-- Pilih atau Cari Aset --</option>
          <option value="SAR/2024/0101">SAR/2024/0101 - Laptop ThinkPad T14 Gen 4</option>
          <option value="SAR/2023/0440">SAR/2023/0440 - Mikroskop Binokuler Olympus CX23</option>
          <option value="SAR/2024/0088">SAR/2024/0088 - AC Split Daikin Inverter 2 PK</option>
          <option value="SAR/2022/0312">SAR/2022/0312 - Meja Rapat Konferensi Kayu Jati</option>
          <option value="SAR/2023/0015">SAR/2023/0015 - Genset Cummins Silent 100 kVA</option>
          <option value="SAR/2024/0219">SAR/2024/0219 - PC Desktop Lenovo ThinkCentre</option>
        </select>
      </div>

      <div class="grid grid-cols-2 gap-2.5">
        <div>
          <label class="block text-[11px] font-bold text-slate-700 mb-0.5">Lokasi Fisik Ditemukan *</label>
          <input type="text" id="scan-actual-loc" required placeholder="cth: Lab Terpadu B. 302" class="w-full text-xs border border-slate-200 rounded-lg px-2.5 py-1.5 outline-none">
        </div>
        <div>
          <label class="block text-[11px] font-bold text-slate-700 mb-0.5">Kondisi Fisik *</label>
          <select id="scan-condition" class="w-full text-xs border border-slate-200 rounded-lg px-2.5 py-1.5 outline-none font-bold">
            <option value="Baik" class="text-teal-700">Baik</option>
            <option value="Rusak Ringan" class="text-amber-700">Rusak Ringan</option>
            <option value="Rusak Berat" class="text-rose-700">Rusak Berat</option>
          </select>
        </div>
      </div>

      <div>
        <label class="block text-[11px] font-bold text-slate-700 mb-0.5">Nama Auditor / Pemeriksa</label>
        <input type="text" id="scan-auditor" value="Irfan Kusuma" class="w-full text-xs border border-slate-200 rounded-lg px-2.5 py-1.5 outline-none font-semibold">
      </div>

      <div class="flex items-center justify-end gap-2 pt-2.5 border-t border-slate-100">
        <button type="button" onclick="closeBarcodeScanner()" class="px-3.5 py-1.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50 transition">
          Tutup
        </button>
        <button type="submit" class="px-3.5 py-1.5 rounded-xl bg-teal-700 hover:bg-teal-800 text-white text-xs font-bold shadow-sm transition flex items-center gap-1.5">
          <i data-lucide="check" class="w-3.5 h-3.5"></i>
          <span>Simpan Hasil Scan</span>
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
<script src="../js/stock.js"></script>
</body>
</html>
