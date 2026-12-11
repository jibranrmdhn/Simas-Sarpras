<?php
$simasPage = 'login';
require __DIR__ . '/../partials/page-bootstrap.php';
?><!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SIMAS - Masuk ke Portal Sarana &amp; Prasarana</title>
  <meta name="description"
    content="Portal autentikasi dan otorisasi terpadu Sistem Informasi Sarana &amp; Prasarana (SIMAS) Kampus.">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
    rel="stylesheet">

  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://unpkg.com/lucide@latest"></script>

  <script>
    try {
      if (localStorage.getItem('simas_theme') === 'dark') {
        document.documentElement.classList.add('dark');
      }
    } catch (_) { }
  </script>
  <style>
    body {
      font-family: 'Plus Jakarta Sans', sans-serif;
    }

    html.dark body,
    html.dark .bg-white {
      background-color: #0b1120 !important;
      color: #e2e8f0 !important;
    }

    html.dark .bg-\[\#fafcff\],
    html.dark .bg-\[\#f4f7fb\],
    html.dark .bg-slate-50 {
      background-color: #0f172a !important;
    }

    html.dark .bg-slate-100 {
      background-color: #1e293b !important;
    }

    html.dark .bg-blue-50 {
      background-color: rgba(30, 58, 138, 0.35) !important;
    }

    html.dark .bg-amber-50\/90,
    html.dark .bg-amber-50 {
      background-color: rgba(120, 53, 15, 0.3) !important;
    }

    html.dark .bg-emerald-50 {
      background-color: rgba(6, 78, 59, 0.35) !important;
    }

    html.dark .bg-rose-50 {
      background-color: rgba(136, 19, 55, 0.35) !important;
    }

    html.dark .border-slate-200,
    html.dark .border-slate-200\/80,
    html.dark .border-slate-300 {
      border-color: #243249 !important;
    }

    html.dark .border-amber-200,
    html.dark .border-amber-200\/90 {
      border-color: rgba(245, 158, 11, 0.4) !important;
    }

    html.dark .text-slate-900,
    html.dark .text-slate-800 {
      color: #f1f5f9 !important;
    }

    html.dark .text-slate-700 {
      color: #cbd5e1 !important;
    }

    html.dark .text-slate-600,
    html.dark .text-slate-500 {
      color: #94a3b8 !important;
    }

    html.dark .text-\[\#1246b5\] {
      color: #60a5fa !important;
    }

    html.dark .text-amber-900 {
      color: #fcd34d !important;
    }

    html.dark .text-emerald-900,
    html.dark .text-emerald-800 {
      color: #34d399 !important;
    }

    html.dark input,
    html.dark select {
      background-color: #0f172a !important;
      color: #f1f5f9 !important;
      border-color: #334155 !important;
    }

    .reg-type-btn {
      border: 1.5px solid #cbd5e1;
      background-color: #fafcff;
      color: #475569;
      font-weight: 700;
    }

    .reg-type-btn[data-active="true"] {
      border: 2px solid #1246b5;
      background-color: #eff6ff;
      color: #1246b5;
      font-weight: 800;
    }

    html.dark .reg-type-btn {
      border-color: #334155;
      background-color: #0f172a;
      color: #94a3b8;
    }

    html.dark .reg-type-btn[data-active="true"] {
      border-color: #3b82f6;
      background-color: rgba(30, 58, 138, 0.4);
      color: #93c5fd;
    }
  </style>
  <link rel="stylesheet" href="../css/responsive.css">
</head>

<body class="bg-white text-slate-800 antialiased min-h-screen flex">

  <div class="flex-1 flex flex-col lg:flex-row min-h-screen w-full">

    <!-- ================= LEFT COLUMN: NAVY BRAND PANEL (PDF PAGE 10) ================= -->
    <div class="hidden lg:flex lg:w-[42%] bg-[#103783] flex-col justify-between p-12 xl:p-16 text-white">
      <!-- Top Brand Logo -->
      <div class="flex items-center gap-4">
        <div class="w-14 h-14 rounded-2xl bg-[#1d58c8] flex items-center justify-center text-white shadow-inner">
          <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
            stroke-linecap="round" stroke-linejoin="round">
            <path d="M12 2L2 7l10 5 10-5-10-5z" />
            <path d="M2 12l10 5 10-5" />
            <path d="M2 17l10 5 10-5" />
          </svg>
        </div>
        <div>
          <span class="text-2xl font-extrabold tracking-tight text-white block leading-none">SIMAS</span>
          <span class="text-sm text-blue-200 font-medium mt-1 block">Sistem Informasi Sarana &amp; Prasarana
            Kampus</span>
        </div>
      </div>

      <!-- Center Value Proposition & 3 Feature Bullets -->
      <div class="my-auto py-8 space-y-8 max-w-lg">
        <div class="space-y-4">
          <h2 class="text-3xl xl:text-[34px] font-extrabold tracking-tight text-white leading-[1.22]">
            Tata Kelola Fasilitas, Ruangan, &amp; Aset Terpadu Berbasis Digital.
          </h2>
          <p class="text-[15px] text-blue-100/85 leading-relaxed">
            Efisiensi peminjaman sarana, visibilitas okupansi ruangan real-time, dan manajemen servis preventif
            terintegrasi dalam satu platform kampus.
          </p>
        </div>

        <div class="space-y-5 pt-2">
          <!-- Feature 1 -->
          <div class="flex items-start gap-4">
            <div
              class="w-8 h-8 rounded-full bg-[#1d4ed8] flex items-center justify-center text-blue-200 shrink-0 mt-0.5">
              <i data-lucide="check" class="w-4 h-4"></i>
            </div>
            <div>
              <div class="text-sm font-bold text-white">Otorisasi 4 Role RBAC</div>
              <div class="text-xs text-blue-200/80 mt-0.5">Hak wewenang terpisah: Admin, Petugas, Pimpinan, dan
                Peminjam.</div>
            </div>
          </div>

          <!-- Feature 2 -->
          <div class="flex items-start gap-4">
            <div
              class="w-8 h-8 rounded-full bg-[#1d4ed8] flex items-center justify-center text-blue-200 shrink-0 mt-0.5">
              <i data-lucide="check" class="w-4 h-4"></i>
            </div>
            <div>
              <div class="text-sm font-bold text-white">Pelacakan Aset &amp; QR Code Tag</div>
              <div class="text-xs text-blue-200/80 mt-0.5">Scan barcode inventaris untuk audit fisik &amp; riwayat
                mutasi instan.</div>
            </div>
          </div>

          <!-- Feature 3 -->
          <div class="flex items-start gap-4">
            <div
              class="w-8 h-8 rounded-full bg-[#1d4ed8] flex items-center justify-center text-blue-200 shrink-0 mt-0.5">
              <i data-lucide="check" class="w-4 h-4"></i>
            </div>
            <div>
              <div class="text-sm font-bold text-white">Audit Trail Transparan</div>
              <div class="text-xs text-blue-200/80 mt-0.5">Setiap transaksi serah terima terarsip aman dalam basis data
                SQLite.</div>
            </div>
          </div>
        </div>
      </div>

      <!-- Bottom Footer -->
      <div class="text-xs text-blue-300/80 font-medium">
        SIMAS v2.4 &bull; Universitas Indonesia &bull; PHP Native + SQLite
      </div>
    </div>

    <!-- ================= RIGHT COLUMN: LOGIN & SELF-REGISTRATION (PENDING ADMIN ACC) ================= -->
    <div class="flex-1 flex flex-col justify-center items-center px-6 py-8 sm:px-12 lg:px-16 bg-white overflow-y-auto">
      <div class="w-full max-w-[480px] space-y-5">

        <!-- Header -->
        <div>
          <span
            class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-blue-50 text-[#1246b5] text-[11px] font-bold mb-3">
            <i data-lucide="shield-check" class="w-3.5 h-3.5"></i>
            <span>Otentikasi Resmi Institusi</span>
          </span>
          <h1 id="auth-page-title" class="text-3xl font-extrabold text-slate-900 tracking-tight">Masuk ke Portal SIMAS
          </h1>
          <p id="auth-page-subtitle" class="text-sm text-slate-500 mt-1.5 leading-relaxed">
            Masukkan Username, NIP, atau Email institusi dan kata sandi akun Anda untuk mengakses sistem.
          </p>
        </div>

        <!-- Mode Switcher Tabs: Masuk vs Daftar Akun -->
        <div class="grid grid-cols-2 p-1 rounded-xl bg-slate-100 border border-slate-200/80">
          <button type="button" id="tab-auth-login" onclick="switchAuthTab('login')"
            class="py-2 rounded-lg text-xs font-extrabold bg-white text-[#1246b5] shadow-2xs transition cursor-pointer">
            Masuk Akun
          </button>
          <button type="button" id="tab-auth-register" onclick="switchAuthTab('register')"
            class="py-2 rounded-lg text-xs font-bold text-slate-600 hover:text-slate-900 transition cursor-pointer">
            Daftar Akun Baru
          </button>
        </div>

        <!-- Error Alert -->
        <div id="login-error-alert"
          class="hidden p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs flex items-start gap-2.5">
          <i data-lucide="alert-circle" class="w-4 h-4 shrink-0 mt-0.5"></i>
          <div id="login-error-text" class="flex-1 font-medium leading-relaxed"></div>
        </div>

        <!-- Pending / Info Alert -->
        <div id="login-pending-alert"
          class="hidden p-3.5 rounded-xl bg-amber-50 border border-amber-200 text-amber-900 text-xs flex items-start gap-2.5">
          <i data-lucide="clock" class="w-4 h-4 text-amber-600 shrink-0 mt-0.5"></i>
          <div id="login-pending-text" class="flex-1 font-medium leading-relaxed"></div>
        </div>

        <!-- Success Alert (Registration Submitted) -->
        <div id="register-success-alert"
          class="hidden p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs space-y-2">
          <div class="flex items-start gap-2.5">
            <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5"></i>
            <div class="flex-1">
              <div class="font-extrabold text-emerald-900">Pendaftaran Akun Berhasil Dikirim!</div>
              <p id="register-success-text" class="mt-1 leading-relaxed text-emerald-800"></p>
            </div>
          </div>
          <div class="pt-1">
            <button type="button" onclick="switchAuthTab('login')"
              class="text-xs font-extrabold text-[#1246b5] hover:underline cursor-pointer">
              &larr; Kembali ke Halaman Masuk
            </button>
          </div>
        </div>

        <!-- ==================== FORM 1: LOGIN ==================== -->
        <form onsubmit="handleLoginSubmit(event)" class="space-y-4" id="login-form">
          <div class="space-y-1.5">
            <label for="username" class="block text-xs font-bold text-slate-800">
              Username / NIP / Email Kampus
            </label>
            <input type="text" id="username" name="username" placeholder="Masukkan username atau NIP Anda"
              class="w-full h-12 px-4 rounded-xl bg-[#fafcff] border border-slate-300 text-sm text-slate-900 font-medium focus:outline-none focus:border-[#1246b5] focus:ring-2 focus:ring-blue-500/20"
              required autocomplete="username" autofocus>
          </div>

          <div class="space-y-1.5">
            <label for="password" class="block text-xs font-bold text-slate-800">
              Kata Sandi (Password)
            </label>
            <div class="relative">
              <input type="password" id="password" name="password" placeholder="Masukkan kata sandi Anda"
                class="w-full h-12 px-4 rounded-xl bg-[#fafcff] border border-slate-300 text-sm text-slate-900 font-medium focus:outline-none focus:border-[#1246b5] focus:ring-2 focus:ring-blue-500/20"
                required autocomplete="current-password">
              <button type="button" onclick="togglePasswordVisibility()"
                class="absolute right-3.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600"
                title="Tampilkan Kata Sandi">
                <i id="password-toggle-icon" data-lucide="eye" class="w-4 h-4"></i>
              </button>
            </div>
          </div>

          <div class="flex items-center justify-between pt-1">
            <label class="flex items-center gap-2 text-xs text-slate-500 font-medium cursor-pointer">
              <input type="checkbox" id="remember-me" name="remember" class="rounded border-slate-300 text-[#1246b5]"
                checked>
              <span>Ingat sesi login saya</span>
            </label>
            <button type="button" onclick="openForgotPasswordModal()"
              class="text-xs font-bold text-[#1246b5] hover:underline cursor-pointer">Lupa kata sandi?</button>
          </div>

          <button type="submit" id="btn-login-submit"
            class="w-full h-12 rounded-xl bg-[#1246b5] hover:bg-blue-800 text-white font-bold text-sm flex items-center justify-center gap-2 shadow-sm transition cursor-pointer mt-2">
            <span id="btn-login-label">Masuk ke Portal SIMAS</span>
          </button>
        </form>

        <!-- ==================== FORM 2: SELF-REGISTRATION (PEMINJAM: MAHASISWA / DOSEN) ==================== -->
        <form onsubmit="handleRegisterSubmit(event)" class="hidden space-y-3.5" id="register-form">
          <div
            class="p-3 rounded-xl bg-amber-50/90 border border-amber-200/90 text-[11px] text-amber-900 flex items-start gap-2">
            <i data-lucide="shield-alert" class="w-4 h-4 text-amber-600 shrink-0 mt-0.5"></i>
            <div>
              <strong>Pendaftaran Khusus Peminjam:</strong> Akun pendaftaran mandiri otomatis berperan sebagai
              <strong>Peminjam</strong> dan wajib disetujui (ACC) oleh <strong>Admin Sarpras</strong> sebelum dapat
              login.
            </div>
          </div>

          <!-- Status Peminjam: Mahasiswa vs Dosen -->
          <div class="space-y-1.5">
            <span class="block text-xs font-bold text-slate-800">Daftar Sebagai (Peminjam) <span
                class="text-rose-500">*</span></span>
            <input type="hidden" id="reg-account-type" value="mahasiswa">
            <div class="grid grid-cols-2 gap-2.5">
              <button type="button" id="btn-type-mahasiswa" data-active="true"
                onclick="selectRegisterAccountType('mahasiswa')"
                class="reg-type-btn flex items-center justify-center gap-2 py-2.5 px-3 rounded-xl text-xs cursor-pointer">
                <i data-lucide="graduation-cap" class="w-4 h-4"></i>
                <span>Mahasiswa (NIM)</span>
              </button>
              <button type="button" id="btn-type-dosen" data-active="false" onclick="selectRegisterAccountType('dosen')"
                class="reg-type-btn flex items-center justify-center gap-2 py-2.5 px-3 rounded-xl text-xs cursor-pointer">
                <i data-lucide="briefcase" class="w-4 h-4"></i>
                <span>Dosen (NIP)</span>
              </button>
            </div>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div class="space-y-1">
              <label for="reg-nama" id="reg-nama-label" class="block text-xs font-bold text-slate-800">Nama Lengkap
                <span class="text-rose-500">*</span></label>
              <input type="text" id="reg-nama" placeholder="Contoh: Ahmad Fauzi" required
                class="w-full h-10 px-3.5 rounded-xl bg-[#fafcff] border border-slate-300 text-xs font-medium text-slate-900 focus:outline-none focus:border-[#1246b5]">
            </div>
            <div class="space-y-1">
              <label for="reg-username" class="block text-xs font-bold text-slate-800">Username <span
                  class="text-rose-500">*</span></label>
              <input type="text" id="reg-username" placeholder="Contoh: ahmad.fauzi" required
                class="w-full h-10 px-3.5 rounded-xl bg-[#fafcff] border border-slate-300 text-xs font-mono font-bold text-slate-900 focus:outline-none focus:border-[#1246b5]">
            </div>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div class="space-y-1">
              <label for="reg-nip" id="reg-id-label" class="block text-xs font-bold text-slate-800">NIM (Nomor Induk
                Mahasiswa) <span class="text-rose-500">*</span></label>
              <input type="text" id="reg-nip" placeholder="Contoh: 2106123456" required
                class="w-full h-10 px-3.5 rounded-xl bg-[#fafcff] border border-slate-300 text-xs font-mono font-medium text-slate-900 focus:outline-none focus:border-[#1246b5]">
            </div>
            <div class="space-y-1">
              <label for="reg-email" class="block text-xs font-bold text-slate-800">Email Kampus <span
                  class="text-rose-500">*</span></label>
              <input type="email" id="reg-email" placeholder="nama@mahasiswa.ac.id" required
                class="w-full h-10 px-3.5 rounded-xl bg-[#fafcff] border border-slate-300 text-xs font-medium text-slate-900 focus:outline-none focus:border-[#1246b5]">
            </div>
          </div>

          <div class="space-y-1">
            <label for="reg-unit" id="reg-unit-label" class="block text-xs font-bold text-slate-800">Program Studi /
              Fakultas <span class="text-rose-500">*</span></label>
            <input type="text" id="reg-unit" placeholder="Contoh: S1 Teknik Informatika / Fakultas Teknik" required
              class="w-full h-10 px-3.5 rounded-xl bg-[#fafcff] border border-slate-300 text-xs font-medium text-slate-900 focus:outline-none focus:border-[#1246b5]">
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div class="space-y-1">
              <label for="reg-password" class="block text-xs font-bold text-slate-800">Kata Sandi <span
                  class="text-rose-500">*</span></label>
              <input type="password" id="reg-password" placeholder="Minimal 6 karakter" required minlength="6"
                class="w-full h-10 px-3.5 rounded-xl bg-[#fafcff] border border-slate-300 text-xs font-medium text-slate-900 focus:outline-none focus:border-[#1246b5]">
            </div>
            <div class="space-y-1">
              <label for="reg-password-confirm" class="block text-xs font-bold text-slate-800">Ulangi Kata Sandi <span
                  class="text-rose-500">*</span></label>
              <input type="password" id="reg-password-confirm" placeholder="Konfirmasi kata sandi" required
                minlength="6"
                class="w-full h-10 px-3.5 rounded-xl bg-[#fafcff] border border-slate-300 text-xs font-medium text-slate-900 focus:outline-none focus:border-[#1246b5]">
            </div>
          </div>

          <button type="submit" id="btn-register-submit"
            class="w-full h-11 rounded-xl bg-[#1246b5] hover:bg-blue-800 text-white font-bold text-sm flex items-center justify-center gap-2 shadow-sm transition cursor-pointer">
            <span>Ajukan Pendaftaran Peminjam</span>
          </button>
        </form>

        <!-- Security Verification Footer Box -->
        <div class="p-4 rounded-xl bg-[#f4f7fb] border border-slate-200/80 space-y-1">
          <div class="text-xs font-extrabold text-slate-800">Keamanan Sistem Terverifikasi:</div>
          <p class="text-[11px] text-slate-500 leading-relaxed">
            Hak akses halaman dan modul disesuaikan otomatis berdasarkan peran akun terdaftar Anda. Pendaftaran akun
            baru wajib disetujui (ACC) oleh Admin Sarpras.
          </p>
        </div>

      </div>
    </div>

  </div>

  <!-- Forgot Password Info Modal -->
  <div id="modal-forgot-password"
    class="hidden fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4"
    onclick="handleForgotBackdropClick(event)">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-2xl max-w-md w-full p-6 space-y-4">
      <div class="flex items-center justify-between">
        <h3 class="text-base font-extrabold text-slate-900">Bantuan Pemulihan Kata Sandi</h3>
        <button type="button" onclick="closeForgotPasswordModal()"
          class="w-8 h-8 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center cursor-pointer">
          <i data-lucide="x" class="w-4 h-4"></i>
        </button>
      </div>
      <p class="text-xs text-slate-600 leading-relaxed">
        Demi keamanan akun institusi, pengaturan ulang kata sandi dilakukan secara terpusat melalui Administrator
        Sarpras atau Helpdesk IT Kampus.
      </p>
      <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 text-xs space-y-1.5 text-slate-700">
        <div><strong class="text-slate-900">Unit Layanan:</strong> Biro Sarana &amp; Prasarana / Helpdesk TI</div>
        <div><strong class="text-slate-900">Email:</strong> helpdesk.sarpras@institusi.ac.id</div>
        <div><strong class="text-slate-900">Jam Operasional:</strong> Senin – Jumat, 08:00 – 16:00 WIB</div>
      </div>
      <div class="flex justify-end">
        <button type="button" onclick="closeForgotPasswordModal()"
          class="px-4 py-2 rounded-xl bg-[#1246b5] hover:bg-blue-800 text-white text-xs font-bold cursor-pointer">
          Mengerti
        </button>
      </div>
    </div>
  </div>

  <script src="../js/auth.js"></script>
  <script src="../js/rbac.js"></script>

  <script>
    function switchAuthTab(mode) {
      hideAllAuthAlerts();
      const loginForm = document.getElementById('login-form');
      const regForm = document.getElementById('register-form');
      const tabLogin = document.getElementById('tab-auth-login');
      const tabReg = document.getElementById('tab-auth-register');
      const title = document.getElementById('auth-page-title');
      const sub = document.getElementById('auth-page-subtitle');

      if (mode === 'register') {
        loginForm.classList.add('hidden');
        regForm.classList.remove('hidden');
        tabReg.className = 'py-2 rounded-lg text-xs font-extrabold bg-white text-[#1246b5] shadow-2xs transition cursor-pointer';
        tabLogin.className = 'py-2 rounded-lg text-xs font-bold text-slate-600 hover:text-slate-900 transition cursor-pointer';
        title.textContent = 'Pendaftaran Akun SIMAS';
        sub.textContent = 'Lengkapi identitas resmi kampus Anda. Akun akan aktif setelah di-ACC oleh Admin Sarpras.';
      } else {
        regForm.classList.add('hidden');
        loginForm.classList.remove('hidden');
        tabLogin.className = 'py-2 rounded-lg text-xs font-extrabold bg-white text-[#1246b5] shadow-2xs transition cursor-pointer';
        tabReg.className = 'py-2 rounded-lg text-xs font-bold text-slate-600 hover:text-slate-900 transition cursor-pointer';
        title.textContent = 'Masuk ke Portal SIMAS';
        sub.textContent = 'Masukkan Username, NIP, atau Email institusi dan kata sandi akun Anda untuk mengakses sistem.';
      }
      if (window.lucide) lucide.createIcons();
    }

    function openForgotPasswordModal() {
      const m = document.getElementById('modal-forgot-password');
      if (m) m.classList.remove('hidden');
      if (window.lucide) lucide.createIcons();
    }

    function closeForgotPasswordModal() {
      const m = document.getElementById('modal-forgot-password');
      if (m) m.classList.add('hidden');
    }

    function handleForgotBackdropClick(e) {
      if (e && e.target === e.currentTarget) {
        closeForgotPasswordModal();
      }
    }

    function togglePasswordVisibility() {
      const passInput = document.getElementById('password');
      const icon = document.getElementById('password-toggle-icon');
      if (passInput.type === 'password') {
        passInput.type = 'text';
        if (icon) icon.setAttribute('data-lucide', 'eye-off');
      } else {
        passInput.type = 'password';
        if (icon) icon.setAttribute('data-lucide', 'eye');
      }
      if (window.lucide) lucide.createIcons();
    }

    function hideAllAuthAlerts() {
      ['login-error-alert', 'login-pending-alert', 'register-success-alert'].forEach(id => {
        const el = document.getElementById(id);
        if (el) el.classList.add('hidden');
      });
    }

    function showLoginError(msg) {
      hideAllAuthAlerts();
      const alert = document.getElementById('login-error-alert');
      const txt = document.getElementById('login-error-text');
      if (alert && txt) {
        txt.textContent = msg;
        alert.classList.remove('hidden');
      }
    }

    function showPendingAlert(msg) {
      hideAllAuthAlerts();
      const alert = document.getElementById('login-pending-alert');
      const txt = document.getElementById('login-pending-text');
      if (alert && txt) {
        txt.textContent = msg;
        alert.classList.remove('hidden');
      }
    }

    function showRegisterSuccess(msg) {
      hideAllAuthAlerts();
      const alert = document.getElementById('register-success-alert');
      const txt = document.getElementById('register-success-text');
      if (alert && txt) {
        txt.textContent = msg;
        alert.classList.remove('hidden');
      }
      if (window.lucide) lucide.createIcons();
    }

    async function handleLoginSubmit(e) {
      if (e) e.preventDefault();
      hideAllAuthAlerts();

      const u = document.getElementById('username').value.trim();
      const p = document.getElementById('password').value.trim();
      const btn = document.getElementById('btn-login-submit');

      if (!u || !p) {
        showLoginError('Username/NIP dan kata sandi wajib diisi.');
        return;
      }

      if (btn) {
        btn.disabled = true;
        btn.innerHTML = '<span>Memverifikasi Kredensial...</span>';
      }

      try {
        const response = await fetch('/api/auth/login', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ username: u, password: p })
        });
        const data = await response.json();

        if (response.ok && data.success && data.user) {
          const userSession = {
            ...data.user,
            roleLabel: typeof getRoleLabel === 'function' ? getRoleLabel(data.user.role) : data.user.role
          };
          setCurrentUser(userSession);
          window.location.href = 'dashboard';
          return;
        }

        if (response.status === 403 && data.code === 'ACCOUNT_PENDING') {
          showPendingAlert(data.message);
        } else {
          showLoginError(data.message || 'Username/NIP atau kata sandi tidak cocok.');
        }
      } catch (networkErr) {
        const res = login(u, p);
        if (res.success) {
          window.location.href = 'dashboard';
          return;
        }
        showLoginError(res.message);
      }

      if (btn) {
        btn.disabled = false;
        btn.innerHTML = '<span id="btn-login-label">Masuk ke Portal SIMAS &rarr;</span>';
      }
    }

    function selectRegisterAccountType(type) {
      const normalized = type === 'dosen' ? 'dosen' : 'mahasiswa';
      const hiddenInput = document.getElementById('reg-account-type');
      const btnMhs = document.getElementById('btn-type-mahasiswa');
      const btnDosen = document.getElementById('btn-type-dosen');
      const idLabel = document.getElementById('reg-id-label');
      const idInput = document.getElementById('reg-nip');
      const namaLabel = document.getElementById('reg-nama-label');
      const namaInput = document.getElementById('reg-nama');
      const emailInput = document.getElementById('reg-email');
      const unitLabel = document.getElementById('reg-unit-label');
      const unitInput = document.getElementById('reg-unit');

      if (hiddenInput) hiddenInput.value = normalized;

      if (btnDosen) btnDosen.setAttribute('data-active', normalized === 'dosen' ? 'true' : 'false');
      if (btnMhs) btnMhs.setAttribute('data-active', normalized === 'mahasiswa' ? 'true' : 'false');

      if (normalized === 'dosen') {
        if (idLabel) idLabel.innerHTML = 'NIP / NIDN <span class="text-rose-500">*</span>';
        if (idInput) idInput.placeholder = 'Contoh: 198805122015041002';
        if (namaLabel) namaLabel.innerHTML = 'Nama Lengkap &amp; Gelar <span class="text-rose-500">*</span>';
        if (namaInput) namaInput.placeholder = 'Contoh: Dr. Rina Kartika, M.T.';
        if (emailInput) emailInput.placeholder = 'nama@institusi.ac.id';
        if (unitLabel) unitLabel.innerHTML = 'Fakultas / Unit Kerja <span class="text-rose-500">*</span>';
        if (unitInput) unitInput.placeholder = 'Contoh: Fakultas Ilmu Komputer / Departemen TI';
      } else {
        if (idLabel) idLabel.innerHTML = 'NIM (Nomor Induk Mahasiswa) <span class="text-rose-500">*</span>';
        if (idInput) idInput.placeholder = 'Contoh: 2106123456';
        if (namaLabel) namaLabel.innerHTML = 'Nama Lengkap <span class="text-rose-500">*</span>';
        if (namaInput) namaInput.placeholder = 'Contoh: Ahmad Fauzi';
        if (emailInput) emailInput.placeholder = 'nama@mahasiswa.ac.id';
        if (unitLabel) unitLabel.innerHTML = 'Program Studi / Fakultas <span class="text-rose-500">*</span>';
        if (unitInput) unitInput.placeholder = 'Contoh: S1 Teknik Informatika / Fakultas Teknik';
      }
      if (window.lucide) lucide.createIcons();
    }

    async function handleRegisterSubmit(e) {
      if (e) e.preventDefault();
      hideAllAuthAlerts();

      const account_type = document.getElementById('reg-account-type').value || 'mahasiswa';
      const nama = document.getElementById('reg-nama').value.trim();
      const username = document.getElementById('reg-username').value.trim();
      const nip = document.getElementById('reg-nip').value.trim();
      const email = document.getElementById('reg-email').value.trim();
      const unit = document.getElementById('reg-unit').value.trim();
      const password = document.getElementById('reg-password').value.trim();
      const passwordConfirm = document.getElementById('reg-password-confirm').value.trim();
      const btn = document.getElementById('btn-register-submit');

      if (!nama || !username || !nip || !email || !password) {
        const idName = account_type === 'dosen' ? 'NIP / NIDN' : 'NIM';
        showLoginError(`Harap lengkapi Nama, Username, ${idName}, Email, dan Kata Sandi.`);
        return;
      }
      if (password.length < 6) {
        showLoginError('Kata sandi minimal terdiri dari 6 karakter.');
        return;
      }
      if (password !== passwordConfirm) {
        showLoginError('Konfirmasi kata sandi tidak cocok.');
        return;
      }

      if (btn) {
        btn.disabled = true;
        btn.innerHTML = '<span>Mengirim Pendaftaran...</span>';
      }

      try {
        const response = await fetch('/api/auth/register', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({
            nama,
            username,
            nip,
            email,
            unit,
            account_type,
            role: 'peminjam',
            password
          })
        });
        const data = await response.json();

        if (response.ok && data.success) {
          document.getElementById('register-form').reset();
          selectRegisterAccountType('mahasiswa');
          showRegisterSuccess(data.message);
        } else {
          showLoginError(data.message || 'Pendaftaran gagal. Silakan coba kembali.');
        }
      } catch (err) {
        showLoginError('Gagal terhubung ke server pendaftaran. Pastikan server aktif.');
      }

      if (btn) {
        btn.disabled = false;
        btn.innerHTML = '<span>Ajukan Pendaftaran Peminjam &rarr;</span>';
      }
    }

    document.addEventListener('DOMContentLoaded', () => {
      selectRegisterAccountType('mahasiswa');
      if (window.lucide) {
        lucide.createIcons();
      }
    });
  </script>
</body>

</html>