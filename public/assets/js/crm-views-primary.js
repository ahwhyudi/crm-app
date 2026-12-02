import {
  formatIDR,
  formatCompactIDR,
  formatDateID,
  formatDateTimeID,
  calculateWeightedValue,
  isFollowUpOverdue,
  escapeHtml,
  computeDashboardMetrics,
} from './crm-utils.js';
import { MONTHLY_GROWTH_DATA } from './crm-data.js';

export function statusBadgeClass(value) {
  const map = {
    Aktif: 'sn-badge-success',
    'Tidak Aktif': 'sn-badge-neutral',
    Baru: 'sn-badge-info',
    Dihubungi: 'sn-badge-primary',
    Terkualifikasi: 'sn-badge-primary',
    Proposal: 'sn-badge-warning',
    Negosiasi: 'sn-badge-warning',
    Terkonversi: 'sn-badge-success',
    Hilang: 'sn-badge-danger',
    Kualifikasi: 'sn-badge-info',
    Penutupan: 'sn-badge-primary',
    Terbuka: 'sn-badge-info',
    Menang: 'sn-badge-success',
    Kalah: 'sn-badge-danger',
    Tertunda: 'sn-badge-warning',
    Selesai: 'sn-badge-success',
    Terlambat: 'sn-badge-danger',
    'Dalam Proses': 'sn-badge-warning',
    Ditutup: 'sn-badge-neutral',
    Tinggi: 'sn-badge-danger',
    Sedang: 'sn-badge-warning',
    Rendah: 'sn-badge-neutral',
  };
  return map[value] || 'sn-badge-neutral';
}

export function renderBadge(label, customClass) {
  const cls = customClass || statusBadgeClass(label);
  return `<span class="sn-badge ${cls}">${escapeHtml(label)}</span>`;
}

export function renderPagination(totalItems, currentPage, pageSize, pageActionName) {
  const totalPages = Math.max(1, Math.ceil(totalItems / pageSize));
  const safePage = Math.min(Math.max(1, currentPage), totalPages);
  const startIdx = totalItems === 0 ? 0 : (safePage - 1) * pageSize + 1;
  const endIdx = Math.min(totalItems, safePage * pageSize);

  let pagesHtml = '';
  for (let p = 1; p <= totalPages; p += 1) {
    pagesHtml += `
      <li class="page-item ${p === safePage ? 'active' : ''}">
        <button type="button" class="page-link tabular-nums" data-page-target="${escapeHtml(pageActionName)}" data-page="${p}">${p}</button>
      </li>
    `;
  }

  return `
    <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2 px-3 py-2 border-top bg-light-subtle">
      <div class="text-secondary small tabular-nums">
        Menampilkan <strong>${startIdx}–${endIdx}</strong> dari <strong>${totalItems}</strong> data
      </div>
      <nav aria-label="Paginasi tabel">
        <ul class="pagination pagination-sm mb-0">
          <li class="page-item ${safePage <= 1 ? 'disabled' : ''}">
            <button type="button" class="page-link" data-page-target="${escapeHtml(pageActionName)}" data-page="${safePage - 1}" ${safePage <= 1 ? 'disabled' : ''}>Sebelumnya</button>
          </li>
          ${pagesHtml}
          <li class="page-item ${safePage >= totalPages ? 'disabled' : ''}">
            <button type="button" class="page-link" data-page-target="${escapeHtml(pageActionName)}" data-page="${safePage + 1}" ${safePage >= totalPages ? 'disabled' : ''}>Berikutnya</button>
          </li>
        </ul>
      </nav>
    </div>
  `;
}

export function renderEmptyState(icon, title, desc, actionHtml = '') {
  return `
    <div class="text-center py-5 px-3">
      <div class="d-inline-flex align-items-center justify-content-center rounded bg-light border mb-3" style="width: 44px; height: 44px;">
        <i class="ti ${escapeHtml(icon)} fs-2 text-secondary"></i>
      </div>
      <div class="fw-semibold text-dark">${escapeHtml(title)}</div>
      <div class="text-secondary small mt-1 mx-auto" style="max-width: 380px;">${escapeHtml(desc)}</div>
      ${actionHtml ? `<div class="mt-3">${actionHtml}</div>` : ''}
    </div>
  `;
}

function renderGrowthSvg() {
  const width = 640;
  const height = 220;
  const padLeft = 40;
  const padRight = 18;
  const padTop = 18;
  const padBottom = 32;
  const innerW = width - padLeft - padRight;
  const innerH = height - padTop - padBottom;
  const maxVal = Math.max(...MONTHLY_GROWTH_DATA.map((d) => d.value), 10);

  const getX = (i) => padLeft + (i / (MONTHLY_GROWTH_DATA.length - 1)) * innerW;
  const getY = (v) => padTop + innerH - (v / maxVal) * innerH;

  let gridHtml = '';
  for (let idx = 0; idx <= 4; idx += 1) {
    const val = Math.round((maxVal / 4) * idx);
    const y = getY(val);
    gridHtml += `
      <line x1="${padLeft}" y1="${y.toFixed(1)}" x2="${width - padRight}" y2="${y.toFixed(1)}"
        stroke="#E3E7EC" ${idx === 0 ? '' : 'stroke-dasharray="3 3"'} stroke-width="1" />
      <text x="${padLeft - 8}" y="${(y + 4).toFixed(1)}" text-anchor="end"
        fill="#727C89" font-size="10" font-family="IBM Plex Mono, monospace">${val}</text>
    `;
  }

  const pathD = MONTHLY_GROWTH_DATA.map(
    (d, i) => `${i === 0 ? 'M' : 'L'} ${getX(i).toFixed(1)} ${getY(d.value).toFixed(1)}`
  ).join(' ');
  const areaD = `${pathD} L ${getX(MONTHLY_GROWTH_DATA.length - 1).toFixed(1)} ${(padTop + innerH).toFixed(1)} L ${getX(0).toFixed(1)} ${(padTop + innerH).toFixed(1)} Z`;

  let pointsHtml = '';
  MONTHLY_GROWTH_DATA.forEach((d, i) => {
    const cx = getX(i).toFixed(1);
    const cy = getY(d.value).toFixed(1);
    pointsHtml += `
      <g class="sn-chart-point" data-chart-idx="${i}">
        <circle cx="${cx}" cy="${cy}" r="14" fill="transparent" />
        <circle cx="${cx}" cy="${cy}" r="3.5" fill="#FFFFFF" stroke="#19365B" stroke-width="2" />
        <text x="${cx}" y="${height - 10}" text-anchor="middle" fill="#727C89" font-size="10.5">${escapeHtml(d.shortLabel)}</text>
      </g>
    `;
  });

  return `
    <svg viewBox="0 0 ${width} ${height}" class="w-100 h-auto" role="img" aria-label="Grafik pertumbuhan pelanggan 12 bulan">
      ${gridHtml}
      <path d="${areaD}" fill="#19365B" fill-opacity="0.06" />
      <path d="${pathD}" fill="none" stroke="#19365B" stroke-width="2.2" stroke-linejoin="round" />
      ${pointsHtml}
    </svg>
    <div id="snChartHoverInfo" class="mt-2 px-3 py-2 rounded border bg-light-subtle d-flex align-items-center justify-content-between small">
      <span class="text-secondary">Arahkan kursor pada titik bulan untuk melihat rincian</span>
      <span class="font-mono-code fw-semibold text-primary">Desember 2026: 84 pelanggan (+5 baru)</span>
    </div>
  `;
}

export function renderDashboardView(state) {
  const m = computeDashboardMetrics(state);
  const kpis = [
    {
      label: 'Total Pelanggan',
      value: m.totalCustomers,
      meta: '+5,2% dari bulan lalu',
      icon: 'ti-users',
      iconBg: '#EBF0F7',
      iconColor: '#19365B',
      nav: 'customers',
    },
    {
      label: 'Prospek Baru',
      value: m.newLeads,
      meta: '+2 prospek minggu ini',
      icon: 'ti-user-plus',
      iconBg: '#EBF3FB',
      iconColor: '#3978B8',
      nav: 'leads',
    },
    {
      label: 'Peluang Aktif',
      value: m.activeOpportunitiesCount,
      meta: `Nilai ${formatCompactIDR(m.activeOpportunityValue)}`,
      icon: 'ti-briefcase',
      iconBg: '#EAF5EF',
      iconColor: '#25845B',
      nav: 'opportunities',
    },
    {
      label: 'Tindak Lanjut Hari Ini',
      value: m.followUpsToday,
      meta: 'Jadwal 01 Desember 2026',
      icon: 'ti-calendar-event',
      iconBg: '#FAF3E6',
      iconColor: '#C18A32',
      nav: 'follow-ups',
    },
    {
      label: 'Tindak Lanjut Terlambat',
      value: m.overdueFollowUps,
      meta: 'Perlu tindakan segera',
      icon: 'ti-alert-circle',
      iconBg: '#FBECEC',
      iconColor: '#C65353',
      nav: 'follow-ups',
    },
  ];

  const funnelColors = {
    Baru: '#3978B8',
    Dihubungi: '#52677F',
    Terkualifikasi: '#19365B',
    Proposal: '#C18A32',
    Negosiasi: '#C18A32',
    Terkonversi: '#25845B',
    Hilang: '#C65353',
  };
  const maxFunnel = Math.max(...m.leadFunnel.map((f) => f.count), 1);

  const upcomingFollowUps = [...state.followUps]
    .filter((f) => f.status !== 'Selesai')
    .sort((a, b) => a.scheduledDate.localeCompare(b.scheduledDate))
    .slice(0, 5);

  const recentActivities = [...state.activities]
    .sort((a, b) => b.activityDate.localeCompare(a.activityDate))
    .slice(0, 5);

  const maxSvc = Math.max(...m.serviceDistribution.map((s) => s.count), 1);

  return `
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
      <div>
        <h1 class="sn-page-title">Dashboard CRM</h1>
        <p class="sn-page-subtitle">Ringkasan hubungan pelanggan, prospek, dan peluang bisnis kantor Notaris &amp; PPAT.</p>
      </div>
      <div class="d-flex flex-wrap gap-2">
        <button type="button" class="btn btn-outline-secondary" data-action="open-followup-modal">
          <i class="ti ti-plus me-1"></i> Jadwalkan Tindak Lanjut
        </button>
        <button type="button" class="btn btn-primary" data-action="open-lead-modal">
          <i class="ti ti-plus me-1"></i> Tambah Prospek
        </button>
      </div>
    </div>

    <!-- 5 KPI Cards -->
    <div class="row row-cols-1 row-cols-sm-2 row-cols-xl-5 g-3 mb-4" aria-label="Indikator Kinerja Utama">
      ${kpis
        .map(
          (kpi) => `
        <div class="col">
          <button type="button" class="sn-kpi-card" data-nav="${kpi.nav}">
            <div class="d-flex align-items-center justify-content-between">
              <span class="sn-kpi-label">${escapeHtml(kpi.label)}</span>
              <span class="sn-kpi-icon" style="background-color: ${kpi.iconBg}; color: ${kpi.iconColor};">
                <i class="ti ${kpi.icon}"></i>
              </span>
            </div>
            <div class="sn-kpi-value">${kpi.value}</div>
            <div class="sn-kpi-meta">${escapeHtml(kpi.meta)}</div>
          </button>
        </div>
      `
        )
        .join('')}
    </div>

    <!-- Row 1: Growth Chart + Lead Funnel -->
    <div class="row g-3 mb-4">
      <div class="col-12 col-xl-7">
        <div class="card h-100">
          <div class="card-header d-flex align-items-center justify-content-between">
            <div>
              <h2 class="card-title">Pertumbuhan Pelanggan (12 Bulan Terakhir)</h2>
              <div class="card-subtitle">Akumulasi pertumbuhan pelanggan aktif Jan – Des 2026</div>
            </div>
            <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none fw-medium" data-nav="reports">
              Lihat Laporan <i class="ti ti-arrow-right ms-1"></i>
            </button>
          </div>
          <div class="card-body">
            ${renderGrowthSvg()}
          </div>
        </div>
      </div>

      <div class="col-12 col-xl-5">
        <div class="card h-100">
          <div class="card-header d-flex align-items-center justify-content-between">
            <div>
              <h2 class="card-title">Corong Konversi Prospek</h2>
              <div class="card-subtitle">Distribusi prospek pada 7 tahap penawaran</div>
            </div>
            <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none fw-medium" data-nav="leads">
              Kelola Prospek <i class="ti ti-arrow-right ms-1"></i>
            </button>
          </div>
          <div class="card-body d-flex flex-column gap-3">
            ${m.leadFunnel
              .map((item) => {
                const pct = item.count === 0 ? 0 : Math.max(5, Math.round((item.count / maxFunnel) * 100));
                return `
                  <div>
                    <div class="d-flex align-items-center justify-content-between small mb-1">
                      <span class="fw-medium text-dark">${escapeHtml(item.stage)}</span>
                      <span class="font-mono-code text-secondary">
                        ${item.count} prospek <span class="text-muted">(${formatCompactIDR(item.value)})</span>
                      </span>
                    </div>
                    <div class="sn-bar-track">
                      <div class="sn-bar-fill" style="width: ${pct}%; background-color: ${funnelColors[item.stage] || '#19365B'};"></div>
                    </div>
                  </div>
                `;
              })
              .join('')}
          </div>
        </div>
      </div>
    </div>

    <!-- Row 2: Opportunity Pipeline + Most Requested Services -->
    <div class="row g-3 mb-4">
      <div class="col-12 col-xl-7">
        <div class="card h-100">
          <div class="card-header d-flex align-items-center justify-content-between">
            <div>
              <h2 class="card-title">Pipeline Peluang Bisnis</h2>
              <div class="card-subtitle">Jumlah peluang terbuka dan estimasi nilai transaksi per tahap</div>
            </div>
            <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none fw-medium" data-nav="opportunities">
              Buka Pipeline <i class="ti ti-arrow-right ms-1"></i>
            </button>
          </div>
          <div class="table-responsive">
            <table class="table sn-table">
              <thead>
                <tr>
                  <th>Tahap Pipeline</th>
                  <th class="text-end">Jumlah Peluang</th>
                  <th class="text-end">Estimasi Nilai Bisnis</th>
                </tr>
              </thead>
              <tbody>
                ${m.opportunityPipeline
                  .map(
                    (row) => `
                  <tr>
                    <td class="fw-medium">${escapeHtml(row.stage)}</td>
                    <td class="text-end font-mono-code">${row.count}</td>
                    <td class="text-end font-mono-code fw-medium" style="color: #19365B;">${formatIDR(row.value)}</td>
                  </tr>
                `
                  )
                  .join('')}
              </tbody>
              <tfoot>
                <tr class="bg-light-subtle fw-semibold">
                  <td>Total Pipeline Aktif</td>
                  <td class="text-end font-mono-code">${m.activeOpportunitiesCount}</td>
                  <td class="text-end font-mono-code" style="color: #19365B;">${formatIDR(m.activeOpportunityValue)}</td>
                </tr>
              </tfoot>
            </table>
          </div>
        </div>
      </div>

      <div class="col-12 col-xl-5">
        <div class="card h-100">
          <div class="card-header">
            <div>
              <h2 class="card-title">Layanan Paling Banyak Diminta</h2>
              <div class="card-subtitle">Distribusi permintaan layanan Notaris &amp; PPAT</div>
            </div>
          </div>
          <div class="card-body d-flex flex-column gap-3">
            ${m.serviceDistribution
              .map((s) => {
                const pct = Math.max(5, Math.round((s.count / maxSvc) * 100));
                return `
                  <div>
                    <div class="d-flex align-items-center justify-content-between small mb-1">
                      <span class="fw-medium text-dark text-truncate me-2">${escapeHtml(s.service)}</span>
                      <span class="font-mono-code text-secondary flex-shrink-0">${s.count} permintaan (${s.percentage}%)</span>
                    </div>
                    <div class="sn-bar-track">
                      <div class="sn-bar-fill" style="width: ${pct}%; background-color: #19365B;"></div>
                    </div>
                  </div>
                `;
              })
              .join('')}
          </div>
        </div>
      </div>
    </div>

    <!-- Row 3: Upcoming Follow Ups + Recent Activities -->
    <div class="row g-3">
      <div class="col-12 col-xl-7">
        <div class="card h-100">
          <div class="card-header d-flex align-items-center justify-content-between">
            <div>
              <h2 class="card-title">Tindak Lanjut Mendatang</h2>
              <div class="card-subtitle">Jadwal komunikasi prioritas yang perlu segera diselesaikan</div>
            </div>
            <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none fw-medium" data-nav="follow-ups">
              Lihat Semua <i class="ti ti-arrow-right ms-1"></i>
            </button>
          </div>
          <div class="table-responsive">
            <table class="table sn-table">
              <thead>
                <tr>
                  <th>Pelanggan / Prospek</th>
                  <th>Subjek</th>
                  <th>Waktu</th>
                  <th>Prioritas</th>
                  <th>Status</th>
                </tr>
              </thead>
              <tbody>
                ${upcomingFollowUps
                  .map((fu) => {
                    const overdue = isFollowUpOverdue(fu);
                    return `
                      <tr class="${overdue ? 'sn-row-overdue' : ''}">
                        <td class="fw-medium">${escapeHtml(fu.relatedName)}</td>
                        <td><span class="d-inline-block text-truncate" style="max-width: 220px;">${escapeHtml(fu.subject)}</span></td>
                        <td class="font-mono-code small text-secondary text-nowrap">${formatDateTimeID(fu.scheduledDate)}</td>
                        <td>${renderBadge(fu.priority)}</td>
                        <td>${renderBadge(overdue ? 'Terlambat' : fu.status)}</td>
                      </tr>
                    `;
                  })
                  .join('')}
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <div class="col-12 col-xl-5">
        <div class="card h-100">
          <div class="card-header d-flex align-items-center justify-content-between">
            <div>
              <h2 class="card-title">Aktivitas Terbaru</h2>
              <div class="card-subtitle">Riwayat interaksi komunikasi terkini</div>
            </div>
            <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none fw-medium" data-nav="activities">
              Semua Aktivitas <i class="ti ti-arrow-right ms-1"></i>
            </button>
          </div>
          <div class="list-group list-group-flush">
            ${recentActivities
              .map(
                (act) => `
              <div class="list-group-item px-3 py-2.5">
                <div class="d-flex align-items-center justify-content-between gap-2">
                  <span class="fw-medium text-dark small text-truncate">${escapeHtml(act.relatedName)}</span>
                  ${renderBadge(act.type, 'sn-badge-primary')}
                </div>
                <div class="text-secondary small mt-1">${escapeHtml(act.description)}</div>
                <div class="font-mono-code text-muted mt-1" style="font-size: 11px;">${formatDateTimeID(act.activityDate)}</div>
              </div>
            `
              )
              .join('')}
          </div>
        </div>
      </div>
    </div>
  `;
}

export function renderCustomersListView(state, ui) {
  const f = ui.customerFilter;
  const filtered = state.customers.filter((c) => {
    const q = f.search.trim().toLowerCase();
    if (
      q &&
      !(
        c.name.toLowerCase().includes(q) ||
        c.code.toLowerCase().includes(q) ||
        c.phone.toLowerCase().includes(q) ||
        c.identityNumber.toLowerCase().includes(q)
      )
    ) {
      return false;
    }
    if (f.type && c.type !== f.type) return false;
    if (f.category && c.category !== f.category) return false;
    if (f.status && c.status !== f.status) return false;
    if (f.dateFrom && c.registeredAt < f.dateFrom) return false;
    return true;
  });

  const pageSize = 7;
  const totalPages = Math.max(1, Math.ceil(filtered.length / pageSize));
  const page = Math.min(Math.max(1, f.page), totalPages);
  const rows = filtered.slice((page - 1) * pageSize, page * pageSize);

  return `
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
      <div>
        <h1 class="sn-page-title">Pelanggan</h1>
        <p class="sn-page-subtitle">Kelola seluruh data pelanggan aktif, badan usaha, dan perorangan kantor Notaris &amp; PPAT.</p>
      </div>
      <div class="d-flex flex-wrap gap-2">
        <button type="button" class="btn btn-outline-secondary" data-action="toggle-customer-adv-filter">
          <i class="ti ti-filter me-1"></i> Filter Lanjutan
        </button>
        <button type="button" class="btn btn-outline-secondary" data-action="export-customers">
          <i class="ti ti-download me-1"></i> Ekspor
        </button>
        <button type="button" class="btn btn-primary" data-action="open-customer-modal">
          <i class="ti ti-plus me-1"></i> Tambah Pelanggan
        </button>
      </div>
    </div>

    <div class="card mb-3">
      <div class="card-body py-3">
        <div class="row g-2 align-items-center">
          <div class="col-12 col-lg-5">
            <div class="input-icon">
              <span class="input-icon-addon"><i class="ti ti-search"></i></span>
              <input
                type="search"
                class="form-control"
                placeholder="Cari nama, kode pelanggan, telepon, atau NIK/NPWP..."
                aria-label="Cari pelanggan"
                data-filter-model="customerFilter.search"
                value="${escapeHtml(f.search)}"
              />
            </div>
          </div>
          <div class="col-6 col-md-3 col-lg-2">
            <select class="form-select" aria-label="Filter tipe pelanggan" data-filter-model="customerFilter.type">
              <option value="">Semua Tipe</option>
              ${['Perusahaan', 'Perorangan', 'Lembaga']
                .map((t) => `<option value="${t}" ${f.type === t ? 'selected' : ''}>${t}</option>`)
                .join('')}
            </select>
          </div>
          <div class="col-6 col-md-4 col-lg-3">
            <select class="form-select" aria-label="Filter kategori pelanggan" data-filter-model="customerFilter.category">
              <option value="">Semua Kategori</option>
              ${state.settings.customerCategories
                .filter((c) => c.active)
                .map((c) => `<option value="${escapeHtml(c.name)}" ${f.category === c.name ? 'selected' : ''}>${escapeHtml(c.name)}</option>`)
                .join('')}
            </select>
          </div>
          <div class="col-12 col-md-3 col-lg-2">
            <select class="form-select" aria-label="Filter status pelanggan" data-filter-model="customerFilter.status">
              <option value="">Semua Status</option>
              ${['Aktif', 'Tidak Aktif']
                .map((s) => `<option value="${s}" ${f.status === s ? 'selected' : ''}>${s}</option>`)
                .join('')}
            </select>
          </div>
        </div>

        ${
          ui.showCustomerAdvFilter
            ? `
          <div class="row g-2 align-items-center border-top mt-3 pt-3">
            <div class="col-auto">
              <label for="custDateFrom" class="col-form-label small text-secondary">Tanggal Pendaftaran Mulai:</label>
            </div>
            <div class="col-auto">
              <input id="custDateFrom" type="date" class="form-control form-control-sm" data-filter-model="customerFilter.dateFrom" value="${escapeHtml(f.dateFrom)}" />
            </div>
            <div class="col-auto">
              <button type="button" class="btn btn-link btn-sm text-decoration-none" data-action="reset-customer-filters">Reset semua filter</button>
            </div>
          </div>
        `
            : ''
        }
      </div>
    </div>

    <div class="card">
      ${
        rows.length === 0
          ? renderEmptyState(
              'ti-users',
              'Tidak ada pelanggan ditemukan',
              'Sesuaikan kata kunci pencarian atau tambahkan pelanggan baru.',
              `<button type="button" class="btn btn-primary btn-sm" data-action="open-customer-modal"><i class="ti ti-plus me-1"></i> Tambah Pelanggan</button>`
            )
          : `
        <div class="table-responsive">
          <table class="table sn-table">
            <thead>
              <tr>
                <th>Kode Pelanggan</th>
                <th>Nama Pelanggan</th>
                <th>Tipe</th>
                <th>Kontak Utama</th>
                <th>Nomor Telepon</th>
                <th>Kategori</th>
                <th class="text-end">Total Peluang</th>
                <th>Status</th>
                <th class="text-end">Aksi</th>
              </tr>
            </thead>
            <tbody>
              ${rows
                .map((c) => {
                  const oppCount = state.opportunities.filter((o) => o.customerId === c.id).length;
                  return `
                    <tr>
                      <td class="font-mono-code small text-secondary">${escapeHtml(c.code)}</td>
                      <td>
                        <button type="button" class="btn btn-link p-0 text-start fw-semibold text-decoration-none" style="color: #19365B;" data-nav="customer-detail" data-id="${escapeHtml(c.id)}">
                          ${escapeHtml(c.name)}
                        </button>
                      </td>
                      <td>${escapeHtml(c.type)}</td>
                      <td>${escapeHtml(c.primaryContact)}</td>
                      <td class="font-mono-code small">${escapeHtml(c.phone)}</td>
                      <td>${escapeHtml(c.category)}</td>
                      <td class="text-end font-mono-code">${oppCount}</td>
                      <td>${renderBadge(c.status)}</td>
                      <td class="text-end text-nowrap">
                        <button type="button" class="btn btn-sm btn-outline-secondary px-2 py-1" data-nav="customer-detail" data-id="${escapeHtml(c.id)}" aria-label="Lihat profil ${escapeHtml(c.name)}" title="Lihat Profil">
                          <i class="ti ti-eye"></i>
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-secondary px-2 py-1 ms-1" data-action="edit-customer" data-id="${escapeHtml(c.id)}" aria-label="Ubah ${escapeHtml(c.name)}" title="Ubah">
                          <i class="ti ti-pencil"></i>
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-danger px-2 py-1 ms-1" data-action="delete-customer" data-id="${escapeHtml(c.id)}" aria-label="Hapus ${escapeHtml(c.name)}" title="Hapus">
                          <i class="ti ti-trash"></i>
                        </button>
                      </td>
                    </tr>
                  `;
                })
                .join('')}
            </tbody>
          </table>
        </div>
        ${renderPagination(filtered.length, page, pageSize, 'customerFilter.page')}
      `
      }
    </div>
  `;
}

export function renderCustomerDetailView(state, ui) {
  const customer = state.customers.find((c) => c.id === ui.selectedId) || state.customers[0];
  if (!customer) {
    return renderEmptyState('ti-users', 'Pelanggan tidak ditemukan', 'Data pelanggan tidak tersedia.', `<button type="button" class="btn btn-primary btn-sm" data-nav="customers">Kembali ke Daftar Pelanggan</button>`);
  }

  const contacts = state.contacts.filter((c) => c.customerId === customer.id);
  const opps = state.opportunities.filter((o) => o.customerId === customer.id);
  const leads = state.leads.filter((l) => l.convertedCustomerId === customer.id);
  const activities = state.activities.filter((a) => a.customerId === customer.id);
  const followUps = state.followUps.filter((f) => f.customerId === customer.id);
  const complaints = state.complaints.filter((c) => c.customerId === customer.id);
  const docs = state.documents.filter((d) => d.customerId === customer.id);
  const totalOppValue = opps.reduce((s, o) => s + (Number(o.estimatedValue) || 0), 0);

  const tabs = [
    { key: 'ringkasan', label: 'Ringkasan' },
    { key: 'kontak', label: `Kontak (${contacts.length})` },
    { key: 'peluang', label: `Prospek & Peluang (${opps.length + leads.length})` },
    { key: 'aktivitas', label: `Aktivitas (${activities.length})` },
    { key: 'tindak-lanjut', label: `Tindak Lanjut (${followUps.length})` },
    { key: 'pengaduan', label: `Pengaduan (${complaints.length})` },
    { key: 'dokumen', label: `Dokumen (${docs.length})` },
  ];
  const activeTab = ui.customerDetailTab || 'ringkasan';

  let tabBody = '';
  if (activeTab === 'ringkasan') {
    tabBody = `
      <div class="row g-3">
        <div class="col-12 col-lg-6">
          <div class="card h-100">
            <div class="card-header"><h2 class="card-title">Profil &amp; Identitas</h2></div>
            <div class="card-body">
              <dl class="row mb-0 small g-2">
                <dt class="col-5 text-secondary">Kode Pelanggan</dt><dd class="col-7 font-mono-code mb-1">${escapeHtml(customer.code)}</dd>
                <dt class="col-5 text-secondary">Tipe Pelanggan</dt><dd class="col-7 mb-1">${escapeHtml(customer.type)}</dd>
                <dt class="col-5 text-secondary">NIK / NPWP</dt><dd class="col-7 font-mono-code mb-1">${escapeHtml(customer.identityNumber)}</dd>
                <dt class="col-5 text-secondary">Kategori</dt><dd class="col-7 mb-1">${escapeHtml(customer.category)}</dd>
                <dt class="col-5 text-secondary">Kota</dt><dd class="col-7 mb-1">${escapeHtml(customer.city || 'Jakarta Selatan')}</dd>
                <dt class="col-5 text-secondary">Tanggal Registrasi</dt><dd class="col-7 mb-1">${formatDateID(customer.registeredAt)}</dd>
                <dt class="col-5 text-secondary">Alamat</dt><dd class="col-7 mb-0">${escapeHtml(customer.address)}</dd>
              </dl>
            </div>
          </div>
        </div>
        <div class="col-12 col-lg-6">
          <div class="card h-100">
            <div class="card-header"><h2 class="card-title">Ringkasan Interaksi &amp; Catatan</h2></div>
            <div class="card-body">
              <div class="row row-cols-2 g-2 mb-3">
                <div class="col"><div class="p-2 border rounded bg-light-subtle"><div class="text-secondary small">Aktivitas Terakhir</div><div class="fw-semibold small mt-1">${activities[0] ? formatDateID(activities[0].activityDate) : 'Belum ada'}</div></div></div>
                <div class="col"><div class="p-2 border rounded bg-light-subtle"><div class="text-secondary small">Total Dokumen</div><div class="fw-semibold font-mono-code small mt-1">${docs.length} berkas</div></div></div>
              </div>
              <div class="text-secondary small fw-semibold mb-1">Catatan Internal Kantor</div>
              <p class="small text-dark mb-0">${escapeHtml(customer.notes || 'Tidak ada catatan khusus.')}</p>
            </div>
          </div>
        </div>
      </div>
    `;
  } else if (activeTab === 'kontak') {
    tabBody = `
      <div class="card">
        <div class="card-header d-flex align-items-center justify-content-between">
          <h2 class="card-title">Daftar Kontak Terkait</h2>
          <button type="button" class="btn btn-primary btn-sm" data-action="open-contact-modal" data-customer-id="${escapeHtml(customer.id)}"><i class="ti ti-plus me-1"></i> Tambah Kontak</button>
        </div>
        <div class="table-responsive">
          <table class="table sn-table">
            <thead><tr><th>Nama Kontak</th><th>Jabatan</th><th>Telepon</th><th>Email</th><th>Peran</th></tr></thead>
            <tbody>
              ${
                contacts.length === 0
                  ? `<tr><td colspan="5" class="text-center text-secondary py-4">Belum ada kontak tambahan terdaftar.</td></tr>`
                  : contacts
                      .map(
                        (ct) => `
                    <tr>
                      <td class="fw-medium">${escapeHtml(ct.name)}</td>
                      <td>${escapeHtml(ct.position)}</td>
                      <td class="font-mono-code small">${escapeHtml(ct.phone)}</td>
                      <td>${escapeHtml(ct.email)}</td>
                      <td>${ct.isPrimary ? renderBadge('Kontak Utama', 'sn-badge-primary') : renderBadge('Pendukung', 'sn-badge-neutral')}</td>
                    </tr>
                  `
                      )
                      .join('')
              }
            </tbody>
          </table>
        </div>
      </div>
    `;
  } else if (activeTab === 'peluang') {
    tabBody = `
      <div class="card">
        <div class="card-header d-flex align-items-center justify-content-between">
          <h2 class="card-title">Peluang Layanan &amp; Riwayat Prospek</h2>
          <button type="button" class="btn btn-primary btn-sm" data-action="open-opportunity-modal" data-customer-id="${escapeHtml(customer.id)}"><i class="ti ti-plus me-1"></i> Tambah Peluang</button>
        </div>
        <div class="table-responsive">
          <table class="table sn-table">
            <thead><tr><th>Kode</th><th>Nama Peluang</th><th>Layanan</th><th class="text-end">Estimasi Nilai</th><th>Tahap</th><th>Status</th></tr></thead>
            <tbody>
              ${
                opps.length === 0
                  ? `<tr><td colspan="6" class="text-center text-secondary py-4">Belum ada peluang bisnis tercatat.</td></tr>`
                  : opps
                      .map(
                        (o) => `
                    <tr>
                      <td class="font-mono-code small">${escapeHtml(o.code)}</td>
                      <td><button type="button" class="btn btn-link p-0 text-start fw-semibold text-decoration-none" style="color: #19365B;" data-nav="opportunity-detail" data-id="${escapeHtml(o.id)}">${escapeHtml(o.title)}</button></td>
                      <td>${escapeHtml(o.service)}</td>
                      <td class="text-end font-mono-code">${formatIDR(o.estimatedValue)}</td>
                      <td>${renderBadge(o.stage)}</td>
                      <td>${renderBadge(o.status)}</td>
                    </tr>
                  `
                      )
                      .join('')
              }
            </tbody>
          </table>
        </div>
      </div>
    `;
  } else if (activeTab === 'aktivitas') {
    tabBody = `
      <div class="card">
        <div class="card-header d-flex align-items-center justify-content-between">
          <h2 class="card-title">Riwayat Aktivitas Pelanggan</h2>
          <button type="button" class="btn btn-primary btn-sm" data-action="open-activity-modal" data-customer-id="${escapeHtml(customer.id)}"><i class="ti ti-plus me-1"></i> Catat Aktivitas</button>
        </div>
        <div class="list-group list-group-flush">
          ${
            activities.length === 0
              ? `<div class="p-4 text-center text-secondary small">Belum ada aktivitas komunikasi.</div>`
              : activities
                  .map(
                    (a) => `
                <div class="list-group-item px-3 py-3">
                  <div class="d-flex justify-content-between gap-2">
                    <div class="fw-semibold small">${escapeHtml(a.subject)}</div>
                    ${renderBadge(a.type, 'sn-badge-primary')}
                  </div>
                  <div class="text-secondary small mt-1">${escapeHtml(a.description)}</div>
                  <div class="font-mono-code text-muted mt-1" style="font-size: 11px;">${formatDateTimeID(a.activityDate)} · ${escapeHtml(a.createdBy)}</div>
                </div>
              `
                  )
                  .join('')
          }
        </div>
      </div>
    `;
  } else if (activeTab === 'tindak-lanjut') {
    tabBody = `
      <div class="card">
        <div class="card-header d-flex align-items-center justify-content-between">
          <h2 class="card-title">Jadwal Tindak Lanjut</h2>
          <button type="button" class="btn btn-primary btn-sm" data-action="open-followup-modal" data-customer-id="${escapeHtml(customer.id)}"><i class="ti ti-plus me-1"></i> Jadwalkan Tindak Lanjut</button>
        </div>
        <div class="table-responsive">
          <table class="table sn-table">
            <thead><tr><th>Subjek</th><th>Jadwal</th><th>Prioritas</th><th>Status</th><th>Penanggung Jawab</th></tr></thead>
            <tbody>
              ${
                followUps.length === 0
                  ? `<tr><td colspan="5" class="text-center text-secondary py-4">Belum ada jadwal tindak lanjut.</td></tr>`
                  : followUps
                      .map(
                        (fu) => `
                    <tr>
                      <td class="fw-medium">${escapeHtml(fu.subject)}</td>
                      <td class="font-mono-code small">${formatDateTimeID(fu.scheduledDate)}</td>
                      <td>${renderBadge(fu.priority)}</td>
                      <td>${renderBadge(isFollowUpOverdue(fu) ? 'Terlambat' : fu.status)}</td>
                      <td>${escapeHtml(fu.assignedTo)}</td>
                    </tr>
                  `
                      )
                      .join('')
              }
            </tbody>
          </table>
        </div>
      </div>
    `;
  } else if (activeTab === 'pengaduan') {
    tabBody = `
      <div class="card">
        <div class="card-header d-flex align-items-center justify-content-between">
          <h2 class="card-title">Riwayat Pengaduan</h2>
          <button type="button" class="btn btn-primary btn-sm" data-action="open-complaint-modal" data-customer-id="${escapeHtml(customer.id)}"><i class="ti ti-plus me-1"></i> Catat Pengaduan</button>
        </div>
        <div class="table-responsive">
          <table class="table sn-table">
            <thead><tr><th>Kode</th><th>Subjek</th><th>Kategori</th><th>Prioritas</th><th>Status</th></tr></thead>
            <tbody>
              ${
                complaints.length === 0
                  ? `<tr><td colspan="5" class="text-center text-secondary py-4">Tidak ada pengaduan tercatat.</td></tr>`
                  : complaints
                      .map(
                        (cm) => `
                    <tr>
                      <td class="font-mono-code small">${escapeHtml(cm.code)}</td>
                      <td><button type="button" class="btn btn-link p-0 text-start fw-semibold text-decoration-none" data-action="open-complaint-drawer" data-id="${escapeHtml(cm.id)}">${escapeHtml(cm.subject)}</button></td>
                      <td>${escapeHtml(cm.category)}</td>
                      <td>${renderBadge(cm.priority)}</td>
                      <td>${renderBadge(cm.status)}</td>
                    </tr>
                  `
                      )
                      .join('')
              }
            </tbody>
          </table>
        </div>
      </div>
    `;
  } else {
    tabBody = `
      <div class="card">
        <div class="card-header"><h2 class="card-title">Arsip Dokumen &amp; Berkas Akta</h2></div>
        <div class="table-responsive">
          <table class="table sn-table">
            <thead><tr><th>Nomor Berkas</th><th>Nama Dokumen</th><th>Kategori</th><th>Tanggal Unggah</th><th>Status</th></tr></thead>
            <tbody>
              ${
                docs.length === 0
                  ? `<tr><td colspan="5" class="text-center text-secondary py-4">Belum ada dokumen tersimpan.</td></tr>`
                  : docs
                      .map(
                        (d) => `
                    <tr>
                      <td class="font-mono-code small">${escapeHtml(d.fileNumber)}</td>
                      <td class="fw-medium">${escapeHtml(d.title)}</td>
                      <td>${escapeHtml(d.category)}</td>
                      <td class="small text-secondary">${formatDateID(d.uploadedAt)}</td>
                      <td>${renderBadge(d.status, 'sn-badge-info')}</td>
                    </tr>
                  `
                      )
                      .join('')
              }
            </tbody>
          </table>
        </div>
      </div>
    `;
  }

  return `
    <div class="mb-3">
      <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none text-secondary" data-nav="customers">
        <i class="ti ti-arrow-left me-1"></i> Kembali ke Daftar Pelanggan
      </button>
    </div>

    <div class="card mb-3">
      <div class="card-body">
        <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
          <div>
            <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
              <span class="font-mono-code small text-secondary">${escapeHtml(customer.code)}</span>
              ${renderBadge(customer.status)}
              ${renderBadge(customer.category, 'sn-badge-primary')}
            </div>
            <h1 class="sn-page-title">${escapeHtml(customer.name)}</h1>
            <div class="text-secondary small mt-1">
              Kontak Utama: <strong>${escapeHtml(customer.primaryContact)}</strong> · ${escapeHtml(customer.phone)} · ${escapeHtml(customer.email || '—')}
            </div>
          </div>
          <div class="d-flex flex-wrap gap-2">
            <button type="button" class="btn btn-outline-secondary btn-sm" data-action="edit-customer" data-id="${escapeHtml(customer.id)}"><i class="ti ti-pencil me-1"></i> Ubah Profil</button>
            <button type="button" class="btn btn-outline-secondary btn-sm" data-action="open-activity-modal" data-customer-id="${escapeHtml(customer.id)}"><i class="ti ti-message-plus me-1"></i> Catat Aktivitas</button>
            <button type="button" class="btn btn-primary btn-sm" data-action="open-followup-modal" data-customer-id="${escapeHtml(customer.id)}"><i class="ti ti-calendar-plus me-1"></i> Jadwalkan Tindak Lanjut</button>
          </div>
        </div>

        <div class="row row-cols-2 row-cols-md-5 g-2 mt-3 pt-3 border-top">
          <div class="col"><div class="text-secondary small">Total Peluang</div><div class="fw-bold fs-4 tabular-nums">${opps.length}</div></div>
          <div class="col"><div class="text-secondary small">Nilai Transaksi</div><div class="fw-bold fs-4 tabular-nums" style="color: #19365B;">${formatCompactIDR(totalOppValue)}</div></div>
          <div class="col"><div class="text-secondary small">Aktivitas</div><div class="fw-bold fs-4 tabular-nums">${activities.length}</div></div>
          <div class="col"><div class="text-secondary small">Tindak Lanjut</div><div class="fw-bold fs-4 tabular-nums">${followUps.length}</div></div>
          <div class="col"><div class="text-secondary small">Pengaduan</div><div class="fw-bold fs-4 tabular-nums">${complaints.length}</div></div>
        </div>
      </div>
    </div>

    <ul class="nav nav-tabs sn-nav-tabs mb-3 overflow-x-auto flex-nowrap" role="tablist">
      ${tabs
        .map(
          (t) => `
        <li class="nav-item">
          <button type="button" class="nav-link ${activeTab === t.key ? 'active' : ''}" data-action="switch-customer-tab" data-tab="${t.key}">
            ${escapeHtml(t.label)}
          </button>
        </li>
      `
        )
        .join('')}
    </ul>

    ${tabBody}
  `;
}

export function renderLeadsListView(state, ui) {
  const f = ui.leadFilter;
  const filtered = state.leads.filter((l) => {
    const q = f.search.trim().toLowerCase();
    if (
      q &&
      !(
        l.name.toLowerCase().includes(q) ||
        l.company.toLowerCase().includes(q) ||
        l.code.toLowerCase().includes(q) ||
        l.interestedService.toLowerCase().includes(q)
      )
    ) {
      return false;
    }
    if (f.status && l.status !== f.status) return false;
    if (f.source && l.source !== f.source) return false;
    return true;
  });

  const leadStages = ['Baru', 'Dihubungi', 'Terkualifikasi', 'Proposal', 'Negosiasi', 'Terkonversi', 'Hilang'];
  const stageTopColor = {
    Baru: '#3978B8',
    Dihubungi: '#52677F',
    Terkualifikasi: '#19365B',
    Proposal: '#C18A32',
    Negosiasi: '#C18A32',
    Terkonversi: '#25845B',
    Hilang: '#C65353',
  };

  const pageSize = 7;
  const totalPages = Math.max(1, Math.ceil(filtered.length / pageSize));
  const page = Math.min(Math.max(1, f.page), totalPages);
  const rows = filtered.slice((page - 1) * pageSize, page * pageSize);

  const summary = [
    { label: 'Total Prospek', val: state.leads.length, cls: 'text-dark' },
    { label: 'Prospek Baru', val: state.leads.filter((l) => l.status === 'Baru').length, cls: 'text-primary' },
    { label: 'Prospek Terkualifikasi', val: state.leads.filter((l) => l.status === 'Terkualifikasi').length, cls: 'text-dark' },
    { label: 'Prospek Terkonversi', val: state.leads.filter((l) => l.status === 'Terkonversi').length, cls: 'text-success' },
    { label: 'Prospek Hilang', val: state.leads.filter((l) => l.status === 'Hilang').length, cls: 'text-danger' },
  ];

  return `
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
      <div>
        <h1 class="sn-page-title">Prospek</h1>
        <p class="sn-page-subtitle">Kelola calon pelanggan potensial dan pantau progres konversi layanan kenotariatan.</p>
      </div>
      <div class="d-flex flex-wrap align-items-center gap-2">
        <div class="sn-segmented" role="group" aria-label="Mode tampilan prospek">
          <button type="button" class="btn-seg ${ui.leadViewMode === 'table' ? 'active' : ''}" data-action="set-lead-view" data-mode="table">
            <i class="ti ti-table me-1"></i> Tampilan Tabel
          </button>
          <button type="button" class="btn-seg ${ui.leadViewMode === 'kanban' ? 'active' : ''}" data-action="set-lead-view" data-mode="kanban">
            <i class="ti ti-layout-kanban me-1"></i> Pipeline / Kanban
          </button>
        </div>
        <button type="button" class="btn btn-outline-secondary" data-action="export-leads"><i class="ti ti-download me-1"></i> Ekspor</button>
        <button type="button" class="btn btn-primary" data-action="open-lead-modal"><i class="ti ti-plus me-1"></i> Tambah Prospek</button>
      </div>
    </div>

    <div class="row row-cols-2 row-cols-md-5 g-3 mb-3">
      ${summary
        .map(
          (s) => `
        <div class="col">
          <div class="card"><div class="card-body py-2.5 px-3"><div class="text-secondary small">${escapeHtml(s.label)}</div><div class="fw-bold fs-3 tabular-nums ${s.cls} mt-1">${s.val}</div></div></div>
        </div>
      `
        )
        .join('')}
    </div>

    <div class="card mb-3">
      <div class="card-body py-3">
        <div class="row g-2">
          <div class="col-12 col-lg-6">
            <div class="input-icon">
              <span class="input-icon-addon"><i class="ti ti-search"></i></span>
              <input type="search" class="form-control" placeholder="Cari nama prospek, perusahaan, kode, atau layanan..." aria-label="Cari prospek" data-filter-model="leadFilter.search" value="${escapeHtml(f.search)}" />
            </div>
          </div>
          <div class="col-6 col-lg-3">
            <select class="form-select" aria-label="Filter status prospek" data-filter-model="leadFilter.status">
              <option value="">Semua Status</option>
              ${leadStages.map((s) => `<option value="${s}" ${f.status === s ? 'selected' : ''}>${s}</option>`).join('')}
            </select>
          </div>
          <div class="col-6 col-lg-3">
            <select class="form-select" aria-label="Filter sumber prospek" data-filter-model="leadFilter.source">
              <option value="">Semua Sumber</option>
              ${state.settings.leadSources
                .filter((s) => s.active)
                .map((s) => `<option value="${escapeHtml(s.name)}" ${f.source === s.name ? 'selected' : ''}>${escapeHtml(s.name)}</option>`)
                .join('')}
            </select>
          </div>
        </div>
      </div>
    </div>

    ${
      ui.leadViewMode === 'kanban'
        ? `
      <div class="sn-kanban-board">
        ${leadStages
          .map((stage) => {
            const colItems = filtered.filter((l) => l.status === stage);
            const totalVal = colItems.reduce((s, l) => s + (Number(l.estimatedValue) || 0), 0);
            return `
              <div class="sn-kanban-col" style="border-top: 3px solid ${stageTopColor[stage] || '#19365B'};">
                <div class="sn-kanban-col-header">
                  <div class="d-flex justify-content-between align-items-center">
                    <span class="fw-semibold text-dark small">${escapeHtml(stage)}</span>
                    <span class="font-mono-code small text-secondary">${colItems.length}</span>
                  </div>
                  <div class="font-mono-code text-muted" style="font-size: 11px;">${formatCompactIDR(totalVal)}</div>
                </div>
                <div class="p-2 d-flex flex-column gap-2">
                  ${
                    colItems.length === 0
                      ? `<div class="text-center text-secondary small py-4">Tidak ada prospek</div>`
                      : colItems
                          .map(
                            (lead) => `
                        <div class="sn-kanban-card">
                          <button type="button" class="btn btn-link p-0 text-start fw-semibold text-decoration-none d-block" style="color: #19365B;" data-nav="lead-detail" data-id="${escapeHtml(lead.id)}">${escapeHtml(lead.name)}</button>
                          <div class="text-secondary small text-truncate">${escapeHtml(lead.company)}</div>
                          <div class="mt-2 small fw-medium text-dark">${escapeHtml(lead.interestedService)}</div>
                          <div class="font-mono-code small fw-semibold mt-1">${formatIDR(lead.estimatedValue)}</div>
                          <div class="border-top mt-2 pt-2 text-muted" style="font-size: 11px;">
                            <div>Kontak terakhir: ${formatDateID(lead.lastContactAt)}</div>
                            <div>Tindak lanjut: ${formatDateID(lead.nextFollowUpAt)}</div>
                          </div>
                          <select class="form-select form-select-sm mt-2" aria-label="Ubah tahap ${escapeHtml(lead.name)}" data-action="change-lead-stage" data-id="${escapeHtml(lead.id)}">
                            ${leadStages.map((s) => `<option value="${s}" ${lead.status === s ? 'selected' : ''}>Tahap: ${s}</option>`).join('')}
                          </select>
                        </div>
                      `
                          )
                          .join('')
                  }
                </div>
              </div>
            `;
          })
          .join('')}
      </div>
    `
        : `
      <div class="card">
        ${
          rows.length === 0
            ? renderEmptyState('ti-user-plus', 'Tidak ada prospek sesuai filter', 'Ubah kriteria pencarian atau tambahkan prospek baru.')
            : `
          <div class="table-responsive">
            <table class="table sn-table">
              <thead>
                <tr>
                  <th>Kode</th><th>Nama Prospek</th><th>Perusahaan / Entitas</th><th>Layanan Diminati</th>
                  <th>Sumber</th><th class="text-end">Estimasi Nilai</th><th>Kontak Terakhir</th><th>Status</th><th class="text-end">Aksi</th>
                </tr>
              </thead>
              <tbody>
                ${rows
                  .map(
                    (l) => `
                  <tr>
                    <td class="font-mono-code small text-secondary">${escapeHtml(l.code)}</td>
                    <td><button type="button" class="btn btn-link p-0 text-start fw-semibold text-decoration-none" style="color: #19365B;" data-nav="lead-detail" data-id="${escapeHtml(l.id)}">${escapeHtml(l.name)}</button></td>
                    <td>${escapeHtml(l.company)}</td>
                    <td>${escapeHtml(l.interestedService)}</td>
                    <td>${escapeHtml(l.source)}</td>
                    <td class="text-end font-mono-code">${formatIDR(l.estimatedValue)}</td>
                    <td class="small text-secondary">${formatDateID(l.lastContactAt)}</td>
                    <td>${renderBadge(l.status)}</td>
                    <td class="text-end text-nowrap">
                      <button type="button" class="btn btn-sm btn-outline-secondary px-2 py-1" data-nav="lead-detail" data-id="${escapeHtml(l.id)}" aria-label="Lihat detail prospek ${escapeHtml(l.name)}"><i class="ti ti-eye"></i></button>
                      <button type="button" class="btn btn-sm btn-outline-secondary px-2 py-1 ms-1" data-action="edit-lead" data-id="${escapeHtml(l.id)}" aria-label="Ubah prospek ${escapeHtml(l.name)}"><i class="ti ti-pencil"></i></button>
                    </td>
                  </tr>
                `
                  )
                  .join('')}
              </tbody>
            </table>
          </div>
          ${renderPagination(filtered.length, page, pageSize, 'leadFilter.page')}
        `
        }
      </div>
    `
    }
  `;
}

export function renderLeadDetailView(state, ui) {
  const lead = state.leads.find((l) => l.id === ui.selectedId) || state.leads[0];
  if (!lead) {
    return renderEmptyState('ti-user-plus', 'Prospek tidak ditemukan', 'Pilih prospek dari daftar.', `<button type="button" class="btn btn-primary btn-sm" data-nav="leads">Kembali</button>`);
  }

  const leadStages = ['Baru', 'Dihubungi', 'Terkualifikasi', 'Proposal', 'Negosiasi', 'Terkonversi', 'Hilang'];
  const acts = state.activities.filter((a) => a.leadId === lead.id);
  const fups = state.followUps.filter((f) => f.leadId === lead.id);

  return `
    <div class="mb-3">
      <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none text-secondary" data-nav="leads">
        <i class="ti ti-arrow-left me-1"></i> Kembali ke Daftar Prospek
      </button>
    </div>

    <div class="card mb-3">
      <div class="card-body">
        <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
          <div>
            <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
              <span class="font-mono-code small text-secondary">${escapeHtml(lead.code)}</span>
              ${renderBadge(lead.status)}
              ${renderBadge(lead.source, 'sn-badge-neutral')}
            </div>
            <h1 class="sn-page-title">${escapeHtml(lead.name)}</h1>
            <div class="text-secondary small mt-1">
              ${escapeHtml(lead.company)} · Layanan: <strong>${escapeHtml(lead.interestedService)}</strong> · PIC: ${escapeHtml(lead.assignedTo)}
            </div>
          </div>
          <div class="d-flex flex-wrap align-items-center gap-2">
            <select class="form-select form-select-sm w-auto" aria-label="Ubah status prospek" data-action="change-lead-stage" data-id="${escapeHtml(lead.id)}">
              ${leadStages.map((s) => `<option value="${s}" ${lead.status === s ? 'selected' : ''}>Status: ${s}</option>`).join('')}
            </select>
            <button type="button" class="btn btn-outline-secondary btn-sm" data-action="edit-lead" data-id="${escapeHtml(lead.id)}"><i class="ti ti-pencil me-1"></i> Ubah</button>
            ${
              lead.status !== 'Terkonversi'
                ? `<button type="button" class="btn btn-primary btn-sm" data-action="open-convert-lead-modal" data-id="${escapeHtml(lead.id)}"><i class="ti ti-user-check me-1"></i> Konversi ke Pelanggan</button>`
                : lead.convertedCustomerId
                  ? `<button type="button" class="btn btn-outline-success btn-sm" data-nav="customer-detail" data-id="${escapeHtml(lead.convertedCustomerId)}"><i class="ti ti-external-link me-1"></i> Buka Profil Pelanggan</button>`
                  : ''
            }
          </div>
        </div>
      </div>
    </div>

    <div class="row g-3">
      <div class="col-12 col-lg-7">
        <div class="card mb-3">
          <div class="card-header"><h2 class="card-title">Informasi Prospek</h2></div>
          <div class="card-body">
            <dl class="row mb-0 small g-2">
              <dt class="col-4 text-secondary">Telepon / WhatsApp</dt><dd class="col-8 font-mono-code">${escapeHtml(lead.phone)}</dd>
              <dt class="col-4 text-secondary">Email</dt><dd class="col-8">${escapeHtml(lead.email || '—')}</dd>
              <dt class="col-4 text-secondary">Estimasi Nilai</dt><dd class="col-8 font-mono-code fw-semibold" style="color: #19365B;">${formatIDR(lead.estimatedValue)}</dd>
              <dt class="col-4 text-secondary">Kontak Terakhir</dt><dd class="col-8">${formatDateID(lead.lastContactAt)}</dd>
              <dt class="col-4 text-secondary">Tindak Lanjut Berikutnya</dt><dd class="col-8">${formatDateID(lead.nextFollowUpAt)}</dd>
              <dt class="col-4 text-secondary">Catatan</dt><dd class="col-8 mb-0">${escapeHtml(lead.notes || '—')}</dd>
            </dl>
          </div>
        </div>

        <div class="card">
          <div class="card-header d-flex justify-content-between align-items-center">
            <h2 class="card-title">Aktivitas &amp; Tindak Lanjut</h2>
            <button type="button" class="btn btn-outline-secondary btn-sm" data-action="open-activity-modal" data-lead-id="${escapeHtml(lead.id)}"><i class="ti ti-plus me-1"></i> Catat Aktivitas</button>
          </div>
          <div class="list-group list-group-flush">
            ${
              acts.length === 0 && fups.length === 0
                ? `<div class="p-4 text-center text-secondary small">Belum ada aktivitas atau tindak lanjut khusus prospek ini.</div>`
                : [
                    ...acts.map(
                      (a) => `
                    <div class="list-group-item px-3 py-2.5">
                      <div class="d-flex justify-content-between"><span class="fw-semibold small">${escapeHtml(a.subject)}</span>${renderBadge(a.type, 'sn-badge-primary')}</div>
                      <div class="text-secondary small mt-1">${escapeHtml(a.description)}</div>
                      <div class="font-mono-code text-muted mt-1" style="font-size: 11px;">${formatDateTimeID(a.activityDate)}</div>
                    </div>
                  `
                    ),
                    ...fups.map(
                      (fu) => `
                    <div class="list-group-item px-3 py-2.5 bg-light-subtle">
                      <div class="d-flex justify-content-between"><span class="fw-semibold small">Tindak Lanjut: ${escapeHtml(fu.subject)}</span>${renderBadge(fu.status)}</div>
                      <div class="font-mono-code text-muted mt-1" style="font-size: 11px;">Jadwal: ${formatDateTimeID(fu.scheduledDate)}</div>
                    </div>
                  `
                    ),
                  ].join('')
            }
          </div>
        </div>
      </div>

      <div class="col-12 col-lg-5">
        <div class="card">
          <div class="card-header"><h2 class="card-title">Riwayat Perubahan Status</h2></div>
          <div class="list-group list-group-flush">
            ${[...lead.history]
              .reverse()
              .map(
                (h) => `
              <div class="list-group-item px-3 py-2.5">
                <div class="d-flex justify-content-between align-items-center mb-1">
                  ${renderBadge(h.status)}
                  <span class="font-mono-code text-secondary" style="font-size: 11px;">${formatDateID(h.date)}</span>
                </div>
                <div class="small text-dark">${escapeHtml(h.note)}</div>
              </div>
            `
              )
              .join('')}
          </div>
        </div>
      </div>
    </div>
  `;
}

export function renderOpportunitiesListView(state, ui) {
  const f = ui.oppFilter;
  const filtered = state.opportunities.filter((o) => {
    const q = f.search.trim().toLowerCase();
    if (
      q &&
      !(
        o.title.toLowerCase().includes(q) ||
        o.code.toLowerCase().includes(q) ||
        o.customerName.toLowerCase().includes(q) ||
        o.service.toLowerCase().includes(q)
      )
    ) {
      return false;
    }
    if (f.stage && o.stage !== f.stage) return false;
    if (f.status && o.status !== f.status) return false;
    return true;
  });

  const openOpps = state.opportunities.filter((o) => o.status === 'Terbuka');
  const openVal = openOpps.reduce((s, o) => s + (Number(o.estimatedValue) || 0), 0);
  const wonCount = state.opportunities.filter((o) => o.status === 'Menang').length;
  const lostCount = state.opportunities.filter((o) => o.status === 'Kalah').length;

  const oppStages = ['Kualifikasi', 'Proposal', 'Negosiasi', 'Penutupan'];
  const stageBorder = { Kualifikasi: '#3978B8', Proposal: '#C18A32', Negosiasi: '#19365B', Penutupan: '#25845B' };

  const pageSize = 6;
  const totalPages = Math.max(1, Math.ceil(filtered.length / pageSize));
  const page = Math.min(Math.max(1, f.page), totalPages);
  const rows = filtered.slice((page - 1) * pageSize, page * pageSize);

  return `
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
      <div>
        <h1 class="sn-page-title">Peluang</h1>
        <p class="sn-page-subtitle">Pantau potensi transaksi akta, progres negosiasi, dan perkiraan nilai pendapatan.</p>
      </div>
      <div class="d-flex flex-wrap align-items-center gap-2">
        <div class="sn-segmented" role="group" aria-label="Mode tampilan peluang">
          <button type="button" class="btn-seg ${ui.oppViewMode === 'table' ? 'active' : ''}" data-action="set-opp-view" data-mode="table">
            <i class="ti ti-table me-1"></i> Tampilan Tabel
          </button>
          <button type="button" class="btn-seg ${ui.oppViewMode === 'kanban' ? 'active' : ''}" data-action="set-opp-view" data-mode="kanban">
            <i class="ti ti-layout-kanban me-1"></i> Pipeline Kanban
          </button>
        </div>
        <button type="button" class="btn btn-outline-secondary" data-action="export-opportunities"><i class="ti ti-download me-1"></i> Ekspor</button>
        <button type="button" class="btn btn-primary" data-action="open-opportunity-modal"><i class="ti ti-plus me-1"></i> Tambah Peluang</button>
      </div>
    </div>

    <div class="row row-cols-2 row-cols-lg-4 g-3 mb-3">
      <div class="col"><div class="card"><div class="card-body py-2.5 px-3"><div class="text-secondary small">Total Peluang Terbuka</div><div class="fw-bold fs-3 tabular-nums mt-1">${openOpps.length}</div></div></div></div>
      <div class="col"><div class="card"><div class="card-body py-2.5 px-3"><div class="text-secondary small">Total Estimasi Nilai</div><div class="fw-bold fs-3 tabular-nums mt-1" style="color: #19365B;">${formatIDR(openVal)}</div></div></div></div>
      <div class="col"><div class="card"><div class="card-body py-2.5 px-3"><div class="text-secondary small">Peluang Menang</div><div class="fw-bold fs-3 tabular-nums text-success mt-1">${wonCount}</div></div></div></div>
      <div class="col"><div class="card"><div class="card-body py-2.5 px-3"><div class="text-secondary small">Peluang Kalah</div><div class="fw-bold fs-3 tabular-nums text-danger mt-1">${lostCount}</div></div></div></div>
    </div>

    <div class="card mb-3">
      <div class="card-body py-3">
        <div class="row g-2">
          <div class="col-12 col-lg-6">
            <div class="input-icon">
              <span class="input-icon-addon"><i class="ti ti-search"></i></span>
              <input type="search" class="form-control" placeholder="Cari peluang, kode, pelanggan, atau layanan..." aria-label="Cari peluang" data-filter-model="oppFilter.search" value="${escapeHtml(f.search)}" />
            </div>
          </div>
          <div class="col-6 col-lg-3">
            <select class="form-select" aria-label="Filter tahap peluang" data-filter-model="oppFilter.stage">
              <option value="">Semua Tahap</option>
              ${oppStages.map((s) => `<option value="${s}" ${f.stage === s ? 'selected' : ''}>${s}</option>`).join('')}
            </select>
          </div>
          <div class="col-6 col-lg-3">
            <select class="form-select" aria-label="Filter status peluang" data-filter-model="oppFilter.status">
              <option value="">Semua Status</option>
              ${['Terbuka', 'Menang', 'Kalah'].map((s) => `<option value="${s}" ${f.status === s ? 'selected' : ''}>${s}</option>`).join('')}
            </select>
          </div>
        </div>
      </div>
    </div>

    ${
      ui.oppViewMode === 'kanban'
        ? `
      <div class="sn-kanban-board">
        ${oppStages
          .map((stage) => {
            const colItems = filtered.filter((o) => o.stage === stage);
            const totalVal = colItems.reduce((s, o) => s + (Number(o.estimatedValue) || 0), 0);
            return `
              <div class="sn-kanban-col" style="border-top: 3px solid ${stageBorder[stage] || '#19365B'};">
                <div class="sn-kanban-col-header">
                  <div class="d-flex justify-content-between align-items-center">
                    <span class="fw-semibold text-dark small">${escapeHtml(stage)}</span>
                    <span class="font-mono-code small text-secondary">${colItems.length}</span>
                  </div>
                  <div class="font-mono-code text-muted" style="font-size: 11px;">${formatCompactIDR(totalVal)}</div>
                </div>
                <div class="p-2 d-flex flex-column gap-2">
                  ${
                    colItems.length === 0
                      ? `<div class="text-center text-secondary small py-4">Kosong</div>`
                      : colItems
                          .map(
                            (opp) => `
                        <div class="sn-kanban-card">
                          <div class="d-flex justify-content-between align-items-start gap-2">
                            <button type="button" class="btn btn-link p-0 text-start fw-semibold text-decoration-none small" style="color: #19365B;" data-nav="opportunity-detail" data-id="${escapeHtml(opp.id)}">${escapeHtml(opp.title)}</button>
                            ${renderBadge(opp.status)}
                          </div>
                          <div class="text-secondary small mt-1">${escapeHtml(opp.customerName)}</div>
                          <div class="text-dark small">${escapeHtml(opp.service)}</div>
                          <div class="d-flex justify-content-between font-mono-code small mt-2">
                            <span class="fw-semibold">${formatIDR(opp.estimatedValue)}</span>
                            <span class="text-secondary">${opp.probability}%</span>
                          </div>
                          <div class="text-muted mt-1" style="font-size: 11px;">Target tutup: ${formatDateID(opp.expectedCloseDate)}</div>
                          ${
                            opp.status === 'Terbuka'
                              ? `
                            <select class="form-select form-select-sm mt-2" aria-label="Pindah tahap ${escapeHtml(opp.title)}" data-action="change-opp-stage" data-id="${escapeHtml(opp.id)}">
                              ${oppStages.map((s) => `<option value="${s}" ${opp.stage === s ? 'selected' : ''}>Tahap: ${s}</option>`).join('')}
                            </select>
                          `
                              : ''
                          }
                        </div>
                      `
                          )
                          .join('')
                  }
                </div>
              </div>
            `;
          })
          .join('')}
      </div>
    `
        : `
      <div class="card">
        ${
          rows.length === 0
            ? renderEmptyState('ti-briefcase', 'Tidak ada peluang ditemukan', 'Sesuaikan filter atau tambahkan peluang baru.')
            : `
          <div class="table-responsive">
            <table class="table sn-table">
              <thead>
                <tr>
                  <th>Kode Peluang</th><th>Nama Peluang</th><th>Pelanggan</th><th>Layanan</th>
                  <th class="text-end">Estimasi Nilai</th><th class="text-end">Probabilitas</th>
                  <th>Target Penutupan</th><th>Tahap</th><th>Status</th><th class="text-end">Aksi</th>
                </tr>
              </thead>
              <tbody>
                ${rows
                  .map(
                    (o) => `
                  <tr>
                    <td class="font-mono-code small text-secondary">${escapeHtml(o.code)}</td>
                    <td><button type="button" class="btn btn-link p-0 text-start fw-semibold text-decoration-none" style="color: #19365B;" data-nav="opportunity-detail" data-id="${escapeHtml(o.id)}">${escapeHtml(o.title)}</button></td>
                    <td>${escapeHtml(o.customerName)}</td>
                    <td>${escapeHtml(o.service)}</td>
                    <td class="text-end font-mono-code">${formatIDR(o.estimatedValue)}</td>
                    <td class="text-end font-mono-code">${o.probability}%</td>
                    <td class="small text-secondary">${formatDateID(o.expectedCloseDate)}</td>
                    <td>${renderBadge(o.stage)}</td>
                    <td>${renderBadge(o.status)}</td>
                    <td class="text-end text-nowrap">
                      <button type="button" class="btn btn-sm btn-outline-secondary px-2 py-1" data-nav="opportunity-detail" data-id="${escapeHtml(o.id)}" aria-label="Lihat detail peluang ${escapeHtml(o.title)}"><i class="ti ti-eye"></i></button>
                      <button type="button" class="btn btn-sm btn-outline-secondary px-2 py-1 ms-1" data-action="edit-opportunity" data-id="${escapeHtml(o.id)}" aria-label="Ubah peluang ${escapeHtml(o.title)}"><i class="ti ti-pencil"></i></button>
                    </td>
                  </tr>
                `
                  )
                  .join('')}
              </tbody>
            </table>
          </div>
          ${renderPagination(filtered.length, page, pageSize, 'oppFilter.page')}
        `
        }
      </div>
    `
    }
  `;
}

export function renderOpportunityDetailView(state, ui) {
  const opp = state.opportunities.find((o) => o.id === ui.selectedId) || state.opportunities[0];
  if (!opp) {
    return renderEmptyState('ti-briefcase', 'Peluang tidak ditemukan', 'Pilih peluang dari daftar.', `<button type="button" class="btn btn-primary btn-sm" data-nav="opportunities">Kembali</button>`);
  }

  const oppStages = ['Kualifikasi', 'Proposal', 'Negosiasi', 'Penutupan'];
  const currentIdx = oppStages.indexOf(opp.stage);
  const weighted = calculateWeightedValue(opp.estimatedValue, opp.probability);
  const acts = state.activities.filter((a) => a.opportunityId === opp.id);

  return `
    <div class="mb-3">
      <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none text-secondary" data-nav="opportunities">
        <i class="ti ti-arrow-left me-1"></i> Kembali ke Daftar Peluang
      </button>
    </div>

    <div class="card mb-3">
      <div class="card-body">
        <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
          <div>
            <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
              <span class="font-mono-code small text-secondary">${escapeHtml(opp.code)}</span>
              ${renderBadge(opp.status)}
              ${renderBadge(opp.stage, 'sn-badge-primary')}
            </div>
            <h1 class="sn-page-title">${escapeHtml(opp.title)}</h1>
            <div class="text-secondary small mt-1">
              Pelanggan: <button type="button" class="btn btn-link btn-sm p-0 fw-semibold text-decoration-none" data-nav="customer-detail" data-id="${escapeHtml(opp.customerId)}">${escapeHtml(opp.customerName)}</button>
              · Layanan: <strong>${escapeHtml(opp.service)}</strong> · PIC: ${escapeHtml(opp.assignedTo)}
            </div>
          </div>
          <div class="d-flex flex-wrap gap-2">
            <button type="button" class="btn btn-outline-secondary btn-sm" data-action="edit-opportunity" data-id="${escapeHtml(opp.id)}"><i class="ti ti-pencil me-1"></i> Ubah</button>
            ${
              opp.status === 'Terbuka'
                ? `
              <button type="button" class="btn btn-success btn-sm" data-action="mark-opp-won" data-id="${escapeHtml(opp.id)}"><i class="ti ti-check me-1"></i> Tandai Menang</button>
              <button type="button" class="btn btn-outline-danger btn-sm" data-action="open-lost-reason-modal" data-id="${escapeHtml(opp.id)}"><i class="ti ti-x me-1"></i> Tandai Kalah</button>
            `
                : ''
            }
          </div>
        </div>

        <div class="mt-4">
          <div class="text-secondary small fw-semibold mb-2">Tahapan Pipeline</div>
          <div class="sn-stepper">
            ${oppStages
              .map((st, idx) => {
                const cls = idx === currentIdx ? 'is-current' : idx < currentIdx ? 'is-done' : '';
                return `
                  <button type="button" class="sn-step-btn ${cls}" data-action="change-opp-stage-btn" data-id="${escapeHtml(opp.id)}" data-stage="${st}" ${opp.status !== 'Terbuka' ? 'disabled' : ''}>
                    <div class="font-mono-code" style="font-size: 11px; opacity: 0.8;">Tahap ${idx + 1}</div>
                    <div class="fw-semibold small mt-1">${escapeHtml(st)}</div>
                  </button>
                `;
              })
              .join('')}
          </div>
        </div>
      </div>
    </div>

    <div class="row g-3">
      <div class="col-12 col-lg-5">
        <div class="card">
          <div class="card-header"><h2 class="card-title">Ringkasan Nilai &amp; Negosiasi</h2></div>
          <div class="card-body">
            <dl class="row mb-0 small g-2">
              <dt class="col-5 text-secondary">Estimasi Nilai</dt><dd class="col-7 font-mono-code fw-bold" style="color: #19365B;">${formatIDR(opp.estimatedValue)}</dd>
              <dt class="col-5 text-secondary">Probabilitas</dt><dd class="col-7 font-mono-code">${opp.probability}%</dd>
              <dt class="col-5 text-secondary">Nilai Tertimbang</dt><dd class="col-7 font-mono-code fw-semibold text-success">${formatIDR(weighted)}</dd>
              <dt class="col-5 text-secondary">Target Penutupan</dt><dd class="col-7">${formatDateID(opp.expectedCloseDate)}</dd>
              <dt class="col-5 text-secondary">Tanggal Dibuat</dt><dd class="col-7">${formatDateID(opp.createdAt)}</dd>
              ${opp.lostReason ? `<dt class="col-5 text-danger">Alasan Kalah</dt><dd class="col-7 text-danger">${escapeHtml(opp.lostReason)}</dd>` : ''}
              <dt class="col-5 text-secondary">Catatan</dt><dd class="col-7 mb-0">${escapeHtml(opp.notes || '—')}</dd>
            </dl>
          </div>
        </div>
      </div>
      <div class="col-12 col-lg-7">
        <div class="card">
          <div class="card-header d-flex justify-content-between align-items-center">
            <h2 class="card-title">Aktivitas Terkait Peluang</h2>
            <button type="button" class="btn btn-primary btn-sm" data-action="open-activity-modal" data-customer-id="${escapeHtml(opp.customerId)}" data-opportunity-id="${escapeHtml(opp.id)}"><i class="ti ti-plus me-1"></i> Catat Aktivitas</button>
          </div>
          <div class="list-group list-group-flush">
            ${
              acts.length === 0
                ? `<div class="p-4 text-center text-secondary small">Belum ada aktivitas tercatat untuk peluang ini.</div>`
                : acts
                    .map(
                      (a) => `
                  <div class="list-group-item px-3 py-3">
                    <div class="d-flex justify-content-between"><span class="fw-semibold small">${escapeHtml(a.subject)}</span>${renderBadge(a.type, 'sn-badge-primary')}</div>
                    <div class="text-secondary small mt-1">${escapeHtml(a.description)}</div>
                    <div class="font-mono-code text-muted mt-1" style="font-size: 11px;">${formatDateTimeID(a.activityDate)} · ${escapeHtml(a.createdBy)}</div>
                  </div>
                `
                    )
                    .join('')
            }
          </div>
        </div>
      </div>
    </div>
  `;
}
