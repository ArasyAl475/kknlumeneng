// Contoh isi rahasia.h. Salin berkas ini menjadi "rahasia.h" (di folder yang sama) lalu isi nilainya.
// rahasia.h tidak ikut Git (lihat .gitignore di folder ini), jadi kata sandi dan kunci tidak tersebar.
#pragma once

const char* WIFI_SSID = "NAMA_WIFI";
const char* WIFI_PASS = "KATA_SANDI_WIFI";

// Harus SAMA PERSIS dengan EWS_API_KEY di file .env yang ada DI SERVER Hostinger.
const char* API_KEY = "ISI_EWS_API_KEY";

// Kata sandi untuk upload program lewat WiFi (OTA). Buat sendiri, minimal 8 karakter, jangan sama
// dengan kata sandi WiFi. Arduino IDE akan menanyakannya setiap upload lewat WiFi.
const char* OTA_PASS = "BUAT_KATA_SANDI_OTA";
