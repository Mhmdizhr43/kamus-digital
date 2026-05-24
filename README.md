# Panduan Administrator Aplikasi Kamus Sultra

Aplikasi kamus digital berbasis web untuk melestarikan bahasa-bahasa daerah di Sulawesi Tenggara. Dokumen ini berisi panduan lengkap bagi Administrator untuk mengelola data kosakata.

## Fitur Utama Aplikasi

1. **Pencarian Publik:** Halaman depan yang bisa diakses siapa saja untuk mencari arti kata.
2. **Dashboard Admin:** Menampilkan ringkasan total kata dan jumlah bahasa yang terdaftar.
3. **Manajemen Kosakata:** Tambah, Edit, dan Hapus kata secara manual satu per satu.
4. **Import Excel:** Fitur unggulan untuk memasukkan ratusan/ribuan kata sekaligus dari file Excel.
5. **Reset Database:** Fitur untuk menghapus **seluruh** data kosakata (pembersihan total) sebelum melakukan import data baru yang bersih.

---

## Format File Excel (PENTING)

Agar proses **Import Excel** berhasil dan tidak error, file Excel Anda **WAJIB** mengikuti aturan ini:

1. Gunakan baris pertama (Baris 1) sebagai **Judul Kolom (Header)**.
2. Penulisan judul kolom harus **huruf kecil semua** dan **tanpa spasi** (gunakan garis bawah `_`).
3. Urutan kolom adalah sebagai berikut:

| Kolom A | Kolom B | Kolom C | Kolom D |
| --- | --- | --- | --- |
| **bahasa** | **kata_daerah** | **arti_indonesia** | **contoh_kalimat** |

**Penjelasan Isi Kolom:**

* `bahasa`: Nama bahasa daerah (Contoh: *Tolaki, Muna, Wolio, Cia-Cia*).
* `kata_daerah`: Kata dalam bahasa aslinya.
* `arti_indonesia`: Terjemahan dalam Bahasa Indonesia.
* `contoh_kalimat`: Contoh penggunaan kata dalam kalimat (Opsional, boleh dikosongkan).

---

##  Cara Menggunakan Halaman Admin

### 1. Cara Login (Masuk)

1. Buka alamat website diikuti dengan `/login` (Contoh: `kamussultra.com/login`).
2. Masukkan **Email** dan **Password** Admin.
3. Klik tombol **Login**. Anda akan diarahkan ke Dashboard Admin.

### 2. Cara Menambah Data Manual (Satu per Satu)

1. Klik menu **"Data Kosakata"** di bagian atas.
2. Klik tombol Biru **"+Tambah Manual"**.
3. Isi formulir (Kata, Arti, Bahasa, Contoh Kalimat).
4. Klik **Simpan**.

### 3. Cara Update Data Massal (Import Excel)

Gunakan cara ini jika Anda menerima data kamus baru (revisi) dari tim ahli bahasa.

1. Siapkan file Excel sesuai format di atas.
2. Masuk ke menu **"Data Kosakata"**.
3. **(PENTING)** Jika file Excel Anda berisi database lengkap yang baru, sebaiknya klik tombol Merah **"Hapus Semua (Reset)"** terlebih dahulu.
* *Tujuannya:* Agar data lama terhapus bersih dan tidak menumpuk (duplikat) dengan data baru.


4. Setelah database kosong, klik tombol Hijau **" Import Excel"**.
5. Pilih file Excel dari komputer Anda.
6. Klik tombol **"Upload & Proses"**. Tunggu hingga selesai.

### 4. Cara Edit Data

1. Di daftar kosakata, klik tombol Kuning **"Edit"** pada kata yang salah.
2. Perbaiki data yang diinginkan.
3. Klik **Simpan Perubahan**.

### 5. Cara Logout (Keluar)

1. Lihat di pojok kanan atas layar (nama Anda).
2. Klik nama tersebut, lalu pilih menu **"Logout"**.

---

## ❓ Kendala Umum (Troubleshooting)

**Masalah: Muncul halaman "419 Page Expired"**

* **Penyebab:** Halaman sudah terbuka terlalu lama tanpa aktivitas, atau sesi keamanan habis.
* **Solusi:** Refresh (muat ulang) halaman browser Anda, lalu coba Login kembali.

**Masalah: Data Excel gagal di-upload**

* **Penyebab:** Biasanya karena format Judul Kolom (Header) di Excel salah ketik.
* **Solusi:** Pastikan baris pertama Excel bertuliskan persis: `bahasa`, `kata_daerah`, `arti_indonesia`, `contoh_kalimat` (huruf kecil semua).

---

*Dokumentasi Aplikasi Kamus Bahasa Daerah Sultra*