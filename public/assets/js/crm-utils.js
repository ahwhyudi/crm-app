export const REFERENCE_TODAY = '2026-12-01';

const MONTHS_ID = [
  'Januari',
  'Februari',
  'Maret',
  'April',
  'Mei',
  'Juni',
  'Juli',
  'Agustus',
  'September',
  'Oktober',
  'November',
  'Desember',
];

export function formatIDR(amount) {
  const num = Number.isFinite(Number(amount)) ? Math.round(Number(amount)) : 0;
  const absFormatted = Math.abs(num)
    .toString()
    .replace(/\B(?=(\d{3})+(?!\d))/g, '.');
  return num < 0 ? `-Rp${absFormatted}` : `Rp${absFormatted}`;
}

export function formatCompactIDR(amount) {
  const num = Number(amount) || 0;
  if (Math.abs(num) >= 1_000_000_000) {
    const val = (num / 1_000_000_000).toFixed(1).replace(/\.0$/, '').replace('.', ',');
    return `Rp${val} M`;
  }
  if (Math.abs(num) >= 1_000_000) {
    const val = Math.round(num / 1_000_000);
    return `Rp${val} Jt`;
  }
  return formatIDR(num);
}

export function formatDateID(dateStr) {
  if (!dateStr) return '—';
  const datePart = String(dateStr).split('T')[0];
  const parts = datePart.split('-').map(Number);
  if (parts.length !== 3 || parts.some((n) => Number.isNaN(n))) return dateStr;
  const [year, month, day] = parts;
  const monthName = MONTHS_ID[month - 1] || '';
  return `${String(day).padStart(2, '0')} ${monthName} ${year}`;
}

export function formatDateTimeID(dateTimeStr) {
  if (!dateTimeStr) return '—';
  const [datePart, timeRaw] = String(dateTimeStr).split('T');
  const baseDate = formatDateID(datePart);
  if (!timeRaw) return baseDate;
  const hm = timeRaw.slice(0, 5);
  return `${baseDate}, ${hm} WIB`;
}

export function calculateWeightedValue(estimatedValue, probability) {
  const val = Math.max(0, Number(estimatedValue) || 0);
  const prob = Math.min(100, Math.max(0, Number(probability) || 0));
  return Math.round((val * prob) / 100);
}

export function isFollowUpOverdue(followUp, todayStr = REFERENCE_TODAY) {
  if (!followUp || followUp.status === 'Selesai') return false;
  const d = String(followUp.scheduledDate || '').split('T')[0];
  return Boolean(d) && d < todayStr;
}

export function isFollowUpToday(followUp, todayStr = REFERENCE_TODAY) {
  if (!followUp || followUp.status === 'Selesai') return false;
  const d = String(followUp.scheduledDate || '').split('T')[0];
  return d === todayStr;
}

export function isFollowUpUpcoming(followUp, todayStr = REFERENCE_TODAY) {
  if (!followUp || followUp.status === 'Selesai') return false;
  const d = String(followUp.scheduledDate || '').split('T')[0];
  return Boolean(d) && d > todayStr;
}

export function generateNextCode(prefix, existingCodes = []) {
  let maxNum = 0;
  for (const code of existingCodes) {
    const match = String(code).match(/(\d+)$/);
    if (match) {
      const n = parseInt(match[1], 10);
      if (n > maxNum) maxNum = n;
    }
  }
  return `${prefix}-${String(maxNum + 1).padStart(4, '0')}`;
}

export function validateIndonesianPhone(phone) {
  const cleaned = String(phone || '').replace(/[\s\-()]/g, '');
  return /^(\+62|62|0)[2-9]\d{7,12}$/.test(cleaned);
}

export function validateEmail(email) {
  if (!email) return true;
  return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(String(email).trim());
}

export function escapeHtml(str) {
  return String(str ?? '')
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;')
    .replace(/'/g, '&#39;');
}

export function computeDashboardMetrics(state, todayStr = REFERENCE_TODAY) {
  const customers = state.customers || [];
  const leads = state.leads || [];
  const opportunities = state.opportunities || [];
  const followUps = state.followUps || [];

  const totalCustomers = customers.length;
  const activeCustomers = customers.filter((c) => c.status === 'Aktif').length;
  const newLeads = leads.filter((l) => l.status === 'Baru').length;
  const activeOpportunities = opportunities.filter((o) => o.status === 'Terbuka');
  const activeOpportunityValue = activeOpportunities.reduce(
    (sum, o) => sum + (Number(o.estimatedValue) || 0),
    0
  );
  const followUpsToday = followUps.filter((f) => isFollowUpToday(f, todayStr)).length;
  const overdueFollowUps = followUps.filter((f) => isFollowUpOverdue(f, todayStr)).length;

  const leadStages = [
    'Baru',
    'Dihubungi',
    'Terkualifikasi',
    'Proposal',
    'Negosiasi',
    'Terkonversi',
    'Hilang',
  ];
  const leadFunnel = leadStages.map((stage) => {
    const items = leads.filter((l) => l.status === stage);
    return {
      stage,
      count: items.length,
      value: items.reduce((sum, l) => sum + (Number(l.estimatedValue) || 0), 0),
    };
  });

  const oppStages = ['Kualifikasi', 'Proposal', 'Negosiasi', 'Penutupan'];
  const opportunityPipeline = oppStages.map((stage) => {
    const items = activeOpportunities.filter((o) => o.stage === stage);
    return {
      stage,
      count: items.length,
      value: items.reduce((sum, o) => sum + (Number(o.estimatedValue) || 0), 0),
    };
  });

  const serviceCountMap = new Map();
  for (const lead of leads) {
    if (lead.interestedService) {
      serviceCountMap.set(
        lead.interestedService,
        (serviceCountMap.get(lead.interestedService) || 0) + 1
      );
    }
  }
  for (const opp of opportunities) {
    if (opp.service) {
      serviceCountMap.set(opp.service, (serviceCountMap.get(opp.service) || 0) + 1);
    }
  }

  const totalServiceRequests = Array.from(serviceCountMap.values()).reduce((a, b) => a + b, 0) || 1;
  const serviceDistribution = Array.from(serviceCountMap.entries())
    .map(([service, count]) => ({
      service,
      count,
      percentage: Math.round((count / totalServiceRequests) * 100),
    }))
    .sort((a, b) => b.count - a.count)
    .slice(0, 6);

  return {
    totalCustomers,
    activeCustomers,
    newLeads,
    activeOpportunitiesCount: activeOpportunities.length,
    activeOpportunityValue,
    followUpsToday,
    overdueFollowUps,
    leadFunnel,
    opportunityPipeline,
    serviceDistribution,
  };
}

export function buildCsvContent(headers, rows) {
  const escapeCell = (cell) => {
    const str = String(cell ?? '').replace(/"/g, '""');
    return `"${str}"`;
  };
  return '\uFEFF' + [headers, ...rows].map((row) => row.map(escapeCell).join(',')).join('\n');
}
