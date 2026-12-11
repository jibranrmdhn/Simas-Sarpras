/**
 * build_simas_mobile.cjs
 *
 * 6 layar mobile SIMAS (390x844, iPhone 14 logical):
 *   1. Login
 *   2. Dashboard Admin
 *   3. Inventaris Aset
 *   4. Peminjaman Sarana
 *   5. Antrean Persetujuan
 *   6. Pengguna & ACC
 *
 * Gaya: bottom navigation 84px, app bar 56px, padding 16px,
 * touch target >= 44px, tabel diganti kartu list.
 *
 * Pakai:
 *   node build_simas_mobile.cjs --dry-run
 *   node build_simas_mobile.cjs
 *   node build_simas_mobile.cjs --only=login,dashboard
 */
const fs = require('fs');
const net = require('net');
const path = require('path');

const PORT = Number(process.env.FIGCRAFT_PORT || 7979);
const DRY_RUN = process.argv.includes('--dry-run');

const C = {
  surface: '#F8FAFC', card: '#FFFFFF', line: '#E2E8F0', ink: '#0F172A',
  muted: '#64748B', faint: '#94A3B8', primary: '#1342B8', primarySoft: '#EFF6FF',
  primaryLine: '#BFDBFE', successBg: '#DCFCE7', successText: '#15803D',
  warningBg: '#FEF3C7', warningText: '#B45309', errorBg: '#FEE2E2',
  errorText: '#B91C1C', infoBg: '#DBEAFE', infoText: '#1D4ED8',
  purpleBg: '#F3E8FF', purpleText: '#7E22CE', navInactive: '#94A3B8'
};

const VP = {
  layers: 'M12 2L2 7l10 5 10-5-10-5z M2 17l10 5 10-5 M2 12l10 5 10-5',
  shield: 'M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z M9 12l2 2 4-4',
  dashboard: 'M4 3h5a1 1 0 0 1 1 1v16a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1z M15 3h5a1 1 0 0 1 1 1v5a1 1 0 0 1-1 1h-5a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1z M15 14h5a1 1 0 0 1 1 1v5a1 1 0 0 1-1 1h-5a1 1 0 0 1-1-1v-5a1 1 0 0 1 1-1z',
  package: 'M21 8v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8 M3 4h18a1 1 0 0 1 1 1v2a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1V5a1 1 0 0 1 1-1z M10 12h4',
  building: 'M6 22V6a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v16 M6 12H4a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h2 M18 12h2a2 2 0 0 1 2 2v6a2 2 0 0 1-2 2h-2 M10 22v-3a2 2 0 0 1 4 0v3 M10 9h4 M10 13h4',
  calendar: 'M8 2v4 M16 2v4 M3 10h18 M21 8.5V6a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h7 M17.5 13.5a4.5 4.5 0 1 1 0 9 4.5 4.5 0 0 1 0-9z M17.5 15.5v2.2l1.3.8',
  wrench: 'M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z',
  document: 'M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z M14 2v6h6 M16 13H8 M16 17H8 M10 9H8',
  search: 'M11 19a8 8 0 1 0 0-16 8 8 0 0 0 0 16z M21 21l-4.35-4.35',
  bell: 'M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9 M13.73 21a2 2 0 0 1-3.46 0',
  clipboard: 'M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2 M9 2h6a1 1 0 0 1 1 1v2a1 1 0 0 1-1 1H9a1 1 0 0 1-1-1V3a1 1 0 0 1 1-1z',
  users: 'M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2 M9 7a4 4 0 1 0 0 8 4 4 0 0 0 0-8z M23 21v-2a4 4 0 0 0-3-3.87 M16 3.13a4 4 0 0 1 0 7.75',
  user: 'M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2 M12 3a4 4 0 1 0 0 8 4 4 0 0 0 0-8z',
  grid: 'M3 3h7v7H3z M14 3h7v7h-7z M14 14h7v7h-7z M3 14h7v7H3z',
  move: 'M5 9l-3 3 3 3 M9 5l3-3 3 3 M15 19l-3 3-3-3 M19 9l3 3-3 3 M2 12h20 M12 2v20',
  settings: 'M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6z M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06A1.65 1.65 0 0 0 9 4.6h.09A1.65 1.65 0 0 0 10 3.09V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06A1.65 1.65 0 0 0 19.4 9v.09a1.65 1.65 0 0 0 1.51 1H21a2 2 0 1 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z',
  check: 'M20 6L9 17l-5-5',
  x: 'M18 6L6 18 M6 6l12 12',
  alert: 'M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z M12 9v4 M12 17h.01',
  clock: 'M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20z M12 6v6l4 2',
  plus: 'M12 5v14 M5 12h14',
  filter: 'M22 3H2l8 9.46V19l4 2v-8.54L22 3z',
  chevronRight: 'M9 18l6-6-6-6',
  chevronLeft: 'M15 18l-6-6 6-6',
  moon: 'M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z',
  eye: 'M1 12s4-8 11-8 11 8 11 8-4 8-11 8S1 12 1 12z M12 9a3 3 0 1 0 0 6 3 3 0 0 0 0-6z',
  lock: 'M19 11H5a2 2 0 0 0-2 2v7a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7a2 2 0 0 0-2-2z M7 11V7a5 5 0 0 1 10 0v4',
  money: 'M12 2v20 M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6',
  download: 'M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4 M7 10l5 5 5-5 M12 15V3'
};

// ---------------------------------------------------------------- batches
const batches = [];
let batch = null;
let step = 0;

function beginBatch(label) {
  batch = { label, commands: [] };
  batches.push(batch);
  step = 0;
}

function add(type, name, parent, x, y, w, h, props = {}) {
  const as = `m${step++}`;
  const params = { type, name, x, y, width: w, height: h, props };
  if (parent) params.parent = { $ref: parent };
  batch.commands.push({ command: 'node.create', as, params });
  return as;
}

function frame(parent, name, x, y, w, h, opts = {}) {
  const props = { fill: opts.fill || C.card, clip: opts.clip !== false };
  if (opts.stroke) { props.stroke = opts.stroke; props.strokeWeight = opts.sw || 1; }
  if (opts.radius) props.cornerRadius = opts.radius;
  return add('frame', name, parent, x, y, w, h, props);
}

function rect(parent, name, x, y, w, h, opts = {}) {
  const props = { fill: opts.fill || C.card };
  if (opts.stroke) { props.stroke = opts.stroke; props.strokeWeight = opts.sw || 1; }
  if (opts.radius != null) props.cornerRadius = opts.radius;
  return add('rectangle', name, parent, x, y, w, h, props);
}

function txt(parent, name, x, y, w, h, chars, opts = {}) {
  const props = { characters: chars, fill: opts.color || C.ink, fontSize: opts.size || 12 };
  if (opts.bold) props.fontStyle = 'Bold';
  if (opts.align && opts.align !== 'left') props.textAlign = opts.align;
  return add('text', name, parent, x, y, w, h, props);
}

function icon(parent, name, pathData, x, y, size, color = '#475569', weight = 1.8) {
  return add('vector', name, parent, x, y, size, size, {
    path: pathData, fill: 'none', stroke: color,
    strokeWeight: weight, strokeCap: 'round', strokeJoin: 'round'
  });
}

function badge(parent, name, x, y, w, label, bg, fg, opts = {}) {
  const h = opts.h || 22;
  rect(parent, `${name} bg`, x, y, w, h, { fill: bg, radius: opts.radius != null ? opts.radius : 7 });
  txt(parent, `${name} text`, x, y + (h - 13) / 2 + 1, w, 13, label, {
    size: opts.size || 10, bold: true, color: fg, align: 'center'
  });
}

function button(parent, name, x, y, w, h, label, opts = {}) {
  rect(parent, `${name} bg`, x, y, w, h, {
    fill: opts.bg || C.primary,
    radius: opts.radius != null ? opts.radius : 12,
    stroke: opts.border || null, sw: 1
  });
  txt(parent, `${name} label`, x, y + (h - 16) / 2 + 1, w, 16, label, {
    size: opts.size || 13, bold: true, color: opts.fg || '#FFFFFF', align: 'center'
  });
}

function avatar(parent, name, x, y, d, initials, bg = C.infoBg, fg = C.infoText) {
  add('ellipse', `${name} circle`, parent, x, y, d, d, { fill: bg });
  txt(parent, `${name} initials`, x, y + (d - 14) / 2, d, 14, initials, {
    size: Math.round(d / 2.7), bold: true, color: fg, align: 'center'
  });
}

// ---------------------------------------------------------------- shell
function statusBar(f) {
  txt(f, 'Status time', 22, 14, 60, 14, '9:41', { size: 11, bold: true });
  rect(f, 'Signal 1', 322, 22, 3, 6, { fill: C.ink, radius: 1 });
  rect(f, 'Signal 2', 327, 19, 3, 9, { fill: C.ink, radius: 1 });
  rect(f, 'Signal 3', 332, 16, 3, 12, { fill: C.ink, radius: 1 });
  rect(f, 'Battery', 344, 17, 22, 11, { fill: 'none', stroke: C.ink, sw: 1.2, radius: 3 });
  rect(f, 'Battery fill', 346, 19, 15, 7, { fill: C.ink, radius: 2 });
  rect(f, 'Battery nub', 368, 20, 2, 5, { fill: C.ink, radius: 1 });
}

function appBar(f, title, opts = {}) {
  txt(f, 'Appbar title', 20, 48, 210, 24, title, { size: 17, bold: true });
  if (opts.sub) txt(f, 'Appbar sub', 20, 72, 240, 16, opts.sub, { size: 10.5, color: C.muted });

  if (opts.avatar) {
    avatar(f, 'Appbar avatar', 336, 50, 36, opts.avatar, C.primary, '#FFFFFF');
  } else if (opts.bell) {
    rect(f, 'Appbar bell bg', 330, 46, 40, 40, { fill: '#FFFFFF', radius: 20, stroke: C.line, sw: 1 });
    icon(f, 'Appbar bell', VP.bell, 341, 57, 18, '#475569', 1.8);
    add('ellipse', 'Appbar dot', f, 356, 50, 7, 7, { fill: '#EF4444' });
  } else if (opts.action === 'filter') {
    rect(f, 'Appbar act bg', 330, 46, 40, 40, { fill: '#FFFFFF', radius: 20, stroke: C.line, sw: 1 });
    icon(f, 'Appbar act icon', VP.filter, 341, 57, 18, '#475569', 1.8);
  } else if (opts.action === 'plus') {
    rect(f, 'Appbar act bg', 330, 46, 40, 40, { fill: C.primary, radius: 20 });
    icon(f, 'Appbar act icon', VP.plus, 341, 57, 18, '#FFFFFF', 2);
  }
}

function bottomNav(f, active) {
  rect(f, 'Nav bar', 0, 760, 390, 84, { fill: '#FFFFFF', radius: 0 });
  rect(f, 'Nav divider', 0, 760, 390, 1, { fill: C.line, radius: 0 });

  const items = [
    { id: 'home', label: 'Beranda', icon: VP.dashboard },
    { id: 'aset', label: 'Aset', icon: VP.package },
    { id: 'pinjam', label: 'Pinjam', icon: VP.calendar },
    { id: 'acc', label: 'ACC', icon: VP.clipboard },
    { id: 'akun', label: 'Akun', icon: VP.user }
  ];

  items.forEach((it, i) => {
    const cx = 39 + i * 78;
    const on = it.id === active;
    if (on) rect(f, `Nav pill ${it.id}`, cx - 24, 770, 48, 30, { fill: C.primarySoft, radius: 15 });
    icon(f, `Nav icon ${it.id}`, it.icon, cx - 11, 774, 22, on ? C.primary : C.navInactive, on ? 2 : 1.8);
    txt(f, `Nav label ${it.id}`, cx - 39, 802, 78, 14, it.label, {
      size: 9, bold: on, color: on ? C.primary : C.navInactive, align: 'center'
    });
  });

  rect(f, 'Home indicator', 145, 834, 100, 4, { fill: '#0F172A', radius: 2 });
}

function screen(name, y, x) {
  return frame(null, `[MOBILE] SIMAS - ${name}`, x, y, 390, 844, { fill: C.surface });
}

function chip(parent, name, x, y, w, label, opts = {}) {
  const on = !!opts.on;
  rect(parent, `${name} bg`, x, y, w, opts.h || 34, {
    fill: on ? C.primary : '#FFFFFF',
    radius: (opts.h || 34) / 2,
    stroke: on ? null : C.line, sw: 1
  });
  txt(parent, `${name} text`, x, y + ((opts.h || 34) - 13) / 2 + 1, w, 13, label, {
    size: opts.size || 10.5, bold: on, color: on ? '#FFFFFF' : C.muted, align: 'center'
  });
}

// ================================================================ 1. LOGIN
function buildLogin(x, y) {
  beginBatch('Login');
  const f = screen('Login', y, x);
  statusBar(f);

  // hero
  rect(f, 'Hero', 0, 0, 390, 300, { fill: C.primary, radius: 0 });
  add('ellipse', 'Hero glow 1', f, 290, -40, 180, 180, { fill: '#1E4FD8' });
  add('ellipse', 'Hero glow 2', f, -60, 180, 160, 160, { fill: '#1E4FD8' });

  rect(f, 'Hero logo bg', 24, 60, 48, 48, { fill: '#FFFFFF', radius: 14 });
  icon(f, 'Hero logo', VP.layers, 36, 72, 24, C.primary, 2);
  txt(f, 'Hero brand', 84, 66, 200, 24, 'SIMAS', { size: 20, bold: true, color: '#FFFFFF' });
  txt(f, 'Hero brand sub', 84, 90, 240, 16, 'Sistem Sarana & Prasarana', {
    size: 11, color: '#DBEAFE'
  });
  txt(f, 'Hero title', 24, 140, 340, 30, 'Kelola Sarana Kampus', {
    size: 23, bold: true, color: '#FFFFFF'
  });
  txt(f, 'Hero title 2', 24, 170, 340, 30, 'dari Genggaman', {
    size: 23, bold: true, color: '#FFFFFF'
  });
  txt(f, 'Hero sub', 24, 208, 330, 32,
    'Pengajuan, approval, dan pemeliharaan aset dalam satu aplikasi.', {
    size: 11, color: '#DBEAFE'
  });

  // login card
  rect(f, 'Login card', 20, 264, 350, 468, { fill: '#FFFFFF', radius: 24 });
  txt(f, 'Login title', 40, 288, 300, 24, 'Masuk ke akun kamu', { size: 18, bold: true });
  txt(f, 'Login sub', 40, 314, 310, 16, 'Gunakan akun institusi yang sudah di-ACC admin.', {
    size: 10, color: C.muted
  });

  txt(f, 'Label username', 40, 344, 200, 12, 'USERNAME / NIP', { size: 8.5, bold: true, color: C.muted });
  rect(f, 'Input username', 40, 360, 310, 48, { fill: '#F8FAFC', radius: 12, stroke: C.line, sw: 1 });
  icon(f, 'Icon user', VP.user, 54, 374, 18, C.faint, 1.8);
  txt(f, 'Ph username', 82, 378, 240, 18, 'cth. bambang.sarpras', { size: 11, color: C.faint });

  txt(f, 'Label password', 40, 424, 200, 12, 'PASSWORD', { size: 8.5, bold: true, color: C.muted });
  rect(f, 'Input password', 40, 440, 310, 48, { fill: '#F8FAFC', radius: 12, stroke: C.line, sw: 1 });
  icon(f, 'Icon lock', VP.lock, 54, 454, 18, C.faint, 1.8);
  txt(f, 'Ph password', 82, 458, 200, 18, '••••••••', { size: 13, color: '#334155' });
  icon(f, 'Icon eye', VP.eye, 322, 454, 18, C.faint, 1.8);

  rect(f, 'Remember box', 40, 502, 16, 16, { fill: '#FFFFFF', radius: 4, stroke: C.line, sw: 1.5 });
  txt(f, 'Remember label', 62, 502, 160, 16, 'Ingat saya', { size: 10, color: '#475569' });
  txt(f, 'Forgot', 250, 502, 100, 16, 'Lupa password?', { size: 10, bold: true, color: C.primary });

  button(f, 'Login submit', 40, 532, 310, 50, 'Masuk', { size: 14, radius: 14 });

  rect(f, 'Divider left', 40, 606, 130, 1, { fill: C.line, radius: 0 });
  txt(f, 'Divider text', 178, 599, 34, 14, 'atau', { size: 9, color: C.faint, align: 'center' });
  rect(f, 'Divider right', 220, 606, 130, 1, { fill: C.line, radius: 0 });

  button(f, 'Register btn', 40, 624, 310, 46, 'Daftar Akun Baru', {
    bg: '#FFFFFF', fg: C.primary, border: C.primaryLine, size: 12.5, radius: 14
  });
  txt(f, 'Register hint', 40, 680, 310, 14, 'Pendaftaran baru perlu persetujuan Admin Sarpras', {
    size: 8.5, color: C.faint, align: 'center'
  });

  txt(f, 'Login footer', 20, 754, 350, 14, 'SIMAS v2.4.0 · UPT Sarpras', {
    size: 8.5, color: C.faint, align: 'center'
  });
  rect(f, 'Home indicator login', 145, 776, 100, 4, { fill: '#0F172A', radius: 2 });
}

// ================================================================ 2. DASHBOARD
function buildDashboard(x, y) {
  beginBatch('Dashboard');
  const f = screen('Dashboard Admin', y, x);
  statusBar(f);
  appBar(f, 'Beranda', { avatar: 'BI' });

  // greeting
  rect(f, 'Greet card', 16, 96, 358, 86, { fill: C.primarySoft, radius: 18 });
  add('ellipse', 'Greet deco', f, 300, 106, 64, 64, { fill: '#DBEAFE' });
  txt(f, 'Greet hi', 32, 112, 250, 20, 'Halo, Bambang', { size: 15, bold: true, color: '#0F2A71' });
  txt(f, 'Greet role', 32, 136, 240, 16, 'Admin Sarpras · UPT Sarpras', { size: 10, color: '#475569' });
  badge(f, 'Greet badge', 32, 156, 96, '5 tugas baru', '#FFFFFF', C.primary, { h: 18, size: 8.5 });

  // KPI 2x2
  const kpis = [
    { l: 'Total Aset', v: '1.248', b: '+24 bulan ini', bg: C.successBg, fg: C.successText, ic: VP.package, tone: C.infoBg, toneFg: C.infoText },
    { l: 'Peminjaman Aktif', v: '42', b: '6 jatuh tempo', bg: C.warningBg, fg: C.warningText, ic: VP.calendar, tone: C.warningBg, toneFg: C.warningText },
    { l: 'Menunggu ACC', v: '8', b: 'Perlu tindakan', bg: C.errorBg, fg: C.errorText, ic: VP.clipboard, tone: C.errorBg, toneFg: C.errorText },
    { l: 'Tiket Servis', v: '3', b: '1 mendesak', bg: C.infoBg, fg: C.infoText, ic: VP.wrench, tone: C.purpleBg, toneFg: C.purpleText }
  ];
  kpis.forEach((k, i) => {
    const kx = 16 + (i % 2) * 187;
    const ky = 196 + Math.floor(i / 2) * 96;
    rect(f, `KPI ${i}`, kx, ky, 171, 84, { fill: C.card, stroke: C.line, radius: 16 });
    rect(f, `KPI icon bg ${i}`, kx + 130, ky + 14, 28, 28, { fill: k.tone, radius: 9 });
    icon(f, `KPI icon ${i}`, k.ic, kx + 136, ky + 20, 16, k.toneFg, 1.8);
    txt(f, `KPI label ${i}`, kx + 14, ky + 14, 110, 13, k.l, { size: 9, color: C.muted });
    txt(f, `KPI value ${i}`, kx + 14, ky + 32, 110, 24, k.v, { size: 19, bold: true });
    txt(f, `KPI sub ${i}`, kx + 14, ky + 62, 140, 12, k.b, { size: 8, color: k.fg });
  });

  // quick actions
  txt(f, 'QA title', 16, 386, 200, 16, 'Aksi Cepat', { size: 12.5, bold: true });
  const qa = [
    { l: 'Pinjam', ic: VP.calendar, bg: C.infoBg, fg: C.infoText },
    { l: 'Mutasi', ic: VP.move, bg: C.purpleBg, fg: C.purpleText },
    { l: 'ACC', ic: VP.clipboard, bg: C.warningBg, fg: C.warningText },
    { l: 'Laporan', ic: VP.document, bg: C.successBg, fg: C.successText }
  ];
  qa.forEach((q, i) => {
    const qx = 16 + i * 91;
    rect(f, `QA ${i}`, qx, 410, 82, 70, { fill: C.card, stroke: C.line, radius: 14 });
    rect(f, `QA bg ${i}`, qx + 25, 422, 32, 32, { fill: q.bg, radius: 10 });
    icon(f, `QA icon ${i}`, q.ic, qx + 31, 428, 20, q.fg, 1.8);
    txt(f, `QA label ${i}`, qx, 460, 82, 14, q.l, { size: 8.5, bold: true, color: '#334155', align: 'center' });
  });

  // pending approval
  txt(f, 'Pending title', 16, 496, 200, 16, 'Menunggu Persetujuan', { size: 12.5, bold: true });
  txt(f, 'Pending all', 288, 496, 86, 16, 'Lihat semua', { size: 9.5, bold: true, color: C.primary, align: 'center' });

  rect(f, 'Pending card', 16, 520, 358, 74, { fill: C.card, stroke: C.line, radius: 16 });
  badge(f, 'Pending tag', 32, 534, 70, 'Mendesak', C.errorBg, C.errorText, { h: 18, size: 8 });
  txt(f, 'Pending title2', 32, 556, 250, 16, 'Peminjaman Ruang Rapat Utama', { size: 11, bold: true });
  txt(f, 'Pending sub', 32, 572, 250, 14, 'Ahmad Fauzi · hari ini 14.00', { size: 8.5, color: C.muted });
  icon(f, 'Pending chevron', VP.chevronRight, 346, 548, 16, C.faint, 2);

  // activity
  txt(f, 'Act title', 16, 608, 200, 16, 'Aktivitas Terbaru', { size: 12.5, bold: true });
  const acts = [
    { t: 'ACC akun Ahmad Fauzi', s: '10:42 · oleh Bambang', bg: C.successBg, fg: C.successText, ic: VP.check },
    { t: 'Mutasi Proyektor ke Gd. B', s: '09:18 · oleh Siti', bg: C.infoBg, fg: C.infoText, ic: VP.move },
    { t: 'Tiket servis AC Gd. C', s: '08:05 · oleh Agus', bg: C.warningBg, fg: C.warningText, ic: VP.wrench }
  ];
  acts.forEach((a, i) => {
    const ay = 632 + i * 42;
    rect(f, `Act row ${i}`, 16, ay, 358, 36, { fill: '#FFFFFF', radius: 10 });
    rect(f, `Act icon bg ${i}`, 24, ay + 6, 24, 24, { fill: a.bg, radius: 8 });
    icon(f, `Act icon ${i}`, a.ic, 29, ay + 11, 14, a.fg, 2);
    txt(f, `Act text ${i}`, 56, ay + 6, 240, 14, a.t, { size: 9.5, bold: true });
    txt(f, `Act sub ${i}`, 56, ay + 20, 240, 12, a.s, { size: 8, color: C.faint });
  });

  bottomNav(f, 'home');
}

// ================================================================ 3. INVENTARIS
function buildInventaris(x, y) {
  beginBatch('Inventaris');
  const f = screen('Inventaris Aset', y, x);
  statusBar(f);
  appBar(f, 'Inventaris Aset', { sub: '1.248 aset terdaftar', action: 'filter' });

  // search
  rect(f, 'Search bar', 16, 100, 358, 46, { fill: '#FFFFFF', radius: 14, stroke: C.line, sw: 1 });
  icon(f, 'Search icon', VP.search, 32, 115, 18, C.faint, 1.8);
  txt(f, 'Search ph', 60, 118, 260, 18, 'Cari nama aset, NUP, atau ruangan', { size: 10.5, color: C.faint });
  rect(f, 'Search scan', 334, 108, 28, 28, { fill: C.primarySoft, radius: 8 });
  icon(f, 'Search scan icon', VP.grid, 340, 114, 16, C.primary, 1.8);

  // chips
  chip(f, 'Chip all', 16, 158, 72, 'Semua', { on: true });
  chip(f, 'Chip ready', 96, 158, 82, 'Tersedia');
  chip(f, 'Chip used', 186, 158, 90, 'Dipinjam');
  chip(f, 'Chip broken', 284, 158, 78, 'Rusak');

  txt(f, 'Sort label', 16, 204, 200, 14, 'Diurutkan: terbaru', { size: 9, color: C.faint });
  txt(f, 'Sort action', 280, 204, 94, 14, 'Ubah urutan', { size: 9, bold: true, color: C.primary, align: 'center' });

  const items = [
    { n: 'Proyektor Epson EB-X500', c: 'NUP 0042 · ELK-06', l: 'Gd. A Lt.2 · Ruang Rapat', st: 'Tersedia', bg: C.successBg, fg: C.successText, tone: C.infoBg, toneFg: C.infoText, ic: VP.package },
    { n: 'Laptop ThinkPad T14', c: 'NUP 0118 · TI-02', l: 'Lab TI · Gd. C Lt.1', st: 'Dipinjam', bg: C.warningBg, fg: C.warningText, tone: C.purpleBg, toneFg: C.purpleText, ic: VP.package },
    { n: 'AC Split 2PK', c: 'NUP 0027 · MKL-03', l: 'Gd. C Lt.3 · Ruang Dosen', st: 'Servis', bg: C.errorBg, fg: C.errorText, tone: C.warningBg, toneFg: C.warningText, ic: VP.wrench }
  ];

  items.forEach((it, i) => {
    const iy = 226 + i * 116;
    rect(f, `Item card ${i}`, 16, iy, 358, 104, { fill: C.card, stroke: C.line, radius: 16 });
    rect(f, `Item thumb ${i}`, 30, iy + 18, 68, 68, { fill: it.tone, radius: 14 });
    icon(f, `Item thumb icon ${i}`, it.ic, 52, iy + 40, 24, it.toneFg, 1.8);
    txt(f, `Item name ${i}`, 110, iy + 20, 148, 16, it.n, { size: 10.5, bold: true });
    txt(f, `Item code ${i}`, 110, iy + 38, 190, 14, it.c, { size: 8.5, color: C.muted });
    icon(f, `Item loc icon ${i}`, VP.building, 111, iy + 62, 13, C.faint, 1.8);
    txt(f, `Item loc ${i}`, 133, iy + 59, 175, 14, it.l, { size: 8.5, color: C.faint });
    badge(f, `Item status ${i}`, 264, iy + 18, 72, it.st, it.bg, it.fg, { h: 20, size: 8.5 });
    icon(f, `Item chev ${i}`, VP.chevronRight, 344, iy + 52, 16, C.faint, 2);
  });

  txt(f, 'List footer', 16, 590, 358, 14, 'Menampilkan 3 dari 1.248 aset', {
    size: 9, color: C.faint, align: 'center'
  });

  // extended FAB
  rect(f, 'FAB bg', 234, 642, 140, 52, { fill: C.primary, radius: 26 });
  icon(f, 'FAB icon', VP.plus, 250, 657, 22, '#FFFFFF', 2.4);
  txt(f, 'FAB label', 280, 660, 82, 16, 'Tambah Aset', {
    size: 11, bold: true, color: '#FFFFFF'
  });

  bottomNav(f, 'aset');
}

// ================================================================ 4. PEMINJAMAN
function buildPeminjaman(x, y) {
  beginBatch('Peminjaman');
  const f = screen('Peminjaman', y, x);
  statusBar(f);
  appBar(f, 'Peminjaman Saya', { sub: '3 pengajuan aktif', action: 'plus' });

  // segmented
  rect(f, 'Seg bg', 16, 100, 358, 42, { fill: '#F1F5F9', radius: 12 });
  rect(f, 'Seg active', 20, 104, 112, 34, { fill: '#FFFFFF', radius: 9 });
  txt(f, 'Seg 1', 20, 113, 112, 15, 'Aktif', { size: 10.5, bold: true, color: C.primary, align: 'center' });
  txt(f, 'Seg 2', 132, 113, 122, 15, 'Menunggu', { size: 10.5, color: C.muted, align: 'center' });
  txt(f, 'Seg 3', 254, 113, 112, 15, 'Riwayat', { size: 10.5, color: C.muted, align: 'center' });

  const cards = [
    {
      t: 'Ruang Rapat Utama', c: 'PJM/2025/03/0142', d: '29 Mar 2025 · 08.00–16.00',
      st: 'Disetujui', bg: C.successBg, fg: C.successText, tone: C.infoBg, toneFg: C.infoText,
      by: 'Disetujui Pimpinan · 2 hari lalu', act: 'Lihat Izin'
    },
    {
      t: 'Proyektor Epson EB-X500', c: 'PJM/2025/03/0141', d: '30 Mar 2025 · 09.00–12.00',
      st: 'Menunggu ACC', bg: C.warningBg, fg: C.warningText, tone: C.purpleBg, toneFg: C.purpleText,
      by: 'Menunggu persetujuan Kabag Sarpras', act: 'Batalkan'
    },
    {
      t: 'Lab TI · 10 Unit PC', c: 'PJM/2025/03/0138', d: '28 Mar 2025 · 13.00–17.00',
      st: 'Selesai', bg: '#F1F5F9', fg: '#475569', tone: C.successBg, toneFg: C.successText,
      by: 'Selesai · aset sudah dikembalikan', act: 'Lihat Detail'
    }
  ];

  cards.forEach((c, i) => {
    const cy = 158 + i * 140;
    rect(f, `Pj card ${i}`, 16, cy, 358, 128, { fill: C.card, stroke: C.line, radius: 16 });
    rect(f, `Pj thumb ${i}`, 30, cy + 16, 48, 48, { fill: c.tone, radius: 12 });
    icon(f, `Pj thumb icon ${i}`, VP.calendar, 44, cy + 30, 20, c.toneFg, 1.8);
    txt(f, `Pj title ${i}`, 90, cy + 16, 168, 16, c.t, { size: 11, bold: true });
    txt(f, `Pj code ${i}`, 90, cy + 34, 190, 14, c.c, { size: 8.5, color: C.muted });
    badge(f, `Pj status ${i}`, 264, cy + 16, 94, c.st, c.bg, c.fg, { h: 20, size: 8.5 });
    icon(f, `Pj clock ${i}`, VP.calendar, 30, cy + 76, 14, C.faint, 1.8);
    txt(f, `Pj date ${i}`, 50, cy + 74, 300, 14, c.d, { size: 9, color: '#475569' });
    rect(f, `Pj line ${i}`, 30, cy + 96, 328, 1, { fill: '#F1F5F9', radius: 0 });
    txt(f, `Pj by ${i}`, 30, cy + 104, 230, 14, c.by, { size: 8, color: C.faint });
    txt(f, `Pj action ${i}`, 262, cy + 102, 96, 16, c.act, {
      size: 9, bold: true, color: C.primary, align: 'center'
    });
  });

  button(f, 'Pj create', 16, 596, 358, 50, '+ Ajukan Peminjaman', { size: 13, radius: 14 });
  rect(f, 'Pj note', 16, 658, 358, 64, { fill: C.primarySoft, radius: 14 });
  icon(f, 'Pj note icon', VP.alert, 30, 672, 18, C.primary, 1.8);
  txt(f, 'Pj note title', 56, 668, 300, 16, 'Aturan singkat', { size: 10, bold: true, color: '#0F2A71' });
  txt(f, 'Pj note body', 56, 684, 300, 32,
    'Maksimal 7 hari. Approval pimpinan untuk ruangan utama atau nilai di atas Rp 10 juta.', {
    size: 8.5, color: '#334155'
  });

  bottomNav(f, 'pinjam');
}

// ================================================================ 5. ANTREAN
function buildAntrean(x, y) {
  beginBatch('Antrean');
  const f = screen('Antrean Approval', y, x);
  statusBar(f);
  appBar(f, 'Antrean', { sub: '8 menunggu keputusan', action: 'filter' });
  badge(f, 'Header count', 356, 42, 22, '8', C.errorBg, C.errorText, { h: 18, size: 8.5 });

  chip(f, 'Ant chip all', 16, 100, 72, 'Semua', { on: true });
  chip(f, 'Ant chip pinjam', 96, 100, 96, 'Peminjaman');
  chip(f, 'Ant chip mutasi', 200, 100, 84, 'Mutasi');
  chip(f, 'Ant chip more', 292, 100, 78, 'Lainnya');

  // expanded card
  rect(f, 'Ant main card', 16, 148, 358, 344, { fill: C.card, stroke: C.primaryLine, sw: 1.5, radius: 18 });
  badge(f, 'Ant main tag', 32, 164, 70, 'Mendesak', C.errorBg, C.errorText, { h: 20, size: 8.5 });
  txt(f, 'Ant main title', 32, 192, 310, 20, 'Peminjaman Ruang Rapat Utama', { size: 14, bold: true });
  txt(f, 'Ant main sub', 32, 216, 310, 16, 'Ahmad Fauzi · ahmad.fauzi@instansi.ac.id', {
    size: 9.5, color: C.muted
  });

  const info = [
    { l: 'TANGGAL', v: 'Sabtu, 29 Mar 2025' },
    { l: 'DURASI', v: '08.00 – 16.00 WIB' },
    { l: 'BENTROK RUANG', v: 'Jadwal Bersih', ok: true },
    { l: 'VERIFIKASI', v: 'Terverifikasi', ok: true }
  ];
  info.forEach((inf, i) => {
    const ix = 32 + (i % 2) * 168;
    const iy = 248 + Math.floor(i / 2) * 52;
    rect(f, `Ant info ${i}`, ix, iy, 158, 44, { fill: '#F8FAFC', radius: 10, stroke: '#F1F5F9', sw: 1 });
    txt(f, `Ant info label ${i}`, ix + 10, iy + 8, 138, 11, inf.l, { size: 7, bold: true, color: C.faint });
    txt(f, `Ant info value ${i}`, ix + 10, iy + 22, 138, 14, inf.v, {
      size: 9, bold: true, color: inf.ok ? C.successText : C.ink
    });
  });

  rect(f, 'Ant note', 32, 356, 326, 52, { fill: '#FFFFFF', radius: 10, stroke: C.line, sw: 1 });
  txt(f, 'Ant note ph', 42, 366, 300, 14, 'Catatan persetujuan (opsional)...', { size: 9, color: C.faint });
  txt(f, 'Ant note hint', 42, 386, 300, 12, 'Tercetak pada Surat Izin', { size: 7.5, color: C.faint });

  button(f, 'Ant reject', 32, 422, 100, 44, 'Tolak', {
    bg: '#FFF1F2', fg: C.errorText, border: '#FECDD3', size: 11, radius: 12
  });
  button(f, 'Ant revise', 140, 422, 104, 44, 'Revisi', {
    bg: '#FFFFFF', fg: '#334155', border: '#CBD5E1', size: 11, radius: 12
  });
  button(f, 'Ant approve', 252, 422, 106, 44, 'Setujui', { bg: '#16A34A', size: 11, radius: 12 });

  // collapsed cards
  const next = [
    { t: 'Mutasi Proyektor ke Gd. B', s: 'Siti Nurhaliza · besok 10.00', tag: 'Prioritas', bg: C.warningBg, fg: C.warningText },
    { t: 'Disposal 12 Kursi Rusak', s: 'Dewi Lestari · 2 hari lagi', tag: 'Menunggu', bg: C.infoBg, fg: C.infoText }
  ];
  next.forEach((n, i) => {
    const ny = 506 + i * 98;
    rect(f, `Ant sub card ${i}`, 16, ny, 358, 86, { fill: C.card, stroke: C.line, radius: 16 });
    badge(f, `Ant sub tag ${i}`, 32, ny + 14, 70, n.tag, n.bg, n.fg, { h: 18, size: 8 });
    txt(f, `Ant sub title ${i}`, 32, ny + 38, 290, 16, n.t, { size: 10.5, bold: true });
    txt(f, `Ant sub sub ${i}`, 32, ny + 56, 290, 14, n.s, { size: 8.5, color: C.muted });
    icon(f, `Ant sub chev ${i}`, VP.chevronRight, 346, ny + 34, 16, C.faint, 2);
  });

  button(f, 'Ant riwayat', 16, 702, 358, 44, 'Lihat Riwayat Persetujuan', {
    bg: '#FFFFFF', fg: C.primary, border: C.primaryLine, size: 11.5, radius: 12
  });

  bottomNav(f, 'acc');
}

// ================================================================ 6. PENGGUNA
function buildPengguna(x, y) {
  beginBatch('Pengguna');
  const f = screen('Pengguna', y, x);
  statusBar(f);
  appBar(f, 'Pengguna', { sub: '24 akun · 3 menunggu ACC', action: 'plus' });

  rect(f, 'User search', 16, 100, 358, 46, { fill: '#FFFFFF', radius: 14, stroke: C.line, sw: 1 });
  icon(f, 'User search icon', VP.search, 32, 115, 18, C.faint, 1.8);
  txt(f, 'User search ph', 60, 118, 280, 18, 'Cari nama, username, atau NIP', { size: 10.5, color: C.faint });

  chip(f, 'User chip all', 16, 158, 72, 'Semua', { on: true });
  chip(f, 'User chip pending', 96, 158, 112, 'Menunggu ACC');
  chip(f, 'User chip active', 216, 158, 78, 'Aktif');
  chip(f, 'User chip reject', 302, 158, 72, 'Ditolak');

  // ACC queue card
  rect(f, 'Acc card', 16, 204, 358, 140, { fill: '#FFFBEB', stroke: '#FCD34D', sw: 1, radius: 16 });
  icon(f, 'Acc icon', VP.alert, 32, 220, 18, C.warningText, 1.8);
  txt(f, 'Acc title', 56, 218, 240, 16, '2 pendaftaran menunggu ACC', { size: 10.5, bold: true, color: '#78350F' });
  txt(f, 'Acc sub', 56, 236, 290, 14, 'Aktifkan atau tolak langsung dari sini', { size: 8.5, color: '#92400E' });

  const queue = [
    { i: 'AF', n: 'Ahmad Fauzi', u: 'Fak. Ilmu Komputer' },
    { i: 'RK', n: 'Rina Kusuma', u: 'Perpustakaan Pusat' }
  ];
  queue.forEach((q, i) => {
    const qy = 258 + i * 40;
    avatar(f, `Acc av ${i}`, 32, qy, 32, q.i, C.infoBg, C.infoText);
    txt(f, `Acc name ${i}`, 72, qy + 2, 140, 14, q.n, { size: 9.5, bold: true });
    txt(f, `Acc unit ${i}`, 72, qy + 17, 150, 12, q.u, { size: 7.5, color: C.muted });
    button(f, `Acc ok ${i}`, 232, qy + 3, 74, 26, 'ACC', { bg: '#16A34A', size: 8.5, radius: 8 });
    button(f, `Acc no ${i}`, 314, qy + 3, 48, 26, 'Tolak', {
      bg: '#FFFFFF', fg: C.errorText, border: '#FECDD3', size: 8, radius: 8
    });
  });

  txt(f, 'User list title', 16, 360, 240, 16, 'Semua Pengguna', { size: 12.5, bold: true });
  txt(f, 'User list count', 300, 360, 74, 16, '24 akun', { size: 9, color: C.faint, align: 'center' });

  const users = [
    { i: 'BI', n: 'Bambang Irawan', s: 'Admin Sarpras · UPT Sarpras', st: 'Aktif', bg: C.successBg, fg: C.successText, av: C.infoBg, af: C.infoText },
    { i: 'SN', n: 'Siti Nurhaliza', s: 'Petugas Sarpras · Bag. Sarpras', st: 'Aktif', bg: C.successBg, fg: C.successText, av: '#E0F2FE', af: '#0369A1' },
    { i: 'HW', n: 'Dr. Hendro Wicaksono', s: 'Pimpinan · Fakultas Teknik', st: 'Aktif', bg: C.successBg, fg: C.successText, av: C.purpleBg, af: C.purpleText },
    { i: 'DP', n: 'Dimas Pratama', s: 'Peminjam · Kemahasiswaan', st: 'Ditolak', bg: C.errorBg, fg: C.errorText, av: '#F1F5F9', af: '#475569' }
  ];

  users.forEach((u, i) => {
    const uy = 388 + i * 68;
    rect(f, `User row ${i}`, 16, uy, 358, 60, { fill: C.card, stroke: C.line, radius: 14 });
    avatar(f, `User av ${i}`, 30, uy + 14, 32, u.i, u.av, u.af);
    txt(f, `User name ${i}`, 74, uy + 12, 180, 15, u.n, { size: 10.5, bold: true });
    txt(f, `User sub ${i}`, 74, uy + 30, 200, 13, u.s, { size: 8, color: C.muted });
    badge(f, `User st ${i}`, 268, uy + 20, 74, u.st, u.bg, u.fg, { h: 20, size: 8.5 });
    icon(f, `User chev ${i}`, VP.chevronRight, 348, uy + 22, 16, C.faint, 2);
  });

  rect(f, 'User tip', 16, 664, 358, 60, { fill: C.primarySoft, radius: 14 });
  icon(f, 'User tip icon', VP.shield, 30, 680, 18, C.primary, 1.8);
  txt(f, 'User tip title', 56, 676, 290, 16, 'Hanya Admin Sarpras', { size: 10, bold: true, color: '#0F2A71' });
  txt(f, 'User tip body', 56, 692, 300, 26,
    'yang bisa ACC pendaftaran dan mengubah role pengguna.', { size: 8.5, color: '#334155' });

  bottomNav(f, 'akun');
}

// ================================================================ 7. AKUN
function buildAkun(x, y) {
  beginBatch('Akun');
  const f = screen('Akun', y, x);
  statusBar(f);
  appBar(f, 'Akun', { sub: 'Profil & preferensi' });

  // profile
  rect(f, 'Prof card', 16, 100, 358, 148, { fill: C.card, stroke: C.line, radius: 18 });
  avatar(f, 'Prof avatar', 32, 116, 64, 'BI', C.primary, '#FFFFFF');
  txt(f, 'Prof name', 108, 122, 230, 20, 'Bambang Irawan', { size: 14, bold: true });
  txt(f, 'Prof role', 108, 144, 230, 15, 'Admin Sarpras · Full Control', { size: 9.5, color: C.primary });
  txt(f, 'Prof unit', 108, 162, 230, 14, 'UPT Sarpras · NIP 19820312', { size: 8.5, color: C.muted });
  badge(f, 'Prof status', 32, 196, 72, 'Aktif', C.successBg, C.successText, { h: 20, size: 8.5 });
  badge(f, 'Prof since', 112, 196, 120, 'Sejak Mar 2020', '#F1F5F9', '#475569', { h: 20, size: 8.5 });
  button(f, 'Prof edit', 244, 194, 114, 24, 'Edit Profil', {
    bg: '#FFFFFF', fg: C.primary, border: C.primaryLine, size: 8.5, radius: 7
  });

  // stats
  const stats = [
    { v: '12', l: 'Peminjaman' },
    { v: '3', l: 'Tiket Servis' },
    { v: '5', l: 'Mutasi' }
  ];
  stats.forEach((s, i) => {
    const sx = 16 + i * 122;
    rect(f, `Stat ${i}`, sx, 260, 114, 66, { fill: C.card, stroke: C.line, radius: 14 });
    txt(f, `Stat v ${i}`, sx, 272, 114, 22, s.v, { size: 17, bold: true, align: 'center' });
    txt(f, `Stat l ${i}`, sx, 298, 114, 14, s.l, { size: 8.5, color: C.muted, align: 'center' });
  });

  // menu
  txt(f, 'Menu title', 16, 344, 200, 16, 'Pengaturan Akun', { size: 12.5, bold: true });

  const toggleRow = (name, label, sub, my, on, iconPath, iconBg, iconFg) => {
    rect(f, `${name} row`, 16, my, 358, 56, { fill: C.card, stroke: C.line, radius: 14 });
    rect(f, `${name} icon bg`, 28, my + 14, 28, 28, { fill: iconBg, radius: 9 });
    icon(f, `${name} icon`, iconPath, 34, my + 20, 16, iconFg, 1.8);
    txt(f, `${name} label`, 68, my + 12, 220, 15, label, { size: 10.5, bold: true });
    txt(f, `${name} sub`, 68, my + 29, 230, 13, sub, { size: 8, color: C.muted });
    rect(f, `${name} track`, 318, my + 17, 42, 22, { fill: on ? C.primary : '#CBD5E1', radius: 11 });
    add('ellipse', `${name} knob`, f, on ? 341 : 321, my + 20, 16, 16, { fill: '#FFFFFF' });
  };

  toggleRow('Dark mode', 'Mode Gelap', 'Ikuti preferensi perangkat', 378, false, VP.moon, '#E2E8F0', '#475569');
  toggleRow('Notif', 'Notifikasi Push', 'Info approval & jatuh tempo', 442, true, VP.bell, C.warningBg, C.warningText);

  const menuRow = (name, label, sub, my, iconPath, iconBg, iconFg) => {
    rect(f, `${name} row`, 16, my, 358, 56, { fill: C.card, stroke: C.line, radius: 14 });
    rect(f, `${name} icon bg`, 28, my + 14, 28, 28, { fill: iconBg, radius: 9 });
    icon(f, `${name} icon`, iconPath, 34, my + 20, 16, iconFg, 1.8);
    txt(f, `${name} label`, 68, my + 12, 220, 15, label, { size: 10.5, bold: true });
    txt(f, `${name} sub`, 68, my + 29, 240, 13, sub, { size: 8, color: C.muted });
    icon(f, `${name} chev`, VP.chevronRight, 344, my + 20, 16, C.faint, 2);
  };

  menuRow('Password', 'Ganti Password', 'Terakhir diubah 2 bulan lalu', 506, VP.lock, C.infoBg, C.infoText);
  menuRow('Bantuan', 'Bantuan & Panduan', 'FAQ penggunaan SIMAS', 570, VP.document, C.purpleBg, C.purpleText);

  button(f, 'Logout', 16, 642, 358, 48, 'Keluar dari Akun', {
    bg: '#FFF1F2', fg: C.errorText, border: '#FECDD3', size: 12, radius: 14
  });
  txt(f, 'Akun footer', 16, 700, 358, 14, 'SIMAS v2.4.0 · UPT Sarpras', {
    size: 8.5, color: C.faint, align: 'center'
  });

  bottomNav(f, 'akun');
}

// ================================================================ 8. MUTASI
function buildMutasi(x, y) {
  beginBatch('Mutasi');
  const f = screen('Mutasi Aset', y, x);
  statusBar(f);
  appBar(f, 'Mutasi Aset', { sub: '18 transaksi bulan ini', action: 'plus' });

  chip(f, 'Mut chip all', 16, 100, 72, 'Semua', { on: true });
  chip(f, 'Mut chip done', 96, 100, 86, 'Selesai');
  chip(f, 'Mut chip proc', 190, 100, 82, 'Proses');
  chip(f, 'Mut chip wait', 280, 100, 90, 'Menunggu');

  const rows = [
    { bast: 'BAST/2025/03/018', date: '12 Mar 2025', aset: 'Proyektor Epson EB-X500', nup: 'NUP 0042', from: 'Gd. A Lt.2', to: 'Gd. B Lt.1', st: 'Selesai', bg: C.successBg, fg: C.successText },
    { bast: 'BAST/2025/03/017', date: '11 Mar 2025', aset: 'Laptop ThinkPad T14', nup: 'NUP 0118', from: 'UPT Sarpras', to: 'Lab TI', st: 'Proses', bg: C.infoBg, fg: C.infoText },
    { bast: 'BAST/2025/03/016', date: '10 Mar 2025', aset: 'AC Split 2PK', nup: 'NUP 0027', from: 'Gd. C Lt.3', to: 'Gd. A Lt.1', st: 'Menunggu', bg: C.warningBg, fg: C.warningText }
  ];

  rows.forEach((r, i) => {
    const ry = 152 + i * 148;
    rect(f, `Mut card ${i}`, 16, ry, 358, 136, { fill: C.card, stroke: C.line, radius: 16 });
    txt(f, `Mut bast ${i}`, 32, ry + 14, 200, 14, r.bast, { size: 8.5, bold: true, color: C.primary });
    badge(f, `Mut st ${i}`, 264, ry + 12, 94, r.st, r.bg, r.fg, { h: 20, size: 8.5 });
    txt(f, `Mut aset ${i}`, 32, ry + 36, 220, 16, r.aset, { size: 11, bold: true });
    txt(f, `Mut nup ${i}`, 32, ry + 54, 150, 13, r.nup, { size: 8.5, color: C.muted });
    rect(f, `Mut line ${i}`, 32, ry + 76, 326, 1, { fill: '#F1F5F9', radius: 0 });
    icon(f, `Mut from icon ${i}`, VP.building, 32, ry + 90, 14, C.faint, 1.8);
    txt(f, `Mut from ${i}`, 54, ry + 88, 128, 14, r.from, { size: 8.5, color: '#475569' });
    icon(f, `Mut arrow ${i}`, VP.chevronRight, 190, ry + 90, 14, C.primary, 2.2);
    icon(f, `Mut to icon ${i}`, VP.building, 210, ry + 90, 14, C.faint, 1.8);
    txt(f, `Mut to ${i}`, 232, ry + 88, 126, 14, r.to, { size: 8.5, color: '#475569' });
    txt(f, `Mut date ${i}`, 32, ry + 112, 200, 13, r.date, { size: 8, color: C.faint });
    txt(f, `Mut detail ${i}`, 250, ry + 110, 108, 15, 'Lihat BAST', {
      size: 8.5, bold: true, color: C.primary, align: 'center'
    });
  });

  rect(f, 'Mut info', 16, 604, 358, 62, { fill: C.primarySoft, radius: 14 });
  icon(f, 'Mut info icon', VP.alert, 30, 618, 18, C.primary, 1.8);
  txt(f, 'Mut info title', 56, 614, 300, 16, '11 dari 18 sudah terbit BAST', { size: 10, bold: true, color: '#0F2A71' });
  txt(f, 'Mut info body', 56, 631, 300, 28,
    '5 masih proses fisik, 2 menunggu otorisasi Kabag Sarpras.', { size: 8.5, color: '#334155' });

  bottomNav(f, 'aset');
}

// ================================================================ 9. PEGAWAI
function buildPegawaiMobile(x, y) {
  beginBatch('PegawaiMobile');
  const f = screen('Data Pegawai', y, x);
  statusBar(f);
  appBar(f, 'Data Pegawai', { sub: '42 pegawai · 18 penanggung jawab', action: 'plus' });

  rect(f, 'Peg search', 16, 100, 358, 46, { fill: '#FFFFFF', radius: 14, stroke: C.line, sw: 1 });
  icon(f, 'Peg search icon', VP.search, 32, 115, 18, C.faint, 1.8);
  txt(f, 'Peg search ph', 60, 118, 280, 18, 'Cari nama pegawai atau NIP', { size: 10.5, color: C.faint });

  chip(f, 'Peg chip all', 16, 158, 72, 'Semua', { on: true });
  chip(f, 'Peg chip pic', 96, 158, 118, 'Penanggung Jawab', { size: 9 });
  chip(f, 'Peg chip unit', 222, 158, 84, 'Per Unit');

  const staff = [
    { i: 'BI', n: 'Bambang Irawan', j: 'Kepala UPT', u: 'UPT Sarpras', a: '320 aset', av: C.infoBg, af: C.infoText },
    { i: 'SN', n: 'Siti Nurhaliza', j: 'Staf Administrasi', u: 'Bagian Sarpras', a: '184 aset', av: '#E0F2FE', af: '#0369A1' },
    { i: 'AS', n: 'Agus Setiawan', j: 'Teknisi Listrik', u: 'Unit Teknik', a: '96 aset', av: C.warningBg, af: C.warningText },
    { i: 'DL', n: 'Dewi Lestari', j: 'Laboran', u: 'Laboratorium', a: '142 aset', av: C.purpleBg, af: C.purpleText }
  ];

  staff.forEach((s, i) => {
    const sy = 208 + i * 96;
    rect(f, `Peg card ${i}`, 16, sy, 358, 84, { fill: C.card, stroke: C.line, radius: 16 });
    avatar(f, `Peg av ${i}`, 30, sy + 20, 44, s.i, s.av, s.af);
    txt(f, `Peg name ${i}`, 88, sy + 18, 180, 16, s.n, { size: 11, bold: true });
    txt(f, `Peg jab ${i}`, 88, sy + 36, 180, 14, `${s.j} · ${s.u}`, { size: 8.5, color: C.muted });
    badge(f, `Peg aset ${i}`, 88, sy + 56, 80, s.a, C.successBg, C.successText, { h: 18, size: 8 });
    icon(f, `Peg chev ${i}`, VP.chevronRight, 344, sy + 34, 16, C.faint, 2);
  });

  rect(f, 'Peg info', 16, 600, 358, 62, { fill: '#FFFBEB', stroke: '#FCD34D', sw: 1, radius: 14 });
  icon(f, 'Peg info icon', VP.users, 30, 614, 18, C.warningText, 1.8);
  txt(f, 'Peg info title', 56, 610, 300, 16, '18 pegawai sebagai PIC aset', { size: 10, bold: true, color: '#78350F' });
  txt(f, 'Peg info body', 56, 627, 300, 28,
    'PIC bertanggung jawab atas kondisi & pemeliharaan aset di unitnya.', { size: 8.5, color: '#92400E' });

  bottomNav(f, 'akun');
}

// ---------------------------------------------------------------- run
const Y = 5500;
buildLogin(0, Y);
buildDashboard(470, Y);
buildInventaris(940, Y);
buildPeminjaman(1410, Y);
buildAntrean(1880, Y);
buildPengguna(2350, Y);
buildAkun(2820, Y);
buildMutasi(3290, Y);
buildPegawaiMobile(3760, Y);

const onlyArg = process.argv.find((a) => a.startsWith('--only='));
const only = onlyArg
  ? onlyArg.slice('--only='.length).split(',').map((s) => s.trim().toLowerCase())
  : null;
const selected = only ? batches.filter((b) => only.includes(b.label.toLowerCase())) : batches;
if (!selected.length) {
  console.error(`tidak ada batch cocok dengan --only=${onlyArg}`);
  process.exit(2);
}

const total = selected.reduce((n, b) => n + b.commands.length, 0);
const scratch = path.join(__dirname, 'scratch_simas_mobile.json');
fs.writeFileSync(scratch, JSON.stringify(selected, null, 1));
console.log(`${selected.length} batch, ${total} node → ${scratch}`);

if (DRY_RUN) process.exit(0);

const tokenFile = path.join(process.env.APPDATA || '', 'FigCraft', 'control', `${PORT}.token`);
const token = process.env.FIGCRAFT_CONTROL_TOKEN || fs.readFileSync(tokenFile, 'utf8').trim();

function send(label, commands) {
  return new Promise((resolve) => {
    const sock = net.connect(PORT, '127.0.0.1');
    let buf = '';
    const timer = setTimeout(() => {
      sock.destroy();
      resolve({ ok: false, error: 'timeout 300s' });
    }, 300000);

    sock.on('connect', () => {
      sock.write(JSON.stringify({
        id: 1,
        method: 'engine.execute',
        timeoutMs: 300000,
        params: { command: 'command.batch', params: { label, commands } },
        token
      }) + '\n');
    });

    sock.on('data', (d) => {
      buf += d;
      const i = buf.indexOf('\n');
      if (i < 0) return;
      clearTimeout(timer);
      let reply;
      try { reply = JSON.parse(buf.slice(0, i)); }
      catch (e) { reply = { ok: false, error: `bad reply: ${e.message}` }; }
      sock.end();
      resolve(reply);
    });

    sock.on('error', (e) => {
      clearTimeout(timer);
      resolve({ ok: false, error: e.message });
    });
  });
}

(async () => {
  for (const b of selected) {
    process.stdout.write(`${b.label.padEnd(12)} ${String(b.commands.length).padStart(4)} node ... `);
    const reply = await send(b.label, b.commands);
    if (reply.ok) console.log('OK');
    else { console.log(`GAGAL: ${reply.error}`); break; }
  }
  console.log('Selesai.');
})();
