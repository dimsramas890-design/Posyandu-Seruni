# DESIGN.md — PRD & Spesifikasi UI/UX PosyanduCare

Dokumen ini berisi **Product Requirements Document (PRD)**, **Design System**, **Spesifikasi Layar Detail**, dan **Prompt Siap Pakai untuk Figma** yang mencerminkan seluruh detail antarmuka **PosyanduCare** (*Posyandu Seruni, RW 04 Radar Baru*) secara akurat.

---

## 1. Ringkasan Produk (PRD)

### 1.1 Tujuan Aplikasi
Mendigitalisasi alur pelayanan Posyandu 3 Meja secara terintegrasi agar pencatatan data pasien, antrean, pengukuran fisik, hingga pemeriksaan klinis bidan berjalan cepat, akurat, dan terdokumentasi dalam database MySQL.

### 1.2 Peran Pengguna (Role-Based Access)
1. **Kader 1 (Meja 1 — Pendaftaran & Antrean)**
   - Mengelola master data pasien (Tambah, Edit, Hapus, Cari, Filter Jenis Kelamin).
   - Mendaftarkan kunjungan harian pasien ke poli (**Balita**, **Ibu Hamil**, **Lansia**) dan menerbitkan nomor antrean otomatis (`BLT-xxx`, `BML-xxx`, `LNS-xxx`).
   - Memantau daftar antrean dan status pembatalan.
2. **Kader 2 (Meja 2 — Penimbangan & Antropometri)**
   - Melihat antrean pengukuran dan memanggil pasien (dilengkapi notifikasi suara bel klinik Web Audio API).
   - Menginput hasil pengukuran fisik & tanda vital sesuai poli:
     - **Balita:** Berat Badan, Tinggi/Panjang Badan, Suhu, Nadi, Lingkar Kepala.
     - **Ibu Hamil:** Tensi, TB/BB, LiLA, Usia Kehamilan, TFU, DJJ, HPHT & HPL.
     - **Lansia:** Tensi, TB/BB, Lingkar Perut, Kolesterol, Gula Darah.
   - Meneruskan pasien yang selesai diukur ke antrean Bidan.
3. **Bidan (Meja 3 — Pemeriksaan Klinis & SOAP)**
   - Memanggil pasien yang sudah diukur oleh Kader 2.
   - Meninjau hasil pengukuran antropometri & vital sign.
   - Mengisi catatan klinis **SOAP** (*Subjective, Objective, Assessment, Plan*) dan menyelesaikan pemeriksaan.
   - Mengakses arsip riwayat pemeriksaan & mencetak resume medis pasien.

### 1.3 Alur Status Kunjungan
`Menunggu Pengukuran` → `Sedang Diukur` → `Menunggu Bidan` → `Sedang Ditinjau` → `Selesai` *(atau `Batal`)*

---

## 2. Design System & Token Visual

### 2.1 Palet Warna (Color Tokens)
| Token | Hex Code | Penggunaan |
|---|---|---|
| **Primary Navy** | `#0B2B5C` | Header bar login, judul halaman & bagian (`H1/H2`), tombol aksi utama |
| **Primary Navy Hover** | `#08224A` | Hover tombol utama & bagian bawah gradasi sidebar |
| **Sidebar Gradient Top** | `#0C3066` | Bagian atas sidebar navigasi & banner fokus antrean |
| **Accent Sky Blue** | `#0EA5E9` | Ikon menu aktif di sidebar, grafik utama (*Balita*), aksen fokus input (`sky-500`) |
| **Brand Highlight** | `#7DD3FC` | Warna teks *"Care"* pada logo `PosyanduCare` di sidebar (`sky-300`) |
| **Sky Soft Surface** | `#F0F9FF` | Latar badge tanggal, ikon bulat kartu ringkasan (`sky-50`) |
| **Page Background** | `#F4F7FB` | Latar belakang utama area konten & kartu dalam dropdown profil |
| **Card Surface** | `#FFFFFF` | Latar kartu, tabel, modal, dan top navbar |
| **Border Subtle** | `#E2E8F0` | Garis tepi kartu (`1px`), pembatas tabel, dan border input |
| **Category — Balita** | `#0EA5E9` | Garis & area grafik Balita, segmen donut chart |
| **Category — Ibu Hamil** | `#FB7185` | Garis grafik, segmen donut chart, & ikon poli Ibu Hamil |
| **Category — Lansia** | `#6366F1` | Garis grafik, segmen donut chart, & ikon poli Lansia |
| **Status — Menunggu** | `#F59E0B` | Badge & titik indikator status antrean menunggu |
| **Status — Selesai / Sukses** | `#10B981` | Badge status selesai & notifikasi berhasil |
| **Status — Error / Hapus** | `#F43F5E` | Pesan error validasi & tombol aksi hapus |

### 2.2 Tipografi (`Plus Jakarta Sans`)
- **Judul Halaman (H1):** `24px–26px`, `ExtraBold (800)`, warna `#0B2B5C`, tracking rapat.
- **Judul Kartu / Bagian (H2):** `16px`, `Bold (700)`, warna `#0B2B5C`.
- **Menu Sidebar:** `13px`, `SemiBold (600)`.
- **Label Form & Isi Tabel:** `13px`, `Medium/SemiBold`, warna `#1E293B` / `#334155`.
- **Input Field:** `13px`, padding vertikal `8px–10px`, border radius `8px–12px`.
- **Teks Keterangan / Subjudul:** `12px–14px`, warna `#64748B`.
- **Badge & Kolom Tabel:** Menggunakan `whitespace-nowrap` pada tanggal, nomor antrean, badge poli, badge status, hasil ukur ringkas, dan tombol aksi agar teks rapi 1 baris.

### 2.3 Radius, Elevasi, & Ikon
- **Kartu Utama & Dashboard:** `rounded-2xl` (`16px`), border `1px solid #E2E8F0`, shadow halus (`shadow-xs`).
- **Kartu Login:** `rounded-3xl` (`24px`), glass white (`bg-white/95 backdrop-blur-md`), `shadow-2xl`.
- **Tombol & Input:** `rounded-xl` (`12px`) atau `rounded-lg` (`8px`).
- **Tab, Pill Tanggal, & Badge Angka:** `rounded-full` (`9999px`).
- **Ikon:** **Lucide Icons** (`stroke-width: 2`, ukuran `14px–20px` untuk menu/tombol, `20px–28px` untuk kartu ringkasan).

---

## 3. Arsitektur Layout (App Shell)

- **Viewport Terkunci:** Wadah utama memakai `h-screen overflow-hidden` sehingga **sidebar kiri dan top navbar selalu diam di tempat** saat konten di-scroll, serta bebas geser horizontal (`overflow-x-hidden`).
- **Sidebar Kiri (*Full-Height* + Mode Mini):**
  - **Normal (`256px`):** Latar gradasi `#0C3066` → `#08224A`.
    - **Brand Header:** Kotak ikon `rounded-xl` gradasi putih-biru lembut (`heart-pulse`, `sky-600`, `ring-2 ring-white/20`) + teks **`PosyanduCare`** (`Posyandu` putih + `Care` `sky-300`), tanpa subjudul.
    - **Menu Items:** Item `rounded-xl` dengan kotak ikon `28x28px`. Item aktif memakai latar `white/15`, border `sky-400/25`, dan kotak ikon `#0EA5E9`.
    - **Kartu Bawah:** Kartu kaca transparan (`white/10`) dengan ikon hati `#0EA5E9` dan teks *"PosyanduCare — untuk pelayanan kesehatan ibu, anak & lansia Indonesia"*.
  - **Mini-Sidebar (*Collapsed*, `80px`):** Saat tombol `☰` diklik di desktop, teks & badge disembunyikan (tersimpan di `localStorage`), hanya menampilkan logo, ikon menu rata tengah dengan *tooltip*, dan ikon hati kartu bawah.
- **Top Navbar (`64px`, putih):**
  - **Kiri:** Tombol toggle `☰`, pill peran aktif (`Kader 1` / `Kader 2` / `Bidan`), dan teks `Posyandu Seruni, RW 04 Radar Baru`.
  - **Kanan:** Tombol profil petugas yang membuka dropdown bersih (`#F4F7FB` inner card berisi avatar, nama lengkap `#0B2B5C`, badge peran, dan alamat posyandu — tanpa email dan tanpa label *Hak Akses*/*Masuk sebagai*) + tombol **Ubah Kata Sandi** & **Keluar (Logout)**.

---

## 4. Spesifikasi Layar (Screen-by-Screen)

### 4.1 Halaman Login (`/login`)
- **Viewport:** `h-screen overflow-hidden` (pas 1 layar, tanpa footer).
- **Latar Belakang:** Gradasi lembut `slate-50` → `sky-50/70` → `blue-100/50` dengan 3 orb *glow* ambient (`blur-3xl` warna sky, blue, indigo).
- **Header Atas (`56px`, `#0B2B5C`, `w-full`):**
  - **Kiri:** Kotak ikon `heart-pulse` + `POSYANDUCARE` / `POSYANDU SERUNI, RW 04` rata paling kiri.
  - **Kanan:** Pill transparan (`white/10`) dengan titik biru berkedip + `Sistem Pelayanan Posyandu Terpadu` rata paling kanan.
- **Kartu Tengah (`430px`, `rounded-3xl`, `bg-white/95 backdrop-blur-md`):**
  - Garis strip gradasi di paling atas kartu (`#0B2B5C` → `#0EA5E9` → `#6366F1`).
  - Kotak ikon brand gradasi (`from-[#0C3066] to-sky-500`) dengan *ring* biru lembut (`ring-4 ring-sky-50`).
  - Judul **Selamat Datang** (`#0B2B5C`) + subjudul *"Masuk ke portal petugas PosyanduCare"*.
  - Form standar: input **Email** (ikon surat), input **Password** (ikon gembok + tombol lihat sandi + link `Lupa kata sandi?`), dan tombol gradasi **Masuk →** (`from-[#0B2B5C] to-[#13428A]`). Tanpa tab pilih peran karena peran terdeteksi otomatis dari akun.
  - Accordion lipat di bawah tombol: *Bantuan Kredensial Pengujian (Demo)*.

### 4.2 Dashboard Overview (`/kader1/dashboard`, `/kader2/dashboard`, `/bidan/dashboard`)
- **Baris Atas:** `Selamat Datang, [Nama Petugas]!` + subjudul peran di kiri; pil tanggal hari ini (`#F0F9FF`) di kanan.
- **4 Kartu Ringkasan (Grid 4 Kolom):** Total Pasien Terdaftar / Total Kunjungan (Sky), Balita (Blue), Ibu Hamil (Rose), Lansia (Indigo) dengan ikon bulat lembut.
- **Baris Tengah (Grid 7 : 5):**
  - Kiri: **Grafik Kunjungan** dengan badge **`Tahun 2026`** — grafik garis & area bergradasi biru (`#0EA5E9`) menampilkan tren **12 bulan dalam setahun (`Jan` sampai `Des`)** per poli (`Balita`, `Ibu Hamil`, `Lansia`).
  - Kanan: **Distribusi Peserta** — *Donut Chart* persentase Balita (`#0EA5E9`), Ibu Hamil (`#FB7185`), Lansia (`#6366F1`) dengan total di tengah.
- **Baris Bawah (Grid 7 : 5):**
  - Kiri: **Aktivitas Terbaru** (5 kunjungan terakhir).
  - Kanan: **Status Meja Pelayanan** (4 baris status sesuai peran + link menuju halaman operasional).

### 4.3 Halaman Operasional Kader 1
- **Data Pasien (`/kader1/pasien`):** Header hanya menampilkan `Data Pasien Posyandu` (`#0B2B5C`) + tombol *Tambah Pasien Baru*, bar pencarian & filter gender, tabel pasien berurutan kronologis **`1, 2, 3...`** (tanpa `#`), kolom NIK monospace, Gender & Usia format seragam (`tahun` / `bulan`), Alamat, dan Aksi (`Kunjungan`, `Edit`, `Hapus`).
- **Tambah & Edit Pasien (`/kader1/pasien/tambah`, `/kader1/pasien/edit/{id}`):** Layout penuh (`w-full`), input Nama Lengkap, NIK 16 digit, Gender, Tanggal Lahir, Alamat.
- **Pendaftaran Kunjungan (`/kader1/kunjungan`):** Header proporsional (`REGISTRASI PASIEN` + `Pendaftaran Kunjungan`, `#0B2B5C`) + tombol *Lihat Antrean Terdaftar*. Layout 2 kolom penuh: Langkah 1 (pilih pasien) & Langkah 2 (3 kartu poli + tanggal) di kiri; kartu **Ringkasan Antrean Baru** (`BLT-001`) di kanan.
- **Daftar Antrean (`/kader1/antrean`):** Header ringkas hanya `Daftar Antrean Pendaftaran` (`#0B2B5C`) + tombol *Pendaftaran Kunjungan Baru*, 5 kartu ringkasan status, filter bar, dan tabel antrean harian.

### 4.4 Halaman Operasional Kader 2
- **Antrean Pengukuran (`/kader2/antrean`):** Header ringkas `Pos 2: Penimbangan & Pengukuran` + `Daftar Antrean Pengukuran` (`#0B2B5C`), filter bar, dan tabel antrean pengukuran beserta tombol panggil (suara bel) & input pengukuran.
- **Form Pengukuran (`/kader2/pengukuran/{balita|ibu-hamil|lansia}`):** Layout penuh (`w-full`), header lega (`Formulir Pengukuran Posyandu` + `Form Pengukuran [Poli]`, `#0B2B5C`), grid kartu pemilih pasien (`p-4`, `gap-3.5`), pratinjau pasien aktif, dan form input fisik terstruktur lengkap dengan satuan (`cm`, `kg`, `°C`, `mmHg`).

### 4.5 Halaman Operasional Bidan
- **Daftar Pemeriksaan (`/bidan/pemeriksaan`):** Header ringkas `MEJA 3: LAYANAN KLINIS KEBIDANAN` + `Daftar Pemeriksaan Bidan` (`#0B2B5C`), filter bar, dan tabel rapi 1 baris (`whitespace-nowrap`) dengan aksi `Panggil`, `Detail`, `Periksa` / `Edit SOAP`.
- **Detail & Form SOAP (`/bidan/pemeriksaan/detail/{id}`, `/bidan/pemeriksaan/form/{id}`):** Layout penuh (`w-full`), ringkasan hasil pengukuran Kader 2 + form klinis SOAP (*Subjective, Objective, Assessment, Plan*).
- **Riwayat Pemeriksaan (`/bidan/riwayat`, `/bidan/riwayat/detail/{id}`):** Header ringkas `ARSIP REKAM MEDIS POSYANDU` + `Riwayat Pemeriksaan Selesai` (`#0B2B5C`), filter bar, tabel rapi `whitespace-nowrap` dengan tombol `Lihat Resume`, dan halaman resume medis siap cetak.

---

## 5. Prompt Siap Pakai untuk Figma AI / Figma Make

```text
Design a clean, modern Indonesian healthcare web application UI/UX named "PosyanduCare" in Desktop 1440x900 using Plus Jakarta Sans font, Deep Navy (#0B2B5C, gradient #0C3066 to #08224A), Sky Blue (#0EA5E9), Cool Slate background (#F4F7FB), White cards (#FFFFFF, 1px #E2E8F0 border, rounded-2xl), and category colors Balita (#0EA5E9), Ibu Hamil (#FB7185), Lansia (#6366F1), plus Lucide icons.

1) LOGIN PAGE (1440x900, no scroll, no footer):
- Soft gradient background (slate-50 to sky-50/blue-100) with subtle blurred ambient blue/sky/indigo glow circles.
- Full-width 56px top bar (#0B2B5C): left flush has icon + "POSYANDUCARE" / "POSYANDU SERUNI, RW 04"; right flush has translucent pill with pulsing sky dot + "Sistem Pelayanan Posyandu Terpadu".
- Centered white glass card (430px, rounded-3xl, shadow-2xl) with a 6px top gradient accent strip (#0B2B5C -> #0EA5E9 -> #6366F1), gradient rounded-2xl heart-handshake icon badge, title "Selamat Datang", subtitle "Masuk ke portal petugas PosyanduCare", Email input, Password input with "Lupa kata sandi?" link and eye toggle, full-width gradient "Masuk →" button, and collapsible "Bantuan Kredensial Pengujian (Demo)" accordion at bottom. No role selector tabs.

2) APP SHELL & DASHBOARD OVERVIEW (Kader 1, Kader 2, Bidan):
- Locked 100vh viewport: full-height fixed left sidebar (256px expanded, also include 80px icon-only mini-sidebar variant) with vertical gradient #0C3066 to #08224A. Top brand: white-sky rounded-xl heart-pulse icon + "PosyanduCare" ("Care" in #7DD3FC, no subtitle). Menu items with 28x28px icon containers (active item has translucent white/15 pill + #0EA5E9 icon box). Bottom glass card: "PosyanduCare — untuk pelayanan kesehatan ibu, anak & lansia Indonesia".
- Fixed 64px white top navbar: left has hamburger toggle + role pill + "Posyandu Seruni, RW 04 Radar Baru"; right has officer profile dropdown pill (clean inner card showing avatar, full name, role badge, address — no email, no "Hak Akses" label).
- Scrollable main area (#F4F7FB): Greeting "Selamat Datang, [Nama]!" + date pill; 4 white summary cards with circular pastel icons; middle row 7:5 with "Grafik Kunjungan (Tahun 2026)" yearly 12-month (Jan–Des) multi-line area chart + "Distribusi Peserta" donut chart; bottom row 7:5 with "Aktivitas Terbaru" list + "Status Meja" summary.

3) OPERATIONAL SCREENS (full-width w-full inside #F4F7FB):
- Kader 1: Data Pasien (title "Data Pasien Posyandu", chronological IDs 1, 2, 3 without #, uniform "tahun/bulan" ages), Tambah/Edit Pasien form, Pendaftaran Kunjungan 2-column form + "BLT-001" summary card, Daftar Antrean (title "Daftar Antrean Pendaftaran" + 5 status cards + table).
- Kader 2: Daftar Antrean Pengukuran ("Pos 2: Penimbangan & Pengukuran"), Form Pengukuran Balita / Ibu Hamil / Lansia (patient selector cards with generous padding + unit-labeled numeric inputs).
- Bidan: Daftar Pemeriksaan Bidan ("Meja 3: Layanan Klinis Kebidanan", single-line nowrap table with Panggil/Detail/Periksa), Form SOAP, and Riwayat Pemeriksaan Selesai ("Arsip Rekam Medis Posyandu", nowrap table with "Lihat Resume").
```
