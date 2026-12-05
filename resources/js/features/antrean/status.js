export const queueStatuses = {
  menunggu: { label: 'Belum dipanggil', color: '#a16207', background: '#fef9c3', border: '#facc15' },
  dipanggil: { label: 'Sudah dipanggil', color: '#166534', background: '#dcfce7', border: '#86efac' },
  diperiksa: { label: 'Sedang diperiksa', color: '#1e40af', background: '#dbeafe', border: '#93c5fd' },
  selesai: { label: 'Selesai', color: '#6b21a8', background: '#f3e8ff', border: '#d8b4fe' },
  batal: { label: 'Batal', color: '#991b1b', background: '#fee2e2', border: '#fca5a5' },
}

export function displayStatus(status) {
  return queueStatuses[status]
}

export function statusStyle(status) {
  const entry = displayStatus(status)
  return entry && { color: entry.color, backgroundColor: entry.background, borderColor: entry.border }
}
