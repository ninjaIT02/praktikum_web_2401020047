# Rancangan Aplikasi Terintegrasi — Modul 13 (INF11197)

- **Nama:** Muhammad Fadhil Ferdinan
- **NIM:** 2401020047
- **Studi Kasus:** Fitur Pencarian dan Filter Katalog Buku Laboratorium
- **Repository:** https://github.com/ninjaIT02/praktikum_web_2401020047

## 1. Analisis Kebutuhan Pengguna
| Aktor | Masalah | Kebutuhan Terukur |
| :--- | :--- | :--- |
| **Admin** (Petugas Lab) | Daftar buku sulit ditelusuri saat koleksi bertambah | Dapat mencari judul & memfilter kategori via `GET /buku` serta tetap memiliki akses CRUD penuh |
| **Pembaca** (Mahasiswa) | Sulit menemukan buku tertentu secara cepat | Dapat mencari judul & memfilter kategori via `GET /buku` tanpa akses tulis (CRUD) |

## 2. Matriks Hak Akses
| Fitur | Admin | Pembaca | Kriteria Ringkas |
| :--- | :---: | :---: | :--- |
| Login / Logout | Ya | Ya | Kata sandi ber-hash; sesi dihapus saat Keluar |
| Cari Judul (`GET /buku?cari=...`) | Ya | Ya | `cari=Laravel` hanya menampilkan baris `BK002` |
| Filter Kategori (`GET /buku?kategori_id=...`) | Ya | Ya | Kategori `Pemrograman` menampilkan `BK001` dan `BK002` |
| Tambah / Ubah / Hapus (CRUD) | Ya | Tidak | Pembaca tidak melihat kolom Aksi & mendapat HTTP 403 pada URL tulis |

## 3. Skema Basis Data (3 Tabel Tetap)
- `users`: `id (PK)`, `name`, `email (unique)`, `password (hash)`, `role` (`admin` / `pembaca`)
- `kategoris`: `id (PK)`, `nama (unique)` — relasi One-to-Many ke `bukus`
- `bukus`: `id (PK)`, `kode (unique)`, `judul`, `kategori_id (FK -> kategoris.id)`

## 4. Wireframe Rancangan (Acuan Modul 14)
> **Penegasan:** Gambar di bawah ini adalah **wireframe rancangan untuk acuan Blade Modul 14**, bukan hasil program Laravel yang sudah dijalankan pada Minggu 13.![alt text](image.png)

![Wireframe Rancangan Daftar Buku](docs/wireframe_modul13.png)

## 5. Backlog Praktik Individu (Untuk Modul 14)
1. Menambahkan validasi parameter query `cari` pada `BukuController@index`.
2. Mengimplementasikan filter Eloquent dengan relasi `Kategori` pada `BukuController@index`.
3. Memperbarui `resources/views/buku/index.blade.php` dengan form filter `GET` HTML polos sambil mempertahankan `@can('kelola-buku')`.
4. Melakukan pengujian CRUD admin, filter kategori, pencarian judul, input kosong, dan larangan tulis pembaca (HTTP 403).
5. Melakukan commit pada branch `praktik/filter-buku`, penggabungan setelah lulus uji, dan penyusunan laporan Modul 14.

## 6. Kriteria Penerimaan (Acceptance Criteria)
- **AC-01:** Diberikan akun pembaca login dengan data `BK001` dan `BK002`; ketika mengakses `GET /buku?cari=Laravel`; maka hanya baris `BK002` tampil tanpa kolom Aksi.
- **AC-02:** Diberikan akun pembaca login; ketika memilih kategori `Pemrograman` dan klik `Terapkan`; maka `BK001` dan `BK002` tampil tanpa kolom Aksi.
- **AC-03:** Diberikan akun admin login; ketika mencari judul/kategori melalui `GET /buku`; maka hasil filter tampil beserta tautan Tambah Buku dan kolom Aksi.
- **AC-04:** Diberikan pengguna login; ketika mengakses `GET /buku` dengan kolom `cari` kosong dan kategori `Semua`; maka seluruh katalog buku tampil utuh.
- **AC-05:** Diberikan pengguna login; ketika mengirim `cari > 100` karakter atau `kategori_id` tidak terdaftar; maka validasi Laravel menolaknya.
- **AC-06:** Diberikan akun pembaca login; ketika mengakses langsung `/buku/create` atau mengirim POST/PUT/DELETE ke `/buku`; maka middleware `can:kelola-buku` mengembalikan HTTP 403 Forbidden.