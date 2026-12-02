import {
  formatIDR,
  formatDateID,
  formatDateTimeID,
  isFollowUpOverdue,
  isFollowUpToday,
  escapeHtml,
  computeDashboardMetrics,
  REFERENCE_TODAY,
} from './crm-utils.js';
import { STAFF_MEMBERS } from './crm-data.js';
import { renderBadge, renderPagination, renderEmptyState } from './crm-views-primary.js';

export function renderActivitiesView(state, ui) {
  const f = ui.actFilter;
  const filtered = [...state.activities]
    .filter((a) => {
      const q = f.search.trim().toLowerCase();
      if (
        q &&
        !(
          a.subject.toLowerCase().includes(q) ||
          a.relatedName.toLowerCase().includes(q) ||
          a.description.toLowerCase().includes(q)
        )
      ) {
        return false;
      }
      if (f.type && a.type !== f.type) return false;
      if (f.customerId && a.customerId !== f.customerId) return false;
      if (f.leadId && a.leadId !== f.leadId) return false;
      if (f.opportunityId && a.opportunityId !== f.opportunityId) return false;
      const d = a.activityDate.split('T')[0];
      if (f.dateFrom && d < f.dateFrom) return false;
      if (f.dateTo && d > f.dateTo) return false;
      return true;
    })
    .sort((a, b) => b.activityDate.localeCompare(a.activityDate));

  const pageSize = 7;
  const totalPages = Math.max(1, Math.ceil(filtered.length / pageSize));
  const page = Math.min(Math.max(1, f.page), totalPages);
  const rows = filtered.slice((page - 1) * pageSize, page * pageSize);

  const types = [
    'Panggilan Telepon',
    'WhatsApp',
    'Email',
    'Rapat',
    'Konsultasi',
    'Kunjungan Kantor',
    'Lainnya',
  ];

  return `
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
      <div>
        <h1 class="sn-page-title">Aktivitas</h1>
        <p class="sn-page-subtitle">Riwayat komunikasi dan interaksi pelanggan, prospek, serta transaksi akta.</p>
      </div>
      <div>
        <button type="button" class="btn btn-primary" data-action="open-activity-modal">
          <i class="ti ti-plus me-1"></i> Tambah Aktivitas
        </button>
      </div>
    </div>

    <div class="card mb-3">
      <div class="card-body py-3">
        <div class="row g-2 mb-2">
          <div class="col-12 col-lg-4">
            <div class="input-icon">
              <span class="input-icon-addon"><i class="ti ti-search"></i></span>
              <input type="search" class="form-control" placeholder="Cari subjek, klien, atau deskripsi..." aria-label="Cari aktivitas" data-filter-model="actFilter.search" value="${escapeHtml(f.search)}" />
            </div>
          </div>
          <div class="col-6 col-md-4 col-lg-2">
            <select class="form-select" aria-label="Filter jenis aktivitas" data-filter-model="actFilter.type">
              <option value="">Semua Jenis</option>
              ${types.map((t) => `<option value="${t}" ${f.type === t ? 'selected' : ''}>${t}</option>`).join('')}
            </select>
          </div>
          <div class="col-6 col-md-4 col-lg-3">
            <select class="form-select" aria-label="Filter pelanggan" data-filter-model="actFilter.customerId">
              <option value="">Semua Pelanggan</option>
              ${state.customers.map((c) => `<option value="${escapeHtml(c.id)}" ${f.customerId === c.id ? 'selected' : ''}>${escapeHtml(c.name)}</option>`).join('')}
            </select>
          </div>
          <div class="col-12 col-md-4 col-lg-3">
            <select class="form-select" aria-label="Filter prospek" data-filter-model="actFilter.leadId">
              <option value="">Semua Prospek</option>
              ${state.leads.map((l) => `<option value="${escapeHtml(l.id)}" ${f.leadId === l.id ? 'selected' : ''}>${escapeHtml(l.name)}</option>`).join('')}
            </select>
          </div>
        </div>
        <div class="row g-2 align-items-center">
          <div class="col-12 col-lg-5">
            <select class="form-select form-select-sm" aria-label="Filter peluang" data-filter-model="actFilter.opportunityId">
              <option value="">Semua Peluang</option>
              ${state.opportunities.map((o) => `<option value="${escapeHtml(o.id)}" ${f.opportunityId === o.id ? 'selected' : ''}>${escapeHtml(o.code)} — ${escapeHtml(o.title)}</option>`).join('')}
            </select>
          </div>
          <div class="col-auto">
            <label for="actFrom" class="col-form-label small text-secondary">Dari:</label>
          </div>
          <div class="col-auto">
            <input id="actFrom" type="date" class="form-control form-control-sm" data-filter-model="actFilter.dateFrom" value="${escapeHtml(f.dateFrom)}" />
          </div>
          <div class="col-auto">
            <label for="actTo" class="col-form-label small text-secondary">Sampai:</label>
          </div>
          <div class="col-auto">
            <input id="actTo" type="date" class="form-control form-control-sm" data-filter-model="actFilter.dateTo" value="${escapeHtml(f.dateTo)}" />
          </div>
          <div class="col-auto ms-auto">
            <button type="button" class="btn btn-outline-secondary btn-sm" data-action="reset-activity-filters">Reset Filter</button>
          </div>
        </div>
      </div>
    </div>

    <div class="card">
      ${
        rows.length === 0
          ? renderEmptyState('ti-message-dots', 'Belum ada aktivitas sesuai filter', 'Catat komunikasi atau ubah filter pencarian.')
          : `
        <div class="table-responsive">
          <table class="table sn-table">
            <thead>
              <tr>
                <th>Tanggal Aktivitas</th><th>Subjek</th><th>Pelanggan / Prospek</th>
                <th>Jenis Aktivitas</th><th>Deskripsi</th><th>Hasil</th><th>Dibuat Oleh</th><th class="text-end">Aksi</th>
              </tr>
            </thead>
            <tbody>
              ${rows
                .map(
                  (a) => `
                <tr>
                  <td class="font-mono-code small text-secondary text-nowrap">${formatDateTimeID(a.activityDate)}</td>
                  <td class="fw-medium">${escapeHtml(a.subject)}</td>
                  <td>
                    ${
                      a.customerId
                        ? `<button type="button" class="btn btn-link p-0 text-start fw-semibold text-decoration-none" style="color: #19365B;" data-nav="customer-detail" data-id="${escapeHtml(a.customerId)}">${escapeHtml(a.relatedName)}</button>`
                        : a.leadId
                          ? `<button type="button" class="btn btn-link p-0 text-start fw-semibold text-decoration-none" style="color: #19365B;" data-nav="lead-detail" data-id="${escapeHtml(a.leadId)}">${escapeHtml(a.relatedName)}</button>`
                          : escapeHtml(a.relatedName)
                    }
                  </td>
                  <td>${renderBadge(a.type, 'sn-badge-primary')}</td>
                  <td><div class="text-secondary small" style="max-width: 240px;">${escapeHtml(a.description)}</div></td>
                  <td><div class="small" style="max-width: 200px;">${escapeHtml(a.outcome || '—')}</div></td>
                  <td class="small">${escapeHtml(a.createdBy)}</td>
                  <td class="text-end text-nowrap">
                    ${
                      a.customerId
                        ? `<button type="button" class="btn btn-sm btn-outline-secondary" data-nav="customer-detail" data-id="${escapeHtml(a.customerId)}">Lihat Klien</button>`
                        : a.leadId
                          ? `<button type="button" class="btn btn-sm btn-outline-secondary" data-nav="lead-detail" data-id="${escapeHtml(a.leadId)}">Lihat Prospek</button>`
                          : ''
                    }
                  </td>
                </tr>
              `
                )
                .join('')}
            </tbody>
          </table>
        </div>
        ${renderPagination(filtered.length, page, pageSize, 'actFilter.page')}
      `
      }
    </div>
  `;
}

export function renderFollowUpsView(state, ui) {
  const f = ui.fuFilter;
  const filtered = [...state.followUps]
    .filter((fu) => {
      const q = f.search.trim().toLowerCase();
      if (q && !(fu.subject.toLowerCase().includes(q) || fu.relatedName.toLowerCase().includes(q))) {
        return false;
      }
      if (f.status === 'Terlambat') {
        if (!isFollowUpOverdue(fu)) return false;
      } else if (f.status && fu.status !== f.status) {
        return false;
      }
      if (f.priority && fu.priority !== f.priority) return false;
      if (f.assignedTo && fu.assignedTo !== f.assignedTo) return false;
      return true;
    })
    .sort((a, b) => a.scheduledDate.localeCompare(b.scheduledDate));

  const overdueCount = state.followUps.filter((fu) => isFollowUpOverdue(fu)).length;
  const todayCount = state.followUps.filter((fu) => isFollowUpToday(fu)).length;
  const upcomingCount = state.followUps.filter(
    (fu) => fu.status !== 'Selesai' && !isFollowUpOverdue(fu) && !isFollowUpToday(fu)
  ).length;
  const doneCount = state.followUps.filter((fu) => fu.status === 'Selesai').length;

  // December 2026 Calendar Grid (Dec 1, 2026 is Tuesday -> index 2 in Sunday=0? Let's use Monday-first: Mon=0, Tue=1)
  const calDays = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];
  const firstDayOffset = 1; // Dec 1, 2026 = Tuesday
  const daysInDec = 31;
  let calendarCells = '';
  for (let i = 0; i < firstDayOffset; i += 1) {
    calendarCells += `<div class="sn-cal-cell is-empty"></div>`;
  }
  for (let day = 1; day <= daysInDec; day += 1) {
    const dateIso = `2026-12-${String(day).padStart(2, '0')}`;
    const isToday = dateIso === REFERENCE_TODAY;
    const dayItems = filtered.filter((fu) => fu.scheduledDate.startsWith(dateIso));
    calendarCells += `
      <div class="sn-cal-cell ${isToday ? 'is-today' : ''}">
        <div class="d-flex justify-content-between align-items-center mb-1">
          <span class="font-mono-code small fw-semibold ${isToday ? 'text-primary' : 'text-secondary'}">${day}</span>
          ${isToday ? `<span class="sn-badge sn-badge-primary" style="font-size: 9.5px; padding: 1px 5px;">Hari Ini</span>` : ''}
        </div>
        <div class="d-flex flex-column gap-1">
          ${dayItems
            .map(
              (item) => `
            <div class="p-1 rounded border bg-white" style="font-size: 11px;">
              <div class="fw-semibold text-truncate">${escapeHtml(item.subject)}</div>
              <div class="text-secondary text-truncate">${escapeHtml(item.relatedName)}</div>
            </div>
          `
            )
            .join('')}
        </div>
      </div>
    `;
  }

  return `
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
      <div>
        <h1 class="sn-page-title">Tindak Lanjut</h1>
        <p class="sn-page-subtitle">Pantau jadwal follow up pelanggan, prioritas harian, dan pengingat terlambat.</p>
      </div>
      <div class="d-flex flex-wrap align-items-center gap-2">
        <div class="sn-segmented" role="group" aria-label="Mode tampilan tindak lanjut">
          <button type="button" class="btn-seg ${ui.fuViewMode === 'list' ? 'active' : ''}" data-action="set-fu-view" data-mode="list">
            <i class="ti ti-list me-1"></i> Tampilan Daftar
          </button>
          <button type="button" class="btn-seg ${ui.fuViewMode === 'calendar' ? 'active' : ''}" data-action="set-fu-view" data-mode="calendar">
            <i class="ti ti-calendar me-1"></i> Tampilan Kalender
          </button>
        </div>
        <button type="button" class="btn btn-primary" data-action="open-followup-modal">
          <i class="ti ti-plus me-1"></i> Tambah Tindak Lanjut
        </button>
      </div>
    </div>

    <div class="row row-cols-2 row-cols-lg-4 g-3 mb-3">
      <div class="col"><div class="card"><div class="card-body py-2.5 px-3"><div class="text-secondary small">Terlambat</div><div class="fw-bold fs-3 tabular-nums text-danger mt-1">${overdueCount}</div></div></div></div>
      <div class="col"><div class="card"><div class="card-body py-2.5 px-3"><div class="text-secondary small">Hari Ini (01 Des)</div><div class="fw-bold fs-3 tabular-nums text-warning mt-1">${todayCount}</div></div></div></div>
      <div class="col"><div class="card"><div class="card-body py-2.5 px-3"><div class="text-secondary small">Mendatang</div><div class="fw-bold fs-3 tabular-nums text-primary mt-1">${upcomingCount}</div></div></div></div>
      <div class="col"><div class="card"><div class="card-body py-2.5 px-3"><div class="text-secondary small">Selesai</div><div class="fw-bold fs-3 tabular-nums text-success mt-1">${doneCount}</div></div></div></div>
    </div>

    <div class="card mb-3">
      <div class="card-body py-3">
        <div class="row g-2">
          <div class="col-12 col-lg-5">
            <div class="input-icon">
              <span class="input-icon-addon"><i class="ti ti-search"></i></span>
              <input type="search" class="form-control" placeholder="Cari subjek atau nama klien..." aria-label="Cari tindak lanjut" data-filter-model="fuFilter.search" value="${escapeHtml(f.search)}" />
            </div>
          </div>
          <div class="col-6 col-md-4 col-lg-2">
            <select class="form-select" aria-label="Filter status tindak lanjut" data-filter-model="fuFilter.status">
              <option value="">Semua Status</option>
              ${['Terlambat', 'Tertunda', 'Selesai'].map((s) => `<option value="${s}" ${f.status === s ? 'selected' : ''}>${s}</option>`).join('')}
            </select>
          </div>
          <div class="col-6 col-md-4 col-lg-2">
            <select class="form-select" aria-label="Filter prioritas" data-filter-model="fuFilter.priority">
              <option value="">Semua Prioritas</option>
              ${['Tinggi', 'Sedang', 'Rendah'].map((p) => `<option value="${p}" ${f.priority === p ? 'selected' : ''}>${p}</option>`).join('')}
            </select>
          </div>
          <div class="col-12 col-md-4 col-lg-3">
            <select class="form-select" aria-label="Filter penanggung jawab" data-filter-model="fuFilter.assignedTo">
              <option value="">Semua PIC</option>
              ${STAFF_MEMBERS.map((m) => `<option value="${escapeHtml(m)}" ${f.assignedTo === m ? 'selected' : ''}>${escapeHtml(m)}</option>`).join('')}
            </select>
          </div>
        </div>
      </div>
    </div>

    ${
      ui.fuViewMode === 'calendar'
        ? `
      <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h2 class="card-title">Kalender Tindak Lanjut — Desember 2026</h2>
          <span class="text-secondary small">Tanggal acuan: 01 Desember 2026</span>
        </div>
        <div class="card-body p-0">
          <div class="sn-cal-grid">
            ${calDays.map((d) => `<div class="sn-cal-head">${d}</div>`).join('')}
            ${calendarCells}
          </div>
        </div>
      </div>
    `
        : `
      <div class="card">
        ${
          filtered.length === 0
            ? renderEmptyState('ti-calendar-check', 'Tidak ada jadwal tindak lanjut', 'Tambahkan jadwal baru atau ubah filter.')
            : `
          <div class="table-responsive">
            <table class="table sn-table">
              <thead>
                <tr>
                  <th>Subjek Tindak Lanjut</th><th>Pelanggan / Prospek</th><th>Jadwal Waktu</th>
                  <th>Prioritas</th><th>Status</th><th>Penanggung Jawab</th><th class="text-end">Aksi</th>
                </tr>
              </thead>
              <tbody>
                ${filtered
                  .map((fu) => {
                    const overdue = isFollowUpOverdue(fu);
                    return `
                      <tr class="${overdue ? 'sn-row-overdue' : ''}">
                        <td>
                          <div class="fw-medium">${escapeHtml(fu.subject)}</div>
                          <div class="text-secondary small">${escapeHtml(fu.notes || '')}</div>
                        </td>
                        <td class="fw-medium">${escapeHtml(fu.relatedName)}</td>
                        <td class="font-mono-code small text-nowrap">${formatDateTimeID(fu.scheduledDate)}</td>
                        <td>${renderBadge(fu.priority)}</td>
                        <td>${renderBadge(overdue ? 'Terlambat' : fu.status)}</td>
                        <td class="small">${escapeHtml(fu.assignedTo)}</td>
                        <td class="text-end text-nowrap">
                          ${
                            fu.status !== 'Selesai'
                              ? `
                            <button type="button" class="btn btn-sm btn-outline-success" data-action="complete-followup" data-id="${escapeHtml(fu.id)}">Selesaikan</button>
                            <button type="button" class="btn btn-sm btn-outline-secondary ms-1" data-action="open-reschedule-modal" data-id="${escapeHtml(fu.id)}">Jadwal Ulang</button>
                          `
                              : `<span class="text-secondary small">Tuntas</span>`
                          }
                        </td>
                      </tr>
                    `;
                  })
                  .join('')}
              </tbody>
            </table>
          </div>
        `
        }
      </div>
    `
    }
  `;
}

export function renderComplaintsView(state, ui) {
  const f = ui.cmpFilter;
  const filtered = state.complaints.filter((c) => {
    const q = f.search.trim().toLowerCase();
    if (
      q &&
      !(
        c.code.toLowerCase().includes(q) ||
        c.subject.toLowerCase().includes(q) ||
        c.customerName.toLowerCase().includes(q)
      )
    ) {
      return false;
    }
    if (f.category && c.category !== f.category) return false;
    if (f.priority && c.priority !== f.priority) return false;
    if (f.status && c.status !== f.status) return false;
    return true;
  });

  return `
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
      <div>
        <h1 class="sn-page-title">Pengaduan</h1>
        <p class="sn-page-subtitle">Pantau dan selesaikan keluhan pelanggan terkait akta, draf, maupun layanan kantor.</p>
      </div>
      <div>
        <button type="button" class="btn btn-primary" data-action="open-complaint-modal">
          <i class="ti ti-plus me-1"></i> Tambah Pengaduan
        </button>
      </div>
    </div>

    <div class="row row-cols-2 row-cols-lg-4 g-3 mb-3">
      <div class="col"><div class="card"><div class="card-body py-2.5 px-3"><div class="text-secondary small">Pengaduan Terbuka</div><div class="fw-bold fs-3 tabular-nums text-primary mt-1">${state.complaints.filter((c) => c.status === 'Terbuka').length}</div></div></div></div>
      <div class="col"><div class="card"><div class="card-body py-2.5 px-3"><div class="text-secondary small">Dalam Proses</div><div class="fw-bold fs-3 tabular-nums text-warning mt-1">${state.complaints.filter((c) => c.status === 'Dalam Proses').length}</div></div></div></div>
      <div class="col"><div class="card"><div class="card-body py-2.5 px-3"><div class="text-secondary small">Selesai</div><div class="fw-bold fs-3 tabular-nums text-success mt-1">${state.complaints.filter((c) => c.status === 'Selesai').length}</div></div></div></div>
      <div class="col"><div class="card"><div class="card-body py-2.5 px-3"><div class="text-secondary small">Ditutup</div><div class="fw-bold fs-3 tabular-nums text-secondary mt-1">${state.complaints.filter((c) => c.status === 'Ditutup').length}</div></div></div></div>
    </div>

    <div class="card mb-3">
      <div class="card-body py-3">
        <div class="row g-2">
          <div class="col-12 col-lg-5">
            <div class="input-icon">
              <span class="input-icon-addon"><i class="ti ti-search"></i></span>
              <input type="search" class="form-control" placeholder="Cari kode, subjek, atau nama pelanggan..." aria-label="Cari pengaduan" data-filter-model="cmpFilter.search" value="${escapeHtml(f.search)}" />
            </div>
          </div>
          <div class="col-6 col-md-4 col-lg-3">
            <select class="form-select" aria-label="Filter kategori pengaduan" data-filter-model="cmpFilter.category">
              <option value="">Semua Kategori</option>
              ${state.settings.complaintCategories
                .filter((c) => c.active)
                .map((c) => `<option value="${escapeHtml(c.name)}" ${f.category === c.name ? 'selected' : ''}>${escapeHtml(c.name)}</option>`)
                .join('')}
            </select>
          </div>
          <div class="col-6 col-md-4 col-lg-2">
            <select class="form-select" aria-label="Filter prioritas pengaduan" data-filter-model="cmpFilter.priority">
              <option value="">Semua Prioritas</option>
              ${['Tinggi', 'Sedang', 'Rendah'].map((p) => `<option value="${p}" ${f.priority === p ? 'selected' : ''}>${p}</option>`).join('')}
            </select>
          </div>
          <div class="col-12 col-md-4 col-lg-2">
            <select class="form-select" aria-label="Filter status pengaduan" data-filter-model="cmpFilter.status">
              <option value="">Semua Status</option>
              ${['Terbuka', 'Dalam Proses', 'Selesai', 'Ditutup'].map((s) => `<option value="${s}" ${f.status === s ? 'selected' : ''}>${s}</option>`).join('')}
            </select>
          </div>
        </div>
      </div>
    </div>

    <div class="card">
      ${
        filtered.length === 0
          ? renderEmptyState('ti-alert-triangle', 'Tidak ada pengaduan sesuai filter', 'Ubah kriteria pencarian atau catat pengaduan baru.')
          : `
        <div class="table-responsive">
          <table class="table sn-table">
            <thead>
              <tr>
                <th>Kode</th><th>Pelanggan</th><th>Kategori</th><th>Subjek</th>
                <th>Prioritas</th><th>Status</th><th>Penanggung Jawab</th><th>Tanggal</th><th class="text-end">Aksi</th>
              </tr>
            </thead>
            <tbody>
              ${filtered
                .map(
                  (c) => `
                <tr>
                  <td class="font-mono-code small text-secondary">${escapeHtml(c.code)}</td>
                  <td class="fw-medium">${escapeHtml(c.customerName)}</td>
                  <td class="small">${escapeHtml(c.category)}</td>
                  <td><button type="button" class="btn btn-link p-0 text-start fw-semibold text-decoration-none" style="color: #19365B;" data-action="open-complaint-drawer" data-id="${escapeHtml(c.id)}">${escapeHtml(c.subject)}</button></td>
                  <td>${renderBadge(c.priority)}</td>
                  <td>${renderBadge(c.status)}</td>
                  <td class="small">${escapeHtml(c.assignedTo)}</td>
                  <td class="small text-secondary text-nowrap">${formatDateID(c.createdAt)}</td>
                  <td class="text-end">
                    <button type="button" class="btn btn-sm btn-outline-secondary" data-action="open-complaint-drawer" data-id="${escapeHtml(c.id)}">Tinjau Detail</button>
                  </td>
                </tr>
              `
                )
                .join('')}
            </tbody>
          </table>
        </div>
      `
      }
    </div>
  `;
}

export function renderReportsView(state, ui) {
  const m = computeDashboardMetrics(state);
  const wonOpps = state.opportunities.filter((o) => o.status === 'Menang');
  const lostOpps = state.opportunities.filter((o) => o.status === 'Kalah');
  const wonVal = wonOpps.reduce((s, o) => s + (Number(o.estimatedValue) || 0), 0);
  const lostVal = lostOpps.reduce((s, o) => s + (Number(o.estimatedValue) || 0), 0);

  const staffPerf = STAFF_MEMBERS.map((member) => {
    const oppOwned = state.opportunities.filter((o) => o.assignedTo === member);
    const fuDone = state.followUps.filter((f) => f.assignedTo === member && f.status === 'Selesai').length;
    const actCount = state.activities.filter((a) => a.createdBy === member).length;
    return {
      member,
      opps: oppOwned.length,
      value: oppOwned.reduce((s, o) => s + (Number(o.estimatedValue) || 0), 0),
      actCount,
      fuDone,
    };
  });

  const doneFu = state.followUps.filter((f) => f.status === 'Selesai').length;
  const complianceRate = state.followUps.length ? Math.round((doneFu / state.followUps.length) * 100) : 0;

  return `
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
      <div>
        <h1 class="sn-page-title">Laporan CRM</h1>
        <p class="sn-page-subtitle">Ringkasan kinerja komersial, konversi prospek, produktivitas tim, dan kepatuhan tindak lanjut.</p>
      </div>
      <div class="d-flex flex-wrap gap-2 sn-no-print">
        <button type="button" class="btn btn-outline-secondary" data-action="export-report-csv"><i class="ti ti-file-spreadsheet me-1"></i> Ekspor Excel (CSV)</button>
        <button type="button" class="btn btn-primary" data-action="print-report"><i class="ti ti-printer me-1"></i> Cetak / PDF</button>
      </div>
    </div>

    <div class="card mb-3 sn-no-print">
      <div class="card-body py-2.5 d-flex flex-wrap align-items-center gap-3">
        <span class="small fw-semibold text-secondary">Rentang Periode Laporan:</span>
        <input type="date" class="form-control form-control-sm w-auto" aria-label="Tanggal mulai laporan" data-filter-model="reportFilter.dateFrom" value="${escapeHtml(ui.reportFilter.dateFrom)}" />
        <span class="text-secondary small">s/d</span>
        <input type="date" class="form-control form-control-sm w-auto" aria-label="Tanggal akhir laporan" data-filter-model="reportFilter.dateTo" value="${escapeHtml(ui.reportFilter.dateTo)}" />
      </div>
    </div>

    <div class="row g-3">
      <div class="col-12 col-lg-6">
        <div class="card h-100">
          <div class="card-header"><h2 class="card-title">1. Pertumbuhan &amp; Status Pelanggan</h2></div>
          <div class="card-body">
            <div class="row g-2 text-center">
              <div class="col-4"><div class="p-2 border rounded bg-light-subtle"><div class="small text-secondary">Total Pelanggan</div><div class="fw-bold fs-3 tabular-nums mt-1">${m.totalCustomers}</div></div></div>
              <div class="col-4"><div class="p-2 border rounded bg-light-subtle"><div class="small text-secondary">Aktif</div><div class="fw-bold fs-3 tabular-nums text-success mt-1">${m.activeCustomers}</div></div></div>
              <div class="col-4"><div class="p-2 border rounded bg-light-subtle"><div class="small text-secondary">Non-Aktif</div><div class="fw-bold fs-3 tabular-nums text-secondary mt-1">${m.totalCustomers - m.activeCustomers}</div></div></div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-12 col-lg-6">
        <div class="card h-100">
          <div class="card-header"><h2 class="card-title">2. Perbandingan Peluang Menang vs Kalah</h2></div>
          <div class="card-body">
            <div class="row g-2">
              <div class="col-6"><div class="p-3 border rounded bg-light-subtle"><div class="small text-success fw-semibold">Menang (${wonOpps.length})</div><div class="fw-bold fs-4 font-mono-code mt-1">${formatIDR(wonVal)}</div></div></div>
              <div class="col-6"><div class="p-3 border rounded bg-light-subtle"><div class="small text-danger fw-semibold">Kalah (${lostOpps.length})</div><div class="fw-bold fs-4 font-mono-code mt-1">${formatIDR(lostVal)}</div></div></div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-12 col-lg-6">
        <div class="card h-100">
          <div class="card-header"><h2 class="card-title">3. Ringkasan Konversi Prospek</h2></div>
          <div class="table-responsive">
            <table class="table sn-table">
              <thead><tr><th>Tahap</th><th class="text-end">Jumlah</th><th class="text-end">Estimasi Nilai</th></tr></thead>
              <tbody>
                ${m.leadFunnel.map((f) => `<tr><td>${escapeHtml(f.stage)}</td><td class="text-end font-mono-code">${f.count}</td><td class="text-end font-mono-code">${formatIDR(f.value)}</td></tr>`).join('')}
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <div class="col-12 col-lg-6">
        <div class="card h-100">
          <div class="card-header"><h2 class="card-title">4. Pipeline Peluang per Tahap</h2></div>
          <div class="table-responsive">
            <table class="table sn-table">
              <thead><tr><th>Tahap</th><th class="text-end">Terbuka</th><th class="text-end">Nilai Pipeline</th></tr></thead>
              <tbody>
                ${m.opportunityPipeline.map((p) => `<tr><td>${escapeHtml(p.stage)}</td><td class="text-end font-mono-code">${p.count}</td><td class="text-end font-mono-code">${formatIDR(p.value)}</td></tr>`).join('')}
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <div class="col-12 col-lg-6">
        <div class="card h-100">
          <div class="card-header"><h2 class="card-title">5. Distribusi Layanan Notaris &amp; PPAT</h2></div>
          <div class="table-responsive">
            <table class="table sn-table">
              <thead><tr><th>Layanan</th><th class="text-end">Permintaan</th><th class="text-end">Porsi</th></tr></thead>
              <tbody>
                ${m.serviceDistribution.map((s) => `<tr><td>${escapeHtml(s.service)}</td><td class="text-end font-mono-code">${s.count}</td><td class="text-end font-mono-code">${s.percentage}%</td></tr>`).join('')}
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <div class="col-12 col-lg-6">
        <div class="card h-100">
          <div class="card-header"><h2 class="card-title">6. Kinerja Tim Staf Notaris</h2></div>
          <div class="table-responsive">
            <table class="table sn-table">
              <thead><tr><th>Nama Staf</th><th class="text-end">Peluang</th><th class="text-end">Nilai Kelolaan</th><th class="text-end">Aktivitas</th></tr></thead>
              <tbody>
                ${staffPerf.map((sp) => `<tr><td class="fw-medium">${escapeHtml(sp.member)}</td><td class="text-end font-mono-code">${sp.opps}</td><td class="text-end font-mono-code">${formatIDR(sp.value)}</td><td class="text-end font-mono-code">${sp.actCount}</td></tr>`).join('')}
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <div class="col-12 col-lg-6">
        <div class="card h-100">
          <div class="card-header"><h2 class="card-title">7. Ringkasan Penyelesaian Pengaduan</h2></div>
          <div class="card-body d-flex flex-column gap-2 small">
            <div class="d-flex justify-content-between py-1 border-bottom"><span>Total Pengaduan Tercatat</span><strong class="font-mono-code">${state.complaints.length}</strong></div>
            <div class="d-flex justify-content-between py-1 border-bottom"><span>Sedang Ditangani (Terbuka / Proses)</span><strong class="font-mono-code text-warning">${state.complaints.filter((c) => c.status === 'Terbuka' || c.status === 'Dalam Proses').length}</strong></div>
            <div class="d-flex justify-content-between py-1"><span>Tuntas (Selesai / Ditutup)</span><strong class="font-mono-code text-success">${state.complaints.filter((c) => c.status === 'Selesai' || c.status === 'Ditutup').length}</strong></div>
          </div>
        </div>
      </div>

      <div class="col-12 col-lg-6">
        <div class="card h-100">
          <div class="card-header"><h2 class="card-title">8. Kepatuhan Tindak Lanjut</h2></div>
          <div class="card-body d-flex flex-column gap-2 small">
            <div class="d-flex justify-content-between py-1 border-bottom"><span>Total Jadwal Tindak Lanjut</span><strong class="font-mono-code">${state.followUps.length}</strong></div>
            <div class="d-flex justify-content-between py-1 border-bottom"><span>Melewati Tenggat (Terlambat)</span><strong class="font-mono-code text-danger">${m.overdueFollowUps}</strong></div>
            <div class="d-flex justify-content-between py-1"><span>Tingkat Penyelesaian</span><strong class="font-mono-code text-primary">${complianceRate}%</strong></div>
          </div>
        </div>
      </div>
    </div>
  `;
}

export function renderSettingsView(state, ui) {
  const tabs = [
    { key: 'customerCategories', label: 'Kategori Pelanggan', desc: 'Klasifikasi segmen klien kantor Notaris & PPAT.' },
    { key: 'services', label: 'Layanan Notaris & PPAT', desc: 'Daftar jenis akta dan jasa hukum yang ditawarkan.' },
    { key: 'leadSources', label: 'Sumber Prospek', desc: 'Kanal masuk calon pelanggan potensial.' },
    { key: 'leadStatuses', label: 'Status Prospek', desc: 'Tahapan corong kualifikasi prospek.' },
    { key: 'opportunityStages', label: 'Tahapan Peluang', desc: 'Pipeline progres transaksi peluang bisnis.' },
    { key: 'activityTypes', label: 'Jenis Aktivitas', desc: 'Kategori saluran komunikasi dengan klien.' },
    { key: 'followUpPriorities', label: 'Prioritas Tindak Lanjut', desc: 'Tingkat urgensi jadwal follow up.' },
    { key: 'complaintCategories', label: 'Kategori Pengaduan', desc: 'Klasifikasi jenis keluhan layanan pelanggan.' },
    { key: 'notifications', label: 'Preferensi Notifikasi', desc: 'Pengaturan pengingat tindak lanjut dan pengaduan.' },
  ];

  const activeKey = ui.settingsTab || 'customerCategories';
  const activeMeta = tabs.find((t) => t.key === activeKey) || tabs[0];

  let rightPanel = '';
  if (activeKey === 'notifications') {
    const n = state.settings.notifications;
    rightPanel = `
      <div class="card">
        <div class="card-header">
          <div>
            <h2 class="card-title">${escapeHtml(activeMeta.label)}</h2>
            <div class="card-subtitle">${escapeHtml(activeMeta.desc)}</div>
          </div>
        </div>
        <div class="card-body">
          <form id="snNotifSettingsForm" class="d-flex flex-column gap-3" style="max-width: 520px;">
            <div>
              <label for="notifHours" class="form-label small fw-semibold">Pengingat Tindak Lanjut Sebelum Jadwal (Jam)</label>
              <input id="notifHours" name="followUpReminderHours" type="number" min="1" max="168" class="form-control" value="${Number(n.followUpReminderHours)}" />
            </div>
            <div class="form-check form-switch">
              <input class="form-check-input" type="checkbox" id="notifOverdue" name="overdueDigestEnabled" ${n.overdueDigestEnabled ? 'checked' : ''} />
              <label class="form-check-label small" for="notifOverdue">Tampilkan peringatan tindak lanjut terlambat di topbar</label>
            </div>
            <div class="form-check form-switch">
              <input class="form-check-input" type="checkbox" id="notifComplaint" name="complaintEscalationAlert" ${n.complaintEscalationAlert ? 'checked' : ''} />
              <label class="form-check-label small" for="notifComplaint">Notifikasi eskalasi pengaduan prioritas tinggi</label>
            </div>
            <div class="form-check form-switch">
              <input class="form-check-input" type="checkbox" id="notifDaily" name="dailySummaryEmail" ${n.dailySummaryEmail ? 'checked' : ''} />
              <label class="form-check-label small" for="notifDaily">Kirim ringkasan agenda harian ke email administrator</label>
            </div>
            <div class="pt-2">
              <button type="submit" class="btn btn-primary btn-sm">Simpan Preferensi</button>
            </div>
          </form>
        </div>
      </div>
    `;
  } else {
    const items = state.settings[activeKey] || [];
    rightPanel = `
      <div class="card">
        <div class="card-header d-flex align-items-center justify-content-between gap-2">
          <div>
            <h2 class="card-title">${escapeHtml(activeMeta.label)}</h2>
            <div class="card-subtitle">${escapeHtml(activeMeta.desc)}</div>
          </div>
          <button type="button" class="btn btn-primary btn-sm" data-action="open-setting-item-modal" data-group="${escapeHtml(activeKey)}">
            <i class="ti ti-plus me-1"></i> Tambah Item
          </button>
        </div>
        <div class="table-responsive">
          <table class="table sn-table">
            <thead>
              <tr><th>Nama</th><th>Keterangan</th><th>Status</th><th class="text-end">Aksi</th></tr>
            </thead>
            <tbody>
              ${items
                .map(
                  (item) => `
                <tr>
                  <td class="fw-medium">${escapeHtml(item.name)}</td>
                  <td class="text-secondary small">${escapeHtml(item.description || '—')}</td>
                  <td>${renderBadge(item.active ? 'Aktif' : 'Non-Aktif', item.active ? 'sn-badge-success' : 'sn-badge-neutral')}</td>
                  <td class="text-end text-nowrap">
                    <button type="button" class="btn btn-sm btn-outline-secondary px-2 py-1" data-action="edit-setting-item" data-group="${escapeHtml(activeKey)}" data-id="${escapeHtml(item.id)}" aria-label="Ubah ${escapeHtml(item.name)}"><i class="ti ti-pencil"></i></button>
                    <button type="button" class="btn btn-sm btn-outline-danger px-2 py-1 ms-1" data-action="delete-setting-item" data-group="${escapeHtml(activeKey)}" data-id="${escapeHtml(item.id)}" aria-label="Hapus ${escapeHtml(item.name)}"><i class="ti ti-trash"></i></button>
                  </td>
                </tr>
              `
                )
                .join('')}
            </tbody>
          </table>
        </div>
      </div>
    `;
  }

  return `
    <div class="mb-4">
      <h1 class="sn-page-title">Pengaturan CRM</h1>
      <p class="sn-page-subtitle">Kelola daftar master referensi layanan, kategori, status pipeline, dan preferensi notifikasi.</p>
    </div>

    <div class="row g-3">
      <div class="col-12 col-lg-3">
        <div class="card">
          <div class="list-group list-group-flush" role="tablist" aria-label="Navigasi pengaturan">
            ${tabs
              .map(
                (t) => `
              <button
                type="button"
                class="list-group-item list-group-item-action py-2.5 px-3 small fw-medium ${activeKey === t.key ? 'active' : ''}"
                style="${activeKey === t.key ? 'background-color: #19365B; border-color: #19365B;' : ''}"
                data-action="switch-settings-tab"
                data-tab="${escapeHtml(t.key)}"
              >
                ${escapeHtml(t.label)}
              </button>
            `
              )
              .join('')}
          </div>
        </div>
      </div>
      <div class="col-12 col-lg-9">
        ${rightPanel}
      </div>
    </div>
  `;
}
