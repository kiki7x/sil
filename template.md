# Product Requirements Document (PRD)
## Sistem Informasi Layanan Pencairan Dana Elektronik (SIL-PPD) Politeknik Pariwisata Lombok

| | |
|--|--|
| **Nama Sistem** | Sistem Informasi Layanan Pencairan Dana Elektronik (SIL-PPD) Politeknik Pariwisata Lombok |
| **Tanggal** | 19 Juli 2026 |
| **Penyusun** | Selamet Kiki Pranoto, S.Kom. |
| **Instansi** | Politeknik Pariwisata Lombok |

---

## Ringkasan Sistem

> *Jelaskan dalam 2–4 kalimat: apa sistemnya, untuk siapa, dan manfaat utamanya.*

Dokumen ini merinci kebutuhan fungsional dan teknis pembangunan aplikasi pengelolaan Pengadaan Barang dan Jasa (PBJ). Pengembangan aplikasi ini bertujuan untuk menjamin transparansi, akuntabilitas, serta kecepatan pencairan dana berbasis progres fisik/termin, baik untuk pengadaan barang operasional maupun pengerjaan proyek konstruksi/fisik..

---

## 1. Pengguna Sistem

| Peran | Siapa | Yang Mereka Lakukan |
|-------|-------|---------------------|
| **Admin** | Admin | Kelola seluruh data dan hak akses pengguna |
| **Kasubbag Administrasi Umum** | Kasubbag ADUM | Melakukan penelaahan aset eksisting guna memastikan validitas kebutuhan sebelum diajukan ke tingkat pimpinan. |
| **KPA** | Pejabat KPA | Memberikan persetujuan prinsip atau menolak usulan anggaran paket. |
| **PPK** | Pejabat Pembuat Komitmen | Memeriksa kesesuaian POK DIPA, memberikan disposisi pengadaan, mengonstruksikan parameter termin, melakukan verifikasi progres lapangan (penerbitan BAPK), serta menyetujui BAST 100% |
| **Pejabat Pengadaan** | Pejabat Pengadaan | Memproses pemilihan penyedia melalui metode Penunjukan Langsung (PL) maupun Mini Kompetisi, serta menerbitkan Berita Acara Hasil Pemilihan (BAHP). |
| **Bendahara** | Bendahara | Memverifikasi kelengkapan berkas Surat Pertanggungjawaban (SPJ) keuangan per termin dan melakukan pemutakhiran status pencairan dana (SP2D). |
| **Vendor** | Vendor | Mengunggah berkas penawaran, menginput laporan klaim progres berkala, mengunggah dokumen tagihan/kuitansi/faktur pajak. |

---

## 2. Layanan yang Dikelola Sistem

> *Registrasi, Vendor Melakukan Pendaftaran dan Melengkapi Data (KTP Direktur, Akta Pendirian, NIB, NPWP, Laporan Pajak 1 Tahun terakhir), Verifikator Melakukan Verifikasi Data Vendor*
> *Usulan Awal Pengadaan Barang Jasa (Prodi & Unit Kerja), Approval hasil telaah Aset Eksisting (Kasubbag ADUM), Approval Pengadaan Barang Jasa (KPA), Approval Anggaran dan Cek DIPA (PPK), *
> *
> *Penerbitan Paket Pekerjaan/Pengadaan (Pejabat Pengadaan)*
> *Penawaran dari Vendor (Pejabat Pengadaan), Negosiasi dengan Vendor (Pejabat Pengadaan), Persetujuan Kontrak (PPK)*
> *Persetujuan Termin (PPK)*
> *Persetujuan Pembayaran (Bendahara)*

---

### Layanan Secara Umum

**Deskripsi:** [contoh: Penyelenggaraan pelatihan teknis bagi pegawai instansi lain. Peserta mendaftar, mengikuti pelatihan, dan mendapatkan sertifikat.]

**Alur:**
| Fase | Aktivitas Utama | Output / Dokumen Kelengkapan | Sifat Validasi Sistem |
| ---- | --------------- | ---------------------------- | --------------------- |
| 1 (Perencanaan & Pengusulan) | Mengusulkan Kebutuhan & Telaah Aset | Nota Dinas Usulan Kebutuhan BMN | Mandatori diunggah oleh User awal |
| 2 (Review & Persetujuan Anggaran) | Persetujuan Anggaran & Cek DIPA | Nota Dinas Persetujuan KPA & Lembar Disposisi PPK | Membuka gerbang modul Pejabat Pengadaan |
| 3 (Penerbitan Paket & Penawaran dari Vendor) | Pejabat Pengadaan menerbitkan Berita Acara Hasil Pemilihan (BAHP)Pemilihan & Negosiasi Vendor | Dokumen Pengadaan & BAHP | Mengunci data vendor pemenang di sistem |
| 4 (Penetapan Pemenang & Penyusunan Kontrak) | Penyusunan Kontrak & Skema Termin | Surat Perintah Kerja (SPK) / Kontrak Finansial | PPK menginput batas termin (%) dan nominal pagu |
| 5 (Penyusunan Kontrak & Skema Termin) | Klaim Progres Fisik & Pencairan Dana | Laporan Progres, BAPK, Kuitansi, Faktur Pajak | Verifikasi Bendahara untuk mengubah status SP2D |
| 6 (Serah Terima) | Serah Terima & Jembatan SIMAN V2 | BAST 100%, BAR (Berita Acara Registrasi) SIMAN V2 | Pengelola BMN wajib menginput Nomor Urut Pendaftaran (NUP) |

**Data yang dicatat:** nama peserta · asal instansi · jadwal dipilih · status pembayaran · kehadiran · nomor sertifikat

**Aturan bisnis:**
- Kuota maksimal **[X] peserta** per kelas — jika penuh, pendaftaran otomatis ditutup
- Pembayaran lunas minimal **H-[X]** sebelum pelatihan dimulai
- [Tambahkan aturan lain]

---

### Layanan 2 — [Nama Layanan, contoh: Sewa Fasilitas / Asrama]

**Deskripsi:** [contoh: Penyewaan ruang kelas, aula, dan kamar asrama untuk kegiatan instansi lain.]

**Alur:**
1. Klien mengecek ketersediaan fasilitas di kalender
2. Klien mengajukan permohonan sewa dengan detail kegiatan dan tanggal
3. Operator mengkonfirmasi dan mengirim invoice sewa
4. Klien check-in dan check-out sesuai jadwal yang disetujui

**Data yang dicatat:** nama fasilitas · tanggal check-in/out · nama kegiatan · jumlah tamu · total biaya

**Aturan bisnis:**
- Satu fasilitas **tidak bisa dipesan dua kali** di tanggal yang sama
- Pembatalan kurang dari **[X] hari** dikenakan biaya [X]%
- [Tambahkan aturan lain]

---

### Layanan 3 — [Nama Layanan, contoh: Sertifikasi Profesi]

**Deskripsi:** [Tuliskan deskripsi layanan Anda]

**Alur:**
1. [Langkah 1]
2. [Langkah 2]
3. [Langkah 3]
4. [Langkah 4]

**Data yang dicatat:** [sebutkan data yang perlu disimpan]

**Aturan bisnis:**
- [Aturan 1]
- [Aturan 2]

---

### Layanan 4 — [Salin blok di atas untuk layanan tambahan]

---

## 3. Laporan & Dashboard yang Dibutuhkan

### Dashboard Utama (tampil saat login)

| Informasi | Keterangan |
|-----------|------------|
| [contoh: Total penerimaan bulan ini] | [contoh: Jumlah PNBP yang diterima bulan berjalan] |
| [contoh: Jumlah pendaftaran minggu ini] | [contoh: Pendaftaran baru 7 hari terakhir per layanan] |
| [contoh: Fasilitas aktif hari ini] | [contoh: Ruangan/kamar yang sedang digunakan] |
| [Tambahkan] | |

### Laporan Berkala

| Laporan | Frekuensi | Isi | Format |
|---------|-----------|-----|--------|
| [contoh: Rekap PNBP] | Bulanan | [contoh: Total per jenis layanan] | Excel & PDF |
| [contoh: Statistik Peserta] | Triwulanan | [contoh: Jumlah per jenis pelatihan] | PDF |
| [Tambahkan] | | | |

---

> **Catatan untuk AI Coding Assistant:**
> - Setiap **layanan** di Bagian 2 → 1 modul Filament Resource + set tabel database
> - Setiap **alur** → urutan status pada kolom `status` di tabel transaksi
> - Setiap **data yang dicatat** → kolom-kolom pada tabel yang bersangkutan
> - Setiap **aturan bisnis** → validasi dan business logic di Model/Controller
> - Bagian 3 → widget dashboard Filament + fitur ekspor PDF/Excel

---
