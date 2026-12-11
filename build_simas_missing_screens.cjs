/**
 * build_simas_missing_screens.cjs
 *
 * Menambahkan 6 screen yang belum ada ke simas_material3.figcraft:
 *   1. Pengguna & ACC Pendaftaran
 *   2. Data Pegawai & Penanggung Jawab
 *   3. Mutasi & Perpindahan Aset
 *   4. Kategori & Klasifikasi Aset
 *   5. Pengaturan & Kebijakan Sistem
 *   6. Antrean Persetujuan
 *
 * Gaya mengikuti build_simas_all_screens.cjs (Material 3, 1440x960).
 * Dikirim ke FigCraft yang sedang jalan lewat control channel (port 7979),
 * satu batch per screen, jadi tiap screen = 1 undo step.
 *
 * Pakai:
 *   node build_simas_missing_screens.cjs            # kirim ke FigCraft
 *   node build_simas_missing_screens.cjs --dry-run # cuma tulis scratch json
 */
const fs = require('fs');
const net = require('net');
const path = require('path');

const PORT = Number(process.env.FIGCRAFT_PORT || 7979);
const DRY_RUN = process.argv.includes('--dry-run');

// ---------------------------------------------------------------- palette
const C = {
  surface: '#F8FAFC',
  card: '#FFFFFF',
  line: '#E2E8F0',
  ink: '#0F172A',
  muted: '#64748B',
  faint: '#94A3B8',
  primary: '#1342B8',
  primarySoft: '#EFF6FF',
  primaryLine: '#BFDBFE',
  sidebarBg: '#F0F5FB',
  sidebarBorder: '#E2E8F0',
  brandText: '#0F2A71',
  roleCardBg: '#DBE8FB',
  navActiveBg: '#1342B8',
  navActiveText: '#FFFFFF',
  navInactive: '#334155',
  successBg: '#DCFCE7', successText: '#15803D',
  warningBg: '#FEF3C7', warningText: '#B45309',
  errorBg: '#FEE2E2', errorText: '#B91C1C',
  infoBg: '#DBEAFE', infoText: '#1D4ED8',
  purpleBg: '#F3E8FF', purpleText: '#7E22CE',
  amberBorder: '#FCD34D',
  amberBg: '#FFFBEB',
  amberInk: '#78350F'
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
  check: 'M22 11.08V12a10 10 0 1 1-5.93-9.14 M22 4L12 14.01l-3-3',
  alert: 'M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z M12 9v4 M12 17h.01',
  clock: 'M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20z M12 6v6l4 2',
  money: 'M12 2v20 M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6',
  download: 'M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4 M7 10l5 5 5-5 M12 15V3',
  plus: 'M12 5v14 M5 12h14',
  filter: 'M22 3H2l8 9.46V19l4 2v-8.54L22 3z',
  refresh: 'M23 4v6h-6 M1 20v-6h6 M3.51 9a9 9 0 0 1 14.85-3.36L23 10 M1 14l4.64 4.36A9 9 0 0 0 20.49 15',
  trash: 'M3 6h18 M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6 M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2',
  pen: 'M12 20h9 M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z',
  arrowRight: 'M5 12h14 M12 5l7 7-7 7',
  database: 'M12 8c4.97 0 9-1.34 9-3s-4.03-3-9-3-9 1.34-9 3 4.03 3 9 3z M3 5v14c0 1.66 4.03 3 9 3s9-1.34 9-3V5 M3 12c0 1.66 4.03 3 9 3s9-1.34 9-3'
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
  const as = `s${step++}`;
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
  const props = { characters: chars, fill: opts.color || C.ink, fontSize: opts.size || 11 };
  if (opts.bold) props.fontStyle = 'Bold';
  if (opts.align && opts.align !== 'left') props.textAlign = opts.align;
  return add('text', name, parent, x, y, w, h, props);
}

function icon(parent, name, pathData, x, y, size, color = '#475569', weight = 1.8) {
  return add('vector', name, parent, x, y, size, size, {
    path: pathData,
    fill: 'none',
    stroke: color,
    strokeWeight: weight,
    strokeCap: 'round',
    strokeJoin: 'round'
  });
}

function badge(parent, name, x, y, w, label, bg, fg, opts = {}) {
  const h = opts.h || 20;
  rect(parent, `${name} bg`, x, y, w, h, { fill: bg, radius: opts.radius != null ? opts.radius : 6 });
  txt(parent, `${name} text`, x, y + (h - 12) / 2 + 1, w, 12, label, {
    size: opts.size || 9.5, bold: true, color: fg, align: 'center'
  });
}

function button(parent, name, x, y, w, h, label, opts = {}) {
  const bg = opts.bg || C.primary;
  const fg = opts.fg || '#FFFFFF';
  const r = rect(parent, `${name} bg`, x, y, w, h, {
    fill: bg, radius: opts.radius != null ? opts.radius : 8,
    stroke: opts.border || null, sw: 1
  });
  txt(parent, `${name} label`, x, y + (h - 13) / 2, w, 13, label, {
    size: opts.size || 10, bold: true, color: fg, align: 'center'
  });
  return r;
}

function avatar(parent, name, x, y, d, initials, bg = C.infoBg, fg = C.infoText) {
  add('ellipse', `${name} circle`, parent, x, y, d, d, { fill: bg });
  txt(parent, `${name} initials`, x, y + (d - 13) / 2, d, 13, initials, {
    size: Math.round(d / 2.6), bold: true, color: fg, align: 'center'
  });
}

function kpi(parent, i, k) {
  const x = 288 + i * 285;
  const y = 96;
  rect(parent, `KPI ${i} card`, x, y, 269, 92, { fill: C.card, stroke: C.line, radius: 14 });
  txt(parent, `KPI ${i} label`, x + 18, y + 14, 190, 14, k.label, { size: 10, color: C.muted });
  txt(parent, `KPI ${i} value`, x + 18, y + 32, 190, 26, k.value, { size: 20, bold: true });
  txt(parent, `KPI ${i} sub`, x + 18, y + 64, 150, 14, k.sub, { size: 9, color: C.faint });
  rect(parent, `KPI ${i} badge`, x + 165, y + 62, 86, 18, { fill: k.bg || C.infoBg, radius: 5 });
  txt(parent, `KPI ${i} badge text`, x + 165, y + 65, 86, 12, k.badge, {
    size: 8.5, bold: true, color: k.fg || C.infoText, align: 'center'
  });
}

// ---------------------------------------------------------------- shell
function createSidebar(screen, roleKey, roleTitle, roleDesc, active) {
  const sb = frame(screen, `Sidebar ${roleKey}`, 0, 0, 260, 960, {
    fill: C.sidebarBg, stroke: C.sidebarBorder
  });

  rect(sb, `Brand bg ${roleKey}`, 20, 20, 42, 42, { fill: C.primary, radius: 12 });
  icon(sb, `Brand icon ${roleKey}`, VP.layers, 31, 31, 20, '#FFFFFF', 2);
  txt(sb, `Brand title ${roleKey}`, 70, 22, 170, 20, 'SIMAS', {
    size: 16, bold: true, color: C.brandText
  });
  txt(sb, `Brand sub ${roleKey}`, 70, 42, 170, 16, 'Sistem Sarana & Prasarana', {
    size: 10, color: C.muted
  });

  rect(sb, `Role card ${roleKey}`, 14, 76, 232, 64, { fill: C.roleCardBg, radius: 14 });
  icon(sb, `Role shield ${roleKey}`, VP.shield, 24, 91, 18, C.primary, 1.8);
  txt(sb, `Role desc ${roleKey}`, 48, 85, 110, 15, `Peran: ${roleDesc}`, { size: 10, color: '#475569' });
  txt(sb, `Role name ${roleKey}`, 48, 102, 110, 18, roleTitle, {
    size: 12, bold: true, color: C.brandText
  });
  rect(sb, `Role btn ${roleKey}`, 166, 88, 70, 28, {
    fill: '#FFFFFF', radius: 8, stroke: '#CBD5E1', sw: 1
  });
  txt(sb, `Role btn text ${roleKey}`, 166, 95, 70, 14, 'Ganti Role', {
    size: 9.5, bold: true, color: C.brandText, align: 'center'
  });

  const menus = [
    { id: 'dashboard', label: 'Dashboard', icon: VP.dashboard },
    { id: 'aset', label: 'Inventaris Aset', icon: VP.package },
    { id: 'gedung', label: 'Gedung & Ruangan', icon: VP.building },
    { id: 'pinjam', label: 'Peminjaman Sarana', icon: VP.calendar },
    { id: 'pemeliharaan', label: 'Pemeliharaan', icon: VP.wrench },
    { id: 'laporan', label: 'Laporan', icon: VP.document },
    { id: 'antrean', label: 'Antrean Persetujuan', icon: VP.clipboard },
    { id: 'mutasi', label: 'Mutasi Aset', icon: VP.move },
    { id: 'kategori', label: 'Kategori Aset', icon: VP.grid },
    { id: 'pegawai', label: 'Data Pegawai', icon: VP.users },
    { id: 'pengguna', label: 'Manajemen Pengguna', icon: VP.user },
    { id: 'pengaturan', label: 'Pengaturan Sistem', icon: VP.settings }
  ];

  menus.forEach((m, idx) => {
    const y = 150 + idx * 48;
    const on = m.id === active;
    if (on) rect(sb, `Nav pill ${m.id}`, 14, y, 232, 44, { fill: C.navActiveBg, radius: 12 });
    icon(sb, `Nav icon ${m.id}`, m.icon, 28, y + 12, 20, on ? '#FFFFFF' : '#475569', on ? 2 : 1.8);
    txt(sb, `Nav label ${m.id}`, 58, y + 13, 170, 20, m.label, {
      size: 13, bold: on, color: on ? C.navActiveText : C.navInactive
    });
  });

  return sb;
}

function createTopBar(screen, roleKey, title, subtitle, userName, userRole) {
  const tb = frame(screen, `TopBar ${roleKey}`, 260, 0, 1180, 72, {
    fill: '#FFFFFF', stroke: C.sidebarBorder
  });

  txt(tb, 'TB title', 28, 14, 450, 24, title, { size: 18, bold: true, color: C.ink });
  txt(tb, 'TB sub', 28, 41, 470, 18, subtitle, { size: 10.5, color: C.muted });

  rect(tb, 'TB search', 500, 14, 300, 44, { fill: '#F1F5F9', radius: 22 });
  icon(tb, 'TB search icon', VP.search, 516, 27, 18, '#94A3B8', 1.8);
  txt(tb, 'TB search text', 544, 27, 250, 18, 'Cari data dalam modul ini...', {
    size: 11.5, color: '#94A3B8'
  });

  rect(tb, 'TB notif', 820, 16, 40, 40, {
    fill: '#F8FAFC', radius: 20, stroke: C.line, sw: 1
  });
  icon(tb, 'TB bell', VP.bell, 831, 27, 18, '#475569', 1.8);
  add('ellipse', 'TB dot', tb, 846, 20, 8, 8, { fill: '#EF4444' });

  rect(tb, 'TB profile', 875, 14, 290, 44, {
    fill: C.primarySoft, radius: 22, stroke: C.primaryLine, sw: 1
  });
  avatar(tb, 'TB avatar', 882, 20, 32,
    userName.split(' ').filter((w) => /^[A-Za-z]/.test(w)).slice(0, 2).map((w) => w[0]).join(''),
    C.primary, '#FFFFFF');
  txt(tb, 'TB name', 922, 18, 235, 18, userName, { size: 12, bold: true });
  txt(tb, 'TB role', 922, 36, 235, 14, userRole, { size: 10, color: C.primary });

  return tb;
}

const ROLE = {
  admin: {
    title: 'Admin Sarpras', desc: 'Full Access',
    user: 'Bambang Irawan', userRole: 'Admin Sarpras (Full Control)'
  },
  petugas: {
    title: 'Petugas Sarpras', desc: 'Operasional',
    user: 'Siti Nurhaliza', userRole: 'Petugas Sarpras'
  },
  pimpinan: {
    title: 'Pimpinan', desc: 'Approval',
    user: 'Dr. Hendro Wicaksono', userRole: 'Pimpinan Institusi'
  }
};

function screen(name, roleKey, title, subtitle, active, y, x) {
  const r = ROLE[roleKey];
  const f = frame(null, `[M3] SIMAS - ${name}`, x, y, 1440, 960, { fill: C.surface });
  createSidebar(f, roleKey, r.title, r.desc, active);
  createTopBar(f, roleKey, title, subtitle, r.user, r.userRole);
  return f;
}

// ---------------------------------------------------------------- table parts
function tableHeader(parent, y, columns) {
  rect(parent, 'Table header bg', 288, y, 1124, 34, { fill: '#F8FAFC', radius: 0 });
  columns.forEach((c) => {
    txt(parent, `TH ${c.label}`, c.x, y + 10, c.w, 14, c.label, {
      size: 9, bold: true, color: C.muted, align: c.align
    });
  });
}

function rowDivider(parent, y) {
  rect(parent, 'Row divider', 300, y, 1100, 1, { fill: '#F1F5F9', radius: 0 });
}

function cellAvatar(parent, x, y, w, initials, name, sub) {
  avatar(parent, `Row avatar ${name}`, x, y + 10, 32, initials);
  txt(parent, `Row name ${name}`, x + 44, y + 12, w - 44, 16, name, { size: 11, bold: true });
  txt(parent, `Row sub ${name}`, x + 44, y + 29, w - 44, 14, sub, { size: 9, color: C.muted });
}

function cellText(parent, x, y, w, value, opts = {}) {
  txt(parent, `Row cell ${String(value).slice(0, 18)}`, x, y + 19, w, 16, value, {
    size: opts.size || 10.5, bold: opts.bold, color: opts.color || '#334155'
  });
}

function cellActions(parent, x, y, w, items) {
  let cx = x;
  items.forEach((it, i) => {
    const bw = it === 'Hapus' ? 54 : 46;
    const danger = it === 'Hapus';
    rect(parent, `Act ${it} ${i} bg`, cx, y + 15, bw, 24, {
      fill: danger ? '#FFF1F2' : '#FFFFFF',
      radius: 6,
      stroke: danger ? '#FECDD3' : '#CBD5E1',
      sw: 1
    });
    txt(parent, `Act ${it} ${i} text`, cx, y + 21, bw, 12, it, {
      size: 8.5, bold: true, color: danger ? C.errorText : '#334155', align: 'center'
    });
    cx += bw + 6;
  });
}

function tableCard(parent, opts) {
  const { x = 288, y, w = 1124, h, title, sub, columns, rows, rowH = 54 } = opts;

  rect(parent, 'Table card', x, y, w, h, { fill: C.card, stroke: C.line, radius: 14 });
  if (title) txt(parent, 'Table title', x + 20, y + 18, w - 200, 18, title, { size: 13, bold: true });
  if (sub) txt(parent, 'Table sub', x + 20, y + 38, w - 200, 16, sub, { size: 10, color: C.muted });

  columns.forEach((c) => {
    txt(parent, `TH ${c.label}`, c.x, y + (title ? 74 : 20), c.w, 14, c.label, {
      size: 9, bold: true, color: C.muted, align: c.align
    });
  });
  rect(parent, 'TH line', x + 12, y + (title ? 94 : 40), w - 24, 1, { fill: C.line, radius: 0 });

  rows.forEach((row, ri) => {
    const ry = y + (title ? 100 : 46) + ri * rowH;
    row(ry);
    if (ri < rows.length - 1) {
      rect(parent, `Row line ${ri}`, x + 12, ry + rowH - 1, w - 24, 1, { fill: '#F1F5F9', radius: 0 });
    }
  });
}

// ================================================================ 1. PENGGUNA
function buildPengguna(x, y) {
  beginBatch('Pengguna');
  const f = screen('Manajemen Pengguna & ACC', 'admin',
    'Manajemen Pengguna & Otorisasi Role',
    'Kelola akun, persetujuan pendaftaran, dan hak akses RBAC',
    'pengguna', y, x);

  kpi(f, 0, { label: 'Total Akun Terdaftar', value: '24', sub: 'Tersinkron ke SQLite', badge: '24 Akun', bg: C.infoBg, fg: C.infoText });
  kpi(f, 1, { label: 'Menunggu ACC Admin', value: '3', sub: 'Butuh tindakan admin', badge: 'Perlu ACC', bg: C.warningBg, fg: C.warningText });
  kpi(f, 2, { label: 'Akun Aktif (Di-ACC)', value: '19', sub: 'Dapat login ke sistem', badge: '79%', bg: C.successBg, fg: C.successText });
  kpi(f, 3, { label: 'Pendaftaran Ditolak', value: '2', sub: 'Diblokir dari login', badge: 'Ditolak', bg: C.errorBg, fg: C.errorText });

  // ACC queue
  rect(f, 'ACC card', 288, 204, 1124, 176, {
    fill: C.amberBg, stroke: C.amberBorder, radius: 14
  });
  icon(f, 'ACC icon', VP.alert, 306, 222, 20, C.warningText, 1.8);
  txt(f, 'ACC title', 334, 220, 600, 18, 'Antrean Persetujuan (ACC) Pendaftaran Akun Baru', {
    size: 13, bold: true, color: C.amberInk
  });
  txt(f, 'ACC sub', 334, 239, 760, 14,
    'Akun baru tidak bisa login sebelum di-ACC. Setujui atau tolak langsung dari sini.', {
    size: 9.5, color: '#92400E'
  });
  button(f, 'ACC bulk refresh', 1180, 216, 96, 28, 'Refresh', {
    bg: '#FFFFFF', fg: C.amberInk, border: C.amberBorder, size: 9, radius: 6
  });

  const queue = [
    { initials: 'AF', name: 'Ahmad Fauzi', email: 'ahmad.fauzi@instansi.ac.id', unit: 'Fakultas Ilmu Komputer', role: 'Peminjam' },
    { initials: 'RK', name: 'Rina Kusuma', email: 'rina.kusuma@instansi.ac.id', unit: 'Perpustakaan Pusat', role: 'Peminjam' }
  ];
  queue.forEach((q, i) => {
    const qy = 264 + i * 54;
    rect(f, `Queue row ${i}`, 300, qy, 1100, 46, { fill: '#FFFFFF', radius: 10, stroke: '#FDE68A', sw: 1 });
    avatar(f, `Queue av ${i}`, 310, qy + 7, 32, q.initials, C.infoBg, C.infoText);
    txt(f, `Queue name ${i}`, 350, qy + 8, 200, 16, q.name, { size: 10.5, bold: true });
    txt(f, `Queue email ${i}`, 350, qy + 24, 220, 14, q.email, { size: 8.5, color: C.muted });
    txt(f, `Queue unit ${i}`, 570, qy + 14, 240, 14, q.unit, { size: 9.5, color: '#475569' });
    rect(f, `Queue role ${i}`, 810, qy + 9, 110, 26, { fill: '#F1F5F9', radius: 6 });
    txt(f, `Queue role text ${i}`, 810, qy + 15, 110, 14, q.role, {
      size: 9, bold: true, color: '#475569', align: 'center'
    });
    button(f, `Queue acc ${i}`, 1130, qy + 9, 118, 26, 'ACC & Aktifkan', {
      bg: '#16A34A', size: 8.5, radius: 6
    });
    button(f, `Queue reject ${i}`, 1256, qy + 9, 60, 26, 'Tolak', {
      bg: '#FFF1F2', fg: C.errorText, border: '#FECDD3', size: 8.5, radius: 6
    });
    button(f, `Queue detail ${i}`, 1324, qy + 9, 60, 26, 'Detail', {
      bg: '#FFFFFF', fg: '#334155', border: '#CBD5E1', size: 8.5, radius: 6
    });
  });

  // filters
  rect(f, 'Filter card', 288, 396, 1124, 68, { fill: C.card, stroke: C.line, radius: 12 });
  rect(f, 'Filter search', 300, 412, 280, 36, { fill: '#F8FAFC', radius: 8, stroke: C.line, sw: 1 });
  icon(f, 'Filter search icon', VP.search, 312, 421, 16, C.faint, 1.8);
  txt(f, 'Filter search text', 336, 423, 220, 16, 'Cari nama, username, atau NIP...', {
    size: 10, color: C.faint
  });
  rect(f, 'Filter status', 592, 412, 160, 36, { fill: '#FFFFFF', radius: 8, stroke: C.line, sw: 1 });
  txt(f, 'Filter status text', 604, 423, 130, 16, 'Semua Status Akun', { size: 9.5, color: '#334155' });
  rect(f, 'Filter role', 764, 412, 180, 36, { fill: '#FFFFFF', radius: 8, stroke: C.line, sw: 1 });
  txt(f, 'Filter role text', 776, 423, 150, 16, 'Semua Role Pengguna', { size: 9.5, color: '#334155' });
  button(f, 'Btn refresh', 1080, 412, 96, 36, 'Refresh', {
    bg: '#FFFFFF', fg: '#334155', border: '#CBD5E1', size: 9.5
  });
  button(f, 'Btn add user', 1186, 412, 214, 36, '+ Tambah Akun Baru', { size: 10 });

  // table
  const cols = [
    { label: 'PENGGUNA', x: 300, w: 280 },
    { label: 'USERNAME & NIP', x: 600, w: 180 },
    { label: 'ROLE PENGGUNA', x: 790, w: 160 },
    { label: 'STATUS AKUN', x: 960, w: 120 },
    { label: 'UNIT KERJA', x: 1090, w: 170 },
    { label: 'AKSI', x: 1270, w: 120, align: 'center' }
  ];

  const users = [
    { i: 'BI', name: 'Bambang Irawan', sub: 'bambang@instansi.ac.id', nip: '19820312 200604 1 002', role: 'Admin Sarpras', roleBg: C.infoBg, roleFg: C.infoText, status: 'Aktif', stBg: C.successBg, stFg: C.successText, unit: 'UPT Sarpras' },
    { i: 'SN', name: 'Siti Nurhaliza', sub: 'siti@instansi.ac.id', nip: '19900517 201503 2 011', role: 'Petugas Sarpras', roleBg: '#E0F2FE', roleFg: '#0369A1', status: 'Aktif', stBg: C.successBg, stFg: C.successText, unit: 'Bagian Sarpras' },
    { i: 'HW', name: 'Dr. Hendro Wicaksono, M.T.', sub: 'hendro@instansi.ac.id', nip: '19750821 200012 1 001', role: 'Pimpinan', roleBg: C.purpleBg, roleFg: C.purpleText, status: 'Aktif', stBg: C.successBg, stFg: C.successText, unit: 'Fakultas Teknik' },
    { i: 'AF', name: 'Ahmad Fauzi', sub: 'ahmad.fauzi@instansi.ac.id', nip: '20210134 202401 1 009', role: 'Peminjam', roleBg: '#F1F5F9', roleFg: '#475569', status: 'Menunggu ACC', stBg: C.warningBg, stFg: C.warningText, unit: 'Fak. Ilmu Komputer' },
    { i: 'RK', name: 'Rina Kusuma', sub: 'rina.kusuma@instansi.ac.id', nip: '20220310 202501 2 004', role: 'Peminjam', roleBg: '#F1F5F9', roleFg: '#475569', status: 'Menunggu ACC', stBg: C.warningBg, stFg: C.warningText, unit: 'Perpustakaan Pusat' },
    { i: 'DP', name: 'Dimas Pratama', sub: 'dimas@instansi.ac.id', nip: '20190221 202301 1 017', role: 'Peminjam', roleBg: '#F1F5F9', roleFg: '#475569', status: 'Ditolak', stBg: C.errorBg, stFg: C.errorText, unit: 'Kemahasiswaan' }
  ];

  rect(f, 'User table card', 288, 480, 1124, 456, { fill: C.card, stroke: C.line, radius: 14 });
  cols.forEach((c) => txt(f, `TH ${c.label}`, c.x, 496, c.w, 14, c.label, {
    size: 9, bold: true, color: C.muted, align: c.align
  }));
  rect(f, 'TH line', 300, 514, 1100, 1, { fill: C.line, radius: 0 });

  users.forEach((u, i) => {
    const ry = 526 + i * 66;
    cellAvatar(f, 300, ry, 280, u.i, u.name, u.sub);
    cellText(f, 600, ry, 180, u.nip, { size: 9.5, color: '#475569' });
    badge(f, `Role ${i}`, 790, ry + 19, 110, u.role, u.roleBg, u.roleFg, { h: 22 });
    badge(f, `Status ${i}`, 960, ry + 19, 100, u.status, u.stBg, u.stFg, { h: 22 });
    cellText(f, 1090, ry, 170, u.unit, { size: 10 });
    cellActions(f, 1270, ry, 120, ['Edit', 'Hapus']);
    if (i < users.length - 1) rect(f, `Divider ${i}`, 300, ry + 64, 1100, 1, { fill: '#F1F5F9', radius: 0 });
  });

  txt(f, 'Table footer', 300, 916, 500, 14, 'Menampilkan 6 dari 24 akun terdaftar', {
    size: 9, color: C.faint
  });
}

// ================================================================ 2. PEGAWAI
function buildPegawai(x, y) {
  beginBatch('Pegawai');
  const f = screen('Data Pegawai', 'admin',
    'Data Pegawai & Penanggung Jawab',
    'Daftar pegawai pengelola sarana, prasarana, dan aset institusi',
    'pegawai', y, x);

  kpi(f, 0, { label: 'Total Pegawai', value: '42', sub: 'Terdaftar di sistem', badge: '+4 bulan ini', bg: C.successBg, fg: C.successText });
  kpi(f, 1, { label: 'Penanggung Jawab Aktif', value: '18', sub: 'PIC aset & ruangan', badge: '43%', bg: C.infoBg, fg: C.infoText });
  kpi(f, 2, { label: 'Unit Kerja', value: '9', sub: 'Fakultas & unit pusat', badge: '9 Unit', bg: C.purpleBg, fg: C.purpleText });
  kpi(f, 3, { label: 'Aset Dikelola', value: '1.248', sub: 'Terhubung ke pegawai', badge: '100%', bg: C.warningBg, fg: C.warningText });

  rect(f, 'Toolbar card', 288, 204, 1124, 68, { fill: C.card, stroke: C.line, radius: 12 });
  rect(f, 'Peg search', 300, 220, 300, 36, { fill: '#F8FAFC', radius: 8, stroke: C.line, sw: 1 });
  icon(f, 'Peg search icon', VP.search, 312, 229, 16, C.faint, 1.8);
  txt(f, 'Peg search text', 336, 231, 240, 16, 'Cari nama pegawai atau NIP...', { size: 10, color: C.faint });
  rect(f, 'Peg unit filter', 612, 220, 180, 36, { fill: '#FFFFFF', radius: 8, stroke: C.line, sw: 1 });
  txt(f, 'Peg unit text', 624, 231, 150, 16, 'Semua Unit Kerja', { size: 9.5, color: '#334155' });
  rect(f, 'Peg status filter', 804, 220, 170, 36, { fill: '#FFFFFF', radius: 8, stroke: C.line, sw: 1 });
  txt(f, 'Peg status text', 816, 231, 140, 16, 'Semua Status', { size: 9.5, color: '#334155' });
  button(f, 'Peg export', 1096, 220, 92, 36, 'Export', {
    bg: '#FFFFFF', fg: '#334155', border: '#CBD5E1', size: 9.5
  });
  button(f, 'Peg add', 1196, 220, 204, 36, '+ Tambah Pegawai', { size: 10 });

  const cols = [
    { label: 'NAMA PEGAWAI & NIP', x: 300, w: 290 },
    { label: 'UNIT KERJA / FAKULTAS', x: 600, w: 180 },
    { label: 'JABATAN', x: 790, w: 160 },
    { label: 'KONTAK / EMAIL', x: 960, w: 180 },
    { label: 'STATUS ASET DIKELOLA', x: 1150, w: 150 },
    { label: 'AKSI', x: 1310, w: 70, align: 'center' }
  ];

  const staff = [
    { i: 'BI', name: 'Bambang Irawan', nip: 'NIP 19820312 200604 1 002', unit: 'UPT Sarpras', jab: 'Kepala UPT', mail: 'bambang@instansi.ac.id', aset: '320 aset', ok: true },
    { i: 'SN', name: 'Siti Nurhaliza', nip: 'NIP 19900517 201503 2 011', unit: 'Bagian Sarpras', jab: 'Staf Administrasi', mail: 'siti@instansi.ac.id', aset: '184 aset', ok: true },
    { i: 'AS', name: 'Agus Setiawan', nip: 'NIP 19871120 201001 1 008', unit: 'Unit Teknik', jab: 'Teknisi Listrik', mail: 'agus@instansi.ac.id', aset: '96 aset', ok: true },
    { i: 'DL', name: 'Dewi Lestari', nip: 'NIP 19920308 201801 2 004', unit: 'Laboratorium', jab: 'Laboran', mail: 'dewi@instansi.ac.id', aset: '142 aset', ok: true },
    { i: 'RH', name: 'Rizky Hidayat', nip: 'NIP 19950601 202001 1 015', unit: 'Unit TI', jab: 'Admin Jaringan', mail: 'rizky@instansi.ac.id', aset: '210 aset', ok: true },
    { i: 'NA', name: 'Nur Aini', nip: 'NIP 19980822 202203 2 007', unit: 'Perpustakaan', jab: 'Pustakawan', mail: 'nur@instansi.ac.id', aset: 'Belum ada aset', ok: false },
    { i: 'HG', name: 'Hendra Gunawan', nip: 'NIP 19840514 200902 1 003', unit: 'Kemahasiswaan', jab: 'Staf Umum', mail: 'hendra@instansi.ac.id', aset: '62 aset', ok: true }
  ];

  rect(f, 'Staff table card', 288, 288, 1124, 648, { fill: C.card, stroke: C.line, radius: 14 });
  cols.forEach((c) => txt(f, `TH ${c.label}`, c.x, 306, c.w, 14, c.label, {
    size: 9, bold: true, color: C.muted, align: c.align
  }));
  rect(f, 'TH line', 300, 324, 1100, 1, { fill: C.line, radius: 0 });

  staff.forEach((s, i) => {
    const ry = 336 + i * 76;
    cellAvatar(f, 300, ry, 290, s.i, s.name, s.nip);
    cellText(f, 600, ry, 180, s.unit);
    cellText(f, 790, ry, 160, s.jab);
    cellText(f, 960, ry, 180, s.mail, { size: 9.5, color: '#475569' });
    badge(f, `Aset badge ${i}`, 1150, ry + 19, 120, s.aset, s.ok ? C.successBg : '#F1F5F9',
      s.ok ? C.successText : C.muted, { h: 22 });
    button(f, `Staff edit ${i}`, 1328, ry + 18, 56, 24, 'Edit', {
      bg: '#FFFFFF', fg: '#334155', border: '#CBD5E1', size: 8.5, radius: 6
    });
    if (i < staff.length - 1) rect(f, `Divider ${i}`, 300, ry + 74, 1100, 1, { fill: '#F1F5F9', radius: 0 });
  });

  txt(f, 'Staff footer', 300, 908, 600, 14,
    'Menampilkan 7 dari 42 pegawai · 18 tercatat sebagai penanggung jawab aset', { size: 9, color: C.faint });
}

// ================================================================ 3. MUTASI
function buildMutasi(x, y) {
  beginBatch('Mutasi');
  const f = screen('Mutasi Aset', 'petugas',
    'Mutasi & Perpindahan Sarana Aset',
    'Relokasi aset antar unit, penerbitan BAST, dan riwayat perpindahan',
    'mutasi', y, x);

  const cards = [
    { label: 'TOTAL MUTASI BULAN INI', value: '18', sub: 'Transaksi', bg: C.infoBg, fg: C.infoText, badge: 'Maret 2025' },
    { label: 'SELESAI & BAST TERBIT', value: '11', sub: 'Dokumen tervalidasi', bg: C.successBg, fg: C.successText, badge: '61%' },
    { label: 'SEDANG PROSES FISIK', value: '5', sub: 'Relokasi & instalasi', bg: C.warningBg, fg: C.warningText, badge: '5 Aset' },
    { label: 'MENUNGGU OTORISASI', value: '2', sub: 'Persetujuan Kabag', bg: C.purpleBg, fg: C.purpleText, badge: '2 Berkas' }
  ];
  cards.forEach((k, i) => {
    const cx = 288 + i * 285;
    rect(f, `Mut KPI ${i}`, cx, 96, 269, 92, { fill: C.card, stroke: C.line, radius: 14 });
    txt(f, `Mut KPI label ${i}`, cx + 18, 110, 200, 13, k.label, { size: 8.5, bold: true, color: C.muted });
    txt(f, `Mut KPI value ${i}`, cx + 18, 128, 190, 26, k.value, { size: 22, bold: true });
    txt(f, `Mut KPI sub ${i}`, cx + 18, 160, 150, 14, k.sub, { size: 9, color: C.faint });
    rect(f, `Mut KPI badge ${i}`, cx + 165, 126, 86, 18, { fill: k.bg, radius: 5 });
    txt(f, `Mut KPI badge text ${i}`, cx + 165, 129, 86, 12, k.badge, {
      size: 8, bold: true, color: k.fg, align: 'center'
    });
  });

  rect(f, 'Mut toolbar', 288, 200, 1124, 68, { fill: C.card, stroke: C.line, radius: 12 });
  rect(f, 'Mut kat filter', 300, 216, 160, 36, { fill: '#F8FAFC', radius: 8, stroke: C.line, sw: 1 });
  txt(f, 'Mut kat text', 312, 227, 130, 16, 'Semua Kategori', { size: 9.5, color: '#334155' });
  rect(f, 'Mut month filter', 474, 216, 150, 36, { fill: '#F8FAFC', radius: 8, stroke: C.line, sw: 1 });
  icon(f, 'Mut month icon', VP.calendar, 486, 225, 16, C.muted, 1.8);
  txt(f, 'Mut month text', 510, 227, 100, 16, 'Maret 2025', { size: 9.5, color: '#334155' });
  button(f, 'Mut export', 1080, 216, 160, 36, 'Export Riwayat', {
    bg: '#FFFFFF', fg: '#334155', border: '#CBD5E1', size: 9.5
  });
  button(f, 'Mut bast', 1250, 216, 150, 36, 'Cetak BAST', { size: 9.5 });

  const cols = [
    { label: 'NO. BAST & TANGGAL', x: 300, w: 195 },
    { label: 'ASET & NUP', x: 500, w: 180 },
    { label: 'LOKASI & PIC ASAL', x: 685, w: 150 },
    { label: 'LOKASI & PIC TUJUAN', x: 840, w: 150 },
    { label: 'KEPERLUAN', x: 995, w: 135 },
    { label: 'DOKUMEN', x: 1135, w: 70, align: 'center' },
    { label: 'STATUS', x: 1210, w: 125 },
    { label: 'AKSI', x: 1340, w: 55, align: 'center' }
  ];

  const rows = [
    { bast: 'BAST/2025/03/018', date: '12 Mar 2025', aset: 'Proyektor Epson EB-X500', nup: 'NUP 0042', asal: 'Gd. A Lt.2', asalPic: 'Bambang Irawan', tuj: 'Gd. B Lt.1', tujPic: 'Siti Nurhaliza', why: 'Relokasi ruang rapat', doc: 'PDF', st: 'Selesai BAST', bg: C.successBg, fg: C.successText },
    { bast: 'BAST/2025/03/017', date: '11 Mar 2025', aset: 'Laptop ThinkPad T14', nup: 'NUP 0118', asal: 'UPT Sarpras', asalPic: 'Agus Setiawan', tuj: 'Lab TI', tujPic: 'Rizky Hidayat', why: 'Peminjaman lab', doc: 'PDF', st: 'Dalam Proses', bg: C.infoBg, fg: C.infoText },
    { bast: 'BAST/2025/03/016', date: '10 Mar 2025', aset: 'AC Split 2PK', nup: 'NUP 0027', asal: 'Gd. C Lt.3', asalPic: 'Dewi Lestari', tuj: 'Gd. A Lt.1', tujPic: 'Bambang Irawan', why: 'Perbaikan ruang', doc: '—', st: 'Menunggu Otorisasi', bg: C.warningBg, fg: C.warningText },
    { bast: 'BAST/2025/03/015', date: '08 Mar 2025', aset: 'Meja Rapat 12 Seat', nup: 'NUP 0009', asal: 'Rektorat', asalPic: 'Hendra Gunawan', tuj: 'Gd. B Lt.2', tujPic: 'Siti Nurhaliza', why: 'Renovasi ruang', doc: 'PDF', st: 'Selesai BAST', bg: C.successBg, fg: C.successText },
    { bast: 'BAST/2025/03/014', date: '06 Mar 2025', aset: 'Mikroskop Binokuler', nup: 'NUP 0055', asal: 'Lab Biologi', asalPic: 'Dewi Lestari', tuj: 'Lab Kimia', tujPic: 'Nur Aini', why: 'Reorganisasi lab', doc: 'PDF', st: 'Selesai BAST', bg: C.successBg, fg: C.successText },
    { bast: 'BAST/2025/03/013', date: '04 Mar 2025', aset: 'Genset Cummins 100kVA', nup: 'NUP 0031', asal: 'Gd. Utilitas', asalPic: 'Agus Setiawan', tuj: 'Gd. Utilitas B', tujPic: 'Agus Setiawan', why: 'Upgrade daya', doc: '—', st: 'Dalam Proses', bg: C.infoBg, fg: C.infoText }
  ];

  rect(f, 'Mut table card', 288, 280, 1124, 656, { fill: C.card, stroke: C.line, radius: 14 });
  cols.forEach((c) => txt(f, `TH ${c.label}`, c.x, 298, c.w, 14, c.label, {
    size: 8.5, bold: true, color: C.muted, align: c.align
  }));
  rect(f, 'TH line', 300, 316, 1100, 1, { fill: C.line, radius: 0 });

  rows.forEach((r, i) => {
    const ry = 330 + i * 92;
    txt(f, `Bast ${i}`, 300, ry + 14, 190, 15, r.bast, { size: 9.5, bold: true, color: C.primary });
    txt(f, `Bast date ${i}`, 300, ry + 31, 150, 13, r.date, { size: 8.5, color: C.muted });
    txt(f, `Aset ${i}`, 500, ry + 14, 180, 15, r.aset, { size: 10, bold: true });
    txt(f, `Nup ${i}`, 500, ry + 31, 120, 13, r.nup, { size: 8.5, color: C.muted });
    txt(f, `Asal ${i}`, 685, ry + 14, 150, 15, r.asal, { size: 9.5 });
    txt(f, `Asal pic ${i}`, 685, ry + 31, 150, 13, r.asalPic, { size: 8.5, color: C.muted });
    txt(f, `Tuj ${i}`, 840, ry + 14, 150, 15, r.tuj, { size: 9.5 });
    txt(f, `Tuj pic ${i}`, 840, ry + 31, 150, 13, r.tujPic, { size: 8.5, color: C.muted });
    txt(f, `Why ${i}`, 995, ry + 22, 135, 15, r.why, { size: 9, color: '#475569' });
    if (r.doc === 'PDF') {
      badge(f, `Doc ${i}`, 1140, ry + 22, 42, 'PDF', '#FFF1F2', C.errorText, { h: 18, size: 8 });
    } else {
      txt(f, `Doc none ${i}`, 1135, ry + 24, 70, 14, '—', { size: 9, color: C.faint, align: 'center' });
    }
    badge(f, `Mut status ${i}`, 1210, ry + 21, 118, r.st, r.bg, r.fg, { h: 22 });
    icon(f, `Mut action ${i}`, VP.pen, 1352, ry + 24, 16, C.muted, 1.8);
    if (i < rows.length - 1) rect(f, `Divider ${i}`, 300, ry + 90, 1100, 1, { fill: '#F1F5F9', radius: 0 });
  });

  txt(f, 'Mut footer', 300, 906, 700, 14,
    '18 mutasi bulan ini · 11 BAST terbit · 5 masih proses fisik · 2 menunggu otorisasi', {
    size: 9, color: C.faint
  });
}

// ================================================================ 4. KATEGORI
function buildKategori(x, y) {
  beginBatch('Kategori');
  const f = screen('Kategori Aset', 'admin',
    'Kategori & Klasifikasi Aset',
    'Master kategori, masa susut, dan jumlah aset terklasifikasi',
    'kategori', y, x);

  kpi(f, 0, { label: 'Total Kategori', value: '12', sub: 'Kategori master aktif', badge: 'Aktif', bg: C.infoBg, fg: C.infoText });
  kpi(f, 1, { label: 'Aset Terklasifikasi', value: '1.248', sub: 'Dari total inventaris', badge: '100%', bg: C.successBg, fg: C.successText });
  kpi(f, 2, { label: 'Rata-rata Masa Susut', value: '6 Thn', sub: 'Kebijakan penyusutan', badge: 'Linear', bg: C.purpleBg, fg: C.purpleText });
  kpi(f, 3, { label: 'Kategori Tanpa Aset', value: '1', sub: 'Perlu ditinjau', badge: 'Tinjau', bg: C.warningBg, fg: C.warningText });

  // tabs
  rect(f, 'Tab tabel aset', 288, 204, 120, 36, { fill: '#FFFFFF', radius: 8, stroke: C.line, sw: 1 });
  txt(f, 'Tab tabel aset text', 288, 214, 120, 16, 'Tabel Aset', { size: 10, bold: true, color: C.muted, align: 'center' });
  rect(f, 'Tab kategori', 416, 204, 142, 36, { fill: C.primary, radius: 8 });
  txt(f, 'Tab kategori text', 416, 214, 142, 16, 'Kategori Aset', { size: 10, bold: true, color: '#FFFFFF', align: 'center' });
  button(f, 'Kat add', 1198, 204, 214, 36, '+ Tambah Kategori', { size: 10 });

  const cols = [
    { label: 'KODE & NAMA KATEGORI', x: 300, w: 260 },
    { label: 'DESKRIPSI KLASIFIKASI', x: 580, w: 380 },
    { label: 'TOTAL ASET', x: 980, w: 120, align: 'center' },
    { label: 'MASA SUSUT', x: 1120, w: 120, align: 'center' },
    { label: 'AKSI', x: 1260, w: 130, align: 'center' }
  ];

  const cats = [
    { code: 'ALS-01', name: 'Alat Laboratorium', desc: 'Mikroskop, sentrifus, alat ukur, dan instrumen lab', total: '214', susut: '8 tahun', tone: C.infoBg, fg: C.infoText },
    { code: 'TI-02', name: 'Perangkat TI', desc: 'Laptop, PC desktop, server, dan perangkat jaringan', total: '386', susut: '4 tahun', tone: C.purpleBg, fg: C.purpleText },
    { code: 'MKL-03', name: 'Mekanikal & Kelistrikan', desc: 'AC, genset, pompa, panel listrik, dan instalasi', total: '156', susut: '10 tahun', tone: C.warningBg, fg: C.warningText },
    { code: 'MBR-04', name: 'Meubelair & Perabot', desc: 'Meja, kursi, lemari, partisi, dan perabot ruang', total: '392', susut: '6 tahun', tone: C.successBg, fg: C.successText },
    { code: 'KND-05', name: 'Kendaraan', desc: 'Mobil operasional, sepeda motor, dan golf cart', total: '18', susut: '8 tahun', tone: '#FFF1F2', fg: C.errorText },
    { code: 'ELK-06', name: 'Elektronik & Multimedia', desc: 'Proyektor, sound system, kamera, dan display', total: '82', susut: '5 tahun', tone: '#E0F2FE', fg: '#0369A1' }
  ];

  rect(f, 'Kat table card', 288, 260, 1124, 676, { fill: C.card, stroke: C.line, radius: 14 });
  txt(f, 'Kat table title', 308, 278, 400, 18, 'Daftar Kategori Master', { size: 13, bold: true });
  txt(f, 'Kat table sub', 308, 298, 500, 14, '12 kategori aktif · 1 belum memiliki aset', { size: 9.5, color: C.muted });
  cols.forEach((c) => txt(f, `TH ${c.label}`, c.x, 326, c.w, 14, c.label, {
    size: 9, bold: true, color: C.muted, align: c.align
  }));
  rect(f, 'TH line', 300, 344, 1100, 1, { fill: C.line, radius: 0 });

  cats.forEach((c, i) => {
    const ry = 358 + i * 92;
    rect(f, `Kat code bg ${i}`, 300, ry + 18, 62, 26, { fill: c.tone, radius: 6 });
    txt(f, `Kat code ${i}`, 300, ry + 24, 62, 14, c.code, {
      size: 8.5, bold: true, color: c.fg, align: 'center'
    });
    txt(f, `Kat name ${i}`, 374, ry + 14, 186, 16, c.name, { size: 10.5, bold: true });
    txt(f, `Kat count label ${i}`, 374, ry + 32, 180, 13, `${c.total} aset terdaftar`, { size: 8.5, color: C.muted });
    txt(f, `Kat desc ${i}`, 580, ry + 22, 370, 15, c.desc, { size: 9.5, color: '#475569' });
    txt(f, `Kat total ${i}`, 980, ry + 22, 120, 16, c.total, { size: 11, bold: true, align: 'center' });
    badge(f, `Kat susut ${i}`, 1140, ry + 21, 80, c.susut, '#F1F5F9', '#475569', { h: 20 });
    button(f, `Kat edit ${i}`, 1268, ry + 21, 48, 22, 'Edit', {
      bg: '#FFFFFF', fg: '#334155', border: '#CBD5E1', size: 8, radius: 5
    });
    button(f, `Kat del ${i}`, 1322, ry + 21, 54, 22, 'Hapus', {
      bg: '#FFF1F2', fg: C.errorText, border: '#FECDD3', size: 8, radius: 5
    });
    if (i < cats.length - 1) rect(f, `Divider ${i}`, 300, ry + 90, 1100, 1, { fill: '#F1F5F9', radius: 0 });
  });

  txt(f, 'Kat footer', 300, 912, 600, 14, 'Menampilkan 6 dari 12 kategori master', { size: 9, color: C.faint });
}

// ================================================================ 5. PENGATURAN
function buildPengaturan(x, y) {
  beginBatch('Pengaturan');
  const f = screen('Pengaturan Sistem', 'admin',
    'Pengaturan & Kebijakan Sistem',
    'Identitas institusi, kebijakan peminjaman, dan pemeliharaan database',
    'pengaturan', y, x);

  // card: profil institusi
  rect(f, 'Set profile card', 288, 96, 552, 300, { fill: C.card, stroke: C.line, radius: 14 });
  txt(f, 'Set profile title', 308, 116, 400, 18, 'Profil & Identitas Institusi', { size: 13, bold: true });
  txt(f, 'Set profile sub', 308, 135, 480, 14, 'Tampil di header laporan dan surat izin', { size: 9.5, color: C.muted });

  const field = (label, value, fy, fw) => {
    txt(f, `Lbl ${label}`, 308, fy, fw || 512, 13, label, { size: 8.5, bold: true, color: C.muted });
    rect(f, `Inp ${label}`, 308, fy + 16, fw || 512, 36, {
      fill: '#F8FAFC', radius: 8, stroke: C.line, sw: 1
    });
    txt(f, `Val ${label}`, 320, fy + 26, (fw || 512) - 24, 16, value, { size: 10, color: '#334155' });
  };

  field('NAMA PERGURUAN TINGGI / INSTITUSI', 'Universitas Nusantara Mandiri', 158);
  field('EMAIL LAYANAN SARPRAS', 'sarpras@instansi.ac.id', 224);
  field('TELEPON UNIT SARPRAS', '(021) 555-0187', 290, 250);

  // alamat di sebelah telepon
  txt(f, 'Lbl alamat', 566, 290, 254, 13, 'ALAMAT', { size: 8.5, bold: true, color: C.muted });
  rect(f, 'Inp alamat', 566, 306, 254, 36, { fill: '#F8FAFC', radius: 8, stroke: C.line, sw: 1 });
  txt(f, 'Val alamat', 578, 316, 230, 16, 'Jl. Pendidikan No. 45', { size: 10, color: '#334155' });

  // card: kebijakan
  rect(f, 'Set policy card', 856, 96, 556, 300, { fill: C.card, stroke: C.line, radius: 14 });
  txt(f, 'Set policy title', 876, 116, 400, 18, 'Kebijakan Peminjaman Sarana', { size: 13, bold: true });
  txt(f, 'Set policy sub', 876, 135, 500, 14, 'Berlaku untuk semua pengajuan peminjaman', { size: 9.5, color: C.muted });

  txt(f, 'Lbl durasi', 876, 162, 300, 13, 'MAKSIMAL DURASI PEMINJAMAN (HARI)', { size: 8.5, bold: true, color: C.muted });
  rect(f, 'Inp durasi', 876, 178, 120, 36, { fill: '#F8FAFC', radius: 8, stroke: C.line, sw: 1 });
  txt(f, 'Val durasi', 888, 188, 90, 16, '7', { size: 11, bold: true });
  txt(f, 'Durasi unit', 1006, 188, 160, 16, 'hari kalender', { size: 9.5, color: C.muted });

  const toggle = (name, label, sub, ty, on) => {
    rect(f, `${name} box`, 876, ty, 516, 54, { fill: '#F8FAFC', radius: 10, stroke: '#F1F5F9', sw: 1 });
    txt(f, `${name} label`, 890, ty + 10, 330, 15, label, { size: 9.5, bold: true });
    txt(f, `${name} sub`, 890, ty + 28, 340, 13, sub, { size: 8.5, color: C.muted });
    rect(f, `${name} track`, 1326, ty + 16, 46, 22, {
      fill: on ? C.primary : '#CBD5E1', radius: 11
    });
    add('ellipse', `${name} knob`, f, on ? 1352 : 1330, ty + 19, 16, 16, { fill: '#FFFFFF' });
  };

  toggle('Approval bertingkat', 'Persetujuan Bertingkat (Approval Pimpinan)',
    'Aktif untuk ruangan utama & nilai > Rp 10 Juta', 230, true);
  toggle('Auto otorisasi', 'Otomatis Otorisasi Petugas Sarpras',
    'Peminjaman aset kecil tanpa approval berlapis', 292, false);

  // card: tampilan
  rect(f, 'Set theme card', 288, 412, 1124, 104, { fill: C.card, stroke: C.line, radius: 14 });
  txt(f, 'Set theme title', 308, 430, 500, 18, 'Tampilan Antarmuka', { size: 13, bold: true });
  txt(f, 'Set theme sub', 308, 449, 600, 14, 'Mode gelap mengikuti preferensi perangkat atau pilihan manual', {
    size: 9.5, color: C.muted
  });
  rect(f, 'Theme preview light', 1040, 428, 140, 64, {
    fill: '#FFFFFF', radius: 10, stroke: C.primary, sw: 2
  });
  txt(f, 'Theme preview light text', 1040, 449, 140, 16, 'Mode Terang', {
    size: 9.5, bold: true, color: C.primary, align: 'center'
  });
  rect(f, 'Theme preview dark', 1192, 428, 140, 64, { fill: '#0F172A', radius: 10, stroke: C.line, sw: 1 });
  txt(f, 'Theme preview dark text', 1192, 449, 140, 16, 'Mode Gelap', {
    size: 9.5, bold: true, color: '#E2E8F0', align: 'center'
  });

  // card: database
  rect(f, 'Set db card', 288, 532, 552, 200, { fill: C.card, stroke: C.line, radius: 14 });
  icon(f, 'Set db icon', VP.database, 308, 552, 20, C.primary, 1.8);
  txt(f, 'Set db title', 336, 551, 300, 18, 'Manajemen Database Backend', { size: 13, bold: true });
  txt(f, 'Set db sub', 308, 578, 500, 14, 'SQLite file-based · WAL mode · auto backup harian', {
    size: 9.5, color: C.muted
  });
  rect(f, 'Set db path', 308, 600, 512, 34, { fill: '#F8FAFC', radius: 8, stroke: C.line, sw: 1 });
  txt(f, 'Set db path text', 320, 609, 400, 16, 'data/simas.db', { size: 10, color: '#334155' });
  badge(f, 'Set db size', 726, 607, 80, '2.4 MB', C.successBg, C.successText, { h: 20, size: 8.5 });
  button(f, 'Set db backup', 308, 650, 200, 36, 'Download Backup (JSON)', {
    bg: '#FFFFFF', fg: '#334155', border: '#CBD5E1', size: 9
  });
  button(f, 'Set db reset', 518, 650, 190, 36, 'Reset Database Pabrik', {
    bg: '#FFF1F2', fg: C.errorText, border: '#FECDD3', size: 9
  });
  txt(f, 'Set db warn', 308, 696, 512, 14, 'Reset akan menghapus seluruh data transaksi. Backup dulu sebelum reset.', {
    size: 8.5, color: C.warningText
  });

  // card: audit log
  const logs = [
    { time: '10:42', user: 'Bambang Irawan', act: 'ACC pendaftaran akun Ahmad Fauzi', mod: 'Pengguna' },
    { time: '09:18', user: 'Siti Nurhaliza', act: 'Mutasi Proyektor EB-X500 ke Gd. B', mod: 'Mutasi' },
    { time: '08:05', user: 'Sistem', act: 'Backup harian data/simas.db berhasil', mod: 'Database' }
  ];
  rect(f, 'Set log card', 856, 532, 556, 200, { fill: C.card, stroke: C.line, radius: 14 });
  txt(f, 'Set log title', 876, 551, 300, 18, 'Aktivitas & Audit Log Terbaru', { size: 13, bold: true });
  logs.forEach((l, i) => {
    const ly = 582 + i * 42;
    txt(f, `Log time ${i}`, 876, ly, 44, 14, l.time, { size: 8.5, bold: true, color: C.muted });
    txt(f, `Log act ${i}`, 924, ly, 340, 14, l.act, { size: 9, color: '#334155' });
    txt(f, `Log user ${i}`, 876, ly + 15, 300, 13, `${l.user} · ${l.mod}`, { size: 8, color: C.faint });
    if (i < logs.length - 1) rect(f, `Log line ${i}`, 876, ly + 32, 516, 1, { fill: '#F1F5F9', radius: 0 });
  });

  button(f, 'Set save', 1212, 756, 200, 44, 'Simpan Perubahan', { size: 11 });
  txt(f, 'Set save hint', 288, 770, 500, 16, 'Perubahan langsung berlaku untuk semua pengguna setelah disimpan.', {
    size: 9, color: C.faint
  });
}

// ================================================================ 6. ANTREAN
function buildAntrean(x, y) {
  beginBatch('Antrean');
  const f = screen('Antrean Persetujuan', 'pimpinan',
    'Antrean Persetujuan & Otorisasi',
    'Peminjaman, mutasi, dan penghapusan yang menunggu keputusan',
    'antrean', y, x);

  // tabs
  const tabs = [
    { label: 'Semua Menunggu', w: 146, on: true },
    { label: 'Peminjaman Aset & Ruang', w: 178 },
    { label: 'Mutasi & Alih Lokasi', w: 160 },
    { label: 'Penghapusan / Disposal', w: 172 },
    { label: 'Riwayat', w: 96 }
  ];
  let tx = 288;
  tabs.forEach((t, i) => {
    rect(f, `Tab bg ${i}`, tx, 96, t.w, 36, {
      fill: t.on ? C.primary : '#FFFFFF', radius: 8, stroke: t.on ? null : C.line, sw: 1
    });
    txt(f, `Tab text ${i}`, tx, 106, t.w, 16, t.label, {
      size: 9.5, bold: true, color: t.on ? '#FFFFFF' : C.muted, align: 'center'
    });
    tx += t.w + 8;
  });
  button(f, 'Antrean rekap', 1202, 96, 210, 36, 'Unduh Rekap', {
    bg: '#FFFFFF', fg: '#334155', border: '#CBD5E1', size: 9.5
  });

  // queue list
  const items = [
    { title: 'Peminjaman Ruang Rapat Utama', who: 'Ahmad Fauzi · Peminjam', due: 'Tenggat hari ini · 14.00', tag: 'Mendesak', bg: C.errorBg, fg: C.errorText, on: true },
    { title: 'Mutasi Proyektor ke Gd. B', who: 'Siti Nurhaliza · Petugas', due: 'Tenggat besok · 10.00', tag: 'Prioritas', bg: C.warningBg, fg: C.warningText },
    { title: 'Disposal 12 Kursi Rusak', who: 'Dewi Lestari · Petugas', due: 'Tenggat 2 hari · 16.00', tag: 'Menunggu', bg: C.infoBg, fg: C.infoText },
    { title: 'Peminjaman Lab TI 2 Hari', who: 'Rizky Hidayat · Peminjam', due: 'Tenggat 3 hari · 09.00', tag: 'Normal', bg: '#F1F5F9', fg: '#475569' }
  ];

  rect(f, 'Queue card', 288, 148, 470, 560, { fill: C.card, stroke: C.line, radius: 14 });
  txt(f, 'Queue title', 308, 168, 300, 18, 'Menunggu Keputusan', { size: 13, bold: true });
  txt(f, 'Queue sub', 308, 187, 400, 14, 'Menampilkan 4 dari 8 antrean aktif', { size: 9.5, color: C.muted });

  items.forEach((it, i) => {
    const iy = 214 + i * 116;
    rect(f, `Q item ${i}`, 300, iy, 446, 104, {
      fill: it.on ? C.primarySoft : '#FFFFFF', radius: 10,
      stroke: it.on ? C.primaryLine : '#F1F5F9', sw: it.on ? 2 : 1
    });
    if (it.on) rect(f, 'Q active bar', 300, iy + 12, 4, 80, { fill: C.primary, radius: 2 });
    txt(f, `Q title ${i}`, 318, iy + 14, 300, 16, it.title, { size: 11, bold: true });
    txt(f, `Q who ${i}`, 318, iy + 33, 280, 14, it.who, { size: 9, color: C.muted });
    badge(f, `Q tag ${i}`, 640, iy + 13, 86, it.tag, it.bg, it.fg, { h: 20, size: 8.5 });
    rect(f, 'Q sep', 300, iy + 54, 446, 1, { fill: it.on ? '#DBEAFE' : '#F1F5F9', radius: 0 });
    icon(f, `Q clock ${i}`, VP.clock, 318, iy + 70, 14, C.faint, 1.8);
    txt(f, `Q due ${i}`, 338, iy + 69, 240, 14, it.due, { size: 8.5, color: C.muted });
    txt(f, `Q detail ${i}`, 618, iy + 66, 110, 14, 'Lihat detail', {
      size: 8.5, bold: true, color: C.primary, align: 'center'
    });
  });

  // detail card
  rect(f, 'Detail card', 778, 148, 634, 560, { fill: C.card, stroke: C.line, radius: 14 });
  badge(f, 'Detail tag', 798, 168, 86, 'Mendesak', C.errorBg, C.errorText, { h: 22, size: 8.5 });
  txt(f, 'Detail title', 798, 200, 460, 22, 'Peminjaman Ruang Rapat Utama', { size: 15, bold: true });
  txt(f, 'Detail sub', 798, 226, 460, 16, 'Ahmad Fauzi · ahmad.fauzi@instansi.ac.id · Peminjam', {
    size: 9.5, color: C.muted
  });
  rect(f, 'Detail divider', 798, 252, 594, 1, { fill: C.line, radius: 0 });

  const info = [
    { l: 'TANGGAL PELAKSANAAN', v: 'Sabtu, 29 Maret 2025' },
    { l: 'DURASI OPERASIONAL', v: '08.00 – 16.00 WIB' },
    { l: 'STATUS BENTROK RUANG', v: 'Jadwal Bersih', ok: true },
    { l: 'VERIFIKASI SARPRAS', v: 'Terverifikasi di database', ok: true }
  ];
  info.forEach((inf, i) => {
    const col = i % 2;
    const rowI = Math.floor(i / 2);
    const ix = 798 + col * 302;
    const iy = 268 + rowI * 62;
    rect(f, `Info box ${i}`, ix, iy, 292, 52, { fill: '#F8FAFC', radius: 8, stroke: '#F1F5F9', sw: 1 });
    txt(f, `Info label ${i}`, ix + 12, iy + 10, 260, 12, inf.l, { size: 7.5, bold: true, color: C.faint });
    txt(f, `Info value ${i}`, ix + 12, iy + 28, 260, 16, inf.v, {
      size: 10, bold: true, color: inf.ok ? C.successText : C.ink
    });
  });

  txt(f, 'Note label', 798, 400, 300, 13, 'CATATAN PERSETUJUAN / KETENTUAN TAMBAHAN', {
    size: 7.5, bold: true, color: C.faint
  });
  rect(f, 'Note box', 798, 416, 594, 76, { fill: '#FFFFFF', radius: 8, stroke: C.line, sw: 1 });
  txt(f, 'Note hint', 812, 428, 560, 14, 'Tercetak otomatis pada Surat Izin Penggunaan...', {
    size: 9, color: C.faint
  });

  button(f, 'Detail reject', 798, 508, 110, 40, 'Tolak', {
    bg: '#FFF1F2', fg: C.errorText, border: '#FECDD3', size: 9.5
  });
  button(f, 'Detail revise', 918, 508, 126, 40, 'Minta Revisi', {
    bg: '#FFFFFF', fg: '#334155', border: '#CBD5E1', size: 9.5
  });
  button(f, 'Detail approve', 1054, 508, 338, 40, 'Setujui & Terbitkan Izin', {
    bg: '#16A34A', size: 10
  });

  txt(f, 'Attach label', 798, 576, 400, 13, 'LAMPIRAN & RIWAYAT', {
    size: 7.5, bold: true, color: C.faint
  });
  rect(f, 'Attach 1', 798, 594, 176, 34, { fill: '#FFFFFF', radius: 8, stroke: C.line, sw: 1 });
  icon(f, 'Attach 1 icon', VP.document, 808, 604, 14, C.errorText, 1.8);
  txt(f, 'Attach 1 text', 828, 605, 138, 15, 'Surat Permohonan.pdf', { size: 8.5, color: '#334155' });
  rect(f, 'Attach 2', 984, 594, 150, 34, { fill: '#FFFFFF', radius: 8, stroke: C.line, sw: 1 });
  icon(f, 'Attach 2 icon', VP.document, 994, 604, 14, C.errorText, 1.8);
  txt(f, 'Attach 2 text', 1014, 605, 112, 15, 'Rundown Acara.pdf', { size: 8.5, color: '#334155' });
  txt(f, 'Attach all', 1150, 605, 242, 15, 'Lihat semua lampiran  →', {
    size: 8.5, bold: true, color: C.primary, align: 'center'
  });

  txt(f, 'Detail footer', 798, 648, 594, 14,
    'Keputusan tercatat di audit log dan dikirim ke pemohon via email.', { size: 8.5, color: C.faint });

  button(f, 'Riwayat btn', 288, 724, 180, 40, 'Riwayat Lengkap', {
    bg: '#FFFFFF', fg: '#334155', border: '#CBD5E1', size: 9.5
  });
  txt(f, 'Riwayat hint', 480, 736, 600, 14, '8 antrean aktif · 2 mendesak · rata-rata waktu keputusan 1.4 hari', {
    size: 9, color: C.faint
  });

  const summary = [
    { label: 'RATA-RATA WAKTU KEPUTUSAN', value: '1.4 hari', sub: '7 hari terakhir', badge: '-0.3 hari', bg: C.successBg, fg: C.successText },
    { label: 'ANTREAN SELESAI BULAN INI', value: '46', sub: 'Dari 54 pengajuan', badge: '85%', bg: C.infoBg, fg: C.infoText },
    { label: 'DITOLAK / MINTA REVISI', value: '8', sub: 'Perlu tindak lanjut pemohon', badge: '15%', bg: C.warningBg, fg: C.warningText }
  ];
  summary.forEach((s, i) => {
    const sx = 288 + i * 380;
    rect(f, `Sum card ${i}`, sx, 780, 356, 84, { fill: C.card, stroke: C.line, radius: 14 });
    txt(f, `Sum label ${i}`, sx + 18, 794, 250, 12, s.label, { size: 8, bold: true, color: C.muted });
    txt(f, `Sum value ${i}`, sx + 18, 810, 200, 26, s.value, { size: 19, bold: true });
    txt(f, `Sum sub ${i}`, sx + 18, 842, 220, 14, s.sub, { size: 8.5, color: C.faint });
    rect(f, `Sum badge ${i}`, sx + 268, 812, 70, 18, { fill: s.bg, radius: 5 });
    txt(f, `Sum badge text ${i}`, sx + 268, 815, 70, 12, s.badge, {
      size: 8, bold: true, color: s.fg, align: 'center'
    });
  });
}

// ---------------------------------------------------------------- run
const Y4 = 3300;
const Y5 = 4400;

buildPengguna(0, Y4);
buildPegawai(1540, Y4);
buildMutasi(3080, Y4);
buildKategori(4620, Y4);
buildPengaturan(0, Y5);
buildAntrean(1540, Y5);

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
const scratch = path.join(__dirname, 'scratch_simas_missing_6.json');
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
      try {
        reply = JSON.parse(buf.slice(0, i));
      } catch (e) {
        reply = { ok: false, error: `bad reply: ${e.message}` };
      }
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
    if (reply.ok) {
      console.log('OK');
    } else {
      console.log(`GAGAL: ${reply.error}`);
      break;
    }
  }
  console.log('Selesai.');
})();
