import * as SecureStore from 'expo-secure-store';
import AsyncStorage from '@react-native-async-storage/async-storage';

const KUNCI_TOKEN = 'token_akses';
const KUNCI_URL = 'base_url';

// Nilai awal saja. Pengguna bisa mengubahnya di layar login, tanpa build ulang.
export const URL_BAWAAN = 'http://10.0.2.2:8000/api';

export const simpanToken = (token) => SecureStore.setItemAsync(KUNCI_TOKEN, token);
export const ambilToken = () => SecureStore.getItemAsync(KUNCI_TOKEN);
export const hapusToken = () => SecureStore.deleteItemAsync(KUNCI_TOKEN);

export async function ambilBaseUrl() {
  return (await AsyncStorage.getItem(KUNCI_URL)) || URL_BAWAAN;
}

export function simpanBaseUrl(url) {
  // buang spasi dan garis miring di akhir, supaya "http://x/api/" dan "http://x/api" sama
  return AsyncStorage.setItem(KUNCI_URL, url.trim().replace(/\/+$/, ''));
}