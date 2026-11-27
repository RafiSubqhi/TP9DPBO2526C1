# TUGAS PRAKTIKUM 9 DPBO C1

# JANJI
Saya Rafi Subqhi Nuraziz dengan NIM 2408678 mengerjakan Tugas Praktikum 9 dalam mata kuliah Desain Pemrograman Berorientasi Objek untuk keberkahan-Nya maka saya tidak akan melakukan kecurangan seperti yang telah di spesifikasikan. Aamiin.

---

## Desain Arsitektur MVP

Aplikasi ini menerapkan pola arsitektur Model–View–Presenter (MVP) dengan
pendekatan Strict Passive View yang memisahkan tanggung jawab kode menjadi
tiga lapisan utama dan diikat menggunakan kontrak interface.

* **Model**
  Bertanggung jawab atas koneksi database MySQL melalui PDO dan eksekusi
  kueri menggunakan prepared statement untuk mencegah SQL Injection. Pada
  lapisan ini terdapat class Entity (`Kandidat` dan `Lowongan`) untuk
  membungkus setiap baris hasil kueri menjadi objek PHP melalui method
  `mapRowToKandidat()` dan `mapRowToLowongan()`.
* **View**
  Dibuat pasif sepenuhnya sesuai prinsip Strict Passive View. Tugasnya hanya
  membaca file templat HTML dan mengganti placeholder seperti `{{TABLE_ROWS}}`
  dan `{{TOTAL_DATA}}` menggunakan `str_replace()`. View sama sekali tidak
  mengenal Model maupun class Entity, serta bebas dari `foreach` dan `count()`.
* **Presenter**
  Berperan sebagai pusat kendali sekaligus penghubung antara Model dan View.
  Presenter mengambil daftar objek dari Model, menghitung total data, merakit
  potongan HTML baris tabel `<tr>...</tr>` melalui helper `buildRowHtml()`,
  lalu mengirimkan string HTML siap tampil ke View.
* **Contract Interface**
  Setiap lapisan diikat oleh antarmuka kontrak (`KontrakModel`, `KontrakView`,
  `KontrakPresenter` untuk kandidat, serta `KontrakModelLowongan`,
  `KontrakViewLowongan`, `KontrakPresenterLowongan` untuk lowongan) guna
  memutus ketergantungan langsung antar class konkret.
* **Entry Point**
  File `index.php` dan `lowongan.php` bertugas menerima permintaan HTTP
  `GET` maupun `POST` dari browser, menginstansiasi objek Model, View, dan
  Presenter, lalu memanggil method Presenter sesuai aksi pengguna.

---

## Desain Database

Database yang digunakan bernama `mvp_kandidat_db` dan terdiri dari dua tabel
independen tanpa relasi foreign key.

### Tabel `kandidat`
Menyimpan data pelamar kerja beserta nilai hasil seleksi awal.

| Kolom | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| `id` | `INT` (PK, Auto Increment) | Identitas unik setiap kandidat |
| `nama` | `VARCHAR(100)` | Nama lengkap kandidat |
| `posisi` | `VARCHAR(100)` | Posisi pekerjaan yang dilamar |
| `domisili` | `VARCHAR(100)` | Kota tempat tinggal kandidat |
| `skorTes` | `INT` | Nilai tes seleksi (0–100), acuan urut tertinggi |
| `pengalamanTahun` | `INT` | Lama pengalaman kerja dalam satuan tahun |

### Tabel `lowongan`
Menyimpan daftar posisi pekerjaan yang sedang dibuka oleh perusahaan.

| Kolom | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| `id` | `INT` (PK, Auto Increment) | Identitas unik setiap lowongan |
| `judulPosisi` | `VARCHAR(100)` | Nama posisi pekerjaan yang dibuka |
| `departemen` | `VARCHAR(100)` | Divisi atau departemen terkait |
| `lokasi` | `VARCHAR(100)` | Kota atau sistem penempatan kerja |
| `kuota` | `INT` | Jumlah kebutuhan tenaga kerja |
| `gajiJuta` | `INT` | Estimasi penawaran gaji dalam satuan juta rupiah |

---

## Alur Kerja Program

1. **Alur Read (Menampilkan Data)**
   * Pengguna membuka `index.php` atau `lowongan.php` tanpa parameter `page=form`.
   * Entry point memanggil `tampilkanKandidat()` atau `tampilkanLowongan()`
     pada Presenter.
   * Presenter mengambil seluruh data dari Model (`getAllKandidat()` atau
     `getAllLowongan()`), menghitung total data, dan merakit baris HTML
     `<tr>...</tr>` melalui `buildRowHtml()`.
   * Presenter mengirimkan hasil rakitan ke View untuk digabungkan dengan
     templat HTML dan ditampilkan ke browser.

2. **Alur Create (Menambah Data)**
   * Pengguna menekan tombol Tambah (`?page=form`), lalu Presenter memanggil
     `renderForm()` dengan array kosong untuk menampilkan formulir input.
   * Saat formulir dikirim, browser mengirimkan permintaan `HTTP POST` dengan
     parameter `action` bernilai `'tambah'`.
   * Entry point menangkap input `$_POST` dan meneruskannya ke method
     `tambahKandidat()` atau `tambahLowongan()` di Presenter.
   * Model menjalankan kueri `INSERT` menggunakan prepared statement, lalu
     Presenter mengarahkan ulang browser (*redirect*) ke halaman utama.

3. **Alur Update (Mengubah Data)**
   * Pengguna menekan tombol Edit pada salah satu baris (`?page=form&id={id}`).
   * Presenter mengambil data lama dari Model melalui `getKandidatById()` atau
     `getLowonganById()`, lalu mengirimkannya ke `renderForm()` agar kolom
     input otomatis terisi data lama (*prefill*).
   * Saat tombol Simpan ditekan, permintaan `HTTP POST` dengan `action`
     bernilai `'ubah'` dikirim ke entry point dan diteruskan ke Presenter.
   * Model menjalankan kueri `UPDATE` sesuai `id` menggunakan prepared
     statement, lalu browser diarahkan kembali ke halaman utama.

4. **Alur Delete (Menghapus Data)**
   * Pengguna menekan tombol Hapus pada salah satu baris data.
   * Formulir mengirimkan permintaan `HTTP POST` dengan `action` bernilai
     `'hapus'` beserta `id` baris terkait.
   * Entry point memanggil `hapusKandidat()` atau `hapusLowongan()` di
     Presenter untuk diteruskan ke Model.
   * Model menjalankan kueri `DELETE` berdasarkan `id` menggunakan prepared
     statement, lalu browser diarahkan kembali ke halaman utama.

---

## Dokumentasi Program

Rekaman demonstrasi berjalannya seluruh fitur CRUD pada modul **Kandidat** dan **Lowongan** tersedia pada berkas berikut:
* [Video Dokumentasi Screen Record](dokumentasi/dokumentasi.mp4)