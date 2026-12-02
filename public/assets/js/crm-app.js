import {
  REFERENCE_TODAY,
  formatDateTimeID,
  isFollowUpOverdue,
  isFollowUpToday,
  generateNextCode,
  validateIndonesianPhone,
  validateEmail,
  escapeHtml,
  buildCsvContent,
} from './crm-utils.js';
import { INITIAL_CRM_DATA, MONTHLY_GROWTH_DATA, STAFF_MEMBERS } from './crm-data.js';
import {
  renderBadge,
  renderDashboardView,
  renderCustomersListView,
  renderCustomerDetailView,
  renderLeadsListView,
  renderLeadDetailView,
  renderOpportunitiesListView,
  renderOpportunityDetailView,
} from './crm-views-primary.js';
import {
  renderActivitiesView,
  renderFollowUpsView,
  renderComplaintsView,
  renderReportsView,
  renderSettingsView,
} from './crm-views-secondary.js';

const STORAGE_KEY = 'supernotaris_crm_blade_state_v1';

function cloneInitial() {
  return JSON.parse(JSON.stringify(INITIAL_CRM_DATA));
}

function loadState() {
  try {
    const raw = window.localStorage.getItem(STORAGE_KEY);
    if (!raw) return cloneInitial();
    const parsed = JSON.parse(raw);
    if (!parsed || !Array.isArray(parsed.customers)) return cloneInitial();
    return parsed;
  } catch {
    return cloneInitial();
  }
}

function saveState(state) {
  try {
    window.localStorage.setItem(STORAGE_KEY, JSON.stringify(state));
  } catch {
    // Ignore storage quota issues
  }
}

let state = loadState();

const ui = {
  page: 'dashboard',
  selectedId: null,
  customerDetailTab: 'ringkasan',
  showCustomerAdvFilter: false,
  leadViewMode: 'table',
  oppViewMode: 'table',
  fuViewMode: 'list',
  settingsTab: 'customerCategories',
  customerFilter: { search: '', type: '', category: '', status: '', dateFrom: '', page: 1 },
  leadFilter: { search: '', status: '', source: '', page: 1 },
  oppFilter: { search: '', stage: '', status: '', page: 1 },
  actFilter: { search: '', type: '', customerId: '', leadId: '', opportunityId: '', dateFrom: '', dateTo: '', page: 1 },
  fuFilter: { search: '', status: '', priority: '', assignedTo: '' },
  cmpFilter: { search: '', category: '', priority: '', status: '' },
  reportFilter: { dateFrom: '2026-01-01', dateTo: '2026-12-31' },
};

function bsApi() {
  return window.bootstrap || window.tabler?.bootstrap || window.tabler;
}

function getBsModal() {
  const el = document.getElementById('snModal');
  return bsApi().Modal.getOrCreateInstance(el);
}

function getBsOffcanvas() {
  const el = document.getElementById('snOffcanvas');
  return bsApi().Offcanvas.getOrCreateInstance(el);
}

function showToast(message, variant = 'success') {
  const container = document.getElementById('snToastContainer');
  if (!container) return;
  const iconMap = {
    success: 'ti-circle-check text-success',
    danger: 'ti-alert-circle text-danger',
    info: 'ti-info-circle text-primary',
  };
  const toastEl = document.createElement('div');
  toastEl.className = 'toast align-items-center bg-white border shadow-sm show mb-2';
  toastEl.setAttribute('role', 'status');
  toastEl.innerHTML = `
    <div class="d-flex align-items-center px-3 py-2 gap-2">
      <i class="ti ${iconMap[variant] || iconMap.success} fs-3"></i>
      <div class="toast-body p-0 small fw-medium text-dark flex-grow-1">${escapeHtml(message)}</div>
      <button type="button" class="btn-close btn-close-sm ms-2" aria-label="Tutup notifikasi"></button>
    </div>
  `;
  toastEl.querySelector('.btn-close').addEventListener('click', () => toastEl.remove());
  container.appendChild(toastEl);
  window.setTimeout(() => {
    toastEl.remove();
  }, 3800);
}

function downloadCsv(filename, headers, rows) {
  const csv = buildCsvContent(headers, rows);
  const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
  const url = URL.createObjectURL(blob);
  const a = document.createElement('a');
  a.href = url;
  a.download = filename;
  document.body.appendChild(a);
  a.click();
  a.remove();
  URL.revokeObjectURL(url);
}

function renderBreadcrumbs() {
  const navEl = document.getElementById('snBreadcrumb');
  if (!navEl) return;

  const items = [{ label: 'Supernotaris CRM', page: 'dashboard' }];
  if (ui.page === 'dashboard') items.push({ label: 'Dashboard CRM' });
  else if (ui.page === 'customers') items.push({ label: 'Pelanggan' });
  else if (ui.page === 'customer-detail') {
    const cust = state.customers.find((c) => c.id === ui.selectedId);
    items.push({ label: 'Pelanggan', page: 'customers' });
    items.push({ label: cust ? cust.name : 'Profil Pelanggan' });
  } else if (ui.page === 'leads') items.push({ label: 'Prospek' });
  else if (ui.page === 'lead-detail') {
    const lead = state.leads.find((l) => l.id === ui.selectedId);
    items.push({ label: 'Prospek', page: 'leads' });
    items.push({ label: lead ? lead.name : 'Detail Prospek' });
  } else if (ui.page === 'opportunities') items.push({ label: 'Peluang' });
  else if (ui.page === 'opportunity-detail') {
    const opp = state.opportunities.find((o) => o.id === ui.selectedId);
    items.push({ label: 'Peluang', page: 'opportunities' });
    items.push({ label: opp ? opp.code : 'Detail Peluang' });
  } else if (ui.page === 'activities') items.push({ label: 'Aktivitas' });
  else if (ui.page === 'follow-ups') items.push({ label: 'Tindak Lanjut' });
  else if (ui.page === 'complaints') items.push({ label: 'Pengaduan' });
  else if (ui.page === 'reports') items.push({ label: 'Laporan CRM' });
  else if (ui.page === 'settings') items.push({ label: 'Pengaturan CRM' });

  navEl.innerHTML = `
    <ol class="breadcrumb mb-0 small flex-nowrap">
      ${items
        .map((item, idx) => {
          const isLast = idx === items.length - 1;
          const hideMobile = idx === 0 && items.length > 1 ? 'd-none d-sm-inline-flex sn-mobile-root-hidden' : '';
          if (item.page && !isLast) {
            return `<li class="breadcrumb-item ${hideMobile}"><button type="button" class="btn btn-link btn-sm p-0 text-decoration-none text-secondary" data-nav="${item.page}">${escapeHtml(item.label)}</button></li>`;
          }
          return `<li class="breadcrumb-item active fw-semibold text-dark text-truncate" aria-current="page">${escapeHtml(item.label)}</li>`;
        })
        .join('')}
    </ol>
  `;
}

function renderSidebarActiveState() {
  const matchGroup = {
    'customer-detail': 'customers',
    'lead-detail': 'leads',
    'opportunity-detail': 'opportunities',
  };
  const activeKey = matchGroup[ui.page] || ui.page;
  document.querySelectorAll('[data-nav]').forEach((btn) => {
    if (btn.classList.contains('sn-nav-link')) {
      const isAct = btn.getAttribute('data-nav') === activeKey;
      btn.classList.toggle('active', isAct);
      if (isAct) btn.setAttribute('aria-current', 'page');
      else btn.removeAttribute('aria-current');
    }
  });
}

function renderNotifications() {
  const badge = document.getElementById('snNotifCount');
  const menu = document.getElementById('snNotifMenu');
  if (!badge || !menu) return;

  const urgent = [];
  state.followUps.filter((f) => isFollowUpOverdue(f)).forEach((f) => {
    urgent.push({ title: f.subject, meta: `Terlambat · ${f.relatedName}`, time: formatDateTimeID(f.scheduledDate), nav: 'follow-ups' });
  });
  state.followUps.filter((f) => isFollowUpToday(f)).forEach((f) => {
    urgent.push({ title: f.subject, meta: `Hari Ini · ${f.relatedName}`, time: formatDateTimeID(f.scheduledDate), nav: 'follow-ups' });
  });
  state.complaints.filter((c) => c.status === 'Terbuka' || c.status === 'Dalam Proses').forEach((c) => {
    urgent.push({ title: `${c.code}: ${c.subject}`, meta: `Pengaduan (${c.status}) · ${c.customerName}`, time: c.priority, nav: 'complaints' });
  });

  const shown = urgent.slice(0, 7);
  badge.textContent = String(shown.length);
  badge.classList.toggle('d-none', shown.length === 0);

  menu.innerHTML = `
    <div class="d-flex justify-content-between align-items-center px-3 py-2 border-bottom">
      <span class="fw-semibold small">Pengingat &amp; Notifikasi</span>
      <span class="text-secondary" style="font-size: 11px;">${shown.length} item aktif</span>
    </div>
    ${
      shown.length === 0
        ? `<div class="p-3 text-center text-secondary small">Semua tindak lanjut dan pengaduan terkendali.</div>`
        : `<div class="list-group list-group-flush" style="max-height: 290px; overflow-y: auto;">
            ${shown
              .map(
                (item) => `
              <button type="button" class="list-group-item list-group-item-action px-3 py-2 text-start" data-nav="${item.nav}">
                <div class="fw-medium small text-dark text-truncate">${escapeHtml(item.title)}</div>
                <div class="text-secondary text-truncate" style="font-size: 11px;">${escapeHtml(item.meta)} · ${escapeHtml(item.time)}</div>
              </button>
            `
              )
              .join('')}
          </div>`
    }
  `;
}

function renderMainContent() {
  const container = document.getElementById('snMainContent');
  if (!container) return;

  let html = '';
  switch (ui.page) {
    case 'dashboard':
      html = renderDashboardView(state);
      break;
    case 'customers':
      html = renderCustomersListView(state, ui);
      break;
    case 'customer-detail':
      html = renderCustomerDetailView(state, ui);
      break;
    case 'leads':
      html = renderLeadsListView(state, ui);
      break;
    case 'lead-detail':
      html = renderLeadDetailView(state, ui);
      break;
    case 'opportunities':
      html = renderOpportunitiesListView(state, ui);
      break;
    case 'opportunity-detail':
      html = renderOpportunityDetailView(state, ui);
      break;
    case 'activities':
      html = renderActivitiesView(state, ui);
      break;
    case 'follow-ups':
      html = renderFollowUpsView(state, ui);
      break;
    case 'complaints':
      html = renderComplaintsView(state, ui);
      break;
    case 'reports':
      html = renderReportsView(state, ui);
      break;
    case 'settings':
      html = renderSettingsView(state, ui);
      break;
    default:
      html = renderDashboardView(state);
  }

  container.innerHTML = html;
  renderBreadcrumbs();
  renderSidebarActiveState();
  renderNotifications();
  bindDynamicPageHandlers();
}

function bindDynamicPageHandlers() {
  // Chart point hover tooltip
  document.querySelectorAll('.sn-chart-point').forEach((g) => {
    g.addEventListener('mouseenter', () => {
      const idx = Number(g.getAttribute('data-chart-idx'));
      const d = MONTHLY_GROWTH_DATA[idx];
      const infoEl = document.getElementById('snChartHoverInfo');
      if (d && infoEl) {
        infoEl.innerHTML = `
          <span class="fw-medium text-dark">${escapeHtml(d.label)}</span>
          <span class="font-mono-code fw-semibold text-primary">${d.value} pelanggan (+${d.subValue} baru)</span>
        `;
      }
    });
  });

  // Filter inputs (keep focus & cursor position cleanly)
  document.querySelectorAll('[data-filter-model]').forEach((el) => {
    const evt = el.tagName === 'SELECT' || el.type === 'date' ? 'change' : 'input';
    el.addEventListener(evt, (e) => {
      const path = el.getAttribute('data-filter-model').split('.');
      const val = e.target.value;
      const selStart = el.selectionStart;
      ui[path[0]][path[1]] = val;
      if ('page' in ui[path[0]]) ui[path[0]].page = 1;
      renderMainContent();
      // Restore focus for search boxes
      if (evt === 'input') {
        const nextEl = document.querySelector(`[data-filter-model="${path.join('.')}"]`);
        if (nextEl) {
          nextEl.focus();
          if (typeof selStart === 'number') {
            nextEl.setSelectionRange(selStart, selStart);
          }
        }
      }
    });
  });

  // Settings notifications form
  const notifForm = document.getElementById('snNotifSettingsForm');
  if (notifForm) {
    notifForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const fd = new FormData(notifForm);
      state.settings.notifications = {
        followUpReminderHours: Math.max(1, Number(fd.get('followUpReminderHours')) || 24),
        overdueDigestEnabled: Boolean(fd.get('overdueDigestEnabled')),
        complaintEscalationAlert: Boolean(fd.get('complaintEscalationAlert')),
        dailySummaryEmail: Boolean(fd.get('dailySummaryEmail')),
      };
      saveState(state);
      showToast('Preferensi notifikasi berhasil disimpan.');
    });
  }
}

// ============================================================
// MODALS & FORMS (With Validation & State Mutation)
// ============================================================

function openModal({ title, bodyHtml, size = 'lg', onBind }) {
  const dialog = document.getElementById('snModalDialog');
  dialog.className = `modal-dialog modal-dialog-scrollable ${size === 'md' ? 'modal-md' : size === 'sm' ? 'modal-sm' : 'modal-lg'}`;
  document.getElementById('snModalTitle').textContent = title;
  document.getElementById('snModalBody').innerHTML = bodyHtml;
  const footer = document.getElementById('snModalFooter');
  footer.className = 'modal-footer d-none';
  footer.innerHTML = '';
  const modal = getBsModal();
  modal.show();
  if (typeof onBind === 'function') onBind(modal);
}

function setFieldError(form, fieldName, message) {
  const input = form.querySelector(`[name="${fieldName}"]`);
  if (!input) return;
  input.classList.add('is-invalid');
  let feedback = input.parentElement.querySelector('.invalid-feedback');
  if (!feedback) {
    feedback = document.createElement('div');
    feedback.className = 'invalid-feedback';
    input.parentElement.appendChild(feedback);
  }
  feedback.textContent = message;
}

function clearFormErrors(form) {
  form.querySelectorAll('.is-invalid').forEach((el) => el.classList.remove('is-invalid'));
  form.querySelectorAll('.invalid-feedback').forEach((el) => (el.textContent = ''));
}

function openCustomerModal(editId = null) {
  const existing = editId ? state.customers.find((c) => c.id === editId) : null;
  const cats = state.settings.customerCategories.filter((c) => c.active);

  openModal({
    title: existing ? 'Ubah Data Pelanggan' : 'Tambah Pelanggan Baru',
    bodyHtml: `
      <form id="snCustomerForm" novalidate>
        <div class="row g-3">
          <div class="col-12 col-md-6">
            <label class="form-label small fw-semibold">Nama Pelanggan / Badan Usaha <span class="text-danger">*</span></label>
            <input name="name" type="text" class="form-control" value="${escapeHtml(existing?.name || '')}" placeholder="Contoh: PT Nusantara Properti" />
          </div>
          <div class="col-12 col-md-6">
            <label class="form-label small fw-semibold">Tipe Pelanggan <span class="text-danger">*</span></label>
            <select name="type" class="form-select">
              ${['Perusahaan', 'Perorangan', 'Lembaga'].map((t) => `<option value="${t}" ${(existing?.type || 'Perusahaan') === t ? 'selected' : ''}>${t}</option>`).join('')}
            </select>
          </div>
          <div class="col-12 col-md-6">
            <label class="form-label small fw-semibold">Kontak Utama <span class="text-danger">*</span></label>
            <input name="primaryContact" type="text" class="form-control" value="${escapeHtml(existing?.primaryContact || '')}" placeholder="Nama penanggung jawab" />
          </div>
          <div class="col-12 col-md-6">
            <label class="form-label small fw-semibold">Nomor Telepon / WhatsApp <span class="text-danger">*</span></label>
            <input name="phone" type="text" class="form-control" value="${escapeHtml(existing?.phone || '')}" placeholder="+62 812-3456-7890" />
          </div>
          <div class="col-12 col-md-6">
            <label class="form-label small fw-semibold">Email</label>
            <input name="email" type="email" class="form-control" value="${escapeHtml(existing?.email || '')}" placeholder="nama@perusahaan.co.id" />
          </div>
          <div class="col-12 col-md-6">
            <label class="form-label small fw-semibold">NIK / NPWP <span class="text-danger">*</span></label>
            <input name="identityNumber" type="text" class="form-control" value="${escapeHtml(existing?.identityNumber || '')}" placeholder="16 digit NIK atau 15 digit NPWP" />
          </div>
          <div class="col-12 col-md-4">
            <label class="form-label small fw-semibold">Kategori <span class="text-danger">*</span></label>
            <select name="category" class="form-select">
              ${cats.map((c) => `<option value="${escapeHtml(c.name)}" ${(existing?.category || cats[0]?.name) === c.name ? 'selected' : ''}>${escapeHtml(c.name)}</option>`).join('')}
            </select>
          </div>
          <div class="col-12 col-md-4">
            <label class="form-label small fw-semibold">Status</label>
            <select name="status" class="form-select">
              ${['Aktif', 'Tidak Aktif'].map((s) => `<option value="${s}" ${(existing?.status || 'Aktif') === s ? 'selected' : ''}>${s}</option>`).join('')}
            </select>
          </div>
          <div class="col-12 col-md-4">
            <label class="form-label small fw-semibold">Kota</label>
            <input name="city" type="text" class="form-control" value="${escapeHtml(existing?.city || 'Jakarta Selatan')}" />
          </div>
          <div class="col-12">
            <label class="form-label small fw-semibold">Alamat Lengkap <span class="text-danger">*</span></label>
            <input name="address" type="text" class="form-control" value="${escapeHtml(existing?.address || '')}" placeholder="Alamat domisili atau kantor" />
          </div>
          <div class="col-12">
            <label class="form-label small fw-semibold">Catatan</label>
            <textarea name="notes" rows="2" class="form-control">${escapeHtml(existing?.notes || '')}</textarea>
          </div>
        </div>
        <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary">${existing ? 'Simpan Perubahan' : 'Simpan Pelanggan'}</button>
        </div>
      </form>
    `,
    onBind: (modal) => {
      const form = document.getElementById('snCustomerForm');
      form.addEventListener('submit', (e) => {
        e.preventDefault();
        clearFormErrors(form);
        const fd = new FormData(form);
        const data = Object.fromEntries(fd.entries());
        let invalid = false;

        if (!String(data.name).trim()) { setFieldError(form, 'name', 'Nama pelanggan wajib diisi.'); invalid = true; }
        if (!String(data.primaryContact).trim()) { setFieldError(form, 'primaryContact', 'Kontak utama wajib diisi.'); invalid = true; }
        if (!validateIndonesianPhone(data.phone)) { setFieldError(form, 'phone', 'Format nomor telepon Indonesia tidak valid (contoh: +62 812-3456-7890).'); invalid = true; }
        if (!validateEmail(data.email)) { setFieldError(form, 'email', 'Format email tidak valid.'); invalid = true; }
        if (!String(data.identityNumber).trim()) { setFieldError(form, 'identityNumber', 'NIK / NPWP wajib diisi.'); invalid = true; }
        if (!String(data.address).trim()) { setFieldError(form, 'address', 'Alamat wajib diisi.'); invalid = true; }
        if (invalid) return;

        if (existing) {
          Object.assign(existing, {
            name: data.name.trim(),
            type: data.type,
            primaryContact: data.primaryContact.trim(),
            phone: data.phone.trim(),
            email: data.email.trim(),
            identityNumber: data.identityNumber.trim(),
            category: data.category,
            status: data.status,
            city: data.city.trim(),
            address: data.address.trim(),
            notes: data.notes.trim(),
          });
          showToast(`Data pelanggan ${existing.name} berhasil diperbarui.`);
        } else {
          const code = generateNextCode('PLG', state.customers.map((c) => c.code));
          const newCust = {
            id: `cust-${Date.now()}`,
            code,
            name: data.name.trim(),
            type: data.type,
            primaryContact: data.primaryContact.trim(),
            phone: data.phone.trim(),
            email: data.email.trim(),
            identityNumber: data.identityNumber.trim(),
            category: data.category,
            status: data.status,
            city: data.city.trim() || 'Jakarta Selatan',
            address: data.address.trim(),
            notes: data.notes.trim(),
            registeredAt: REFERENCE_TODAY,
          };
          state.customers.unshift(newCust);
          showToast(`Pelanggan ${newCust.name} (${code}) berhasil ditambahkan.`);
        }
        saveState(state);
        modal.hide();
        renderMainContent();
      });
    },
  });
}

function openLeadModal(editId = null) {
  const existing = editId ? state.leads.find((l) => l.id === editId) : null;
  const services = state.settings.services.filter((s) => s.active);
  const sources = state.settings.leadSources.filter((s) => s.active);
  const statuses = ['Baru', 'Dihubungi', 'Terkualifikasi', 'Proposal', 'Negosiasi', 'Terkonversi', 'Hilang'];

  openModal({
    title: existing ? 'Ubah Prospek' : 'Tambah Prospek Baru',
    bodyHtml: `
      <form id="snLeadForm" novalidate>
        <div class="row g-3">
          <div class="col-12 col-md-6">
            <label class="form-label small fw-semibold">Nama Prospek <span class="text-danger">*</span></label>
            <input name="name" type="text" class="form-control" value="${escapeHtml(existing?.name || '')}" placeholder="Nama lengkap calon klien" />
          </div>
          <div class="col-12 col-md-6">
            <label class="form-label small fw-semibold">Perusahaan / Entitas</label>
            <input name="company" type="text" class="form-control" value="${escapeHtml(existing?.company || '')}" placeholder="PT / CV / Pribadi" />
          </div>
          <div class="col-12 col-md-6">
            <label class="form-label small fw-semibold">Nomor Telepon / WhatsApp <span class="text-danger">*</span></label>
            <input name="phone" type="text" class="form-control" value="${escapeHtml(existing?.phone || '')}" placeholder="+62 812-xxxx-xxxx" />
          </div>
          <div class="col-12 col-md-6">
            <label class="form-label small fw-semibold">Email</label>
            <input name="email" type="email" class="form-control" value="${escapeHtml(existing?.email || '')}" />
          </div>
          <div class="col-12 col-md-6">
            <label class="form-label small fw-semibold">Layanan Diminati <span class="text-danger">*</span></label>
            <select name="interestedService" class="form-select">
              ${services.map((s) => `<option value="${escapeHtml(s.name)}" ${(existing?.interestedService || services[0]?.name) === s.name ? 'selected' : ''}>${escapeHtml(s.name)}</option>`).join('')}
            </select>
          </div>
          <div class="col-12 col-md-6">
            <label class="form-label small fw-semibold">Sumber Prospek</label>
            <select name="source" class="form-select">
              ${sources.map((s) => `<option value="${escapeHtml(s.name)}" ${(existing?.source || sources[0]?.name) === s.name ? 'selected' : ''}>${escapeHtml(s.name)}</option>`).join('')}
            </select>
          </div>
          <div class="col-12 col-md-4">
            <label class="form-label small fw-semibold">Estimasi Nilai (Rp)</label>
            <input name="estimatedValue" type="number" min="0" step="500000" class="form-control" value="${existing ? existing.estimatedValue : 15000000}" />
          </div>
          <div class="col-12 col-md-4">
            <label class="form-label small fw-semibold">Status</label>
            <select name="status" class="form-select">
              ${statuses.map((s) => `<option value="${s}" ${(existing?.status || 'Baru') === s ? 'selected' : ''}>${s}</option>`).join('')}
            </select>
          </div>
          <div class="col-12 col-md-4">
            <label class="form-label small fw-semibold">Penanggung Jawab</label>
            <select name="assignedTo" class="form-select">
              ${STAFF_MEMBERS.map((m) => `<option value="${escapeHtml(m)}" ${(existing?.assignedTo || STAFF_MEMBERS[0]) === m ? 'selected' : ''}>${escapeHtml(m)}</option>`).join('')}
            </select>
          </div>
          <div class="col-12 col-md-6">
            <label class="form-label small fw-semibold">Jadwal Tindak Lanjut Berikutnya</label>
            <input name="nextFollowUpAt" type="date" class="form-control" value="${escapeHtml(existing?.nextFollowUpAt || REFERENCE_TODAY)}" />
          </div>
          <div class="col-12">
            <label class="form-label small fw-semibold">Catatan</label>
            <textarea name="notes" rows="2" class="form-control">${escapeHtml(existing?.notes || '')}</textarea>
          </div>
        </div>
        <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary">${existing ? 'Simpan Perubahan' : 'Simpan Prospek'}</button>
        </div>
      </form>
    `,
    onBind: (modal) => {
      const form = document.getElementById('snLeadForm');
      form.addEventListener('submit', (e) => {
        e.preventDefault();
        clearFormErrors(form);
        const fd = new FormData(form);
        const data = Object.fromEntries(fd.entries());
        let invalid = false;

        if (!String(data.name).trim()) { setFieldError(form, 'name', 'Nama prospek wajib diisi.'); invalid = true; }
        if (!validateIndonesianPhone(data.phone)) { setFieldError(form, 'phone', 'Nomor telepon Indonesia tidak valid.'); invalid = true; }
        if (!validateEmail(data.email)) { setFieldError(form, 'email', 'Format email tidak valid.'); invalid = true; }
        if (invalid) return;

        if (existing) {
          const prevStatus = existing.status;
          Object.assign(existing, {
            name: data.name.trim(),
            company: data.company.trim() || 'Pribadi',
            phone: data.phone.trim(),
            email: data.email.trim(),
            interestedService: data.interestedService,
            source: data.source,
            estimatedValue: Number(data.estimatedValue) || 0,
            status: data.status,
            assignedTo: data.assignedTo,
            nextFollowUpAt: data.nextFollowUpAt || REFERENCE_TODAY,
            notes: data.notes.trim(),
          });
          if (prevStatus !== existing.status) {
            existing.history.push({ date: REFERENCE_TODAY, status: existing.status, note: `Status diubah ke ${existing.status}.` });
          }
          showToast(`Prospek ${existing.name} berhasil diperbarui.`);
        } else {
          const code = generateNextCode('PRS', state.leads.map((l) => l.code));
          const lead = {
            id: `lead-${Date.now()}`,
            code,
            name: data.name.trim(),
            company: data.company.trim() || 'Pribadi',
            phone: data.phone.trim(),
            email: data.email.trim(),
            interestedService: data.interestedService,
            source: data.source,
            estimatedValue: Number(data.estimatedValue) || 0,
            lastContactAt: REFERENCE_TODAY,
            nextFollowUpAt: data.nextFollowUpAt || REFERENCE_TODAY,
            status: data.status,
            assignedTo: data.assignedTo,
            notes: data.notes.trim(),
            history: [{ date: REFERENCE_TODAY, status: data.status, note: 'Prospek baru ditambahkan ke sistem CRM.' }],
          };
          state.leads.unshift(lead);
          showToast(`Prospek ${lead.name} (${code}) berhasil ditambahkan.`);
        }
        saveState(state);
        modal.hide();
        renderMainContent();
      });
    },
  });
}

function openConvertLeadModal(leadId) {
  const lead = state.leads.find((l) => l.id === leadId);
  if (!lead) return;
  const cats = state.settings.customerCategories.filter((c) => c.active);
  const isCorp = /PT|CV|Yayasan|Koperasi/i.test(lead.company);

  openModal({
    title: 'Konversi Prospek ke Pelanggan',
    size: 'md',
    bodyHtml: `
      <form id="snConvertLeadForm" novalidate>
        <div class="alert alert-light border small mb-3">
          Mengonversi <strong>${escapeHtml(lead.name)}</strong> (${escapeHtml(lead.code)}) akan membuat data pelanggan resmi dan menyimpan riwayat prospek.
        </div>
        <div class="row g-3">
          <div class="col-12">
            <label class="form-label small fw-semibold">Nama Pelanggan Resmi <span class="text-danger">*</span></label>
            <input name="customerName" type="text" class="form-control" value="${escapeHtml(lead.company && lead.company !== 'Pribadi' ? lead.company : lead.name)}" />
          </div>
          <div class="col-12 col-md-6">
            <label class="form-label small fw-semibold">Tipe Pelanggan</label>
            <select name="customerType" class="form-select">
              ${['Perusahaan', 'Perorangan', 'Lembaga'].map((t) => `<option value="${t}" ${(isCorp ? 'Perusahaan' : 'Perorangan') === t ? 'selected' : ''}>${t}</option>`).join('')}
            </select>
          </div>
          <div class="col-12 col-md-6">
            <label class="form-label small fw-semibold">Kategori</label>
            <select name="category" class="form-select">
              ${cats.map((c) => `<option value="${escapeHtml(c.name)}">${escapeHtml(c.name)}</option>`).join('')}
            </select>
          </div>
          <div class="col-12">
            <label class="form-label small fw-semibold">NIK / NPWP <span class="text-danger">*</span></label>
            <input name="identityNumber" type="text" class="form-control" value="01.550.220.4-017.000" />
          </div>
          <div class="col-12">
            <label class="form-label small fw-semibold">Alamat <span class="text-danger">*</span></label>
            <input name="address" type="text" class="form-control" value="Jakarta Selatan, DKI Jakarta" />
          </div>
          <div class="col-12">
            <div class="form-check">
              <input class="form-check-input" type="checkbox" id="chkCreateOpp" name="createOpportunity" checked />
              <label class="form-check-label small" for="chkCreateOpp">
                Sekaligus buat Peluang Bisnis (${escapeHtml(lead.interestedService)} — ${escapeHtml(String(lead.estimatedValue))})
              </label>
            </div>
          </div>
        </div>
        <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary">Konversi Sekarang</button>
        </div>
      </form>
    `,
    onBind: (modal) => {
      const form = document.getElementById('snConvertLeadForm');
      form.addEventListener('submit', (e) => {
        e.preventDefault();
        clearFormErrors(form);
        const fd = new FormData(form);
        const customerName = String(fd.get('customerName') || '').trim();
        const identityNumber = String(fd.get('identityNumber') || '').trim();
        const address = String(fd.get('address') || '').trim();
        let invalid = false;
        if (!customerName) { setFieldError(form, 'customerName', 'Nama pelanggan wajib diisi.'); invalid = true; }
        if (!identityNumber) { setFieldError(form, 'identityNumber', 'NIK / NPWP wajib diisi.'); invalid = true; }
        if (!address) { setFieldError(form, 'address', 'Alamat wajib diisi.'); invalid = true; }
        if (invalid) return;

        const custCode = generateNextCode('PLG', state.customers.map((c) => c.code));
        const newCust = {
          id: `cust-${Date.now()}`,
          code: custCode,
          name: customerName,
          type: String(fd.get('customerType')),
          primaryContact: lead.name,
          phone: lead.phone,
          email: lead.email,
          identityNumber,
          category: String(fd.get('category')),
          status: 'Aktif',
          address,
          city: 'Jakarta Selatan',
          registeredAt: REFERENCE_TODAY,
          notes: `Dikonversi dari Prospek ${lead.code}. ${lead.notes || ''}`.trim(),
        };
        state.customers.unshift(newCust);

        lead.status = 'Terkonversi';
        lead.convertedCustomerId = newCust.id;
        lead.history.push({ date: REFERENCE_TODAY, status: 'Terkonversi', note: `Dikonversi menjadi pelanggan ${custCode} (${customerName}).` });

        if (fd.get('createOpportunity')) {
          const oppCode = generateNextCode('PLU', state.opportunities.map((o) => o.code));
          state.opportunities.unshift({
            id: `opp-${Date.now()}`,
            code: oppCode,
            title: `${lead.interestedService} — ${customerName}`,
            customerId: newCust.id,
            customerName,
            service: lead.interestedService,
            estimatedValue: lead.estimatedValue || 15000000,
            probability: 60,
            expectedCloseDate: '2026-12-28',
            stage: 'Proposal',
            status: 'Terbuka',
            assignedTo: lead.assignedTo,
            notes: `Peluang dibuat otomatis saat konversi prospek ${lead.code}.`,
            createdAt: REFERENCE_TODAY,
          });
        }

        saveState(state);
        modal.hide();
        showToast(`Prospek berhasil dikonversi menjadi Pelanggan ${custCode}.`);
        renderMainContent();
      });
    },
  });
}

function openOpportunityModal({ editId = null, prefillCustomerId = null } = {}) {
  const existing = editId ? state.opportunities.find((o) => o.id === editId) : null;
  const services = state.settings.services.filter((s) => s.active);
  const stages = ['Kualifikasi', 'Proposal', 'Negosiasi', 'Penutupan'];

  openModal({
    title: existing ? 'Ubah Peluang Bisnis' : 'Tambah Peluang Baru',
    bodyHtml: `
      <form id="snOpportunityForm" novalidate>
        <div class="row g-3">
          <div class="col-12">
            <label class="form-label small fw-semibold">Nama Peluang <span class="text-danger">*</span></label>
            <input name="title" type="text" class="form-control" value="${escapeHtml(existing?.title || '')}" placeholder="Contoh: Akta Jual Beli Ruko Sudirman" />
          </div>
          <div class="col-12 col-md-6">
            <label class="form-label small fw-semibold">Pelanggan <span class="text-danger">*</span></label>
            <select name="customerId" class="form-select">
              ${state.customers.map((c) => `<option value="${escapeHtml(c.id)}" ${(existing?.customerId || prefillCustomerId || state.customers[0]?.id) === c.id ? 'selected' : ''}>${escapeHtml(c.name)} (${escapeHtml(c.code)})</option>`).join('')}
            </select>
          </div>
          <div class="col-12 col-md-6">
            <label class="form-label small fw-semibold">Layanan <span class="text-danger">*</span></label>
            <select name="service" class="form-select">
              ${services.map((s) => `<option value="${escapeHtml(s.name)}" ${(existing?.service || services[0]?.name) === s.name ? 'selected' : ''}>${escapeHtml(s.name)}</option>`).join('')}
            </select>
          </div>
          <div class="col-12 col-md-4">
            <label class="form-label small fw-semibold">Estimasi Nilai (Rp) <span class="text-danger">*</span></label>
            <input name="estimatedValue" type="number" min="0" step="500000" class="form-control" value="${existing ? existing.estimatedValue : 25000000}" />
          </div>
          <div class="col-12 col-md-4">
            <label class="form-label small fw-semibold">Probabilitas (%)</label>
            <input name="probability" type="number" min="0" max="100" class="form-control" value="${existing ? existing.probability : 60}" />
          </div>
          <div class="col-12 col-md-4">
            <label class="form-label small fw-semibold">Target Penutupan</label>
            <input name="expectedCloseDate" type="date" class="form-control" value="${escapeHtml(existing?.expectedCloseDate || '2026-12-20')}" />
          </div>
          <div class="col-12 col-md-6">
            <label class="form-label small fw-semibold">Tahap Pipeline</label>
            <select name="stage" class="form-select">
              ${stages.map((st) => `<option value="${st}" ${(existing?.stage || 'Kualifikasi') === st ? 'selected' : ''}>${st}</option>`).join('')}
            </select>
          </div>
          <div class="col-12 col-md-6">
            <label class="form-label small fw-semibold">Penanggung Jawab</label>
            <select name="assignedTo" class="form-select">
              ${STAFF_MEMBERS.map((m) => `<option value="${escapeHtml(m)}" ${(existing?.assignedTo || STAFF_MEMBERS[0]) === m ? 'selected' : ''}>${escapeHtml(m)}</option>`).join('')}
            </select>
          </div>
          <div class="col-12">
            <label class="form-label small fw-semibold">Catatan</label>
            <textarea name="notes" rows="2" class="form-control">${escapeHtml(existing?.notes || '')}</textarea>
          </div>
        </div>
        <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary">${existing ? 'Simpan Perubahan' : 'Simpan Peluang'}</button>
        </div>
      </form>
    `,
    onBind: (modal) => {
      const form = document.getElementById('snOpportunityForm');
      form.addEventListener('submit', (e) => {
        e.preventDefault();
        clearFormErrors(form);
        const fd = new FormData(form);
        const data = Object.fromEntries(fd.entries());
        if (!String(data.title).trim()) { setFieldError(form, 'title', 'Nama peluang wajib diisi.'); return; }
        const cust = state.customers.find((c) => c.id === data.customerId);
        if (existing) {
          Object.assign(existing, {
            title: data.title.trim(),
            customerId: data.customerId,
            customerName: cust ? cust.name : existing.customerName,
            service: data.service,
            estimatedValue: Math.max(0, Number(data.estimatedValue) || 0),
            probability: Math.min(100, Math.max(0, Number(data.probability) || 0)),
            expectedCloseDate: data.expectedCloseDate,
            stage: data.stage,
            assignedTo: data.assignedTo,
            notes: data.notes.trim(),
          });
          showToast(`Peluang ${existing.code} berhasil diperbarui.`);
        } else {
          const code = generateNextCode('PLU', state.opportunities.map((o) => o.code));
          state.opportunities.unshift({
            id: `opp-${Date.now()}`,
            code,
            title: data.title.trim(),
            customerId: data.customerId,
            customerName: cust ? cust.name : 'Pelanggan',
            service: data.service,
            estimatedValue: Math.max(0, Number(data.estimatedValue) || 0),
            probability: Math.min(100, Math.max(0, Number(data.probability) || 0)),
            expectedCloseDate: data.expectedCloseDate,
            stage: data.stage,
            status: 'Terbuka',
            assignedTo: data.assignedTo,
            notes: data.notes.trim(),
            createdAt: REFERENCE_TODAY,
          });
          showToast(`Peluang ${code} berhasil ditambahkan.`);
        }
        saveState(state);
        modal.hide();
        renderMainContent();
      });
    },
  });
}

function openLostReasonModal(oppId) {
  const opp = state.opportunities.find((o) => o.id === oppId);
  if (!opp) return;
  openModal({
    title: 'Tandai Peluang Kalah',
    size: 'md',
    bodyHtml: `
      <form id="snLostReasonForm" novalidate>
        <p class="small text-secondary mb-3">Catat alasan mengapa peluang <strong>${escapeHtml(opp.title)}</strong> tidak berlanjut.</p>
        <div class="mb-3">
          <label class="form-label small fw-semibold">Alasan Kalah <span class="text-danger">*</span></label>
          <textarea name="reason" rows="3" class="form-control" placeholder="Contoh: Klien menunda transaksi atau memilih jadwal lain..."></textarea>
        </div>
        <div class="d-flex justify-content-end gap-2">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-danger">Simpan Status Kalah</button>
        </div>
      </form>
    `,
    onBind: (modal) => {
      const form = document.getElementById('snLostReasonForm');
      form.addEventListener('submit', (e) => {
        e.preventDefault();
        clearFormErrors(form);
        const reason = String(new FormData(form).get('reason') || '').trim();
        if (!reason) { setFieldError(form, 'reason', 'Alasan kalah wajib diisi.'); return; }
        opp.status = 'Kalah';
        opp.probability = 0;
        opp.lostReason = reason;
        saveState(state);
        modal.hide();
        showToast(`Peluang ${opp.code} ditandai sebagai Kalah.`, 'info');
        renderMainContent();
      });
    },
  });
}

function openActivityModal({ prefillCustomerId = null, prefillLeadId = null, prefillOppId = null } = {}) {
  const types = ['Panggilan Telepon', 'WhatsApp', 'Email', 'Rapat', 'Konsultasi', 'Kunjungan Kantor', 'Lainnya'];
  openModal({
    title: 'Catat Aktivitas Baru',
    bodyHtml: `
      <form id="snActivityForm" novalidate>
        <div class="row g-3">
          <div class="col-12 col-md-8">
            <label class="form-label small fw-semibold">Subjek Aktivitas <span class="text-danger">*</span></label>
            <input name="subject" type="text" class="form-control" placeholder="Contoh: Rapat pembahasan draf AJB" />
          </div>
          <div class="col-12 col-md-4">
            <label class="form-label small fw-semibold">Jenis Aktivitas</label>
            <select name="type" class="form-select">
              ${types.map((t) => `<option value="${t}">${t}</option>`).join('')}
            </select>
          </div>
          <div class="col-12 col-md-6">
            <label class="form-label small fw-semibold">Pelanggan Terkait</label>
            <select name="customerId" class="form-select">
              <option value="">-- Tidak dipilih / Prospek --</option>
              ${state.customers.map((c) => `<option value="${escapeHtml(c.id)}" ${prefillCustomerId === c.id ? 'selected' : ''}>${escapeHtml(c.name)}</option>`).join('')}
            </select>
          </div>
          <div class="col-12 col-md-6">
            <label class="form-label small fw-semibold">Prospek Terkait (Opsional)</label>
            <select name="leadId" class="form-select">
              <option value="">-- Tidak dipilih --</option>
              ${state.leads.map((l) => `<option value="${escapeHtml(l.id)}" ${prefillLeadId === l.id ? 'selected' : ''}>${escapeHtml(l.name)} (${escapeHtml(l.company)})</option>`).join('')}
            </select>
          </div>
          <div class="col-12 col-md-6">
            <label class="form-label small fw-semibold">Tanggal &amp; Waktu</label>
            <input name="activityDate" type="datetime-local" class="form-control" value="${REFERENCE_TODAY}T10:00" />
          </div>
          <div class="col-12 col-md-6">
            <label class="form-label small fw-semibold">Dibuat Oleh</label>
            <select name="createdBy" class="form-select">
              ${STAFF_MEMBERS.map((m) => `<option value="${escapeHtml(m)}">${escapeHtml(m)}</option>`).join('')}
            </select>
          </div>
          <div class="col-12">
            <label class="form-label small fw-semibold">Deskripsi Komunikasi <span class="text-danger">*</span></label>
            <textarea name="description" rows="2" class="form-control" placeholder="Ringkasan pembicaraan atau catatan pertemuan..."></textarea>
          </div>
          <div class="col-12">
            <label class="form-label small fw-semibold">Hasil / Tindak Lanjut</label>
            <input name="outcome" type="text" class="form-control" placeholder="Kesepakatan atau langkah berikutnya" />
          </div>
        </div>
        <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary">Simpan Aktivitas</button>
        </div>
      </form>
    `,
    onBind: (modal) => {
      const form = document.getElementById('snActivityForm');
      form.addEventListener('submit', (e) => {
        e.preventDefault();
        clearFormErrors(form);
        const data = Object.fromEntries(new FormData(form).entries());
        let invalid = false;
        if (!String(data.subject).trim()) { setFieldError(form, 'subject', 'Subjek aktivitas wajib diisi.'); invalid = true; }
        if (!String(data.description).trim()) { setFieldError(form, 'description', 'Deskripsi aktivitas wajib diisi.'); invalid = true; }
        if (invalid) return;

        const cust = state.customers.find((c) => c.id === data.customerId);
        const lead = state.leads.find((l) => l.id === data.leadId);
        const relatedName = cust ? cust.name : lead ? `${lead.name} (${lead.company})` : 'Umum Kantor';

        state.activities.unshift({
          id: `act-${Date.now()}`,
          subject: data.subject.trim(),
          type: data.type,
          customerId: data.customerId || undefined,
          leadId: data.leadId || undefined,
          opportunityId: prefillOppId || undefined,
          relatedName,
          activityDate: data.activityDate || `${REFERENCE_TODAY}T10:00`,
          description: data.description.trim(),
          outcome: data.outcome.trim(),
          createdBy: data.createdBy,
        });
        saveState(state);
        modal.hide();
        showToast('Aktivitas baru berhasil dicatat.');
        renderMainContent();
      });
    },
  });
}

function openFollowUpModal({ prefillCustomerId = null } = {}) {
  openModal({
    title: 'Jadwalkan Tindak Lanjut',
    size: 'md',
    bodyHtml: `
      <form id="snFollowUpForm" novalidate>
        <div class="row g-3">
          <div class="col-12">
            <label class="form-label small fw-semibold">Subjek Tindak Lanjut <span class="text-danger">*</span></label>
            <input name="subject" type="text" class="form-control" placeholder="Contoh: Konfirmasi jadwal tanda tangan akta" />
          </div>
          <div class="col-12 col-md-6">
            <label class="form-label small fw-semibold">Pelanggan Terkait</label>
            <select name="customerId" class="form-select">
              <option value="">-- Pilih Pelanggan --</option>
              ${state.customers.map((c) => `<option value="${escapeHtml(c.id)}" ${prefillCustomerId === c.id ? 'selected' : ''}>${escapeHtml(c.name)}</option>`).join('')}
            </select>
          </div>
          <div class="col-12 col-md-6">
            <label class="form-label small fw-semibold">Atau Prospek Terkait</label>
            <select name="leadId" class="form-select">
              <option value="">-- Pilih Prospek --</option>
              ${state.leads.map((l) => `<option value="${escapeHtml(l.id)}">${escapeHtml(l.name)}</option>`).join('')}
            </select>
          </div>
          <div class="col-12 col-md-6">
            <label class="form-label small fw-semibold">Jadwal Tanggal &amp; Jam <span class="text-danger">*</span></label>
            <input name="scheduledDate" type="datetime-local" class="form-control" value="${REFERENCE_TODAY}T14:00" />
          </div>
          <div class="col-12 col-md-6">
            <label class="form-label small fw-semibold">Prioritas</label>
            <select name="priority" class="form-select">
              ${['Tinggi', 'Sedang', 'Rendah'].map((p) => `<option value="${p}" ${p === 'Sedang' ? 'selected' : ''}>${p}</option>`).join('')}
            </select>
          </div>
          <div class="col-12">
            <label class="form-label small fw-semibold">Penanggung Jawab</label>
            <select name="assignedTo" class="form-select">
              ${STAFF_MEMBERS.map((m) => `<option value="${escapeHtml(m)}">${escapeHtml(m)}</option>`).join('')}
            </select>
          </div>
          <div class="col-12">
            <label class="form-label small fw-semibold">Catatan</label>
            <textarea name="notes" rows="2" class="form-control"></textarea>
          </div>
        </div>
        <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary">Simpan Jadwal</button>
        </div>
      </form>
    `,
    onBind: (modal) => {
      const form = document.getElementById('snFollowUpForm');
      form.addEventListener('submit', (e) => {
        e.preventDefault();
        clearFormErrors(form);
        const data = Object.fromEntries(new FormData(form).entries());
        if (!String(data.subject).trim()) { setFieldError(form, 'subject', 'Subjek tindak lanjut wajib diisi.'); return; }
        const cust = state.customers.find((c) => c.id === data.customerId);
        const lead = state.leads.find((l) => l.id === data.leadId);
        const relatedName = cust ? cust.name : lead ? lead.name : 'Klien Kantor';

        state.followUps.unshift({
          id: `fu-${Date.now()}`,
          subject: data.subject.trim(),
          customerId: data.customerId || undefined,
          leadId: data.leadId || undefined,
          relatedName,
          scheduledDate: data.scheduledDate || `${REFERENCE_TODAY}T14:00`,
          priority: data.priority,
          status: 'Tertunda',
          assignedTo: data.assignedTo,
          notes: data.notes.trim(),
        });
        saveState(state);
        modal.hide();
        showToast('Jadwal tindak lanjut berhasil ditambahkan.');
        renderMainContent();
      });
    },
  });
}

function openRescheduleModal(fuId) {
  const fu = state.followUps.find((f) => f.id === fuId);
  if (!fu) return;
  openModal({
    title: 'Jadwal Ulang Tindak Lanjut',
    size: 'sm',
    bodyHtml: `
      <form id="snRescheduleForm" novalidate>
        <p class="small text-secondary mb-3">${escapeHtml(fu.subject)}</p>
        <div class="mb-3">
          <label class="form-label small fw-semibold">Waktu Jadwal Baru</label>
          <input name="scheduledDate" type="datetime-local" class="form-control" value="${escapeHtml(fu.scheduledDate)}" />
        </div>
        <div class="d-flex justify-content-end gap-2">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary">Simpan Jadwal</button>
        </div>
      </form>
    `,
    onBind: (modal) => {
      const form = document.getElementById('snRescheduleForm');
      form.addEventListener('submit', (e) => {
        e.preventDefault();
        const dt = String(new FormData(form).get('scheduledDate') || '');
        if (!dt) return;
        fu.scheduledDate = dt;
        fu.status = 'Tertunda';
        saveState(state);
        modal.hide();
        showToast('Jadwal tindak lanjut berhasil diperbarui.');
        renderMainContent();
      });
    },
  });
}

function openComplaintModal({ prefillCustomerId = null } = {}) {
  const cats = state.settings.complaintCategories.filter((c) => c.active);
  openModal({
    title: 'Catat Pengaduan Baru',
    size: 'md',
    bodyHtml: `
      <form id="snComplaintForm" novalidate>
        <div class="row g-3">
          <div class="col-12 col-md-6">
            <label class="form-label small fw-semibold">Pelanggan <span class="text-danger">*</span></label>
            <select name="customerId" class="form-select">
              ${state.customers.map((c) => `<option value="${escapeHtml(c.id)}" ${prefillCustomerId === c.id ? 'selected' : ''}>${escapeHtml(c.name)}</option>`).join('')}
            </select>
          </div>
          <div class="col-12 col-md-6">
            <label class="form-label small fw-semibold">Kategori Pengaduan</label>
            <select name="category" class="form-select">
              ${cats.map((c) => `<option value="${escapeHtml(c.name)}">${escapeHtml(c.name)}</option>`).join('')}
            </select>
          </div>
          <div class="col-12">
            <label class="form-label small fw-semibold">Subjek Keluhan <span class="text-danger">*</span></label>
            <input name="subject" type="text" class="form-control" placeholder="Ringkasan keluhan pelanggan" />
          </div>
          <div class="col-12 col-md-6">
            <label class="form-label small fw-semibold">Prioritas</label>
            <select name="priority" class="form-select">
              ${['Tinggi', 'Sedang', 'Rendah'].map((p) => `<option value="${p}" ${p === 'Sedang' ? 'selected' : ''}>${p}</option>`).join('')}
            </select>
          </div>
          <div class="col-12 col-md-6">
            <label class="form-label small fw-semibold">Penanggung Jawab</label>
            <select name="assignedTo" class="form-select">
              ${STAFF_MEMBERS.map((m) => `<option value="${escapeHtml(m)}">${escapeHtml(m)}</option>`).join('')}
            </select>
          </div>
          <div class="col-12">
            <label class="form-label small fw-semibold">Detail Kronologi <span class="text-danger">*</span></label>
            <textarea name="description" rows="3" class="form-control"></textarea>
          </div>
        </div>
        <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary">Simpan Pengaduan</button>
        </div>
      </form>
    `,
    onBind: (modal) => {
      const form = document.getElementById('snComplaintForm');
      form.addEventListener('submit', (e) => {
        e.preventDefault();
        clearFormErrors(form);
        const data = Object.fromEntries(new FormData(form).entries());
        let invalid = false;
        if (!String(data.subject).trim()) { setFieldError(form, 'subject', 'Subjek pengaduan wajib diisi.'); invalid = true; }
        if (!String(data.description).trim()) { setFieldError(form, 'description', 'Detail kronologi wajib diisi.'); invalid = true; }
        if (invalid) return;

        const cust = state.customers.find((c) => c.id === data.customerId);
        const code = generateNextCode('ADU', state.complaints.map((c) => c.code));
        state.complaints.unshift({
          id: `cmp-${Date.now()}`,
          code,
          customerId: data.customerId,
          customerName: cust ? cust.name : 'Pelanggan',
          category: data.category,
          subject: data.subject.trim(),
          description: data.description.trim(),
          priority: data.priority,
          status: 'Terbuka',
          assignedTo: data.assignedTo,
          resolutionNotes: '',
          createdAt: REFERENCE_TODAY,
        });
        saveState(state);
        modal.hide();
        showToast(`Pengaduan ${code} berhasil dicatat.`);
        renderMainContent();
      });
    },
  });
}

function openComplaintDrawer(cmpId) {
  const cmp = state.complaints.find((c) => c.id === cmpId);
  if (!cmp) return;
  document.getElementById('snOffcanvasCode').textContent = cmp.code;
  document.getElementById('snOffcanvasTitle').textContent = cmp.subject;
  const body = document.getElementById('snOffcanvasBody');

  body.innerHTML = `
    <div class="d-flex flex-wrap gap-2 mb-3">
      ${renderBadge(cmp.status)}
      ${renderBadge(cmp.priority)}
      ${renderBadge(cmp.category, 'sn-badge-neutral')}
    </div>
    <div class="mb-3 small">
      <div class="text-secondary">Pelanggan</div>
      <div class="fw-semibold">${escapeHtml(cmp.customerName)}</div>
    </div>
    <div class="mb-3 small">
      <div class="text-secondary">Kronologi Pengaduan</div>
      <div class="p-2.5 rounded border bg-light-subtle mt-1">${escapeHtml(cmp.description)}</div>
    </div>
    <form id="snComplaintUpdateForm" class="border-top pt-3">
      <div class="mb-3">
        <label class="form-label small fw-semibold">Status Penanganan</label>
        <select name="status" class="form-select">
          ${['Terbuka', 'Dalam Proses', 'Selesai', 'Ditutup'].map((s) => `<option value="${s}" ${cmp.status === s ? 'selected' : ''}>${s}</option>`).join('')}
        </select>
      </div>
      <div class="mb-3">
        <label class="form-label small fw-semibold">Penanggung Jawab</label>
        <select name="assignedTo" class="form-select">
          ${STAFF_MEMBERS.map((m) => `<option value="${escapeHtml(m)}" ${cmp.assignedTo === m ? 'selected' : ''}>${escapeHtml(m)}</option>`).join('')}
        </select>
      </div>
      <div class="mb-3">
        <label class="form-label small fw-semibold">Catatan Penyelesaian Internal</label>
        <textarea name="resolutionNotes" rows="3" class="form-control">${escapeHtml(cmp.resolutionNotes || '')}</textarea>
      </div>
      <div class="d-flex justify-content-end gap-2">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="offcanvas">Tutup</button>
        <button type="submit" class="btn btn-primary">Simpan Pembaruan</button>
      </div>
    </form>
  `;

  const offcanvas = getBsOffcanvas();
  offcanvas.show();

  const form = document.getElementById('snComplaintUpdateForm');
  form.addEventListener('submit', (e) => {
    e.preventDefault();
    const data = Object.fromEntries(new FormData(form).entries());
    cmp.status = data.status;
    cmp.assignedTo = data.assignedTo;
    cmp.resolutionNotes = data.resolutionNotes.trim();
    saveState(state);
    offcanvas.hide();
    showToast(`Status pengaduan ${cmp.code} diperbarui menjadi ${cmp.status}.`);
    renderMainContent();
  });
}

function openContactModal(customerId) {
  openModal({
    title: 'Tambah Kontak Pelanggan',
    size: 'md',
    bodyHtml: `
      <form id="snContactForm" novalidate>
        <div class="row g-3">
          <div class="col-12">
            <label class="form-label small fw-semibold">Nama Kontak <span class="text-danger">*</span></label>
            <input name="name" type="text" class="form-control" />
          </div>
          <div class="col-12 col-md-6">
            <label class="form-label small fw-semibold">Jabatan <span class="text-danger">*</span></label>
            <input name="position" type="text" class="form-control" />
          </div>
          <div class="col-12 col-md-6">
            <label class="form-label small fw-semibold">Nomor Telepon <span class="text-danger">*</span></label>
            <input name="phone" type="text" class="form-control" placeholder="+62 812-xxxx-xxxx" />
          </div>
          <div class="col-12">
            <label class="form-label small fw-semibold">Email</label>
            <input name="email" type="email" class="form-control" />
          </div>
        </div>
        <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary">Simpan Kontak</button>
        </div>
      </form>
    `,
    onBind: (modal) => {
      const form = document.getElementById('snContactForm');
      form.addEventListener('submit', (e) => {
        e.preventDefault();
        clearFormErrors(form);
        const data = Object.fromEntries(new FormData(form).entries());
        let invalid = false;
        if (!String(data.name).trim()) { setFieldError(form, 'name', 'Nama kontak wajib diisi.'); invalid = true; }
        if (!String(data.position).trim()) { setFieldError(form, 'position', 'Jabatan wajib diisi.'); invalid = true; }
        if (!validateIndonesianPhone(data.phone)) { setFieldError(form, 'phone', 'Format telepon tidak valid.'); invalid = true; }
        if (invalid) return;

        state.contacts.push({
          id: `cnt-${Date.now()}`,
          customerId,
          name: data.name.trim(),
          position: data.position.trim(),
          phone: data.phone.trim(),
          email: data.email.trim(),
          isPrimary: false,
        });
        saveState(state);
        modal.hide();
        showToast('Kontak tambahan berhasil disimpan.');
        renderMainContent();
      });
    },
  });
}

function openSettingItemModal(groupKey, editId = null) {
  const list = state.settings[groupKey] || [];
  const existing = editId ? list.find((i) => i.id === editId) : null;
  openModal({
    title: existing ? 'Ubah Item Referensi' : 'Tambah Item Referensi',
    size: 'sm',
    bodyHtml: `
      <form id="snSettingItemForm" novalidate>
        <div class="mb-3">
          <label class="form-label small fw-semibold">Nama Item <span class="text-danger">*</span></label>
          <input name="name" type="text" class="form-control" value="${escapeHtml(existing?.name || '')}" />
        </div>
        <div class="mb-3">
          <label class="form-label small fw-semibold">Keterangan</label>
          <textarea name="description" rows="2" class="form-control">${escapeHtml(existing?.description || '')}</textarea>
        </div>
        <div class="form-check form-switch mb-3">
          <input class="form-check-input" type="checkbox" id="chkSettingActive" name="active" ${existing ? (existing.active ? 'checked' : '') : 'checked'} />
          <label class="form-check-label small" for="chkSettingActive">Item Aktif</label>
        </div>
        <div class="d-flex justify-content-end gap-2">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
      </form>
    `,
    onBind: (modal) => {
      const form = document.getElementById('snSettingItemForm');
      form.addEventListener('submit', (e) => {
        e.preventDefault();
        clearFormErrors(form);
        const fd = new FormData(form);
        const name = String(fd.get('name') || '').trim();
        if (!name) { setFieldError(form, 'name', 'Nama item wajib diisi.'); return; }
        const description = String(fd.get('description') || '').trim();
        const active = Boolean(fd.get('active'));

        if (existing) {
          existing.name = name;
          existing.description = description;
          existing.active = active;
          showToast('Item referensi berhasil diperbarui.');
        } else {
          state.settings[groupKey].push({ id: `set-${Date.now()}`, name, description, active });
          showToast('Item referensi baru berhasil ditambahkan.');
        }
        saveState(state);
        modal.hide();
        renderMainContent();
      });
    },
  });
}

function openConfirmModal({ title, message, confirmLabel = 'Hapus', onConfirm }) {
  openModal({
    title,
    size: 'sm',
    bodyHtml: `
      <p class="small text-secondary mb-4">${escapeHtml(message)}</p>
      <div class="d-flex justify-content-end gap-2">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="button" class="btn btn-danger" id="btnConfirmAction">${escapeHtml(confirmLabel)}</button>
      </div>
    `,
    onBind: (modal) => {
      document.getElementById('btnConfirmAction').addEventListener('click', () => {
        onConfirm();
        modal.hide();
      });
    },
  });
}

// ============================================================
// GLOBAL EVENT DELEGATION & INITIALIZATION
// ============================================================

function setupGlobalEvents() {
  // Desktop sidebar collapse
  const btnCollapse = document.getElementById('btnToggleSidebar');
  if (btnCollapse) {
    btnCollapse.addEventListener('click', () => {
      const sidebar = document.getElementById('snSidebar');
      const collapsed = sidebar.classList.toggle('is-collapsed');
      document.body.classList.toggle('sidebar-collapsed', collapsed);
      const icon = btnCollapse.querySelector('i');
      if (icon) {
        icon.className = collapsed
          ? 'ti ti-layout-sidebar-left-expand fs-3'
          : 'ti ti-layout-sidebar-left-collapse fs-3';
      }
      btnCollapse.setAttribute('aria-label', collapsed ? 'Bentangkan sidebar' : 'Ciutkan sidebar');
    });
  }

  // Global search
  const searchInput = document.getElementById('snGlobalSearchInput');
  const searchResults = document.getElementById('snGlobalSearchResults');
  if (searchInput && searchResults) {
    searchInput.addEventListener('input', () => {
      const q = searchInput.value.trim().toLowerCase();
      if (!q) {
        searchResults.classList.remove('show');
        return;
      }
      const matches = [];
      state.customers.forEach((c) => {
        if (c.name.toLowerCase().includes(q) || c.code.toLowerCase().includes(q) || c.phone.toLowerCase().includes(q)) {
          matches.push({ title: c.name, sub: `${c.code} · Pelanggan`, nav: 'customer-detail', id: c.id });
        }
      });
      state.leads.forEach((l) => {
        if (l.name.toLowerCase().includes(q) || l.code.toLowerCase().includes(q) || l.company.toLowerCase().includes(q)) {
          matches.push({ title: l.name, sub: `${l.code} · Prospek`, nav: 'lead-detail', id: l.id });
        }
      });
      state.opportunities.forEach((o) => {
        if (o.title.toLowerCase().includes(q) || o.code.toLowerCase().includes(q)) {
          matches.push({ title: o.title, sub: `${o.code} · Peluang`, nav: 'opportunity-detail', id: o.id });
        }
      });

      const slice = matches.slice(0, 7);
      searchResults.innerHTML =
        slice.length === 0
          ? `<div class="px-3 py-3 text-center text-secondary small">Tidak ada hasil untuk "${escapeHtml(searchInput.value)}"</div>`
          : slice
              .map(
                (m) => `
              <button type="button" class="dropdown-item py-2 border-bottom" data-global-pick data-nav="${m.nav}" data-id="${escapeHtml(m.id)}">
                <div class="fw-medium small text-dark text-truncate">${escapeHtml(m.title)}</div>
                <div class="text-secondary" style="font-size: 11px;">${escapeHtml(m.sub)}</div>
              </button>
            `
              )
              .join('');
      searchResults.classList.add('show');
    });

    document.addEventListener('click', (e) => {
      if (!document.getElementById('snGlobalSearchWrap')?.contains(e.target)) {
        searchResults.classList.remove('show');
      }
    });
  }

  // Reset demo data
  const btnReset = document.getElementById('btnResetDemoData');
  if (btnReset) {
    btnReset.addEventListener('click', () => {
      state = cloneInitial();
      saveState(state);
      ui.page = 'dashboard';
      ui.selectedId = null;
      showToast('Data demo berhasil dikembalikan ke kondisi awal.', 'info');
      renderMainContent();
    });
  }

  // Delegated click handler for navigation & actions
  document.addEventListener('click', (e) => {
    const navTarget = e.target.closest('[data-nav]');
    if (navTarget) {
      ui.page = navTarget.getAttribute('data-nav');
      ui.selectedId = navTarget.getAttribute('data-id') || null;
      if (navTarget.hasAttribute('data-global-pick') && searchInput && searchResults) {
        searchInput.value = '';
        searchResults.classList.remove('show');
      }
      if (navTarget.hasAttribute('data-mobile-nav')) {
        const offEl = document.getElementById('snMobileNav');
        const inst = bsApi()?.Offcanvas?.getInstance(offEl);
        if (inst) inst.hide();
      }
      renderMainContent();
      window.scrollTo({ top: 0, behavior: 'instant' });
      return;
    }

    const pageBtn = e.target.closest('[data-page-target]');
    if (pageBtn && !pageBtn.disabled) {
      const path = pageBtn.getAttribute('data-page-target').split('.');
      ui[path[0]][path[1]] = Number(pageBtn.getAttribute('data-page')) || 1;
      renderMainContent();
      return;
    }

    const actionEl = e.target.closest('[data-action]');
    if (!actionEl) return;
    const action = actionEl.getAttribute('data-action');
    const id = actionEl.getAttribute('data-id');

    switch (action) {
      case 'open-customer-modal':
        openCustomerModal(null);
        break;
      case 'edit-customer':
        openCustomerModal(id);
        break;
      case 'delete-customer': {
        const cust = state.customers.find((c) => c.id === id);
        if (!cust) break;
        openConfirmModal({
          title: 'Hapus Pelanggan',
          message: `Apakah Anda yakin ingin menghapus data pelanggan "${cust.name}"?`,
          onConfirm: () => {
            state.customers = state.customers.filter((c) => c.id !== id);
            saveState(state);
            showToast(`Pelanggan ${cust.name} berhasil dihapus.`, 'info');
            if (ui.page === 'customer-detail') ui.page = 'customers';
            renderMainContent();
          },
        });
        break;
      }
      case 'toggle-customer-adv-filter':
        ui.showCustomerAdvFilter = !ui.showCustomerAdvFilter;
        renderMainContent();
        break;
      case 'reset-customer-filters':
        ui.customerFilter = { search: '', type: '', category: '', status: '', dateFrom: '', page: 1 };
        renderMainContent();
        break;
      case 'export-customers':
        downloadCsv(
          'pelanggan-supernotaris.csv',
          ['Kode', 'Nama', 'Tipe', 'Kontak Utama', 'Telepon', 'Kategori', 'Status', 'Registrasi'],
          state.customers.map((c) => [c.code, c.name, c.type, c.primaryContact, c.phone, c.category, c.status, c.registeredAt])
        );
        showToast('Daftar pelanggan diekspor ke CSV.');
        break;
      case 'switch-customer-tab':
        ui.customerDetailTab = actionEl.getAttribute('data-tab');
        renderMainContent();
        break;
      case 'open-contact-modal':
        openContactModal(actionEl.getAttribute('data-customer-id'));
        break;
      case 'open-lead-modal':
        openLeadModal(null);
        break;
      case 'edit-lead':
        openLeadModal(id);
        break;
      case 'set-lead-view':
        ui.leadViewMode = actionEl.getAttribute('data-mode');
        renderMainContent();
        break;
      case 'export-leads':
        downloadCsv(
          'prospek-supernotaris.csv',
          ['Kode', 'Nama', 'Entitas', 'Layanan', 'Sumber', 'Estimasi Nilai', 'Status', 'PIC'],
          state.leads.map((l) => [l.code, l.name, l.company, l.interestedService, l.source, l.estimatedValue, l.status, l.assignedTo])
        );
        showToast('Daftar prospek diekspor ke CSV.');
        break;
      case 'open-convert-lead-modal':
        openConvertLeadModal(id);
        break;
      case 'open-opportunity-modal':
        openOpportunityModal({ prefillCustomerId: actionEl.getAttribute('data-customer-id') });
        break;
      case 'edit-opportunity':
        openOpportunityModal({ editId: id });
        break;
      case 'set-opp-view':
        ui.oppViewMode = actionEl.getAttribute('data-mode');
        renderMainContent();
        break;
      case 'export-opportunities':
        downloadCsv(
          'peluang-supernotaris.csv',
          ['Kode', 'Nama Peluang', 'Pelanggan', 'Layanan', 'Estimasi Nilai', 'Probabilitas', 'Tahap', 'Status'],
          state.opportunities.map((o) => [o.code, o.title, o.customerName, o.service, o.estimatedValue, o.probability, o.stage, o.status])
        );
        showToast('Daftar peluang diekspor ke CSV.');
        break;
      case 'change-opp-stage-btn': {
        const opp = state.opportunities.find((o) => o.id === id);
        const stage = actionEl.getAttribute('data-stage');
        if (opp && opp.status === 'Terbuka' && stage) {
          opp.stage = stage;
          saveState(state);
          showToast(`Tahap peluang ${opp.code} diubah ke ${stage}.`);
          renderMainContent();
        }
        break;
      }
      case 'mark-opp-won': {
        const opp = state.opportunities.find((o) => o.id === id);
        if (opp) {
          opp.status = 'Menang';
          opp.stage = 'Penutupan';
          opp.probability = 100;
          saveState(state);
          showToast(`Peluang ${opp.code} ditandai sebagai Menang.`);
          renderMainContent();
        }
        break;
      }
      case 'open-lost-reason-modal':
        openLostReasonModal(id);
        break;
      case 'open-activity-modal':
        openActivityModal({
          prefillCustomerId: actionEl.getAttribute('data-customer-id'),
          prefillLeadId: actionEl.getAttribute('data-lead-id'),
          prefillOppId: actionEl.getAttribute('data-opportunity-id'),
        });
        break;
      case 'reset-activity-filters':
        ui.actFilter = { search: '', type: '', customerId: '', leadId: '', opportunityId: '', dateFrom: '', dateTo: '', page: 1 };
        renderMainContent();
        break;
      case 'open-followup-modal':
        openFollowUpModal({ prefillCustomerId: actionEl.getAttribute('data-customer-id') });
        break;
      case 'set-fu-view':
        ui.fuViewMode = actionEl.getAttribute('data-mode');
        renderMainContent();
        break;
      case 'complete-followup': {
        const fu = state.followUps.find((f) => f.id === id);
        if (fu) {
          fu.status = 'Selesai';
          saveState(state);
          showToast(`Tindak lanjut "${fu.subject}" diselesaikan.`);
          renderMainContent();
        }
        break;
      }
      case 'open-reschedule-modal':
        openRescheduleModal(id);
        break;
      case 'open-complaint-modal':
        openComplaintModal({ prefillCustomerId: actionEl.getAttribute('data-customer-id') });
        break;
      case 'open-complaint-drawer':
        openComplaintDrawer(id);
        break;
      case 'export-report-csv':
        downloadCsv(
          'laporan-ringkas-supernotaris.csv',
          ['Kode Peluang', 'Nama Peluang', 'Pelanggan', 'Layanan', 'Estimasi Nilai', 'Tahap', 'Status', 'PIC'],
          state.opportunities.map((o) => [o.code, o.title, o.customerName, o.service, o.estimatedValue, o.stage, o.status, o.assignedTo])
        );
        showToast('Laporan CRM diekspor ke CSV (Excel).');
        break;
      case 'print-report':
        window.print();
        break;
      case 'switch-settings-tab':
        ui.settingsTab = actionEl.getAttribute('data-tab');
        renderMainContent();
        break;
      case 'open-setting-item-modal':
        openSettingItemModal(actionEl.getAttribute('data-group'), null);
        break;
      case 'edit-setting-item':
        openSettingItemModal(actionEl.getAttribute('data-group'), id);
        break;
      case 'delete-setting-item': {
        const group = actionEl.getAttribute('data-group');
        const item = (state.settings[group] || []).find((i) => i.id === id);
        if (!item) break;
        openConfirmModal({
          title: 'Hapus Item Pengaturan',
          message: `Hapus "${item.name}" dari daftar master referensi?`,
          onConfirm: () => {
            state.settings[group] = state.settings[group].filter((i) => i.id !== id);
            saveState(state);
            showToast(`Item "${item.name}" dihapus.`, 'info');
            renderMainContent();
          },
        });
        break;
      }
      default:
        break;
    }
  });

  // Delegated change handler for Kanban stage selects
  document.addEventListener('change', (e) => {
    const sel = e.target.closest('select[data-action]');
    if (!sel) return;
    const action = sel.getAttribute('data-action');
    const id = sel.getAttribute('data-id');

    if (action === 'change-lead-stage') {
      const lead = state.leads.find((l) => l.id === id);
      if (lead && lead.status !== sel.value) {
        lead.status = sel.value;
        lead.history.push({ date: REFERENCE_TODAY, status: sel.value, note: `Tahap diperbarui menjadi ${sel.value}.` });
        saveState(state);
        showToast(`Status prospek ${lead.name} diubah ke ${sel.value}.`);
        renderMainContent();
      }
    } else if (action === 'change-opp-stage') {
      const opp = state.opportunities.find((o) => o.id === id);
      if (opp && opp.status === 'Terbuka') {
        opp.stage = sel.value;
        saveState(state);
        showToast(`Tahap peluang ${opp.code} diubah ke ${sel.value}.`);
        renderMainContent();
      }
    }
  });
}

document.addEventListener('DOMContentLoaded', () => {
  setupGlobalEvents();
  renderMainContent();
});
