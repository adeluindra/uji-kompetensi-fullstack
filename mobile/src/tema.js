export const warnaStatus = {
  diajukan: '#6c757d',
  diverifikasi: '#0dcaf0',
  ditolak: '#dc3545',
  disetujui: '#0d6efd',
  dikerjakan: '#ffc107',
  selesai: '#198754',
};

// latar terang butuh teks gelap supaya terbaca
export const warnaTeks = (status) =>
  status === 'diverifikasi' || status === 'dikerjakan' ? '#212529' : '#ffffff';

export const huruf = (s) => (s ? s.charAt(0).toUpperCase() + s.slice(1) : '-');

export const namaJenis = (j) => huruf((j || '').replace(/_/g, ' '));

// "2026-12-09T10:00:00+07:00" -> "09/12/2026 10:00" (jam sudah WIB dari server)
export const waktu = (w) =>
  w ? `${w.slice(8, 10)}/${w.slice(5, 7)}/${w.slice(0, 4)} ${w.slice(11, 16)}` : '-';

// "2026-12-31" -> "31/12/2026"
export const tanggal = (t) => (t ? `${t.slice(8, 10)}/${t.slice(5, 7)}/${t.slice(0, 4)}` : '-');