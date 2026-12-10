import { useEffect, useState } from 'react';
import {
  ActivityIndicator, KeyboardAvoidingView, Platform, ScrollView,
  StyleSheet, Text, TextInput, TouchableOpacity, View,
} from 'react-native';
import { login, GalatApi } from '../api';
import { ambilBaseUrl, simpanBaseUrl, simpanToken } from '../storage';

export default function LoginScreen({ onBerhasil }) {
  const [url, setUrl] = useState('');
  const [username, setUsername] = useState('');
  const [password, setPassword] = useState('');
  const [memuat, setMemuat] = useState(false);
  const [galat, setGalat] = useState('');

  useEffect(() => {
    ambilBaseUrl().then(setUrl);
  }, []);

  async function masuk() {
    setGalat('');

    if (!url.trim() || !username.trim() || !password) {
      setGalat('Alamat server, username, dan password wajib diisi.');
      return;
    }

    setMemuat(true);
    try {
      await simpanBaseUrl(url);
      const data = await login(username.trim(), password);
      await simpanToken(data.token);
      onBerhasil();
    } catch (e) {
      if (e instanceof GalatApi && e.errors) {
        setGalat(Object.values(e.errors).flat().join(' '));
      } else {
        setGalat(e.message);
      }
    } finally {
      setMemuat(false);
    }
  }

  return (
    <KeyboardAvoidingView style={{ flex: 1 }} behavior={Platform.OS === 'ios' ? 'padding' : undefined}>
      <ScrollView contentContainerStyle={s.wadah} keyboardShouldPersistTaps="handled">
        <Text style={s.judul}>Permintaan Aplikasi</Text>
        <Text style={s.sub}>Diskominfo Kabupaten Lampung Utara</Text>

        <Text style={s.label}>Alamat server</Text>
        <TextInput
          style={s.input} value={url} onChangeText={setUrl}
          autoCapitalize="none" autoCorrect={false} keyboardType="url"
          placeholder="http://192.168.1.10:8000/api"
        />

        <Text style={s.label}>Username</Text>
        <TextInput
          style={s.input} value={username} onChangeText={setUsername}
          autoCapitalize="none" autoCorrect={false}
        />

        <Text style={s.label}>Password</Text>
        <TextInput
          style={s.input} value={password} onChangeText={setPassword}
          secureTextEntry autoCapitalize="none"
        />

        {galat ? <Text style={s.galat}>{galat}</Text> : null}

        <TouchableOpacity style={[s.tombol, memuat && { opacity: 0.6 }]} onPress={masuk} disabled={memuat}>
          {memuat ? <ActivityIndicator color="#fff" /> : <Text style={s.tombolTeks}>Masuk</Text>}
        </TouchableOpacity>
      </ScrollView>
    </KeyboardAvoidingView>
  );
}

const s = StyleSheet.create({
  wadah: { flexGrow: 1, justifyContent: 'center', padding: 24 },
  judul: { fontSize: 24, fontWeight: '700', color: '#0d6efd' },
  sub: { color: '#6c757d', marginBottom: 24 },
  label: { marginTop: 12, marginBottom: 4, fontWeight: '600' },
  input: { borderWidth: 1, borderColor: '#ced4da', borderRadius: 8, padding: 10, backgroundColor: '#fff' },
  galat: { color: '#dc3545', marginTop: 12 },
  tombol: { backgroundColor: '#0d6efd', padding: 14, borderRadius: 8, marginTop: 20, alignItems: 'center' },
  tombolTeks: { color: '#fff', fontWeight: '700' },
});