<?php
$simasPage = 'pegawai';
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
  <title>SIMAS - Data Pegawai &amp; Penanggung Jawab Sarpras</title>
  <meta name="description" content="Data master pegawai, dosen, dan staf penanggung jawab peminjaman dan mutasi sarana institusi.">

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
        <!-- Rendered dynamically by navigation.js -->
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
        <a href="dashboard" class="text-[11px] font-bold text-[#0f2a71] hover:underline">Dashboard</a>
      </div>
    </div>
  </aside>

  <!-- ================= MAIN WRAPPER ================= -->
  <div class="flex-1 flex flex-col min-w-0">
    <header class="h-14 bg-white/95 backdrop-blur border-b border-slate-200/80 sticky top-0 z-30 px-6 flex items-center justify-between gap-4">
      <div class="flex items-center gap-4 flex-1 max-w-2xl min-w-0">
        <button onclick="toggleSidebar()" class="md:hidden p-1.5 rounded-lg text-slate-600 hover:bg-slate-100 transition shrink-0">
          <i data-lucide="menu" class="w-5 h-5"></i>
        </button>

        <nav class="flex items-center text-xs font-medium text-slate-500 shrink-0">
          <a href="dashboard" class="hover:text-slate-800 transition">SIMAS</a>
          <span class="mx-1.5 text-slate-400 font-normal">&gt;</span>
          <span class="text-slate-900 font-bold">Data Pegawai</span>
        </nav>
      </div>

      <div class="flex items-center gap-4 shrink-0">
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
        <a href="/logout" title="Keluar / Logout" class="text-slate-400 hover:text-rose-600 p-1.5 rounded-lg hover:bg-rose-50 transition flex items-center gap-1">
          <i data-lucide="log-out" class="w-4 h-4"></i>
        </a>
      </div>
    </header>

    <main class="p-6 space-y-6 flex-1 max-w-6xl w-full mx-auto">
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
          <div class="flex items-center gap-2 mb-1">
            <span class="px-2.5 py-0.5 rounded-full bg-blue-100 text-[#0f2a71] text-[10px] font-extrabold uppercase tracking-wider">
              Khusus Administrator
            </span>
            <span class="text-xs text-slate-400 font-semibold">• Data Master SDM</span>
          </div>
          <h1 class="text-2xl font-black text-slate-900 tracking-tight">Data Pegawai &amp; Penanggung Jawab</h1>
          <p class="text-xs text-slate-500 mt-1 max-w-2xl leading-relaxed">
            Daftar resmi dosen, staf, dan teknisi institusi yang berwenang sebagai penanggung jawab aset ruangan maupun pemohon sarana.
          </p>
        </div>

        <div class="flex items-center gap-2">
          <!-- Search Input -->
          <div class="relative">
            <i data-lucide="search" class="w-3.5 h-3.5 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2"></i>
            <input type="text" id="search-pegawai" oninput="handleSearchPegawai(this.value)" placeholder="Cari nama / NIP..." class="pl-8 pr-3 py-1.5 text-xs border border-slate-200 rounded-xl outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600/20 w-48 sm:w-64">
          </div>
          <button onclick="openEmployeeModal()" class="h-8 px-4 rounded-xl bg-[#0f2a71] hover:bg-[#0a1e54] text-white text-xs font-bold flex items-center gap-1.5 shadow-sm transition">
            <i data-lucide="plus" class="w-3.5 h-3.5"></i>
            <span>Tambah Pegawai</span>
          </button>
        </div>
      </div>

      <!-- Employees Table -->
      <div class="bg-white rounded-2xl border border-slate-200/90 card-shadow overflow-hidden">
        <div class="overflow-x-auto">
          <table class="w-full text-left border-collapse text-xs">
            <thead class="bg-[#dce7f7]">
              <tr class="text-[10px] font-bold uppercase tracking-[0.1em] text-slate-700">
                <th class="py-3.5 px-4">Nama Pegawai &amp; NIP</th>
                <th class="py-3.5 px-4">Unit Kerja / Fakultas</th>
                <th class="py-3.5 px-4">Jabatan</th>
                <th class="py-3.5 px-4">Kontak / Email</th>
                <th class="py-3.5 px-4">Status Aset Dikelola</th>
                <th class="py-3.5 px-4 text-right">Aksi</th>
              </tr>
            </thead>
            <tbody id="pegawai-table-body" class="divide-y divide-slate-100">
              <!-- Loaded via JavaScript API -->
            </tbody>
          </table>
        </div>
      </div>
    </main>
  </div>

  <!-- Toast Container -->
  <div id="toast-container" class="fixed bottom-5 right-5 z-50 flex flex-col gap-2 pointer-events-none"></div>

  <!-- Modal Tambah / Edit Pegawai -->
  <div id="modal-employee" class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-lg w-full shadow-2xl border border-slate-200 overflow-hidden transform transition-all">
      <div class="p-5 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
        <div class="flex items-center gap-2.5">
          <div class="w-8 h-8 rounded-lg bg-blue-100 text-blue-700 flex items-center justify-center font-bold">
            <i data-lucide="user-check" class="w-4 h-4"></i>
          </div>
          <div>
            <h3 id="modal-employee-title" class="text-sm font-bold text-slate-900">Tambah Data Pegawai</h3>
            <p class="text-[11px] text-slate-500">Penanggung jawab sarana dan pengelola aset</p>
          </div>
        </div>
        <button onclick="closeEmployeeModal()" class="text-slate-400 hover:text-slate-700 p-1 rounded-lg">
          <i data-lucide="x" class="w-4 h-4"></i>
        </button>
      </div>

      <form id="form-employee" onsubmit="handleEmployeeSubmit(event)" class="p-5 space-y-3.5">
        <input type="hidden" id="emp-id" value="">
        <div class="grid grid-cols-2 gap-3">
          <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">NIP / NIDN *</label>
            <input type="text" id="emp-nip" required placeholder="198403152008121002" class="w-full text-xs font-mono border border-slate-200 rounded-lg px-3 py-2 outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
          </div>
          <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Nama Lengkap & Gelar *</label>
            <input type="text" id="emp-nama" required placeholder="cth: Bambang Irawan, S.Kom" class="w-full text-xs border border-slate-200 rounded-lg px-3 py-2 outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
          </div>
        </div>

        <div class="grid grid-cols-2 gap-3">
          <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Unit Kerja / Fakultas *</label>
            <input type="text" id="emp-unit" required placeholder="cth: Bagian Umum & Sarpras" class="w-full text-xs border border-slate-200 rounded-lg px-3 py-2 outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
          </div>
          <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Jabatan *</label>
            <input type="text" id="emp-jabatan" required placeholder="cth: Kepala Subbag Sarpras" class="w-full text-xs border border-slate-200 rounded-lg px-3 py-2 outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
          </div>
        </div>

        <div class="grid grid-cols-2 gap-3">
          <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Email Institusi *</label>
            <input type="email" id="emp-email" required placeholder="nama@institusi.ac.id" class="w-full text-xs border border-slate-200 rounded-lg px-3 py-2 outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
          </div>
          <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Nomor Telepon / WhatsApp</label>
            <input type="text" id="emp-telepon" placeholder="0812-3456-7890" class="w-full text-xs border border-slate-200 rounded-lg px-3 py-2 outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
          </div>
        </div>

        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1">Status Aset Dikelola</label>
          <input type="text" id="emp-status-aset" placeholder="cth: 14 Ruangan Rektorat / Penanggung Jawab Lab" class="w-full text-xs border border-slate-200 rounded-lg px-3 py-2 outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
        </div>

        <div class="pt-2 flex items-center justify-end gap-2">
          <button type="button" onclick="closeEmployeeModal()" class="px-4 py-2 rounded-xl border border-slate-200 text-slate-600 text-xs font-bold hover:bg-slate-50 transition">
            Batal
          </button>
          <button type="submit" class="px-4 py-2 rounded-xl bg-[#0f2a71] hover:bg-[#0a1e54] text-white text-xs font-bold shadow-sm transition">
            Simpan Pegawai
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

  <script>
    let employeesList = [];
    let filterQuery = '';

    async function loadEmployees() {
      const res = await API.getEmployees();
      if (res && res.success && Array.isArray(res.data)) {
        employeesList = res.data;
      }
      renderEmployeesTable();
    }

    function renderEmployeesTable() {
      const tbody = document.getElementById('pegawai-table-body');
      if (!tbody) return;

      const filtered = employeesList.filter(e => {
        if (!filterQuery) return true;
        const q = filterQuery.toLowerCase();
        return (e.nama && e.nama.toLowerCase().includes(q)) ||
               (e.nip && e.nip.toLowerCase().includes(q)) ||
               (e.unit_kerja && e.unit_kerja.toLowerCase().includes(q)) ||
               (e.jabatan && e.jabatan.toLowerCase().includes(q));
      });

      if (filtered.length === 0) {
        tbody.innerHTML = `
          <tr>
            <td colspan="6" class="text-center py-8 text-slate-400">Tidak ada data pegawai yang sesuai.</td>
          </tr>
        `;
        return;
      }

      tbody.innerHTML = filtered.map(e => `
        <tr class="hover:bg-slate-50/70 transition">
          <td class="py-3.5 px-4">
            <div class="font-bold text-slate-900">${e.nama}</div>
            <div class="text-[10px] font-mono text-slate-500">${e.nip}</div>
          </td>
          <td class="py-3.5 px-4 text-slate-700">${e.unit_kerja || '-'}</td>
          <td class="py-3.5 px-4"><span class="px-2 py-0.5 rounded bg-blue-50 text-blue-700 font-bold border border-blue-200">${e.jabatan || '-'}</span></td>
          <td class="py-3.5 px-4 text-slate-500">
            <div>${e.email || '-'}</div>
            <div class="text-[10px] text-slate-400">${e.telepon || ''}</div>
          </td>
          <td class="py-3.5 px-4 font-semibold text-slate-800">${e.status_aset || '-'}</td>
          <td class="py-3.5 px-4 text-right">
            <div class="flex items-center justify-end gap-1.5">
              <button onclick="openEditEmployeeModal(${e.id})" class="px-2.5 py-1 rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-700 text-xs font-bold transition">
                Edit
              </button>
              <button onclick="handleDeleteEmployee(${e.id}, '${e.nama}')" class="px-2.5 py-1 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 text-xs font-bold transition">
                Hapus
              </button>
            </div>
          </td>
        </tr>
      `).join('');

      if (window.lucide) lucide.createIcons();
    }

    function handleSearchPegawai(val) {
      filterQuery = val;
      renderEmployeesTable();
    }

    function openEmployeeModal() {
      if (!requirePermission('employees:manage', 'Menambah Pegawai')) return;
      document.getElementById('modal-employee-title').textContent = 'Tambah Data Pegawai';
      document.getElementById('form-employee').reset();
      document.getElementById('emp-id').value = '';
      const modal = document.getElementById('modal-employee');
      modal.classList.remove('hidden');
      modal.classList.add('flex');
      if (window.lucide) lucide.createIcons();
    }

    function openEditEmployeeModal(id) {
      if (!requirePermission('employees:manage', 'Mengedit Pegawai')) return;
      const emp = employeesList.find(e => e.id === id);
      if (!emp) return;

      document.getElementById('modal-employee-title').textContent = 'Edit Data Pegawai';
      document.getElementById('emp-id').value = emp.id;
      document.getElementById('emp-nip').value = emp.nip;
      document.getElementById('emp-nama').value = emp.nama;
      document.getElementById('emp-unit').value = emp.unit_kerja || '';
      document.getElementById('emp-jabatan').value = emp.jabatan || '';
      document.getElementById('emp-email').value = emp.email || '';
      document.getElementById('emp-telepon').value = emp.telepon || '';
      document.getElementById('emp-status-aset').value = emp.status_aset || '';

      const modal = document.getElementById('modal-employee');
      modal.classList.remove('hidden');
      modal.classList.add('flex');
      if (window.lucide) lucide.createIcons();
    }

    function closeEmployeeModal() {
      const modal = document.getElementById('modal-employee');
      modal.classList.add('hidden');
      modal.classList.remove('flex');
    }

    async function handleEmployeeSubmit(e) {
      e.preventDefault();
      const id = document.getElementById('emp-id').value;
      const data = {
        nip: document.getElementById('emp-nip').value,
        nama: document.getElementById('emp-nama').value,
        unit_kerja: document.getElementById('emp-unit').value,
        jabatan: document.getElementById('emp-jabatan').value,
        email: document.getElementById('emp-email').value,
        telepon: document.getElementById('emp-telepon').value,
        status_aset: document.getElementById('emp-status-aset').value
      };

      if (id) {
        const res = await API.updateEmployee(id, data);
        if (res.success) {
          showToast('Data pegawai berhasil diperbarui!', 'success');
        } else {
          showToast(res.message || 'Gagal memperbarui pegawai.', 'error');
        }
      } else {
        const res = await API.createEmployee(data);
        if (res.success) {
          showToast('Pegawai baru berhasil ditambahkan!', 'success');
        } else {
          showToast(res.message || 'Gagal menambahkan pegawai.', 'error');
        }
      }

      closeEmployeeModal();
      await loadEmployees();
    }

    async function handleDeleteEmployee(id, name) {
      if (!requirePermission('employees:manage', 'Menghapus Pegawai')) return;
      if (!confirm(`Apakah Anda yakin ingin menghapus data pegawai "${name}"?`)) return;

      const res = await API.deleteEmployee(id);
      if (res.success) {
        showToast(`Data pegawai "${name}" berhasil dihapus.`, 'success');
        await loadEmployees();
      } else {
        showToast(res.message || 'Gagal menghapus pegawai.', 'error');
      }
    }

    function showToast(msg, type = 'info') {
      const container = document.getElementById('toast-container');
      if (!container) return;
      const t = document.createElement('div');
      const bg = type === 'success' ? 'bg-emerald-800' : type === 'error' ? 'bg-rose-800' : 'bg-slate-900';
      t.className = `${bg} text-white px-4 py-3 rounded-xl shadow-xl text-xs font-semibold flex items-center gap-2 transform transition-all`;
      t.textContent = msg;
      container.appendChild(t);
      setTimeout(() => t.remove(), 3500);
    }

    document.addEventListener('DOMContentLoaded', () => {
      loadEmployees();
    });
  </script>
</body>
</html>

