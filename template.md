# Product Requirements Document (PRD)
## Sistem Informasi Layanan Pencairan Dana Elektronik (SIL-PPD) Politeknik Pariwisata Lombok

| | |
|--|--|
| **Nama Sistem** | Sistem Informasi Layanan Pencairan Dana Elektronik (SIL-PPD) Politeknik Pariwisata Lombok |
| **Tanggal** | 19 Juli 2026 |
| **Penyusun** | Selamet Kiki Pranoto, S.Kom. |
| **Instansi** | Politeknik Pariwisata Lombok |
| **Library** | Livewire, Filament panels, MySQL, Node v24 |
| **Repository** | https://github.com/kiki7x/sil-ppd |

---

## Ringkasan Sistem
Dokumen ini merinci kebutuhan fungsional dan teknis pembangunan aplikasi pengelolaan Pengadaan Barang dan Jasa (PBJ). Pengembangan aplikasi ini bertujuan untuk menjamin transparansi, akuntabilitas, serta kecepatan pencairan dana berbasis progres fisik/termin, baik untuk pengadaan barang operasional maupun pengerjaan proyek konstruksi/fisik.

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
| **Pengelola BMN** | Pengelola BMN | Melakukan verifikasi terhadap data barang yang akan dicatat sebagai aset tetap dan input NUP BMN. |

---

## 2. Layanan yang Dikelola Sistem

> *Registrasi, Vendor Melakukan Pendaftaran dan Melengkapi Data (KTP Direktur, Akta Pendirian, NIB, NPWP, Laporan Pajak 1 Tahun terakhir), Verifikator Melakukan Verifikasi Data Vendor*
> *Usulan Awal Pengadaan Barang Jasa (Prodi & Unit Kerja), Approval hasil telaah Aset Eksisting (Kasubbag ADUM), Approval Pengadaan Barang Jasa (KPA), Approval Anggaran dan Cek DIPA (PPK)*
> *Penerbitan Paket Pekerjaan/Pengadaan berisi Nama Paket, Pagu Anggaran, Kode Rekening dan HPS (PPK)*
> *Undangan Penunjukan Langsung/Mini Kompetisi Penawaran dari Vendor, Negosiasi dengan Vendor, Berita Acara Hasil Pemilihan (BAHP) (Pejabat Pengadaan)*
> *Persetujuan Kontrak dengan generate SPK/Kontrak (PPK) berdasarkan BAHP dan negosiasi*
> *Pengajuan dan Persetujuan Termin (PPK) dan generate bukti BAPK*
> *Persetujuan Pembayaran per termin (Bendahara) dan generate bukti SP2D dan memutakhirkan status*
> *Serah Terima Pekerjaan (PPK) dan generate bukti BAST 100%*
> *Input NUP BMN (Pengelola BMN)*

---

### Layanan Secara Umum

**Deskripsi:** Sistem Informasi Layanan Pencairan Dana Elektronik (SIL-PPD) Politeknik Pariwisata Lombok adalah sistem berbasis web yang dirancang untuk mengelola dan memonitor proses pencairan dana PBJ (Pengadaan Barang dan Jasa) di lingkungan Politeknik Pariwisata Lombok.

**Alur:**
| Fase | Aktivitas Utama | Output / Dokumen Kelengkapan | Sifat Validasi Sistem |
| ---- | --------------- | ---------------------------- | --------------------- |
| 1 (Perencanaan & Pengusulan) | Mengusulkan Kebutuhan & Telaah Aset | Nota Dinas Usulan Kebutuhan BMN | Mandatori diunggah oleh User awal |
| 2 (Review & Persetujuan Anggaran) | Persetujuan Anggaran & Cek DIPA | Nota Dinas Persetujuan KPA & Lembar Disposisi PPK |
| 3 (Penerbitan Paket) | PPK menerbitkan Paket Pekerjaan/Pengadaan berisi Nama Paket, Pagu Anggaran, MAK dan HPS |
| 4 (Penetapan PL/MK & Negosiasi Vendor) | Pejabat Pengadaan mengundang vendor untuk melakukan Penunjukan Langsung/Mini Kompetisi, Negosiasi Vendor, lalu menerbitkan Berita Acara Hasil Pemilihan (BAHP) |
| 5 (Penyusunan SPK & Skema Termin) | PPK menyusun SPK/Kontrak dan Skema Termin berdasarkan BAHP dan negosiasi |
| 6 (Klaim Progres Fisik & Pencairan Dana) | Laporan Progres, BAPK, Kuitansi, Faktur Pajak | Verifikasi Bendahara untuk mengubah status SP2D |
| 7 (Berita Acara Serah Terima) | Serah Terima dengan PPK generate BAST 100% |
| 8 (Input NUP BMN) | Input NUP BMN oleh Pengelola BMN | 

**Data yang dicatat:** 
- Nota Dinas Usulan Kebutuhan BMN 
- Nota Dinas Persetujuan KPA
- Paket Pekerjaan/Pengadaan
- HPS (Harga Perkiraan Sendiri)
- Undangan Penunjukan Langsung/Mini Kompetisi
- RAB Penawaran Vendor
- Negosiasi Vendor
- BAHP (Berita Acara Hasil Pemilihan)
- SPK/Kontrak
- BAPK (Berita Acara Pemeriksaan Kemajuan/Penerimaan) 
- SP2D (Surat Perintah Pencairan Dana)
- BAST 100% (Berita Acara Serah Terima)
- NUP BMN (Nomor Urut Pendaftaran Barang Milik Negara)

**Aturan bisnis:**
- Setiap Fase memiliki status yang harus dipenuhi sebelum melanjutkan ke fase berikutnya


> **Catatan untuk AI Coding Assistant:**
> - Setiap **layanan** di Bagian 2 → 1 modul Filament Resource + set tabel database
> - Setiap **alur** → urutan status pada kolom `status` di tabel transaksi
> - Setiap **data yang dicatat** → kolom-kolom pada tabel yang bersangkutan
> - Setiap **aturan bisnis** → validasi dan business logic di Model/Controller
> - Bagian 3 → widget dashboard Filament + fitur ekspor PDF/Excel
> - UI Seperti Create, Edit, Delete, View menggunakan Filament modal
> - Notifikasi: Sistem mengirimkan notifikasi ke pengguna terkait status melalui Whatsapp Fonnte dan Notifikasi di Aplikasi 
> - Halaman Settings: Admin dapat mengelola pengaturan sistem seperti Config Fonnte, Email SMTP, User Manajemen, Role Manajemen, Permission Manajemen, Role & Permission Manajemen dan Upload Dokumen Template untuk unduhan User yang terdaftar
> - Migration menggunakan table berbahasa inggris

---
