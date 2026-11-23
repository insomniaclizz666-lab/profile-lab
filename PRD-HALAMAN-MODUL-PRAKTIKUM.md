# PRODUCT REQUIREMENT DOCUMENT (PRD)
## Fitur: Halaman Modul Praktikum Dinamis, Hierarki Card Mata Kuliah & Secure View-Only Reader
### Platform: Website Profil Laboratorium Sistem Informasi (Wargalab SI - UTM)

---

| Dokumen Kontrol | Keterangan |
| :--- | :--- |
| **Judul Fitur** | Halaman Modul Praktikum: Katalog Card Mata Kuliah, Drill-down Modul, & Secure View-Only Document Viewer |
| **Versi Dokumen** | v1.1.0 (Revisi Struktur Hierarki Card Praktikum) |
| **Status** | *Approved for Engineering Implementation* |
| **Penyusun** | Senior Fullstack Developer (5+ Years Experience) |
| **Target Pengguna** | Mahasiswa, Asisten Laboratorium, Dosen Pengampu, & Superadmin |
| **Teknologi Utama** | Laravel 11/12, Tailwind CSS, Alpine.js, Mozilla PDF.js Engine, Private Storage & Streaming API |
| **Tanggal Revisi** | 16 November 2026 |

---

## 1. Executive Summary & Catatan Revisi Arsitektur

### 1.1 Catatan Revisi Versi 1.1.0 (Hierarki Berbasis Card Praktikum)
Berdasarkan tinjauan alur kebutuhan pengguna, penyajian modul praktikum tidak langsung disajikan dalam satu daftar flat, melainkan menggunakan **pendekatan hierarkis berbasis Mata Kuliah Praktikum (*Course-Centric Drill-down*)**:

1. **Level 1 — Katalog Card Praktikum**: Halaman `/modul-praktikum` pertama kali menyajikan kartu-kartu praktikum yang diselenggarakan laboratorium (contoh: *Algoritma Pemrograman*, *Jaringan Komputer*, *Basis Data Lanjut*, *Rekayasa Perangkat Lunak*, dll.).
2. **Level 2 — Drill-down Modul per Praktikum**: Ketika pengguna mengklik salah satu card praktikum (misal: *Algoritma Pemrograman*), sistem secara interaktif menampilkan daftar seluruh modul yang tersedia khusus untuk praktikum tersebut (misal: *Modul 1: Variabel & Tipe Data*, *Modul 2: Percabangan*, dst.).
3. **Level 3 — Secure View-Only Reader**: Pengguna memilih modul yang ingin dipelajari, lalu sistem membuka antarmuka dokumen pembaca (*reader*) yang **terproteksi tanpa opsi download/print**.

### 1.2 Masalah yang Diselesaikan
* **Beban Kognitif Pengguna (Cognitive Overload)**: Menampilkan puluhan modul dari berbagai mata kuliah secara bersamaan membuat mahasiswa bingung mencari modul praktikumnya sendiri.
* **Organisasi Terstruktur**: Mengelompokkan materi secara rapi per mata kuliah praktikum sesuai semester yang sedang berjalan.
* **Keamanan Hak Cipta (*Copyright Protection*)**: Materi modul tetap tidak dapat diunduh langsung (*view-only*), meminimalisir plagiarisme dan distribusi tanpa hak cipta.
* **Kontrol Konten Terpusat**: Seluruh mata kuliah, modul, dan gambar besar *hero banner* dikelola secara dinamis melalui Dashboard Superadmin.

---

## 2. Alur Pengguna & User Journey

### 2.1 User Journey Map (Revisi V1.1)

```mermaid
journey
    title Perjalanan Pengguna: Menemukan & Membaca Modul Praktikum
    section 1. Navigasi Awal
      Melihat seksi 'Layanan Unggulan' di Web: 5: Mahasiswa
      Klik tombol 'Lihat Modul Praktikum': 5: Mahasiswa
      Tiba di /modul-praktikum dengan Large Hero Banner: 5: Mahasiswa
    section 2. Memilih Card Praktikum
      Melihat grid Card Praktikum (Algo, Jarkom, Basis Data, dll): 5: Mahasiswa
      Memfilter card berdasarkan Semester: 4: Mahasiswa
      Mengklik Card 'Algoritma Pemrograman': 5: Mahasiswa
    section 3. Eksplorasi Modul
      Muncul daftar modul khusus Algoritma Pemrograman: 5: Mahasiswa
      Melihat rincian bab/modul dan versinya: 5: Mahasiswa
      Mengklik 'Baca Modul': 5: Mahasiswa
    section 4. Membaca Dokumen Aman
      Membuka Secure PDF.js Canvas Reader: 5: Mahasiswa
      Membaca materi dengan watermark lab: 5: Mahasiswa
      Mencoba klik kanan/download (diblokir sistem): 2: Mahasiswa
```

---

## 3. Arsitektur Sistem & Diagram Alur Data

```mermaid
graph TD
    A[Halaman Layanan / Beranda] -->|Klik 'Lihat Modul Praktikum'| B[Halaman /modul-praktikum]
    
    subgraph Frontend Halaman Modul
        B --> C[Large Hero Banner Dinamis]
        B --> D[Filter Semester: Semua, Sem 1 - 8]
        B --> E[Grid Card Praktikum: Algoritma, Jarkom, dll]
        E -->|Klik Card Praktikum| F[Modal / Drawer / Expanded View: Daftar Modul Praktikum Terpilih]
        F -->|Pilih Modul & Klik 'Baca Online'| G[Secure View-Only Reader Canvas]
    end

    subgraph Security & DRM Layer
        G --> H[PDF.js HTML5 Canvas Rendering]
        G --> I[Interaction Blocker: Anti-Right Click, Anti-Hotkey, Print Blocker]
        G --> J[Dynamic Watermark: IP, Waktu, Hak Cipta Lab]
        G --> K[Private Stream API: /api/modul/stream]
    end

    subgraph Superadmin Dashboard CMS
        L[Dashboard Superadmin] --> M[Pengaturan Hero Banner Halaman]
        L --> N[Kelola Mata Kuliah Praktikum]
        L --> O[Kelola Berkas & Versi Modul]
        O --> P[(Private Storage: storage/app/private/)]
    end

    K --> P
```

---

## 4. Spesifikasi Fungsional Terperinci

### 4.1 Trigger & Entry Point (Pembaruan Komponen Eksisting)
* **Elemen**: Tombol pada kartu "Layanan Unggulan: Praktikum Terpadu dengan Asisten Terseleksi".
* **Aksi Interaksi**:
  * Mengarahkan ke rute publik: `route('modul.index')` (URI: `/modul-praktikum`).
  * Gaya tombol tetap selaras dengan identitas website: Background `#1E3A8A` (Hover `#1E40AF`), rounded-xl, teks putih, ikon panah ke kanan (`M14 5l7 7m0 0l-7 7m7-7H3`), active scale effect `active:scale-95`.

---

### 4.2 Large Hero Banner Dinamis (Dikelola Superadmin)
Komponen pembuka visual berukuran besar pada halaman `/modul-praktikum` yang dapat diubah sepenuhnya via Superadmin Dashboard:
1. **Dimensi Visual**: Ketinggian desktop 380px – 440px (aspek rasio ~ 21:9 atau 16:7), responsif mobile (16:9).
2. **Karakteristik Visual**:
   * **Background Image**: Gambar gedung laboratorium atau ruang praktikum modern beresolusi tinggi, dapat diunggah melalui Dashboard Superadmin.
   * **Dark Slate/Navy Gradient Overlay**: `bg-gradient-to-r from-slate-950/85 via-blue-950/70 to-slate-900/60` untuk menjamin keterbacaan teks (*high contrast*).
   * **Pill Badge Dinamis**: Badge bertema *glassmorphism* (misal: `"Katalog Akademik & Riset Laboratorium"`).
   * **Headline (H1)**: Teks judul utama dinamis (Default: *"Modul Praktikum & Panduan Riset Terstandar"*).
   * **Subheadline**: Teks penjelas dinamis (Default: *"Eksplorasi silabus dan petunjuk praktikum resmi Laboratorium Sistem Informasi UTM per mata kuliah."*).
   * **Statistik Cepat**: Badge mengambang yang menampilkan total mata kuliah praktikum aktif dan total modul yang tersedia.

---

### 4.3 Level 1: Katalog Card Mata Kuliah Praktikum (*Course Cards*)

Halaman utama menyajikan kartu-kartu mata kuliah praktikum secara modular.

#### Contoh Card yang Tampil:
* **Algoritma Pemrograman** (Semester 1 / 2 • Lab SI A)
* **Jaringan Komputer** (Semester 3 • Lab SI B)
* **Basis Data Lanjut** (Semester 3 • Lab SI A)
* **Rekayasa Perangkat Lunak** (Semester 4 • Lab SI C)
* **Pemrograman Web Terpadu** (Semester 5 • Lab SI B)

#### Anatomi & Komponen Card Praktikum:
1. **Header Card Visual**:
   * Latar gradien bernuansa *Navy to Deep Blue* (`from-[#1E3A8A] to-[#1E40AF]`).
   * Watermark ikon visual/kode lab (misal: icon terminal `</>` untuk Algoritma, icon server/cloud untuk Jaringan Komputer, icon database untuk Basis Data).
   * Badge Semester & SKS: `Semester 1 • 3 SKS`.
   * Badge Status: `Aktif` dengan indikator green dot (`bg-emerald-500 animate-pulse`).
2. **Body Card**:
   * **Nama Mata Kuliah**: Teks tebal berwarna `#1E3A8A`, hover transition ke `#D97706`.
   * **Informasi Laboratorium**: Lokasi ruang lab dan dosen/koordinator praktikum.
   * **Indikator Ketersediaan Modul**: Pill badge bertema aksen (contoh: `📘 6 Modul Praktikum Tersedia`).
3. **Footer Card / Call to Action**:
   * Tombol Interaktif: **"Lihat Daftar Modul →"** (Warna Navy `#1E3A8A` atau Aksen Emas `#F59E0B`).
   * Aksi: Saat diklik, memicu pembukaan **Level 2: Daftar Modul Praktikum**.

---

### 4.4 Level 2: Drill-down Daftar Modul per Praktikum Terpilih

Ketika pengguna memilih salah satu Card Praktikum (misal: *Algoritma Pemrograman*), sistem membuka antarmuka detail (*Interactive Drawer* atau *Modal Explorer* bernuansa modern).

#### Informasi yang Disajikan pada Level 2:
1. **Header Praktikum Terpilih**:
   * Nama Mata Kuliah: *Algoritma Pemrograman*.
   * Dosen Pengampu & Koordinator Asisten Lab.
   * Deskripsi umum capaian praktikum mata kuliah tersebut.
2. **Daftar Modul (*List of Modules*)**:
   Tabel atau daftar kartu modul praktikum yang telah diurutkan berdasarkan pertemuan/bab:
   * **Modul 01**: *Pengenalan Algoritma, Flowchart, dan Instalasi Dev-C++* (Versi: `v1.2` • Tanggal Rilis: `10 Okt 2026`).
   * **Modul 02**: *Tipe Data, Variabel, dan Operasi I/O* (Versi: `v1.1` • Tanggal Rilis: `17 Okt 2026`).
   * **Modul 03**: *Struktur Kontrol Percabangan (If-Else, Switch-Case)* (Versi: `v1.0`).
   * **Modul 04**: *Perulangan dan Looping Terstruktur* (Versi: `v1.0`).
   * **Modul 05**: *Array Satu & Dua Dimensi* (Versi: `v1.0`).
   * **Modul 06**: *Fungsi dan Prosedur Modular* (Versi: `v1.0`).
3. **Aksi Pembacaan pada Setiap Baris Modul**:
   * Tombol **"Buka Modul (Baca Online) 👁️"** (Warna Amber `#F59E0B`, Hover `#D97706`).
   * Badge keamanan: `🔒 Mode Dilindungi (View-Only)`.
   * **PENTING**: **TIDAK ADA TOMBOL UNDUH / DOWNLOAD**.

---

### 4.5 Level 3: Secure View-Only Reader (*Anti-Download Engine*)

> [!IMPORTANT]
> **Jaminan Bebas Download (Zero Download Policy):**
> Sistem sama sekali tidak menyajikan berkas mentah melalui URL publik atau PDF viewer bawaan browser yang memiliki fitur unduh. Dokumen dirender secara proprietary via HTML5 `<canvas>`.

#### 1. Rendering Menggunakan Mozilla PDF.js pada HTML5 Canvas
* Berkas PDF dibaca secara asynchronous melalui ArrayBuffer via stream API aman.
* Setiap halaman PDF dikonversi menjadi pixel bitmap di dalam tag `<canvas>`.
* Karena berbentuk bitmap canvas, teks tidak dapat diblok, di-copy-paste, atau disimpan sebagai file PDF.

#### 2. Dynamic Canvas Watermark
* Saat canvas digambar, sistem membubuhkan cap air (*watermark*) semi-transparan (opacity 14%) menyilang diagonal di setiap halaman:
  ```
  LABORATORIUM SISTEM INFORMASI - UNIVERSITAS TRUNOJOYO MADURA
  HAK CIPTA DILINDUNGI • PENGGUNA: [IP_ADDRESS] • TANGGAL: [TANGGAL_AKSES]
  ```

#### 3. Frontend Guardrails (Pencegahan Interaksi)
* **Disable Context Menu**: Mencegah klik kanan di seluruh layar reader (`event.preventDefault()`).
* **Shortcut Interceptor**: Menahan kombinasi tombol sistem:
  * `Ctrl+S` / `Cmd+S` (Penyimpanan berkas lokal).
  * `Ctrl+P` / `Cmd+P` (Pencetakan fisik/PDF printer).
  * `Ctrl+U` / `Cmd+U` (Melihat source code).
  * `Ctrl+Shift+I` / `F12` (Inspect Element).
* **CSS Print Blocker**:
  ```css
  @media print {
      body {
          display: none !important;
      }
  }
  ```
  Jika pengguna menekan tombol print secara paksa dari browser menu, hasil cetak yang keluar adalah halaman putih kosong total.

#### 4. Custom Toolbar Pembaca (Steril Tombol Download/Print)
* **Navigasi Halaman**: Tombol `Sebelumnya`, `Selanjutnya`, dan kotak input `Halaman X dari Y`.
* **Zoom Control**: `Zoom In (+)`, `Zoom Out (-)`, dan `Fit to Screen (100%)`.
* **Mode Layar Penuh (*Fullscreen*)**: Memaksimalkan kenyamanan membaca materi praktikum.
* **Tombol Tutup / Kembali**: Menutup viewer dan kembali ke daftar modul praktikum.

---

### 4.6 Dashboard Manajemen Superadmin (CMS)

Superadmin memiliki kendali penuh atas hierarki data dan elemen visual:

#### 1. Pengaturan Large Hero Banner Halaman Modul
* Sub-panel di Dashboard Superadmin:
  * Form upload gambar banner (Maksimal 5 MB, rekomendasi dimensi 1920×600 px, dukungan WebP, JPG, PNG).
  * Field teks Judul Utama Banner (*Headline*).
  * Field teks Sub-judul / Deskripsi Banner (*Subheadline*).
  * Field teks Floating Pill Badge.
  * Tombol *Pratinjau Banner* dan *Simpan Perubahan*.

#### 2. Manajemen Mata Kuliah Praktikum (Level 1)
* CRUD Mata Kuliah:
  * Nama Mata Kuliah Praktikum (misal: *Algoritma Pemrograman*, *Jaringan Komputer*).
  * Semester (1 s/d 8) & Jumlah SKS.
  * Ruang Laboratorium pengampu (Lab SI A, Lab SI B, dll).
  * Dosen Pengampu & Asisten Koordinator.
  * Ikon / Kategori Praktikum.
  * Status Aktif / Tidak Aktif.

#### 3. Manajemen Modul Praktikum (Level 2)
* CRUD Berkas Modul:
  * Dropdown Pilihan Mata Kuliah (berelasi ke Level 1).
  * Nomor / Urutan Modul (misal: Modul 1, Modul 2, dst).
  * Judul Modul (misal: *Dasar-Dasar Routing Statis & Dinamis*).
  * Nomor Versi (misal: `1.0`, `1.1`, `2.0`).
  * Deskripsi Ringkas / Silabus Pembahasan.
  * Upload Berkas Dokumen PDF (Disimpan ke `storage/app/private/modul_praktikum/`).
  * Status Publikasi: *Published* (Langsung tampil di web) atau *Draft* (Disembunyikan).

---

## 5. Keselarasan Tema & Desain UI/UX

Mengacu pada panduan desain yang telah diterapkan di Wargalab SI UTM:

| Elemen Desain | Standar Token | Penerapan pada Fitur Ini |
| :--- | :--- | :--- |
| **Warna Utama** | `#1E3A8A` (*Navy Blue*) | Header card praktikum, navbar, judul mata kuliah, aksen tombol sekunder. |
| **Warna Latar Lembut** | `#EFF6FF` (*Soft Blue*) | Background badge semester, kontainer icon card praktikum. |
| **Warna Aksen** | `#F59E0B` (*Golden Amber*) | Tombol aksi utama "Lihat Daftar Modul" & "Buka Modul (Baca Online)". |
| **Warna Aksen Hover** | `#D97706` (*Deep Amber*) | Efek hover tombol aksi dan highlight link aktif. |
| **Warna Status Aktif** | `#10B981` (*Emerald Green*) | Indikator live status praktikum aktif berjalan pada semester berjalan. |
| **Warna Latar Halaman**| `#F8FAFC` (*Slate 50*) | Background seksi grid card praktikum agar kartu putih kontras jelas. |
| **Sudut Melengkung** | `rounded-2xl` & `rounded-3xl` | Card mata kuliah, hero banner kontainer, dan modal viewer dokumen. |
| **Elevasi Bayangan** | `shadow-md shadow-blue-900/10` | Efek hover kartu naik ke atas (`hover:-translate-y-1.5 hover:shadow-xl`). |

---

## 6. Spesifikasi Wireframe & Layout Visual

### 6.1 Layout Halaman Utama: `/modul-praktikum` (Level 1 - Card Praktikum)

```
+----------------------------------------------------------------------------------------------------+
|                                         NAVBAR UTAMA LAB                                           |
+----------------------------------------------------------------------------------------------------+
|                                                                                                    |
|  [ LARGE HERO BANNER - DINAMIS ] (Tinggi: 420px, Foto Lab + Dark Navy Gradient Overlay)            |
|                                                                                                    |
|     (•) 15+ Praktikum Aktif Semester Ini [Pill Glassmorphism]                                      |
|     MODUL PRAKTIKUM & PANDUAN RISET TERPADU [H1 Bold White]                                        |
|     Pilih mata kuliah praktikum di bawah untuk mengakses modul resmi secara digital dan terstruktur|
|                                                                                                    |
+----------------------------------------------------------------------------------------------------+
|  [ FILTER BAR SEMESTER ]                                                                           |
|                                                                                                    |
|  [ 🔍 Cari mata kuliah praktikum... ]  [ Semua ] [ Sem 1 ] [ Sem 2 ] [ Sem 3 ] [ Sem 4 ] [ Sem 5 ]  |
+----------------------------------------------------------------------------------------------------+
|                                                                                                    |
|  [ GRID CARD MATA KULIAH PRAKTIKUM ]                                                               |
|                                                                                                    |
|  +------------------------------+  +------------------------------+  +---------------------------+ |
|  | [Header Navy: Lab SI A]      |  | [Header Navy: Lab SI B]      |  | [Header Navy: Lab SI A]   | |
|  | Semester 1 • 3 SKS  (• Aktif)|  | Semester 3 • 3 SKS  (• Aktif)|  | Semester 3 • 3 SKS (• Akt)| |
|  |                              |  |                              |  |                           | |
|  | ALGORITMA PEMROGRAMAN        |  | JARINGAN KOMPUTER            |  | BASIS DATA LANJUT         | |
|  | Lab Sistem Informasi A       |  | Lab Sistem Informasi B       |  | Lab Sistem Informasi A    | |
|  | Dosen: Budi Santoso, M.Kom   |  | Dosen: Dian Wijaya, M.T      |  | Dosen: Ahmad Fauzi, M.Kom | |
|  |                              |  |                              |  |                           | |
|  | 📘 6 Modul Tersedia          |  | 📘 8 Modul Tersedia          |  | 📘 5 Modul Tersedia       | |
|  | ---------------------------- |  | ---------------------------- |  | ------------------------- | |
|  | [ Lihat Daftar Modul → ]     |  | [ Lihat Daftar Modul → ]     |  | [ Lihat Daftar Modul → ]  | |
|  +------------------------------+  +------------------------------+  +---------------------------+ |
|                                                                                                    |
+----------------------------------------------------------------------------------------------------+
```

---

### 6.2 Layout Modal / Drawer: Daftar Modul per Praktikum (Level 2 - Drill-down)

```
+----------------------------------------------------------------------------------------------------+
|  [ MODAL DETAIL PRAKTIKUM: ALGORITMA PEMROGRAMAN ]                                    [ ✕ Tutup ] |
|  Semester 1 • 3 SKS • Ruang Lab SI A • Dosen: Budi Santoso, M.Kom                                  |
|  Deskripsi: Mempelajari dasar logika algoritma, tipe data, struktur kontrol percabangan & fungsi.   |
+----------------------------------------------------------------------------------------------------+
|                                                                                                    |
|  DAFTAR MODUL PRAKTIKUM TERSEDIA (6 Berkas):                                                       |
|                                                                                                    |
|  +-----------------------------------------------------------------------------------------------+ |
|  | Modul 01: Pengenalan Algoritma, Flowchart & Lingkungan Dev-C++                                | |
|  | Versi: v1.2 • Pembaruan: 12 Okt 2026 • 24 Halaman                                             | |
|  | [ 👁️ Buka Modul (Baca Online) ]   🔒 Dilindungi (View-Only)                                   | |
|  +-----------------------------------------------------------------------------------------------+ |
|                                                                                                    |
|  +-----------------------------------------------------------------------------------------------+ |
|  | Modul 02: Tipe Data, Variabel, Ekspresi, dan Operasi Input/Output                             | |
|  | Versi: v1.1 • Pembaruan: 19 Okt 2026 • 18 Halaman                                             | |
|  | [ 👁️ Buka Modul (Baca Online) ]   🔒 Dilindungi (View-Only)                                   | |
|  +-----------------------------------------------------------------------------------------------+ |
|                                                                                                    |
|  +-----------------------------------------------------------------------------------------------+ |
|  | Modul 03: Struktur Kontrol Percabangan (If, If-Else, Nested If, Switch)                         | |
|  | Versi: v1.0 • Pembaruan: 26 Okt 2026 • 22 Halaman                                             | |
|  | [ 👁️ Buka Modul (Baca Online) ]   🔒 Dilindungi (View-Only)                                   | |
|  +-----------------------------------------------------------------------------------------------+ |
|                                                                                                    |
+----------------------------------------------------------------------------------------------------+
```

---

### 6.3 Layout Secure Document Reader (Level 3 - View-Only Reader)

```
+----------------------------------------------------------------------------------------------------+
| [← Kembali ke Daftar Modul] | Modul 01: Algoritma Pemrograman (v1.2) | 🔒 Status: View-Only Reader  |
| -------------------------------------------------------------------------------------------------- |
| [< Prev] [ Halaman 2 dari 24 ] [Next >]  |  [➖ Zoom Out] [ 100% ] [➕ Zoom In]  |  [⛶ Fullscreen]   |
+----------------------------------------------------------------------------------------------------+
|                                                                                                    |
|        +----------------------------------------------------------------------------------+        |
|        |                                                                                  |        |
|        |                           HTML5 <canvas> CONTAINER                               |        |
|        |                                                                                  |        |
|        |           [ Tampilan Halaman Dokumen Modul Ter-render Sebagai Bitmap ]           |        |
|        |                                                                                  |        |
|        |          / / /  WARGALAB SI UTM • PRATINJAU DILINDUNGI HAK CIPTA  / / /          |        |
|        |                 Akses: 192.168.1.50 • 16-11-2026 17:30 WIB                       |        |
|        |                                                                                  |        |
|        +----------------------------------------------------------------------------------+        |
|                                                                                                    |
+----------------------------------------------------------------------------------------------------+
```

---

## 7. Arsitektur Data & Model Database

### 7.1 Relasi Basis Data (ERD)

```mermaid
erDiagram
    RUANG_LAB ||--o{ MATA_KULIAH_PRAKTIKUM : menyelenggarakan
    MATA_KULIAH_PRAKTIKUM ||--o{ MODUL_PRAKTIKUM : memiliki
    PENGATURAN_HALAMAN ||--o{ PENGATURAN_HALAMAN : konfigurasi

    MATA_KULIAH_PRAKTIKUM {
        bigint id PK
        bigint ruang_lab_id FK
        string nama
        string slug
        int semester
        int sks
        string status
        string hari
        time jam_mulai
        time jam_selesai
        string kelas
        string dosen_pengampu
        text deskripsi
        timestamps created_updated
    }

    MODUL_PRAKTIKUM {
        bigint id PK
        bigint mata_kuliah_id FK
        int urutan
        string judul
        string slug
        string file_path
        string versi
        text ringkasan
        int total_views
        boolean is_published
        timestamps created_updated
    }

    PENGATURAN_HALAMAN {
        bigint id PK
        string page_key UK
        string hero_image_path
        string hero_title
        string hero_subtitle
        string hero_badge_text
        timestamps created_updated
    }
```

### 7.2 Migrasi Database Baru / Modifikasi

#### 1. Migrasi Pengaturan Halaman Banner (`pengaturan_halaman`)
```php
Schema::create('pengaturan_halaman', function (Blueprint $table) {
    $table->id();
    $table->string('page_key', 50)->unique(); // 'modul_praktikum_hero'
    $table->string('hero_image_path')->nullable();
    $table->string('hero_title')->default('Modul Praktikum & Panduan Riset Terpadu');
    $table->text('hero_subtitle')->nullable();
    $table->string('hero_badge_text')->default('15+ Praktikum Aktif');
    $table->boolean('is_active')->default(true);
    $table->timestamps();
});
```

#### 2. Migrasi Penyempurnaan `mata_kuliah_praktikum` & `modul_praktikum`
```php
Schema::table('mata_kuliah_praktikum', function (Blueprint $table) {
    if (!Schema::hasColumn('mata_kuliah_praktikum', 'slug')) {
        $table->string('slug')->nullable()->after('nama');
    }
    if (!Schema::hasColumn('mata_kuliah_praktikum', 'deskripsi')) {
        $table->text('deskripsi')->nullable()->after('dosen_pengampu');
    }
});

Schema::table('modul_praktikum', function (Blueprint $table) {
    if (!Schema::hasColumn('modul_praktikum', 'urutan')) {
        $table->integer('urutan')->default(1)->after('mata_kuliah_id');
    }
    if (!Schema::hasColumn('modul_praktikum', 'ringkasan')) {
        $table->text('ringkasan')->nullable()->after('versi');
    }
    if (!Schema::hasColumn('modul_praktikum', 'is_published')) {
        $table->boolean('is_published')->default(true)->after('file_path');
    }
    if (!Schema::hasColumn('modul_praktikum', 'total_views')) {
        $table->unsignedInteger('total_views')->default(0)->after('is_published');
    }
});
```

---

## 8. Spesifikasi Rute & Endpoint

| HTTP Method | Endpoint URI | Nama Rute | Akses / Middleware | Deskripsi Fungsi |
| :--- | :--- | :--- | :--- | :--- |
| `GET` | `/modul-praktikum` | `modul.index` | Publik (`web`) | Menampilkan Hero Banner & Grid Card Mata Kuliah Praktikum |
| `GET` | `/api/praktikum/{mataKuliah}/modul` | `modul.api.list` | Publik (`web`) | Mengambil JSON daftar modul dari mata kuliah yang dipilih |
| `GET` | `/modul-praktikum/{modul}/reader` | `modul.reader` | Publik (`web`) | Menampilkan view reader dokumen terproteksi |
| `GET` | `/api/modul/{modul}/stream` | `modul.stream` | Publik (`web, signed`) | Mengalirkan binary file PDF secara aman ke canvas pembaca |
| `POST` | `/admin/modul/banner` | `admin.modul.banner.update` | `auth, role:superadmin` | Mengubah gambar dan teks hero banner modul |
| `POST` | `/admin/modul` | `admin.modul.store` | `auth, role:admin,superadmin` | Mengunggah modul baru ke private storage |
| `PATCH` | `/admin/modul/{modul}` | `admin.modul.update` | `auth, role:admin,superadmin` | Mengubah judul, urutan, atau file modul |
| `DELETE` | `/admin/modul/{modul}` | `admin.modul.destroy` | `auth, role:admin,superadmin` | Menghapus data modul dan berkas fisiknya |

---

## 9. Non-Functional Requirements (NFR)

1. **Integritas Anti-Download**:
   * File modul tidak disimpan di public symlink (`public/storage`). File berada di `storage/app/private/` dan hanya dapat dibaca melalui streaming byte terautentikasi dengan header `Content-Disposition: inline`.
   * Script pencegah download berjalan aktif di level browser pengguna (blokir shortcut, klik kanan, dan CSS print).
2. **Kinerja & Responsivitas Interaksi**:
   * Perpindahan dari Card Praktikum menuju daftar modul harus berjalan instan (< 150ms) menggunakan Alpine.js / state client-side.
   * Canvas PDF.js menggunakan sistem lazy-render per halaman agar memori peramban tidak mengalami lag.
3. **Optimasi Berkas Gambar Banner**:
   * Gambar hero banner dikonversi otomatis atau dioptimasi menjadi format WebP berbobot di bawah 400 KB untuk menjaga kecepatan First Contentful Paint (FCP) < 1.2 detik.
4. **Kompatibilitas Layar Penuh (Cross-Platform)**:
   * Tata letak grid card mata kuliah beradaptasi dari 1 kolom (Mobile), 2 kolom (Tablet), hingga 3 kolom (Desktop).

---

## 10. Kriteria Keberhasilan & Acceptance Criteria (Definition of Done)

- [ ] **Aksesibilitas Menu**: Mengklik *"Lihat Modul Praktikum"* pada kartu Layanan Unggulan sukses membawa user ke `/modul-praktikum`.
- [ ] **Large Hero Banner Dinamis**:
  - [ ] Gambar besar banner tampil tajam dan estetik dengan gradien gelap.
  - [ ] Gambar banner, judul, dan sub-judul dapat diubah secara langsung via Dashboard Superadmin.
- [ ] **Tampilan Card Praktikum (Level 1)**:
  - [ ] Muncul kartu-kartu mata kuliah praktikum (contoh: *Algoritma Pemrograman*, *Jaringan Komputer*, *Basis Data*, dll.).
  - [ ] Setiap card memuat informasi semester, SKS, dosen pengampu, dan jumlah modul tersedia.
  - [ ] Filter tab semester (Semua, Sem 1–8) dan search bar berfungsi menyaring card praktikum secara presisi.
- [ ] **Tampilan Modul Praktikum (Level 2)**:
  - [ ] Mengklik salah satu card praktikum memunculkan daftar modul yang berkaitan dengan mata kuliah tersebut.
  - [ ] Modul tersusun berurutan (Modul 01, Modul 02, dst.) lengkap dengan versi dan tanggal rilis.
- [ ] **Proteksi Anti-Download (Level 3)**:
  - [ ] Menekan tombol *"Buka Modul"* membuka reader dokumen berbasis HTML5 Canvas.
  - [ ] Tidak ada tombol download atau print bawaan browser.
  - [ ] Klik kanan pada area bacaan berhasil dinonaktifkan.
  - [ ] Kombinasi tombol `Ctrl+S`, `Cmd+S`, `Ctrl+P`, `Cmd+P`, dan `F12` dicegah oleh sistem.
  - [ ] Perintah cetak paksa menghasilkan pratinjau kertas putih kosong.
  - [ ] Watermark dinamis (Laboratorium SI UTM + IP Pengguna + Timestamp) tercetak jelas di atas kanvas dokumen.
- [ ] **Harmoni Tema Visual**: Warna navy (`#1E3A8A`), aksen emas (`#F59E0B`), dan tipografi 100% konsisten dengan tema website Wargalab SI UTM saat ini.

---
*Dokumen PRD Revisi v1.1.0 ini adalah cetak biru teknis resmi untuk tahap perancangan dan implementasi fitur Halaman Modul Praktikum Wargalab SI UTM.*
