import { useCallback, useEffect, useState } from 'react';
import {
  ActivityIndicator, Alert, FlatList, StyleSheet, Text, TouchableOpacity, View,
} from 'react-native';
import { ambilDaftar, GalatApi } from '../api';
import { warnaStatus, warnaTeks, huruf, namaJenis } from '../tema';

export default function ListScreen({ onBuka, onKeluar, onSesiHabis }) {
  const [data, setData] = useState([]);
  const [memuat, setMemuat] = useState(true);
  const [menyegarkan, setMenyegarkan] = useState(false);
  const [galat, setGalat] = useState('');

  const muat = useCallback(async (dariTarik = false) => {
    if (dariTarik) setMenyegarkan(true);
    else setMemuat(true);
    setGalat('');

    try {
      setData(await ambilDaftar());
    } catch (e) {
      if (e instanceof GalatApi && e.status === 401) {
        onSesiHabis(); // token kedaluwarsa atau dicabut -> kembali ke login
        return;
      }
      setGalat(e.message);
    } finally {
      setMemuat(false);
      setMenyegarkan(false);
    }
  }, [onSesiHabis]);

  useEffect(() => {
    muat();
  }, [muat]);

  function konfirmasiKeluar() {
    Alert.alert('Keluar', 'Anda yakin ingin keluar?', [
      { text: 'Batal', style: 'cancel' },
      { text: 'Keluar', style: 'destructive', onPress: onKeluar },
    ]);
  }

  const kosong = galat ? (
    <View style={s.tengah}>
      <Text style={s.galat}>{galat}</Text>
      <TouchableOpacity style={s.tombol} onPress={() => muat()}>
        <Text style={s.tombolTeks}>Coba lagi</Text>
      </TouchableOpacity>
    </View>
  ) : (
    <View style={s.tengah}>
      <Text style={s.abu}>Belum ada permintaan.</Text>
      <Text style={s.abu}>Tarik ke bawah untuk menyegarkan.</Text>
    </View>
  );

  return (
    <View style={{ flex: 1 }}>
      <View style={s.bar}>
        <Text style={s.barJudul}>Daftar Permintaan</Text>
        <TouchableOpacity onPress={konfirmasiKeluar}>
          <Text style={s.keluar}>Keluar</Text>
        </TouchableOpacity>
      </View>

      {memuat ? (
        <View style={s.tengah}><ActivityIndicator size="large" color="#0d6efd" /></View>
      ) : (
        <FlatList
          data={data}
          keyExtractor={(item) => String(item.id)}
          refreshing={menyegarkan}
          onRefresh={() => muat(true)}
          contentContainerStyle={data.length === 0 ? { flexGrow: 1 } : { padding: 12 }}
          ListHeaderComponent={galat && data.length > 0 ? <Text style={s.banner}>{galat}</Text> : null}
          ListEmptyComponent={kosong}
          renderItem={({ item }) => (
            <TouchableOpacity style={s.kartu} onPress={() => onBuka(item.id)}>
              <View style={s.baris}>
                <Text style={s.nomor}>{item.nomor}</Text>
                <View style={[s.lencana, { backgroundColor: warnaStatus[item.status] }]}>
                  <Text style={{ color: warnaTeks(item.status), fontSize: 12, fontWeight: '700' }}>
                    {huruf(item.status)}
                  </Text>
                </View>
              </View>
              <Text style={s.judul}>{item.judul}</Text>
              <Text style={s.abu}>{item.perangkat_daerah} • {namaJenis(item.jenis)}</Text>
              <Text style={s.abu}>Prioritas: {huruf(item.prioritas)}</Text>
            </TouchableOpacity>
          )}
        />
      )}
    </View>
  );
}

const s = StyleSheet.create({
  bar: { flexDirection: 'row', justifyContent: 'space-between', alignItems: 'center', padding: 14, backgroundColor: '#0d6efd' },
  barJudul: { color: '#fff', fontSize: 18, fontWeight: '700' },
  keluar: { color: '#fff', fontWeight: '600' },
  tengah: { flex: 1, justifyContent: 'center', alignItems: 'center', padding: 24 },
  abu: { color: '#6c757d', marginTop: 2 },
  galat: { color: '#dc3545', textAlign: 'center', marginBottom: 12 },
  banner: { backgroundColor: '#f8d7da', color: '#842029', padding: 10, borderRadius: 8, marginBottom: 10 },
  tombol: { backgroundColor: '#0d6efd', paddingVertical: 10, paddingHorizontal: 20, borderRadius: 8 },
  tombolTeks: { color: '#fff', fontWeight: '700' },
  kartu: { backgroundColor: '#fff', borderRadius: 10, padding: 14, marginBottom: 10, elevation: 2 },
  baris: { flexDirection: 'row', justifyContent: 'space-between', alignItems: 'center' },
  nomor: { color: '#6c757d', fontSize: 12 },
  judul: { fontSize: 16, fontWeight: '700', marginVertical: 4 },
  lencana: { paddingHorizontal: 10, paddingVertical: 3, borderRadius: 12 },
});