import { useCallback, useEffect, useState } from 'react';
import { ActivityIndicator, ScrollView, StyleSheet, Text, TouchableOpacity, View } from 'react-native';
import { ambilDetail, GalatApi } from '../api';
import { warnaStatus, warnaTeks, huruf, namaJenis, waktu, tanggal } from '../tema';

export default function DetailScreen({ id, onKembali, onSesiHabis }) {
  const [p, setP] = useState(null);
  const [memuat, setMemuat] = useState(true);
  const [galat, setGalat] = useState('');

  const muat = useCallback(async () => {
    setMemuat(true);
    setGalat('');
    try {
      setP(await ambilDetail(id));
    } catch (e) {
      if (e instanceof GalatApi && e.status === 401) {
        onSesiHabis();
        return;
      }
      setGalat(e.message);
    } finally {
      setMemuat(false);
    }
  }, [id, onSesiHabis]);

  useEffect(() => {
    muat();
  }, [muat]);

  return (
    <View style={{ flex: 1 }}>
      <View style={s.bar}>
        <TouchableOpacity onPress={onKembali}>
          <Text style={s.kembali}>‹ Kembali</Text>
        </TouchableOpacity>
      </View>

      {memuat ? (
        <View style={s.tengah}><ActivityIndicator size="large" color="#0d6efd" /></View>
      ) : galat ? (
        <View style={s.tengah}>
          <Text style={s.galat}>{galat}</Text>
          <TouchableOpacity style={s.tombol} onPress={muat}>
            <Text style={s.tombolTeks}>Coba lagi</Text>
          </TouchableOpacity>
        </View>
      ) : (
        <ScrollView contentContainerStyle={{ padding: 12 }}>
          <View style={s.kartu}>
            <Text style={s.nomor}>{p.nomor}</Text>
            <Text style={s.judul}>{p.judul}</Text>
            <View style={[s.lencana, { backgroundColor: warnaStatus[p.status] }]}>
              <Text style={{ color: warnaTeks(p.status), fontWeight: '700' }}>{huruf(p.status)}</Text>
            </View>

            <Baris label="Jenis" nilai={namaJenis(p.jenis)} />
            <Baris label="Perangkat daerah" nilai={p.perangkat_daerah} />
            <Baris label="Pemohon" nilai={p.pemohon} />
            <Baris label="Prioritas" nilai={huruf(p.prioritas)} />
            <Baris label="Developer" nilai={p.developer || '-'} />
            <Baris label="Target tanggal" nilai={tanggal(p.target_tanggal)} />
            <Text style={s.label}>Deskripsi</Text>
            <Text>{p.deskripsi}</Text>
          </View>

          <View style={s.kartu}>
            <Text style={s.seksi}>Lampiran</Text>
            {p.lampiran.length === 0 ? <Text style={s.abu}>Tidak ada lampiran.</Text> : null}
            {p.lampiran.map((l) => (
              <Text key={l.id}>• {l.nama_file} ({(l.ukuran / 1024).toFixed(1)} KB)</Text>
            ))}
          </View>

          <View style={s.kartu}>
            <Text style={s.seksi}>Riwayat status</Text>
            {p.riwayat.map((r, i) => (
              <View key={i} style={s.riwayat}>
                <Text style={{ fontWeight: '600' }}>
                  {r.dari ? `${huruf(r.dari)} → ` : ''}{huruf(r.ke)}
                </Text>
                <Text style={s.abu}>{waktu(r.waktu)} oleh {r.oleh}</Text>
                {r.catatan ? <Text>{r.catatan}</Text> : null}
              </View>
            ))}
          </View>
        </ScrollView>
      )}
    </View>
  );
}

function Baris({ label, nilai }) {
  return (
    <View style={{ marginTop: 8 }}>
      <Text style={s.label}>{label}</Text>
      <Text>{nilai}</Text>
    </View>
  );
}

const s = StyleSheet.create({
  bar: { padding: 14, backgroundColor: '#0d6efd' },
  kembali: { color: '#fff', fontSize: 16, fontWeight: '600' },
  tengah: { flex: 1, justifyContent: 'center', alignItems: 'center', padding: 24 },
  galat: { color: '#dc3545', textAlign: 'center', marginBottom: 12 },
  abu: { color: '#6c757d' },
  tombol: { backgroundColor: '#0d6efd', paddingVertical: 10, paddingHorizontal: 20, borderRadius: 8 },
  tombolTeks: { color: '#fff', fontWeight: '700' },
  kartu: { backgroundColor: '#fff', borderRadius: 10, padding: 14, marginBottom: 12, elevation: 2 },
  nomor: { color: '#6c757d', fontSize: 12 },
  judul: { fontSize: 18, fontWeight: '700', marginVertical: 4 },
  lencana: { alignSelf: 'flex-start', paddingHorizontal: 10, paddingVertical: 3, borderRadius: 12, marginBottom: 6 },
  label: { color: '#6c757d', fontSize: 12, marginTop: 8 },
  seksi: { fontWeight: '700', marginBottom: 6 },
  riwayat: { marginBottom: 8, paddingBottom: 8, borderBottomWidth: 1, borderBottomColor: '#eee' },
});