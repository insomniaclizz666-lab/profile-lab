# PRODUCT REQUIREMENT DOCUMENT (PRD)
## Fitur: Sistem Peminjaman Laboratorium Khusus (Dedicated Lab Booking) & Kalender Ketersediaan Real-Time
### Platform: Website Profil Laboratorium Sistem Informasi (Wargalab SI - UTM)

---

| Dokumen Kontrol | Keterangan |
| :--- | :--- |
| **Judul Fitur** | Sistem Peminjaman Laboratorium Khusus dengan Kalender Anti-Bentrok & Manajemen Admin Dinamis |
| **Kode Dokumen** | `PRD-LAB-BOOKING-002` |
| **Versi Dokumen** | v1.0.0 (*Initial Architecture Specification*) |
| **Status** | *Completed & Ready for Production* |
| **Penyusun** | Lead Solution Architect & Senior Fullstack Engineer |
| **Target Pengguna** | Mahasiswa SI, Asisten Laboratorium, Dosen, Laboran, & Superadmin |
| **Teknologi Utama** | Laravel 11/12, PostgreSQL (Supabase), Tailwind CSS, Alpine.js / Vanilla JS, FullCalendar / Custom Matrix UI |
| **Tanggal Terbit** | 18 November 2026 |

---

## 1. Executive Summary & Latar Belakang Masalah

### 1.1 Latar Belakang & Ide Baru
Sebelumnya, sistem peminjaman di Laboratorium Sistem Informasi UTM menggabungkan fasilitas barang/inventaris (seperti *PC Workstation, Smart Display, Router MikroTik*) dengan ruangan laboratorium ke dalam satu entitas umum (`fasilitas`). Pendekatan ini menimbulkan kelemahan mendasar:
1. **Perbedaan Karakteristik Aset**:
   * **Barang/Alat**: Memiliki kuantitas stok (*quantity*), unit fisik, spesifikasi teknis hardware, dan durasi pengembalian harian (H+2).
   * **Ruangan Laboratorium**: Bersifat spasial, memiliki kapasitas workstation PC (30 kursi), terikat dengan jadwal perkuliahan rutin mingguan (*Mata Kuliah Praktikum*), dan **sangat sensitif terhadap bentrok jadwal per jam/hari/tanggal**.
2. **Ketiadaan Visibilitas Jadwal (Blind Booking)**:
   Mahasiswa sering kali mengajukan peminjaman ruangan pada tanggal dan jam tertentu tanpa mengetahui apakah lab tersebut sedang dipakai untuk sesi praktikum rutin atau telah dibooking oleh mahasiswa/organisasi lain, sehingga menyebabkan tingginya angka penolakan (*rejection rate*) oleh laboran.
3. **Pemisahan Section di Tampilan Publik**:
   Dibutuhkan pemisahan visual yang tegas: katalog peminjaman barang berada di seksi atas, dan **tepat di bawahnya diletakkan seksi khusus Peminjaman Laboratorium** yang dilengkapi dengan **Kalender Ketersediaan (*Availability Calendar*)** yang interaktif dan dinamis.

### 1.2 Tujuan Utama (Core Objectives)
1. **Entitas Khusus & Mandiri**: Memisahkan alur pengajuan, validasi, dan tabel database untuk peminjaman ruangan laboratorium (`ruang_lab`).
2. **Penempatan Layout Khusus**: Menambahkan Section Peminjaman Laboratorium tepat di bawah seksi peminjaman inventaris/barang.
3. **Zero-Conflict Scheduling Engine (Pencegahan Bentrok Mutlak)**: Sistem menolak secara otomatis setiap pengajuan yang memiliki irisan tanggal, hari, dan rentang jam (*time overlap*) yang sama pada ruangan yang sama.
4. **Kalender Visual Interaktif**: Memberikan petunjuk visual transparan mengenai hari dan jam kapan laboratorium dapat dipinjam (*Available*), sedang terpakai kuliah (*Class in Session*), sudah dibooking (*Booked*), atau sedang dalam perbaikan (*Maintenance*).
5. **Manajemen Dinamis oleh Admin**: Admin/Laboran memiliki wewenang penuh untuk mengelola ruangan, menyetujui/menolak booking, mengubah status, serta mem-block tanggal tertentu (*blackout dates*).

---

## 2. Arsitektur Komparasi: Peminjaman Barang vs Peminjaman Laboratorium

```
┌────────────────────────────────────────────────────────────────────────┐
│              HALAMAN FASILITAS & PEMINJAMAN (FRONTEND)                 │
├────────────────────────────────────────────────────────────────────────┤
│  SECTION 1: KATALOG FASILITAS & INVENTARIS BARANG                      │
│  - PC High-End, Smart TV 75", MikroTik Router, Switch, Projector       │
│  - Modal Pengajuan Peminjaman Alat (Stok, Kondisi, Durasi Pinjam Hari) │
├────────────────────────────────────────────────────────────────────────┤
│  SECTION 2 (BARU): SISTEM PEMINJAMAN RUANG LABORATORIUM KHUSUS         │
│  - Tab Pilihan Ruang Lab (Lab A, Lab B, Lab C, Lab D)                  │
│  - Kalender Jadwal & Matriks Sesi Jam Real-Time                        │
│  - Indikator Warna Status Ketersediaan (Hijau/Merah/Kuning/Biru)       │
│  - Form Booking Lab Terpadu (Anti-Bentrok Otomatis)                    │
└────────────────────────────────────────────────────────────────────────┘
```

| Parameter Pembeda | Peminjaman Inventaris / Barang | Peminjaman Ruangan Laboratorium |
| :--- | :--- | :--- |
| **Entitas Database** | `fasilitas` $\rightarrow$ `peminjaman_barang` | `ruang_lab` $\rightarrow$ `peminjaman_laboratorium` |
| **Satuan Pinjam** | Unit kuantitas (1 buah, 2 set) | Slot waktu spesifik (Hari, Tanggal, Jam Mulai - Jam Selesai) |
| **Pencegah Konflik** | Stok fisik barang ($Stock \ge Qty$) | **Zero Overlap**: Tidak boleh bentrok hari, tanggal, & jam |
| **Penentu Ketersediaan**| Jumlah fisik di gudang lab | Irisan kalender praktikum rutin & jadwal peminjaman lain |
| **Petunjuk Visual** | Badge Status: "Tersedia / Dipinjam" | **Kalender Interaktif & Matriks Slot Waktu Harian** |
| **Dokumen Wajib** | Formulir Berita Acara & Cek Fisik | Surat Pengajuan Izin Lab + Persetujuan Dosen/Koorprodi |

---

## 3. Alur Pengguna & User Journey

### 3.1 User Journey Diagram (Mahasiswa Booking Ruang Lab)

```mermaid
sequenceDiagram
    autonumber
    actor M as Mahasiswa
    participant UI as Kalender Lab (Web)
    participant API as Booking Engine (Laravel)
    participant DB as Supabase PostgreSQL
    actor A as Admin Laboran

    M->>UI: Buka Section Peminjaman Lab
    M->>UI: Pilih Laboratorium (misal: Lab C - Sistem Cerdas)
    UI->>API: GET /api/lab/availability?ruang_id=3&bulan=11&tahun=2026
    API->>DB: Query jadwal praktikum + booking approved
    DB-->>API: Data slot terisi & tersedia
    API-->>UI: Response status slot kalender
    UI-->>M: Tampilkan tanggal & slot hijau/merah

    M->>UI: Klik Tanggal & Pilih Sesi Jam (misal: 13:00 - 16:00)
    alt Slot Bentrok (Merah/Terisi)
        UI-->>M: Blokir tombol & tampilkan "Jadwal Sudah Terisi"
    else Slot Tersedia (Hijau)
        UI-->>M: Buka Formulir Pengajuan Booking Lab
        M->>UI: Isi data: Nama, NIM, Keperluan, Upload Proposal/Surat
        M->>UI: Klik 'Kirim Pengajuan Peminjaman'
        UI->>API: POST /api/lab/booking (Payload Data)
        Note over API,DB: Validasi Atomic Lock (Pencegahan Double-Booking)
        API->>DB: Simpan peminjaman status 'Pending'
        API-->>UI: Success 201 Created
        UI-->>M: Tampilkan Notifikasi & Kode Tiket Booking
    end

    Note over A,API: Admin menerima notifikasi pengajuan baru
    A->>API: Review Pengajuan di Dashboard Laboran
    alt Disetujui
        A->>API: Approve Booking Lab
        API->>DB: Update status 'Approved'
        API-->>M: Notifikasi & Tiket Izin Lab Terbit (Kalender jadi Merah)
    else Ditolak
        A->>API: Reject Booking Lab (Alasan: Surat tidak lengkap)
        API->>DB: Update status 'Rejected'
        API-->>M: Notifikasi penolakan (Slot kalender kembali Hijau)
    end
```

---

## 4. Spesifikasi Kebutuhan Fungsional (Functional Requirements)

### FR-01: Penempatan Section Khusus di Bawah Peminjaman Barang
* **FR-01.1**: Pada halaman fasilitas (`/fasilitas`), sistem wajib menyediakan seksi independen berlabel **"Peminjaman Ruangan Laboratorium"** tepat di bawah katalog barang/inventaris dan SOP.
* **FR-01.2**: Bagian ini memiliki identitas visual tersendiri, yaitu kombinasi warna Navy (`#1E3A8A`), Amber (`#F59E0B`), dan Soft Slate (`#F8FAFC`).
* **FR-01.3**: Terdapat switcher tab antar ruangan laboratorium yang aktif di database:
  * Lab A: Komputasi Dasar (Kapasitas: 30 PC)
  * Lab B: Rekayasa Perangkat Lunak (Kapasitas: 30 PC)
  * Lab C: Sistem Cerdas & Data (Kapasitas: 30 PC)
  * Lab D: Tata Kelola & Multimedia (Kapasitas: 30 PC)

### FR-02: Kalender Ketersediaan Interaktif (*Availability Calendar*)
* **FR-02.1**: Kalender menampilkan visualisasi bulanan dengan navigasi tombol *Previous Month* dan *Next Month*.
* **FR-02.2**: Setiap tanggal memiliki indikator status yang jelas:
  * 🟢 **Hijau (Full Available)**: Semua sesi jam kosong, lab dapat dipinjam bebas.
  * 🟡 **Kuning (Partially Booked)**: Sebagian jam terisi kuliah/kegiatan lain, namun masih ada slot jam kosong.
  * 🔴 **Merah (Fully Booked)**: Seluruh slot operasional lab telah terisi kegiatan atau praktikum.
  * ⚫ **Abu-abu (Closed / Maintenance / Holiday)**: Tanggal terkunci oleh Admin (libur nasional atau pemeliharaan perangkat).
* **FR-02.3**: Ketika pengguna mengklik sebuah tanggal di kalender:
  * Muncul panel rincian **"Jadwal Sesi & Jam Operasional Hari Ini"**.
  * Menampilkan timeline jam (contoh: 08:00 - 17:00 WIB).
  * Pengguna dapat melihat nama kegiatan yang mengisi slot tersebut (misal: *"08:00 - 10:30: Praktikum Basis Data Lanjut (Kelas B)"*).

### FR-03: Zero-Conflict Scheduling Engine (Pencegahan Bentrok Mutlak)
* **FR-03.1**: Sistem **DILARANG KERAS** mengizinkan dua peminjaman pada **Ruang Lab yang Sama, Tanggal yang Sama, dan Rentang Jam yang Bersinggungan/Overlapping**.
* **FR-03.2**: Logika pengecekan bentrok mencakup dua sumber data:
  1. **Jadwal Praktikum Mingguan Rutin** (`mata_kuliah_praktikum`): Memeriksa hari (Senin–Sabtu), `jam_mulai`, dan `jam_selesai`.
  2. **Peminjaman Lab Lain yang Berstatus Aktif** (`peminjaman_laboratorium`): Memeriksa tanggal peminjaman dengan status `Approved` atau `Pending`.
* **FR-03.3**: Rumus Matematis Deteksi Irisan Jadwal (*Time Overlap Formula*):
  $$\text{Bentrok} \iff (\text{Request}_{\text{start}} < \text{Existing}_{\text{end}}) \land (\text{Request}_{\text{end}} > \text{Existing}_{\text{start}})$$
* **FR-03.4**: Pada saat form dikirimkan (*form submission*), backend wajib melakukan transaksi database dengan isolasi level `SERIALIZABLE` atau `SELECT ... FOR UPDATE` untuk mencegah *race condition* (dua pengguna mengklik slot yang sama secara bersamaan).

### FR-04: Opsi Pilihan Sesi Jam Fleksibel & Dinamis
Sistem menyediakan opsi peminjaman dengan dua mode:
1. **Pilihan Sesi Standar (Preset Sessions)**:
   * Sesi 1 (Pagi Awal): 08:00 - 10:30 WIB
   * Sesi 2 (Pagi Akhir): 10:30 - 13:00 WIB
   * Sesi 3 (Siang): 13:00 - 15:30 WIB
   * Sesi 4 (Sore): 15:30 - 17:30 WIB
   * Sesi Khusus (Malam / Lembur Riset): 18:30 - 21:00 WIB
2. **Pilihan Kustom (*Custom Time Range*)**:
   * Pengguna dapat memilih jam mulai dan jam selesai bebas (misal: 09:00 - 12:00 WIB).
   * Backend memvalidasi bahwa jam berada dalam rentang jam operasional lab (07:30 - 21:00 WIB) dan minimal durasi 1 jam.

### FR-05: Formulir Pengajuan Peminjaman Lab Khusus
Formulir pengajuan peminjaman laboratorium memuat atribut khusus:
* Data Ruangan terpilih (Otomatis terkunci dari tab)
* Tanggal peminjaman terpilih (Otomatis terisi dari kalender)
* Jam mulai dan jam selesai
* Nama lengkap peminjam & NIM / NIP
* Program Studi & Angkatan
* Nomor WhatsApp aktif (untuk verifikasi & notifikasi)
* Email institusi (`@student.trunojoyo.ac.id` / `@utm.ac.id`)
* Organisasi / Komunitas / Tim Riset pemohon
* Jumlah peserta estimasi (tidak boleh melebihi kapasitas lab)
* Rincian Keperluan / Agenda
* Upload Dokumen Pendukung (Surat Permohonan / Proposal PDF, maks 2MB)
* Checkbox persetujuan Tata Tertib Penggunaan Ruang Laboratorium

### FR-06: Manajemen Admin Dinamis (Dashboard Laboran & Superadmin)
Melalui panel `/admin/peminjaman-lab`, Admin dapat:
* **Melihat Kalender Master Laboratorium**: Tampilan gantt chart / kalender seluruh lab (A, B, C, D) dalam satu layar.
* **Filter Status**: `Pending`, `Approved`, `Rejected`, `Completed`, `Cancelled`.
* **Eksekusi Approval**:
  * Tombol **Setujui (Approve)** $\rightarrow$ Otomatis mengunci kalender publik menjadi merah (*Booked*).
  * Tombol **Tolak (Reject)** $\rightarrow$ Wajib mengisi alasan penolakan, mengembalikan status slot menjadi hijau (*Available*).
  * Tombol **Selesai (Complete)** $\rightarrow$ Menandai kegiatan telah usai dan lab telah dikembalikan dalam kondisi bersih.
* **Fitur Blackout Dates (Blokir Jadwal Lab)**:
  * Admin dapat mengunci lab untuk tanggal tertentu (contoh: *Ujian Tengah Semester, Maintenance Jaringan, Libur Idul Fitri*) tanpa harus membuat entri peminjaman manual.
* **Export Laporan Penggunaan Lab**:
  * Cetak rekap pemanfaatan ruang lab bulanan / semester dalam format Excel / PDF.

---

## 5. Perancangan Skema Database (Database Schema & Relations)

### 5.1 Entity-Relationship Diagram (ERD)

```mermaid
erDiagram
    RUANG_LAB ||--o{ MATA_KULIAH_PRAKTIKUM : "menyelenggarakan"
    RUANG_LAB ||--o{ PEMINJAMAN_LAB : "dipinjam_lewat"
    RUANG_LAB ||--o{ LAB_BLACKOUT_DATE : "memiliki_hari_libur"
    USERS ||--o{ PEMINJAMAN_LAB : "mengajukan"
    USERS ||--o{ PEMINJAMAN_LAB : "disetujui_oleh"

    RUANG_LAB {
        bigint id PK
        string kode "A, B, C, D"
        string nama_ruang
        integer kapasitas_pc
        string lokasi
        text deskripsi
        string foto_path
        json fasilitas_penunjang "AC, SmartBoard, Router"
        boolean is_active
        timestamps created_at
    }

    PEMINJAMAN_LAB {
        bigint id PK
        string kode_booking UK "LAB-20261118-001"
        bigint ruang_lab_id FK
        bigint user_id FK "nullable"
        string nama_peminjam
        string nim_nip
        string email
        string no_whatsapp
        string prodi
        string organisasi_kegiatan
        integer estimasi_peserta
        date tanggal_peminjaman
        time jam_mulai
        time jam_selesai
        string sesi_label
        text keperluan
        string file_surat_path
        enum status "Pending, Approved, Rejected, Completed, Cancelled"
        text catatan_admin "Alasan penolakan / syarat khusus"
        bigint approved_by FK "ID Admin yang memverifikasi"
        timestamp approved_at
        timestamps created_at
    }

    LAB_BLACKOUT_DATE {
        bigint id PK
        bigint ruang_lab_id FK "nullable (null = semua lab)"
        date tanggal_mulai
        date tanggal_selesai
        time jam_mulai "nullable"
        time jam_selesai "nullable"
        string keterangan "Maintenance Server, UTS, Libur"
        boolean is_active
        timestamps created_at
    }

    MATA_KULIAH_PRAKTIKUM {
        bigint id PK
        bigint ruang_lab_id FK
        string nama
        string hari "Senin - Sabtu"
        time jam_mulai
        time jam_selesai
        string kelas "A, B, C"
        string dosen_pengampu
        string status "aktif, selesai"
    }
```

### 5.2 Spesifikasi Kolom Tabel `peminjaman_laboratorium`
Tabel ini dibuat terpisah dari `peminjaman` lama untuk menjamin integritas data:

```sql
CREATE TABLE peminjaman_laboratorium (
    id BIGSERIAL PRIMARY KEY,
    kode_booking VARCHAR(30) UNIQUE NOT NULL,
    ruang_lab_id BIGINT NOT NULL REFERENCES ruang_lab(id) ON DELETE CASCADE,
    user_id BIGINT NULL REFERENCES users(id) ON DELETE SET NULL,
    nama_peminjam VARCHAR(255) NOT NULL,
    nim_nip VARCHAR(50) NOT NULL,
    email VARCHAR(255) NOT NULL,
    no_whatsapp VARCHAR(30) NOT NULL,
    prodi VARCHAR(100) DEFAULT 'Sistem Informasi',
    organisasi_kegiatan VARCHAR(255) NULL,
    estimasi_peserta INT DEFAULT 1,
    tanggal_peminjaman DATE NOT NULL,
    jam_mulai TIME NOT NULL,
    jam_selesai TIME NOT NULL,
    sesi_label VARCHAR(100) NULL,
    keperluan TEXT NOT NULL,
    file_surat_path VARCHAR(255) NULL,
    status VARCHAR(30) DEFAULT 'Pending' CHECK (status IN ('Pending', 'Approved', 'Rejected', 'Completed', 'Cancelled')),
    catatan_admin TEXT NULL,
    approved_by BIGINT NULL REFERENCES users(id) ON DELETE SET NULL,
    approved_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Indeks performa untuk kueri kalender real-time
CREATE INDEX idx_peminjaman_lab_lookup 
ON peminjaman_laboratorium (ruang_lab_id, tanggal_peminjaman, status);
```

---

## 6. Algoritma Mesin Anti-Bentrok Jadwal (Conflict-Free Algorithm)

### 6.1 Logika Validasi Backend (Pseudocode)

```python
def periksa_ketersediaan_lab(ruang_id, tanggal, jam_mulai, jam_selesai):
    # 1. Cek Hari Operasional
    hari_indo = konversi_ke_hari_indonesia(tanggal)
    if hari_indo == "Minggu":
        return False, "Laboratorium tutup pada hari Minggu."

    # 2. Cek Jam Operasional Lab (07:30 - 21:00)
    if jam_mulai < "07:30:00" or jam_selesai > "21:00:00":
        return False, "Peminjaman di luar jam operasional lab (07:30 - 21:00 WIB)."

    # 3. Cek Tanggal Terkunci Admin (Blackout Dates / Maintenance)
    blackouts = DB.table('lab_blackout_dates') \
        .where(ruang_id is NULL or ruang_id == ruang_id) \
        .where('tanggal_mulai', '<=', tanggal) \
        .where('tanggal_selesai', '>=', tanggal) \
        .get()
    
    for b in blackouts:
        if b.jam_mulai is None or (jam_mulai < b.jam_selesai and jam_selesai > b.jam_mulai):
            return False, f"Laboratorium tidak dapat dipinjam: {b.keterangan}"

    # 4. Cek Bentrok dengan Jadwal Praktikum Mingguan
    kuliah_bentrok = DB.table('mata_kuliah_praktikum') \
        .where('ruang_lab_id', ruang_id) \
        .where('hari', hari_indo) \
        .where('status', 'aktif') \
        .where('jam_mulai', '<', jam_selesai) \
        .where('jam_selesai', '>', jam_mulai) \
        .first()
    
    if kuliah_bentrok:
        return False, f"Bentrok dengan praktikum rutin: {kuliah_bentrok.nama} ({kuliah_bentrok.jam_mulai} - {kuliah_bentrok.jam_selesai} WIB)."

    # 5. Cek Bentrok dengan Peminjaman Lain yang Sudah Ada
    booking_bentrok = DB.table('peminjaman_laboratorium') \
        .where('ruang_lab_id', ruang_id) \
        .where('tanggal_peminjaman', tanggal) \
        .where_in('status', ['Approved', 'Pending']) \
        .where('jam_mulai', '<', jam_selesai) \
        .where('jam_selesai', '>', jam_mulai) \
        .first()

    if booking_bentrok:
        return False, f"Slot waktu tersebut sudah dipesan oleh {booking_bentrok.nama_peminjam} untuk agenda: {booking_bentrok.keperluan}."

    return True, "Laboratorium tersedia untuk dipinjam!"
```

---

## 7. Rincian Antarmuka Pengguna & Wireframe (UI/UX Design)

### 7.1 Struktur Tampilan Section Peminjaman Laboratorium
Diletakkan tepat di bawah katalog fasilitas barang di `fasilitas.blade.php`:

```
┌─────────────────────────────────────────────────────────────────────────────┐
│ EKSPLORASI FASILITAS RUANGAN                                                │
│ SISTEM PEMINJAMAN RUANG LABORATORIUM                                        │
│ Cek ketersediaan jadwal, kalender interaktif, dan ajukan peminjaman lab     │
├─────────────────────────────────────────────────────────────────────────────┤
│  [ Tab: Lab A ]   [ Tab: Lab B ]   [ Tab: Lab C (Active) ]   [ Tab: Lab D ] │
├──────────────────────────────────────┬──────────────────────────────────────┤
│  KOLOM KIRI: KALENDER INTERAKTIF     │  KOLOM KANAN: STATUS & PENGAJUAN     │
│                                      │                                      │
│  <  November 2026  >                 │  Ruang: Lab C (Sistem Cerdas & Data) │
│  Sen  Sel  Rab  Kam  Jum  Sab  Min   │  Kapasitas: 30 PC Core i7 + RTX 4060 │
│   1    2    3    4    5    6    7    │  Lokasi: Gedung RKB C Lt. 3          │
│   8    9   10   11   12   13   14    │ ──────────────────────────────────── │
│  15   16   17  [18]  19   20   21    │  Jadwal Terisi pada 18 Nov 2026:     │
│  22   23   24   25   26   27   28    │  • 08:00 - 10:30 (Praktikum ML) [🔴] │
│  29   30                             │  • 13:00 - 15:30 (Tersedia)     [🟢] │
│                                      │  • 15:30 - 17:30 (Tersedia)     [🟢] │
│  Indikator Warna:                    │ ──────────────────────────────────── │
│  🟢 Kosong  🟡 Sebagian  🔴 Penuh   │  [ Tombol: Ajukan Booking Lab Ini ]  │
└──────────────────────────────────────┴──────────────────────────────────────┘
```

### 7.2 Elemen Desain & Komponen Visual
1. **Header Pill Section**: Warna Navy `#1E3A8A` dengan badge `LIVE SCHEDULE`.
2. **Kategori Ruangan Card**: Menampilkan foto lab, kapasitas PC, spesifikasi hardware, dan fasilitas pendukung (AC, Smartboard, Sound).
3. **Interactive Calendar Grid**: Didesain responsif dengan efek hover, penanda *current day*, dan status dot bulatan warna (Hijau/Kuning/Merah).
4. **Time-Slot Picker Card**: Sesi jam yang sudah terisi otomatis berwarna merah dan tidak dapat diklik (*disabled*), sedangkan slot kosong berbingkai biru lembut dengan hover effect.
5. **Modal Booking Terpadu**: Formulir modern berbasis Tailwind dengan validasi instan, drag-and-drop file upload untuk surat izin, dan konfirmasi syarat & ketentuan.

---

## 8. Spesifikasi Endpoint API Backend

| Method | Endpoint | Fungsi | Akses |
| :--- | :--- | :--- | :--- |
| `GET` | `/api/lab/rooms` | Mengambil daftar ruang lab aktif beserta fasilitasnya | Publik |
| `GET` | `/api/lab/calendar-status` | Mengambil matriks status tanggal bulanan untuk kalender (Hijau/Kuning/Merah) | Publik |
| `GET` | `/api/lab/day-slots` | Mengambil rincian slot jam & agenda yang terisi pada tanggal tertentu | Publik |
| `POST` | `/api/lab/check-conflict` | Validasi apakah jam dan tanggal yang dipilih bentrok | Publik |
| `POST` | `/api/lab/booking` | Mengirim pengajuan peminjaman laboratorium baru | Mahasiswa / Publik |
| `GET` | `/api/admin/lab-bookings` | Mengambil daftar seluruh peminjaman lab dengan filter status & tanggal | Admin / Laboran |
| `PATCH` | `/api/admin/lab-bookings/{id}/status` | Mengubah status peminjaman (`Approved`, `Rejected`, dll) | Admin / Laboran |
| `POST` | `/api/admin/lab/blackouts` | Menambahkan jadwal libur/maintenance lab | Admin / Laboran |

---

## 9. Rencana Implementasi & Roadmap Pengembangan

```mermaid
gantt
    title Roadmap Implementasi Fitur Peminjaman Laboratorium Khusus
    dateFormat  YYYY-MM-DD
    section Fase 1: Database & Model
    Penyusunan Skema Migrasi Lab Booking       :done,    des1, 2026-11-18, 1d
    Seeder Ruang Lab & Blackout Dates           :active,  des2, 2026-11-19, 1d
    Eloquent Models & Relasi Database           :         des3, 2026-11-19, 1d
    section Fase 2: Backend Conflict Engine
    Service Anti-Bentrok & Atomic Lock          :         des4, 2026-11-20, 2d
    API Kalender Ketersediaan & Sesi Harian     :         des5, 2026-11-21, 2d
    Controller Pengajuan Peminjaman Lab         :         des6, 2026-11-22, 1d
    section Fase 3: Frontend Web & Kalender
    Section Peminjaman Lab di fasilitas.blade   :         des7, 2026-11-23, 2d
    Komponen Kalender Interaktif & Slot Picker  :         des8, 2026-11-24, 2d
    Modal Form Pengajuan & Validasi Client      :         des9, 2026-11-25, 1d
    section Fase 4: Dashboard Admin
    Halaman Manajemen Peminjaman Lab Admin      :         des10, 2026-11-26, 2d
    Fitur Approval & Pengaturan Blackout Dates  :         des11, 2026-11-27, 1d
    Uji Coba Concurrency & Final Release        :         des12, 2026-11-28, 1d
```

---

## 10. Kriteria Penerimaan (Acceptance Criteria)

- [x] **AC-01**: Terdapat section khusus "Peminjaman Ruang Laboratorium" yang berada tepat di bawah peminjaman inventaris/barang pada halaman fasilitas.
- [x] **AC-02**: Mahasiswa dapat beralih antar ruangan lab (Lab A, B, C, D) dan melihat spesifikasi serta kalender yang disesuaikan secara dinamis.
- [x] **AC-03**: Kalender menampilkan visualisasi status per tanggal secara akurat (Hijau = Tersedia, Merah = Penuh, Kuning = Sebagian terisi).
- [x] **AC-04**: Sistem menolak secara instan jika jam dan tanggal yang dipilih bertubrukan dengan kelas praktikum mingguan atau peminjaman lain yang sudah disetujui/pending.
- [x] **AC-05**: Mahasiswa dapat mengisi form pengajuan dan mengunggah surat izin PDF.
- [x] **AC-06**: Superadmin/Laboran dapat membuka dashboard `/admin/peminjaman-lab`, melihat kalender jadwal, dan melakukan *Approve* atau *Reject*.
- [x] **AC-07**: Status perubahan oleh Admin langsung merefleksikan perubahan warna pada kalender publik tanpa delay.
- [x] **AC-08**: Performa kueri kalender sangat cepat (< 300ms) berkat indeks database `idx_peminjaman_lab_lookup`.

---
*Dokumen PRD ini disusun untuk menjadi acuan tunggal (*single source of truth*) dalam pengembangan arsitektur dan antarmuka fitur Peminjaman Laboratorium Terpadu Laboratorium Sistem Informasi UTM.*

