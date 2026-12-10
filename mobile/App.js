import { useCallback, useEffect, useState } from 'react';
import { ActivityIndicator, BackHandler, StatusBar, View } from 'react-native';
import { ambilToken, hapusToken } from './src/storage';
import { logout as apiLogout } from './src/api';
import LoginScreen from './src/screens/LoginScreen';
import ListScreen from './src/screens/ListScreen';
import DetailScreen from './src/screens/DetailScreen';

export default function App() {
  const [layar, setLayar] = useState('memuat'); // memuat | login | daftar | detail
  const [idDipilih, setIdDipilih] = useState(null);

  // Saat aplikasi dibuka: kalau token tersimpan, langsung ke daftar.
  useEffect(() => {
    ambilToken()
      .then((t) => setLayar(t ? 'daftar' : 'login'))
      .catch(() => setLayar('login'));
  }, []);

  // Tombol back Android dari detail kembali ke daftar.
  useEffect(() => {
    const sub = BackHandler.addEventListener('hardwareBackPress', () => {
      if (layar === 'detail') {
        setLayar('daftar');
        return true;
      }
      return false;
    });
    return () => sub.remove();
  }, [layar]);

  const keluar = useCallback(async (panggilServer) => {
    if (panggilServer) {
      try {
        await apiLogout(); // cabut token di server
      } catch (e) {
        // tetap lanjut hapus token lokal walau server tidak terjangkau
      }
    }
    await hapusToken();
    setLayar('login');
  }, []);

  const onKeluar = useCallback(() => keluar(true), [keluar]);
  const onSesiHabis = useCallback(() => keluar(false), [keluar]);

  let isi;
  if (layar === 'memuat') {
    isi = (
      <View style={{ flex: 1, justifyContent: 'center' }}>
        <ActivityIndicator size="large" color="#0d6efd" />
      </View>
    );
  } else if (layar === 'login') {
    isi = <LoginScreen onBerhasil={() => setLayar('daftar')} />;
  } else if (layar === 'daftar') {
    isi = (
      <ListScreen
        onBuka={(id) => { setIdDipilih(id); setLayar('detail'); }}
        onKeluar={onKeluar}
        onSesiHabis={onSesiHabis}
      />
    );
  } else {
    isi = (
      <DetailScreen
        id={idDipilih}
        onKembali={() => setLayar('daftar')}
        onSesiHabis={onSesiHabis}
      />
    );
  }

  return (
    <View style={{ flex: 1, backgroundColor: '#f5f6f8', paddingTop: StatusBar.currentHeight || 0 }}>
      <StatusBar barStyle="dark-content" />
      {isi}
    </View>
  );
}