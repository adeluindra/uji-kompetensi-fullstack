import { ambilBaseUrl, ambilToken } from './storage';

export class GalatApi extends Error {
  constructor(pesan, status, errors) {
    super(pesan);
    this.status = status;
    this.errors = errors || null;
  }
}

async function panggil(metode, path, { body, denganToken = true } = {}) {
  const base = await ambilBaseUrl();
  const headers = { Accept: 'application/json' };

  if (body) headers['Content-Type'] = 'application/json';

  if (denganToken) {
    const token = await ambilToken();
    if (token) headers.Authorization = `Bearer ${token}`;
  }

  const kontrol = new AbortController();
  const timer = setTimeout(() => kontrol.abort(), 15000); // batas tunggu 15 detik

  let res;
  try {
    res = await fetch(base + path, {
      method: metode,
      headers,
      body: body ? JSON.stringify(body) : undefined,
      signal: kontrol.signal,
    });
  } catch (e) {
    throw new GalatApi('Tidak dapat terhubung ke server. Periksa koneksi dan alamat server.', 0);
  } finally {
    clearTimeout(timer);
  }

  let json = null;
  try {
    json = await res.json();
  } catch (e) {
    // respons bukan JSON
  }

  if (!res.ok) {
    throw new GalatApi(json?.message || 'Terjadi kesalahan pada server.', res.status, json?.errors);
  }

  return json;
}

export async function login(username, password) {
  const json = await panggil('POST', '/login', { body: { username, password }, denganToken: false });
  return json.data; // { token, token_type, user }
}

export async function logout() {
  await panggil('POST', '/logout');
}

export async function ambilDaftar() {
  const json = await panggil('GET', '/permintaan?per_page=50');
  return json.data;
}

export async function ambilDetail(id) {
  const json = await panggil('GET', `/permintaan/${id}`);
  return json.data;
}