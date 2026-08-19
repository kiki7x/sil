# Product Requirements Document (PRD)

## Sistem Informasi Layanan Pencairan Dana Elektronik (SIL-PPD)
### Politeknik Pariwisata Lombok

| | |
|--|--|
| **Nama Sistem** | Sistem Informasi Layanan Pencairan Dana Elektronik (SIL-PPD) |
| **Versi Dokumen** | 1.0 |
| **Tanggal** | 19 Juli 2026 |
| **Penyusun** | Selamet Kiki Pranoto, S.Kom. |
| **Instansi** | Politeknik Pariwisata Lombok |
| **Tech Stack** | Laravel 12, Livewire 3, Filament 3, MySQL, Node v24 |
| **Repository** | https://github.com/kiki7x/sil-ppd |

---

## Daftar Isi

1. [Ringkasan Sistem](#1-ringkasan-sistem)
2. [Pengguna Sistem & Hak Akses](#2-pengguna-sistem--hak-akses)
3. [Alur Bisnis (Business Flow)](#3-alur-bisnis-business-flow)
4. [Modul & Fitur Detail](#4-modul--fitur-detail)
5. [Skema Database](#5-skema-database)
6. [Status & State Machine](#6-status--state-machine)
7. [Notifikasi](#7-notifikasi)
8. [Dashboard & Reporting](#8-dashboard--reporting)
9. [Halaman Settings](#9-halaman-settings)
10. [Aturan Bisnis & Validasi](#10-aturan-bisnis--validasi)
11. [Arsitektur Teknis](#11-arsitektur-teknis)
12. [Non-Functional Requirements](#12-non-functional-requirements)

---

## 1. Ringkasan Sistem

**SIL-PPD** adalah sistem berbasis web yang dirancang untuk mengelola dan memonitor proses Pengadaan Barang dan Jasa (PBJ) serta pencairan dana di lingkungan Politeknik Pariwisata Lombok. Sistem ini menjamin:

- **Transparansi** — setiap tahapan pengadaan terdokumentasi dan dapat dilacak
- **Akuntabilitas** — setiap tindakan tercatat dengan user, waktu, dan bukti dokumen
- **Kecepatan** — pencairan dana berbasis progres fisik/termin dilakukan secara digital
- **Kepatuhan** — proses berjalan sesuai regulasi PBJ pemerintah

Cakupan pengadaan meliputi:
- Pengadaan barang operasional
- Pengerjaan proyek konstruksi/fisik

---

## 2. Pengguna Sistem & Hak Akses

### 2.1 Daftar Peran (Roles)

| # | Peran | Kode Role | Deskripsi |
|---|-------|-----------|-----------|
| 1 | **Admin** | `admin` | Kelola seluruh data master, hak akses pengguna, dan pengaturan sistem |
| 2 | **Kasubbag Administrasi Umum** | `kasubbag_adum` | Melakukan penelaahan aset eksisting guna memastikan validitas kebutuhan sebelum diajukan ke pimpinan |
| 3 | **KPA** | `kpa` | Memberikan persetujuan prinsip atau menolak usulan anggaran paket |
| 4 | **PPK** | `ppk` | Memeriksa kesesuaian POK DIPA, memberikan disposisi pengadaan, mengonstruksikan parameter termin, melakukan verifikasi progres lapangan (penerbitan BAPK), serta menyetujui BAST 100% |
| 5 | **Pejabat Pengadaan** | `pejabat_pengadaan` | Memproses pemilihan penyedia melalui metode Penunjukan Langsung (PL) maupun Mini Kompetisi, serta menerbitkan BAHP |
| 6 | **Bendahara** | `bendahara` | Memverifikasi kelengkapan berkas SPJ keuangan per termin dan melakukan pemutakhiran status pencairan dana (SP2D) |
| 7 | **Vendor** | `vendor` | Mengunggah berkas penawaran, menginput laporan klaim progres, mengunggah dokumen tagihan/kuitansi/faktur pajak |
| 8 | **Pengelola BMN** | `pengelola_bmn` | Melakukan verifikasi data barang yang akan dicatat sebagai aset tetap dan input NUP BMN |

### 2.2 Matriks Akses per Modul

| Modul | Admin | Kasubbag ADUM | KPA | PPK | Pej. Pengadaan | Bendahara | Vendor | Pengelola BMN |
|-------|:-----:|:---:|:---:|:---:|:---:|:---:|:---:|:---:|
| Work Units | CRUD | R | R | R | R | R | — | R |
| User Management | CRUD | — | — | — | — | — | — | — |
| Vendor Registration | R/Verify | — | — | — | R | — | CRUD (own) | — |
| Procurement Proposals | CRUD | R/Approve | R/Approve | R/Approve | R | R | — | — |
| Procurement Packages | R | — | — | CRUD | R | R | — | — |
| Vendor Invitations | R | — | — | — | CRUD | — | R (own) | — |
| Vendor Offers | R | — | — | — | R | — | CRUD (own) | — |
| Negotiations | R | — | — | — | CRUD | — | R (own) | — |
| Selection Reports (BAHP) | R | — | — | — | CRUD | — | R (own) | — |
| Contracts/SPK | R | — | — | CRUD | R | R | R (own) | — |
| Progress Claims | R | — | — | R | — | — | CRUD (own) | — |
| Progress Inspections (BAPK) | R | — | — | CRUD | — | — | R (own) | — |
| Disbursements (SP2D) | R | — | — | R | — | CRUD | R (own) | — |
| Handovers (BAST) | R | — | — | CRUD | — | — | R (own) | — |
| Asset Registrations (NUP BMN) | R | — | — | — | — | — | — | CRUD |
| Settings | CRUD | — | — | — | — | — | — | — |
| Document Templates | CRUD | R/DL | R/DL | R/DL | R/DL | R/DL | R/DL | R/DL |
| Dashboard | Full | Own | Own | Own | Own | Own | Own | Own |
| Notifications | Own | Own | Own | Own | Own | Own | Own | Own |

> **Keterangan:** CRUD = Create/Read/Update/Delete · R = Read only · DL = Download · Own = Hanya data milik sendiri

### 2.3 Permission Management

Sistem menggunakan library **Spatie Permission** dengan granularitas:
- `view_any_{resource}` — Lihat daftar
- `view_{resource}` — Lihat detail
- `create_{resource}` — Buat baru
- `update_{resource}` — Edit
- `delete_{resource}` — Hapus
- `approve_{resource}` — Setujui/tolak
- `verify_{resource}` — Verifikasi
- `export_{resource}` — Ekspor data

---

## 3. Alur Bisnis (Business Flow)

### 3.1 Diagram Alur Utama

```
┌─────────────────┐   ┌─────────────────────┐   ┌──────────────────┐
│  FASE 1         │──▶│  FASE 2             │──▶│  FASE 3          │
│  Perencanaan &  │   │  Review &           │   │  Penerbitan      │
│  Pengusulan     │   │  Persetujuan        │   │  Paket           │
│  (User/Prodi)   │   │  Anggaran           │   │  (PPK)           │
│                 │   │  (ADUM→KPA→PPK)     │   │                  │
└─────────────────┘   └─────────────────────┘   └──────────────────┘
                                                         │
        ┌────────────────────────────────────────────────┘
        ▼
┌─────────────────┐   ┌─────────────────────┐   ┌──────────────────┐
│  FASE 4         │──▶│  FASE 5             │──▶│  FASE 6          │
│  Penetapan      │   │  Penyusunan SPK &   │   │  Klaim Progres   │
│  PL/MK &        │   │  Skema Termin       │   │  Fisik &         │
│  Negosiasi      │   │  (PPK)              │   │  Pencairan Dana  │
│  (Pej.Pengadaan)│   │                     │   │  (Vendor→PPK→    │
└─────────────────┘   └─────────────────────┘   │   Bendahara)     │
                                                └──────────────────┘
                                                         │
        ┌────────────────────────────────────────────────┘
        ▼
┌─────────────────┐   ┌─────────────────────┐
│  FASE 7         │──▶│  FASE 8             │
│  Serah Terima   │   │  Input NUP BMN      │
│  Pekerjaan      │   │  (Pengelola BMN)    │
│  (PPK)          │   │                     │
└─────────────────┘   └─────────────────────┘
```

### 3.2 Detail per Fase

#### Fase 1 — Perencanaan & Pengusulan

| Aspek | Detail |
|-------|--------|
| **Aktor** | User Prodi / Unit Kerja |
| **Input** | Judul kebutuhan, deskripsi, estimasi anggaran, nota dinas usulan kebutuhan BMN |
| **Proses** | User membuat procurement proposal dengan status `draft`, kemudian submit menjadi `submitted` |
| **Output** | Record `procurement_proposals` dengan status `submitted` |
| **Dokumen** | Nota Dinas Usulan Kebutuhan BMN (wajib diunggah) |
| **Validasi** | Field `nota_dinas_file` wajib diisi sebelum submit |

#### Fase 2 — Review & Persetujuan Anggaran

| Aspek | Detail |
|-------|--------|
| **Aktor** | Kasubbag ADUM → KPA → PPK (berurutan) |
| **Sub-proses** | |
| 2a. Telaah Aset (Kasubbag ADUM) | Review aset eksisting, isi `asset_review_note`, ubah status ke `asset_reviewed` atau `rejected` |
| 2b. Persetujuan KPA | Setujui/tolak anggaran, unggah Nota Dinas Persetujuan KPA, ubah status ke `kpa_approved` atau `rejected` |
| 2c. Disposisi PPK | Cek kesesuaian POK DIPA, unggah Lembar Disposisi PPK, ubah status ke `ppk_approved` atau `rejected` |
| **Output** | Proposal dengan status `ppk_approved` (siap diterbitkan sebagai paket) |
| **Dokumen** | Nota Dinas Persetujuan KPA, Lembar Disposisi PPK |

#### Fase 3 — Penerbitan Paket

| Aspek | Detail |
|-------|--------|
| **Aktor** | PPK |
| **Input** | Nama paket, pagu anggaran, kode MAK, HPS, metode pengadaan (PL/Mini Kompetisi) |
| **Proses** | PPK membuat `procurement_packages` berdasarkan proposal yang telah disetujui |
| **Output** | Record `procurement_packages` dengan status `published` |
| **Dokumen** | Dokumen HPS |

#### Fase 4 — Penetapan PL/MK & Negosiasi Vendor

| Aspek | Detail |
|-------|--------|
| **Aktor** | Pejabat Pengadaan, Vendor |
| **Sub-proses** | |
| 4a. Undangan Vendor | Pejabat Pengadaan mengundang vendor terdaftar (terverifikasi) via `vendor_invitations` |
| 4b. Penawaran Vendor | Vendor merespons undangan dan mengunggah RAB penawaran via `vendor_offers` |
| 4c. Negosiasi | Pejabat Pengadaan melakukan negosiasi harga via `negotiations` |
| 4d. Penerbitan BAHP | Pejabat Pengadaan menerbitkan Berita Acara Hasil Pemilihan via `selection_reports` |
| **Output** | Record `selection_reports` dengan vendor pemenang |
| **Dokumen** | Undangan PL/MK, RAB Penawaran, Berita Acara Negosiasi, BAHP |

#### Fase 5 — Penyusunan SPK & Skema Termin

| Aspek | Detail |
|-------|--------|
| **Aktor** | PPK |
| **Input** | Nomor kontrak, tipe (SPK/Kontrak), tanggal mulai/selesai, nilai kontrak, jumlah termin |
| **Proses** | PPK membuat `contracts` berdasarkan BAHP, kemudian menyusun `contract_terms` (skema termin) |
| **Output** | Record `contracts` + N record `contract_terms` |
| **Dokumen** | SPK/Kontrak (di-generate sistem) |
| **Validasi** | Total persentase semua termin harus = 100%, total amount semua termin = `contract_amount` |

#### Fase 6 — Klaim Progres Fisik & Pencairan Dana

| Aspek | Detail |
|-------|--------|
| **Aktor** | Vendor → PPK → Bendahara |
| **Sub-proses** | |
| 6a. Klaim Progres (Vendor) | Vendor mengajukan `progress_claims` per termin, mengunggah bukti progres, kuitansi, faktur pajak |
| 6b. Inspeksi Progres / BAPK (PPK) | PPK memverifikasi progres lapangan, menerbitkan `progress_inspections` (BAPK) dengan hasil `passed`/`failed` |
| 6c. Pencairan Dana / SP2D (Bendahara) | Bendahara memverifikasi SPJ, menerbitkan `disbursements` (SP2D), memutakhirkan status pencairan |
| **Output** | Record `disbursements` per termin |
| **Dokumen** | Laporan Progres, BAPK, Kuitansi, Faktur Pajak, SP2D |

#### Fase 7 — Serah Terima Pekerjaan

| Aspek | Detail |
|-------|--------|
| **Aktor** | PPK |
| **Prasyarat** | Semua termin telah dicairkan (semua `disbursements` berstatus `disbursed`) |
| **Proses** | PPK menerbitkan BAST 100% via `handovers` |
| **Output** | Record `handovers` |
| **Dokumen** | BAST 100% (di-generate sistem) |

#### Fase 8 — Input NUP BMN

| Aspek | Detail |
|-------|--------|
| **Aktor** | Pengelola BMN |
| **Prasyarat** | BAST telah diterbitkan |
| **Proses** | Pengelola BMN menginput data aset ke `asset_registrations`: nama barang, NUP, jumlah, satuan, nilai perolehan, kondisi, lokasi |
| **Output** | Record `asset_registrations` per item barang |
| **Dokumen** | Data NUP BMN |

---

## 4. Modul & Fitur Detail

Setiap modul di bawah ini diimplementasikan sebagai **Filament Resource** dengan operasi CRUD via **modal** (bukan halaman terpisah).

---

### 4.1 Modul Registrasi Vendor

**Resource:** `VendorResource`
**Tabel:** `vendors`

| Fitur | Detail |
|-------|--------|
| **Registrasi** | Vendor mendaftar dan melengkapi data: KTP Direktur, Akta Pendirian, NIB, NPWP, Laporan Pajak 1 tahun terakhir |
| **Verifikasi** | Admin/Verifikator memeriksa kelengkapan data, mengubah `verification_status` (`pending` → `verified` / `rejected`) |
| **Catatan Penolakan** | Jika ditolak, wajib mengisi `rejection_note` |
| **Tabel Columns** | company_name, director_name, npwp, nib, verification_status, verified_at |
| **Filter** | verification_status, created_at range |
| **Actions** | Verify, Reject, View Detail |

---

### 4.2 Modul Usulan Pengadaan

**Resource:** `ProcurementProposalResource`
**Tabel:** `procurement_proposals`

| Fitur | Detail |
|-------|--------|
| **Buat Usulan** | User Prodi/Unit Kerja membuat usulan dengan judul, deskripsi, estimasi anggaran, unit kerja, dan mengunggah nota dinas |
| **Telaah Aset** | Kasubbag ADUM mereview dan memberikan catatan telaah aset |
| **Persetujuan KPA** | KPA menyetujui/menolak, mengunggah nota dinas persetujuan |
| **Disposisi PPK** | PPK cek DIPA, memberikan disposisi, mengunggah lembar disposisi |
| **Status Flow** | `draft` → `submitted` → `asset_reviewed` → `kpa_approved` → `ppk_approved` / `rejected` |
| **Tabel Columns** | proposal_number, title, work_unit, estimated_budget, status, created_at |
| **Filter** | status, work_unit_id, created_at range |
| **Actions** | Submit, Approve (per level), Reject, View Detail |

---

### 4.3 Modul Paket Pekerjaan

**Resource:** `ProcurementPackageResource`
**Tabel:** `procurement_packages`

| Fitur | Detail |
|-------|--------|
| **Buat Paket** | PPK membuat paket berdasarkan proposal yang telah disetujui |
| **Data Paket** | Nama paket, pagu anggaran, kode MAK, nilai HPS, metode pengadaan |
| **Metode Pengadaan** | `direct_appointment` (Penunjukan Langsung) / `mini_competition` (Mini Kompetisi) |
| **Publikasi** | PPK mempublikasikan paket agar bisa diproses Pejabat Pengadaan |
| **Status Flow** | `draft` → `published` → `in_process` → `completed` |
| **Tabel Columns** | package_number, name, budget_ceiling, hps_amount, procurement_method, status |
| **Filter** | status, procurement_method, published_at range |

---

### 4.4 Modul Undangan Vendor

**Resource:** `VendorInvitationResource`
**Tabel:** `vendor_invitations`

| Fitur | Detail |
|-------|--------|
| **Kirim Undangan** | Pejabat Pengadaan memilih vendor terverifikasi dan mengirim undangan untuk paket tertentu |
| **Respons Vendor** | Vendor menerima/menolak undangan, sistem update `response_status` |
| **Constraint** | 1 vendor hanya bisa diundang 1 kali per paket (`unique: procurement_package_id + vendor_id`) |
| **Status Flow** | `pending` → `accepted` / `declined` |
| **Tabel Columns** | invitation_number, vendor, package, invitation_date, response_status |

---

### 4.5 Modul Penawaran Vendor

**Resource:** `VendorOfferResource`
**Tabel:** `vendor_offers`

| Fitur | Detail |
|-------|--------|
| **Submit Penawaran** | Vendor mengunggah RAB penawaran dan dokumen pendukung |
| **Data Penawaran** | Nilai penawaran, file penawaran, dokumen pendukung (JSON array) |
| **Validasi** | Hanya vendor yang sudah `accepted` undangan yang bisa submit |
| **Status Flow** | `submitted` → `evaluated` → `negotiated` / `rejected` |
| **Tabel Columns** | vendor, package, offer_amount, submitted_at, status |

---

### 4.6 Modul Negosiasi

**Resource:** `NegotiationResource`
**Tabel:** `negotiations`

| Fitur | Detail |
|-------|--------|
| **Proses Negosiasi** | Pejabat Pengadaan melakukan negosiasi harga dengan vendor |
| **Data Negosiasi** | Nilai awal (dari penawaran), nilai negosiasi, tanggal, catatan, file BA negosiasi |
| **Pelaksana** | Dicatat oleh `negotiated_by` (Pejabat Pengadaan) |
| **Status Flow** | `in_progress` → `agreed` / `failed` |
| **Tabel Columns** | vendor, package, initial_amount, negotiated_amount, negotiation_date, status |

---

### 4.7 Modul BAHP (Berita Acara Hasil Pemilihan)

**Resource:** `SelectionReportResource`
**Tabel:** `selection_reports`

| Fitur | Detail |
|-------|--------|
| **Terbitkan BAHP** | Pejabat Pengadaan menerbitkan BAHP setelah negosiasi selesai |
| **Data BAHP** | Nomor BAHP (unik), tanggal, nilai akhir, vendor pemenang, file BAHP |
| **Penerbit** | Dicatat oleh `issued_by` (Pejabat Pengadaan) |
| **Tabel Columns** | bahp_number, vendor, package, final_amount, bahp_date |
| **Generate PDF** | Sistem dapat men-generate dokumen BAHP dalam format PDF |

---

### 4.8 Modul Kontrak/SPK

**Resource:** `ContractResource`
**Tabel:** `contracts` + `contract_terms`

| Fitur | Detail |
|-------|--------|
| **Buat Kontrak** | PPK menyusun SPK/Kontrak berdasarkan BAHP |
| **Data Kontrak** | Nomor kontrak (unik), tipe (spk/contract), tanggal kontrak, periode, nilai kontrak, jumlah termin |
| **Skema Termin** | PPK menyusun `contract_terms`: nomor termin, nama, persentase, nilai, due date |
| **Validasi Termin** | Sum(percentage) = 100%, Sum(amount) = contract_amount |
| **Relation Manager** | `ContractTermsRelationManager` — inline CRUD termin dalam halaman kontrak |
| **Status Flow (Contract)** | `active` → `completed` / `terminated` |
| **Status Flow (Term)** | `pending` → `claimed` → `inspected` → `disbursed` |
| **Generate PDF** | Sistem dapat men-generate dokumen SPK/Kontrak |
| **Tabel Columns** | contract_number, vendor, contract_type, contract_amount, start_date, end_date, term_count, status |

---

### 4.9 Modul Klaim Progres

**Resource:** `ProgressClaimResource`
**Tabel:** `progress_claims`

| Fitur | Detail |
|-------|--------|
| **Ajukan Klaim** | Vendor mengajukan klaim progres per termin kontrak |
| **Data Klaim** | Tanggal klaim, persentase progres, deskripsi, bukti foto/dokumen (JSON), kuitansi, faktur pajak |
| **Validasi** | Hanya bisa klaim untuk termin yang `pending`, tidak bisa skip termin |
| **Status Flow** | `submitted` → `under_review` → `approved` / `revision_needed` |
| **Tabel Columns** | contract, term, vendor, claim_date, progress_percentage, status |

---

### 4.10 Modul Inspeksi Progres (BAPK)

**Resource:** `ProgressInspectionResource`
**Tabel:** `progress_inspections`

| Fitur | Detail |
|-------|--------|
| **Inspeksi** | PPK memverifikasi progres fisik di lapangan |
| **Data BAPK** | Nomor BAPK (unik), tanggal inspeksi, hasil (passed/failed), catatan, file BAPK |
| **Pelaksana** | Dicatat oleh `inspected_by` (PPK) |
| **Prasyarat** | Klaim progres harus sudah `submitted` / `under_review` |
| **Generate PDF** | Sistem men-generate dokumen BAPK |
| **Tabel Columns** | bapk_number, contract_term, inspection_date, result, inspected_by |

---

### 4.11 Modul Pencairan Dana (SP2D)

**Resource:** `DisbursementResource`
**Tabel:** `disbursements`

| Fitur | Detail |
|-------|--------|
| **Buat SP2D** | Bendahara membuat record pencairan setelah BAPK `passed` |
| **Verifikasi SPJ** | Bendahara memverifikasi kelengkapan SPJ: `spj_verified`, `spj_verified_by`, `spj_verified_at` |
| **Data SP2D** | Nomor SP2D (unik), nilai, tanggal pencairan, file SP2D |
| **Prasyarat** | BAPK hasil `passed`, SPJ terverifikasi |
| **Status Flow** | `pending` → `spj_verified` → `disbursed` |
| **Generate PDF** | Sistem men-generate dokumen SP2D |
| **Tabel Columns** | sp2d_number, contract, term, amount, disbursement_date, spj_verified, status |

---

### 4.12 Modul Serah Terima (BAST)

**Resource:** `HandoverResource`
**Tabel:** `handovers`

| Fitur | Detail |
|-------|--------|
| **Buat BAST** | PPK menerbitkan BAST 100% setelah semua termin dicairkan |
| **Data BAST** | Nomor BAST (unik), tanggal serah terima, catatan, file BAST |
| **Prasyarat** | Semua `contract_terms` berstatus `disbursed`, contract status = `active` |
| **Post-action** | Status kontrak diubah menjadi `completed` |
| **Generate PDF** | Sistem men-generate dokumen BAST 100% |
| **Tabel Columns** | bast_number, contract, vendor, handover_date, approved_by |

---

### 4.13 Modul Registrasi Aset BMN (NUP)

**Resource:** `AssetRegistrationResource`
**Tabel:** `asset_registrations`

| Fitur | Detail |
|-------|--------|
| **Input NUP** | Pengelola BMN menginput data aset berdasarkan BAST |
| **Data Aset** | Nama barang, NUP, jumlah, satuan, nilai perolehan, tanggal perolehan, kondisi (good/fair/poor), lokasi |
| **Prasyarat** | BAST telah diterbitkan |
| **Tabel Columns** | item_name, nup_number, quantity, unit, acquisition_value, condition, location |
| **Filter** | condition, acquisition_date range, handover_id |

---

### 4.14 Modul Pendukung

#### 4.14.1 Unit Kerja (Work Units)

**Resource:** `WorkUnitResource`
**Tabel:** `work_units`

| Field | Tipe | Keterangan |
|-------|------|------------|
| name | string | Nama unit kerja |
| code | string, unique | Kode unit kerja |
| head_name | string, nullable | Nama kepala unit |
| is_active | boolean | Status aktif |

#### 4.14.2 Document Templates

**Resource:** `DocumentTemplateResource`
**Tabel:** `document_templates`

| Fitur | Detail |
|-------|--------|
| **Upload Template** | Admin mengunggah template dokumen (format Word/PDF) |
| **Kategorisasi** | Template dikelompokkan berdasarkan kategori |
| **Download** | User terdaftar dapat mengunduh template |
| **Tabel Columns** | name, category, is_active, uploaded_by, created_at |

---

## 5. Skema Database

### 5.1 Entity Relationship Diagram (ERD)

```
work_units ──1:N──▶ users
users ──1:1──▶ vendors (via user_id)

users ──1:N──▶ procurement_proposals (via proposed_by)
work_units ──1:N──▶ procurement_proposals (via work_unit_id)

procurement_proposals ──1:N──▶ procurement_packages

procurement_packages ──1:N──▶ vendor_invitations
vendors ──1:N──▶ vendor_invitations

vendor_invitations ──1:N──▶ vendor_offers
vendors ──1:N──▶ vendor_offers
procurement_packages ──1:N──▶ vendor_offers

procurement_packages ──1:N──▶ negotiations
vendor_offers ──1:N──▶ negotiations
vendors ──1:N──▶ negotiations

procurement_packages ──1:N──▶ selection_reports
negotiations ──1:1──▶ selection_reports
vendors ──1:N──▶ selection_reports

procurement_packages ──1:N──▶ contracts
selection_reports ──1:1──▶ contracts
vendors ──1:N──▶ contracts

contracts ──1:N──▶ contract_terms

contract_terms ──1:N──▶ progress_claims
contracts ──1:N──▶ progress_claims
vendors ──1:N──▶ progress_claims

progress_claims ──1:1──▶ progress_inspections
contract_terms ──1:N──▶ progress_inspections

progress_inspections ──1:1──▶ disbursements
contract_terms ──1:N──▶ disbursements
contracts ──1:N──▶ disbursements

contracts ──1:1──▶ handovers
vendors ──1:N──▶ handovers

handovers ──1:N──▶ asset_registrations
contracts ──1:N──▶ asset_registrations
```

### 5.2 Detail Tabel

#### `work_units`
| Kolom | Tipe | Constraint | Keterangan |
|-------|------|------------|------------|
| id | bigint | PK, auto | |
| name | varchar | | Nama unit kerja |
| code | varchar | unique | Kode unit |
| head_name | varchar | nullable | Kepala unit |
| is_active | boolean | default: true | Status aktif |
| created_at | timestamp | | |
| updated_at | timestamp | | |
| deleted_at | timestamp | nullable | Soft delete |

#### `users` (modifikasi tabel bawaan Laravel)
| Kolom Tambahan | Tipe | Constraint | Keterangan |
|-------|------|------------|------------|
| phone | varchar | nullable | Nomor telepon (untuk WA) |
| nip | varchar | unique, nullable | NIP pegawai |
| position | varchar | nullable | Jabatan |
| work_unit_id | bigint | FK → work_units, nullable | Unit kerja |
| avatar | varchar | nullable | File foto profil |
| is_active | boolean | default: true | Status aktif |

#### `vendors`
| Kolom | Tipe | Constraint | Keterangan |
|-------|------|------------|------------|
| id | bigint | PK, auto | |
| user_id | bigint | FK → users, nullable | Akun login vendor |
| company_name | varchar | | Nama perusahaan |
| director_name | varchar | | Nama direktur |
| address | text | | Alamat |
| phone | varchar | | Telepon |
| email | varchar | | Email |
| npwp | varchar | unique | NPWP |
| nib | varchar | unique | NIB |
| ktp_file | varchar | nullable | File KTP Direktur |
| deed_file | varchar | nullable | File Akta Pendirian |
| nib_file | varchar | nullable | File NIB |
| npwp_file | varchar | nullable | File NPWP |
| tax_report_file | varchar | nullable | File Laporan Pajak |
| verification_status | varchar | default: pending | pending / verified / rejected |
| verified_by | bigint | FK → users, nullable | Verifikator |
| verified_at | timestamp | nullable | Waktu verifikasi |
| rejection_note | text | nullable | Catatan penolakan |
| created_at | timestamp | | |
| updated_at | timestamp | | |
| deleted_at | timestamp | nullable | Soft delete |

#### `procurement_proposals`
| Kolom | Tipe | Constraint | Keterangan |
|-------|------|------------|------------|
| id | bigint | PK, auto | |
| proposal_number | varchar | unique | Nomor proposal (auto-generate) |
| title | varchar | | Judul kebutuhan |
| description | text | nullable | Deskripsi |
| work_unit_id | bigint | FK → work_units | Unit pengusul |
| proposed_by | bigint | FK → users | User pengusul |
| estimated_budget | decimal(15,2) | | Estimasi anggaran |
| nota_dinas_file | varchar | nullable | File Nota Dinas |
| status | varchar | default: draft | Status proposal |
| asset_review_note | text | nullable | Catatan telaah aset |
| asset_reviewed_by | bigint | FK → users, nullable | Kasubbag ADUM |
| asset_reviewed_at | timestamp | nullable | |
| kpa_approval_note | text | nullable | Catatan KPA |
| kpa_approval_file | varchar | nullable | File Nota Dinas KPA |
| kpa_approved_by | bigint | FK → users, nullable | KPA |
| kpa_approved_at | timestamp | nullable | |
| ppk_disposition_note | text | nullable | Catatan PPK |
| ppk_disposition_file | varchar | nullable | File Disposisi PPK |
| ppk_reviewed_by | bigint | FK → users, nullable | PPK |
| ppk_reviewed_at | timestamp | nullable | |
| created_at | timestamp | | |
| updated_at | timestamp | | |
| deleted_at | timestamp | nullable | Soft delete |

#### `procurement_packages`
| Kolom | Tipe | Constraint | Keterangan |
|-------|------|------------|------------|
| id | bigint | PK, auto | |
| procurement_proposal_id | bigint | FK → procurement_proposals | Referensi proposal |
| package_number | varchar | unique | Nomor paket |
| name | varchar | | Nama paket |
| budget_ceiling | decimal(15,2) | | Pagu anggaran |
| mak_code | varchar | | Kode MAK/Rekening |
| hps_amount | decimal(15,2) | | Nilai HPS |
| hps_file | varchar | nullable | Dokumen HPS |
| procurement_method | varchar | | direct_appointment / mini_competition |
| status | varchar | default: draft | Status paket |
| published_by | bigint | FK → users, nullable | Penerbit |
| published_at | timestamp | nullable | Waktu terbit |
| created_at | timestamp | | |
| updated_at | timestamp | | |
| deleted_at | timestamp | nullable | Soft delete |

#### `vendor_invitations`
| Kolom | Tipe | Constraint | Keterangan |
|-------|------|------------|------------|
| id | bigint | PK, auto | |
| procurement_package_id | bigint | FK → procurement_packages | |
| vendor_id | bigint | FK → vendors | |
| invitation_number | varchar | | Nomor undangan |
| invitation_date | date | | Tanggal undangan |
| invitation_file | varchar | nullable | File undangan |
| response_status | varchar | default: pending | pending / accepted / declined |
| responded_at | timestamp | nullable | Waktu respons |
| invited_by | bigint | FK → users | Pejabat Pengadaan |
| created_at | timestamp | | |
| updated_at | timestamp | | |
| **Unique** | | (procurement_package_id, vendor_id) | 1 vendor per paket |

#### `vendor_offers`
| Kolom | Tipe | Constraint | Keterangan |
|-------|------|------------|------------|
| id | bigint | PK, auto | |
| vendor_invitation_id | bigint | FK → vendor_invitations | |
| vendor_id | bigint | FK → vendors | |
| procurement_package_id | bigint | FK → procurement_packages | |
| offer_amount | decimal(15,2) | | Nilai penawaran |
| offer_file | varchar | nullable | File RAB penawaran |
| supporting_documents | json | nullable | Dokumen pendukung |
| submitted_at | timestamp | nullable | Waktu submit |
| status | varchar | default: submitted | |
| created_at | timestamp | | |
| updated_at | timestamp | | |

#### `negotiations`
| Kolom | Tipe | Constraint | Keterangan |
|-------|------|------------|------------|
| id | bigint | PK, auto | |
| procurement_package_id | bigint | FK → procurement_packages | |
| vendor_offer_id | bigint | FK → vendor_offers | |
| vendor_id | bigint | FK → vendors | |
| initial_amount | decimal(15,2) | | Nilai awal (penawaran) |
| negotiated_amount | decimal(15,2) | | Nilai negosiasi |
| negotiation_date | date | | Tanggal negosiasi |
| negotiation_note | text | nullable | Catatan |
| negotiation_file | varchar | nullable | File BA negosiasi |
| negotiated_by | bigint | FK → users | Pejabat Pengadaan |
| status | varchar | default: in_progress | in_progress / agreed / failed |
| created_at | timestamp | | |
| updated_at | timestamp | | |

#### `selection_reports` (BAHP)
| Kolom | Tipe | Constraint | Keterangan |
|-------|------|------------|------------|
| id | bigint | PK, auto | |
| procurement_package_id | bigint | FK → procurement_packages | |
| negotiation_id | bigint | FK → negotiations | |
| vendor_id | bigint | FK → vendors | Vendor pemenang |
| bahp_number | varchar | unique | Nomor BAHP |
| bahp_date | date | | Tanggal BAHP |
| final_amount | decimal(15,2) | | Nilai akhir |
| bahp_file | varchar | nullable | File BAHP |
| issued_by | bigint | FK → users | Pejabat Pengadaan |
| created_at | timestamp | | |
| updated_at | timestamp | | |

#### `contracts`
| Kolom | Tipe | Constraint | Keterangan |
|-------|------|------------|------------|
| id | bigint | PK, auto | |
| procurement_package_id | bigint | FK → procurement_packages | |
| selection_report_id | bigint | FK → selection_reports | |
| vendor_id | bigint | FK → vendors | |
| contract_number | varchar | unique | Nomor kontrak |
| contract_type | varchar | | spk / contract |
| contract_date | date | | Tanggal kontrak |
| start_date | date | | Tanggal mulai |
| end_date | date | | Tanggal selesai |
| contract_amount | decimal(15,2) | | Nilai kontrak |
| contract_file | varchar | nullable | File kontrak |
| term_count | integer | | Jumlah termin |
| status | varchar | default: active | active / completed / terminated |
| signed_by | bigint | FK → users | PPK |
| created_at | timestamp | | |
| updated_at | timestamp | | |
| deleted_at | timestamp | nullable | Soft delete |

#### `contract_terms`
| Kolom | Tipe | Constraint | Keterangan |
|-------|------|------------|------------|
| id | bigint | PK, auto | |
| contract_id | bigint | FK → contracts, cascade delete | |
| term_number | integer | | Nomor termin |
| term_name | varchar | | Nama termin |
| percentage | decimal(5,2) | | Persentase |
| amount | decimal(15,2) | | Nilai |
| due_date | date | nullable | Jatuh tempo |
| status | varchar | default: pending | pending / claimed / inspected / disbursed |
| created_at | timestamp | | |
| updated_at | timestamp | | |
| **Unique** | | (contract_id, term_number) | |

#### `progress_claims`
| Kolom | Tipe | Constraint | Keterangan |
|-------|------|------------|------------|
| id | bigint | PK, auto | |
| contract_term_id | bigint | FK → contract_terms | |
| contract_id | bigint | FK → contracts | |
| vendor_id | bigint | FK → vendors | |
| claim_date | date | | Tanggal klaim |
| progress_percentage | decimal(5,2) | | Persentase progres |
| description | text | nullable | Deskripsi progres |
| evidence_files | json | nullable | Bukti foto/dokumen |
| invoice_file | varchar | nullable | Kuitansi |
| tax_invoice_file | varchar | nullable | Faktur pajak |
| status | varchar | default: submitted | submitted / under_review / approved / revision_needed |
| created_at | timestamp | | |
| updated_at | timestamp | | |

#### `progress_inspections` (BAPK)
| Kolom | Tipe | Constraint | Keterangan |
|-------|------|------------|------------|
| id | bigint | PK, auto | |
| progress_claim_id | bigint | FK → progress_claims | |
| contract_term_id | bigint | FK → contract_terms | |
| bapk_number | varchar | unique | Nomor BAPK |
| inspection_date | date | | Tanggal inspeksi |
| result | varchar | | passed / failed |
| note | text | nullable | Catatan |
| bapk_file | varchar | nullable | File BAPK |
| inspected_by | bigint | FK → users | PPK |
| created_at | timestamp | | |
| updated_at | timestamp | | |

#### `disbursements` (SP2D)
| Kolom | Tipe | Constraint | Keterangan |
|-------|------|------------|------------|
| id | bigint | PK, auto | |
| progress_inspection_id | bigint | FK → progress_inspections | |
| contract_term_id | bigint | FK → contract_terms | |
| contract_id | bigint | FK → contracts | |
| sp2d_number | varchar | unique | Nomor SP2D |
| amount | decimal(15,2) | | Nilai pencairan |
| disbursement_date | date | | Tanggal pencairan |
| spj_verified | boolean | default: false | Status verifikasi SPJ |
| spj_verified_by | bigint | FK → users, nullable | Bendahara |
| spj_verified_at | timestamp | nullable | |
| sp2d_file | varchar | nullable | File SP2D |
| status | varchar | default: pending | pending / spj_verified / disbursed |
| created_at | timestamp | | |
| updated_at | timestamp | | |

#### `handovers` (BAST)
| Kolom | Tipe | Constraint | Keterangan |
|-------|------|------------|------------|
| id | bigint | PK, auto | |
| contract_id | bigint | FK → contracts | |
| vendor_id | bigint | FK → vendors | |
| bast_number | varchar | unique | Nomor BAST |
| handover_date | date | | Tanggal serah terima |
| note | text | nullable | Catatan |
| bast_file | varchar | nullable | File BAST |
| approved_by | bigint | FK → users | PPK |
| created_at | timestamp | | |
| updated_at | timestamp | | |

#### `asset_registrations` (NUP BMN)
| Kolom | Tipe | Constraint | Keterangan |
|-------|------|------------|------------|
| id | bigint | PK, auto | |
| handover_id | bigint | FK → handovers | |
| contract_id | bigint | FK → contracts | |
| item_name | varchar | | Nama barang |
| nup_number | varchar | | NUP BMN |
| quantity | integer | | Jumlah |
| unit | varchar | | Satuan |
| acquisition_value | decimal(15,2) | | Nilai perolehan |
| acquisition_date | date | | Tanggal perolehan |
| condition | varchar | default: good | good / fair / poor |
| location | varchar | nullable | Lokasi penempatan |
| registered_by | bigint | FK → users | Pengelola BMN |
| created_at | timestamp | | |
| updated_at | timestamp | | |

#### `settings`
| Kolom | Tipe | Constraint | Keterangan |
|-------|------|------------|------------|
| id | bigint | PK, auto | |
| group | varchar | | Grup pengaturan (fonnte, smtp, general) |
| key | varchar | | Kunci pengaturan |
| value | text | nullable | Nilai |
| type | varchar | default: text | text / number / boolean / json |
| description | varchar | nullable | Deskripsi |
| created_at | timestamp | | |
| updated_at | timestamp | | |
| **Unique** | | (group, key) | |

#### `document_templates`
| Kolom | Tipe | Constraint | Keterangan |
|-------|------|------------|------------|
| id | bigint | PK, auto | |
| name | varchar | | Nama template |
| description | text | nullable | Deskripsi |
| file_path | varchar | | Path file template |
| category | varchar | nullable | Kategori |
| is_active | boolean | default: true | |
| uploaded_by | bigint | FK → users | |
| created_at | timestamp | | |
| updated_at | timestamp | | |
| deleted_at | timestamp | nullable | Soft delete |

#### `notifications`
| Kolom | Tipe | Constraint | Keterangan |
|-------|------|------------|------------|
| id | uuid | PK | |
| user_id | bigint | FK → users, cascade delete | Penerima |
| title | varchar | | Judul notifikasi |
| message | text | | Isi pesan |
| type | varchar | | in_app / whatsapp / both |
| channel_status | json | nullable | Status per channel |
| related_type | varchar | nullable | Polymorphic type |
| related_id | bigint | nullable | Polymorphic ID |
| read_at | timestamp | nullable | Waktu baca |
| created_at | timestamp | | |
| updated_at | timestamp | | |

---

## 6. Status & State Machine

### 6.1 Procurement Proposal Status Flow

```
draft ──▶ submitted ──▶ asset_reviewed ──▶ kpa_approved ──▶ ppk_approved
  │           │               │                  │
  └───────────┴───────────────┴──────────────────┴──────▶ rejected
```

| Status | Transisi Oleh | Aksi |
|--------|---------------|------|
| `draft` | User | Buat proposal baru |
| `submitted` | User | Submit proposal (wajib ada nota dinas) |
| `asset_reviewed` | Kasubbag ADUM | Telaah aset disetujui |
| `kpa_approved` | KPA | Anggaran disetujui |
| `ppk_approved` | PPK | DIPA sesuai, disposisi diberikan |
| `rejected` | Kasubbag ADUM / KPA / PPK | Ditolak di level manapun |

### 6.2 Procurement Package Status Flow

```
draft ──▶ published ──▶ in_process ──▶ completed
```

### 6.3 Vendor Verification Status Flow

```
pending ──▶ verified
    │
    └──▶ rejected
```

### 6.4 Vendor Invitation Response Flow

```
pending ──▶ accepted
    │
    └──▶ declined
```

### 6.5 Vendor Offer Status Flow

```
submitted ──▶ evaluated ──▶ negotiated
                   │
                   └──▶ rejected
```

### 6.6 Negotiation Status Flow

```
in_progress ──▶ agreed
      │
      └──▶ failed
```

### 6.7 Contract Status Flow

```
active ──▶ completed (setelah BAST)
   │
   └──▶ terminated
```

### 6.8 Contract Term Status Flow

```
pending ──▶ claimed ──▶ inspected ──▶ disbursed
```

### 6.9 Progress Claim Status Flow

```
submitted ──▶ under_review ──▶ approved
                    │
                    └──▶ revision_needed ──▶ submitted (re-submit)
```

### 6.10 Disbursement Status Flow

```
pending ──▶ spj_verified ──▶ disbursed
```

---

## 7. Notifikasi

### 7.1 Channel Notifikasi

| Channel | Teknologi | Keterangan |
|---------|-----------|------------|
| **In-App** | Filament Notification (database) | Notifikasi di dalam aplikasi |
| **WhatsApp** | Fonnte API | Notifikasi via WhatsApp ke nomor user |

### 7.2 Event Notifikasi

| # | Event | Penerima | Channel | Pesan |
|---|-------|----------|---------|-------|
| 1 | Proposal Submitted | Kasubbag ADUM | Both | "Usulan pengadaan baru: {title} menunggu telaah aset" |
| 2 | Asset Reviewed (Approved) | KPA | Both | "Usulan {title} telah lolos telaah aset, menunggu persetujuan KPA" |
| 3 | Asset Reviewed (Rejected) | User Pengusul | Both | "Usulan {title} ditolak pada tahap telaah aset" |
| 4 | KPA Approved | PPK | Both | "Usulan {title} telah disetujui KPA, menunggu disposisi PPK" |
| 5 | KPA Rejected | User Pengusul | Both | "Usulan {title} ditolak oleh KPA" |
| 6 | PPK Approved | PPK | In-App | "Usulan {title} siap diterbitkan sebagai paket" |
| 7 | PPK Rejected | User Pengusul | Both | "Usulan {title} ditolak oleh PPK" |
| 8 | Package Published | Pejabat Pengadaan | Both | "Paket baru diterbitkan: {package_name}" |
| 9 | Vendor Invited | Vendor | Both | "Anda diundang untuk paket: {package_name}" |
| 10 | Offer Submitted | Pejabat Pengadaan | In-App | "Penawaran baru dari {vendor} untuk paket {package_name}" |
| 11 | Negotiation Agreed | Vendor | Both | "Negosiasi untuk paket {package_name} telah disepakati" |
| 12 | BAHP Issued | PPK, Vendor | Both | "BAHP diterbitkan untuk paket {package_name}" |
| 13 | Contract Created | Vendor | Both | "Kontrak {contract_number} telah dibuat" |
| 14 | Progress Claimed | PPK | Both | "Klaim progres termin {term_number} dari {vendor}" |
| 15 | BAPK Issued (Passed) | Bendahara, Vendor | Both | "BAPK diterbitkan, progres termin {term_number} dinyatakan lulus" |
| 16 | BAPK Issued (Failed) | Vendor | Both | "Progres termin {term_number} belum memenuhi syarat" |
| 17 | SPJ Verified | PPK | In-App | "SPJ termin {term_number} telah diverifikasi Bendahara" |
| 18 | SP2D Disbursed | PPK, Vendor | Both | "SP2D termin {term_number} telah dicairkan" |
| 19 | BAST Issued | Vendor, Pengelola BMN | Both | "BAST 100% diterbitkan untuk kontrak {contract_number}" |
| 20 | Vendor Registered | Admin | In-App | "Vendor baru mendaftar: {company_name}" |
| 21 | Vendor Verified | Vendor | Both | "Akun vendor Anda telah diverifikasi" |
| 22 | Vendor Rejected | Vendor | Both | "Registrasi vendor ditolak: {rejection_note}" |

### 7.3 Konfigurasi Fonnte

Konfigurasi via tabel `settings` dengan group `fonnte`:

| Key | Keterangan |
|-----|------------|
| `fonnte_api_url` | URL endpoint API Fonnte |
| `fonnte_api_token` | Token autentikasi Fonnte |
| `fonnte_device_id` | Device ID Fonnte |
| `fonnte_enabled` | Toggle aktif/nonaktif notifikasi WA |

---

## 8. Dashboard & Reporting

### 8.1 Widget Dashboard

Setiap role memiliki dashboard yang disesuaikan:

#### Dashboard Admin
| Widget | Tipe | Data |
|--------|------|------|
| Total Proposal | Stats Card | Count procurement_proposals |
| Total Paket Aktif | Stats Card | Count procurement_packages (status: published/in_process) |
| Total Kontrak Aktif | Stats Card | Count contracts (status: active) |
| Total Pencairan | Stats Card | Sum disbursements (status: disbursed) |
| Vendor Pending Verifikasi | Stats Card | Count vendors (status: pending) |
| Grafik Pencairan per Bulan | Chart (Line/Bar) | Sum disbursements grouped by month |
| Distribusi Metode Pengadaan | Chart (Pie/Doughnut) | Count packages grouped by procurement_method |
| Tabel Kontrak Mendekati Deadline | Table | Contracts where end_date ≤ 30 hari ke depan |

#### Dashboard PPK
| Widget | Tipe | Data |
|--------|------|------|
| Proposal Menunggu Disposisi | Stats Card | Count proposals (status: kpa_approved) |
| Paket Draft | Stats Card | Count packages (status: draft) |
| Klaim Progres Pending | Stats Card | Count progress_claims (status: submitted) |
| Kontrak Aktif | Stats Card | Count contracts (status: active) |
| Ringkasan Termin | Table | Contract terms grouped by status |

#### Dashboard Pejabat Pengadaan
| Widget | Tipe | Data |
|--------|------|------|
| Paket Menunggu Proses | Stats Card | Count packages (status: published) |
| Undangan Pending | Stats Card | Count invitations (status: pending) |
| Penawaran Masuk | Stats Card | Count offers (status: submitted) |
| Negosiasi Berjalan | Stats Card | Count negotiations (status: in_progress) |

#### Dashboard Bendahara
| Widget | Tipe | Data |
|--------|------|------|
| SPJ Menunggu Verifikasi | Stats Card | Count disbursements (spj_verified: false) |
| Total Dicairkan Bulan Ini | Stats Card | Sum disbursements (status: disbursed, bulan berjalan) |
| Riwayat Pencairan | Table | Latest disbursements |

#### Dashboard Vendor
| Widget | Tipe | Data |
|--------|------|------|
| Undangan Aktif | Stats Card | Count invitations (own, status: pending) |
| Kontrak Aktif | Stats Card | Count contracts (own, status: active) |
| Klaim Progres Pending | Stats Card | Count claims (own, status: submitted/under_review) |
| Total Pembayaran Diterima | Stats Card | Sum disbursements (own, status: disbursed) |
| Timeline Kontrak | Chart (Gantt/Bar) | Own contracts with start_date - end_date |

#### Dashboard Pengelola BMN
| Widget | Tipe | Data |
|--------|------|------|
| BAST Menunggu Input NUP | Stats Card | Count handovers tanpa asset_registrations |
| Total Aset Tercatat | Stats Card | Count asset_registrations |
| Total Nilai Aset | Stats Card | Sum acquisition_value |
| Distribusi Kondisi Aset | Chart (Pie) | Count assets grouped by condition |

### 8.2 Fitur Ekspor

| Format | Library | Tersedia di |
|--------|---------|-------------|
| **PDF** | DomPDF / Snappy PDF | Semua laporan & dokumen |
| **Excel** | Maatwebsite/Laravel-Excel | Semua tabel data |

Dokumen yang di-generate sistem:
- SPK/Kontrak
- BAHP (Berita Acara Hasil Pemilihan)
- BAPK (Berita Acara Pemeriksaan Kemajuan)
- SP2D (Surat Perintah Pencairan Dana)
- BAST 100% (Berita Acara Serah Terima)

---

## 9. Halaman Settings

Halaman settings hanya dapat diakses oleh **Admin**, dikelompokkan dalam tab/section:

### 9.1 Konfigurasi Fonnte (WhatsApp)
| Setting | Tipe | Keterangan |
|---------|------|------------|
| API URL | text | Endpoint Fonnte |
| API Token | text (encrypted) | Token autentikasi |
| Device ID | text | ID device |
| Enabled | boolean | Toggle on/off |
| Test Number | text | Nomor untuk test kirim WA |

### 9.2 Konfigurasi Email SMTP
| Setting | Tipe | Keterangan |
|---------|------|------------|
| SMTP Host | text | mail.example.com |
| SMTP Port | number | 587 |
| SMTP Username | text | |
| SMTP Password | text (encrypted) | |
| SMTP Encryption | text | tls / ssl |
| From Address | text | noreply@example.com |
| From Name | text | SIL-PPD |

### 9.3 User Management
- CRUD user dengan role assignment
- Aktivasi/deaktivasi akun
- Reset password

### 9.4 Role Management
- CRUD roles
- Assign permissions ke role

### 9.5 Permission Management
- Lihat daftar semua permissions
- Kelola permission per resource

### 9.6 Role & Permission Assignment
- Assign multiple roles ke user
- Assign direct permissions ke user

### 9.7 Document Templates
- Upload template dokumen (Word/PDF)
- Kategorisasi template
- Aktivasi/deaktivasi template
- User terdaftar dapat mengunduh template aktif

---

## 10. Aturan Bisnis & Validasi

### 10.1 Aturan Umum

| # | Aturan | Implementasi |
|---|--------|--------------|
| 1 | Setiap fase harus completed sebelum lanjut ke fase berikutnya | Status validation di Model/Controller |
| 2 | Vendor harus terverifikasi sebelum bisa diundang | Query scope `verified()` pada relasi |
| 3 | Nota Dinas wajib diunggah sebelum submit proposal | Form validation rule `required_if:status,submitted` |
| 4 | Hanya 1 vendor per paket per undangan | DB unique constraint + form validation |
| 5 | Total persentase termin = 100% | Custom validation rule di ContractResource |
| 6 | Total nilai termin = nilai kontrak | Custom validation rule di ContractResource |
| 7 | Klaim progres harus urut per termin | Business logic di ProgressClaimResource |
| 8 | BAPK hanya bisa dibuat jika ada klaim yang `submitted` | Gate/Policy check |
| 9 | SP2D hanya bisa dibuat jika BAPK `passed` | Gate/Policy check |
| 10 | BAST hanya bisa dibuat jika semua termin `disbursed` | Custom validation |
| 11 | NUP BMN hanya bisa diinput setelah BAST diterbitkan | Gate/Policy check |
| 12 | Status kontrak otomatis `completed` setelah BAST | Observer/Event pada Handover |
| 13 | Semua tindakan approval/reject harus disertai catatan | Form validation |
| 14 | File upload max size: 10MB per file | Config validation |
| 15 | Format file yang diizinkan: PDF, DOC, DOCX, XLS, XLSX, JPG, PNG | Mime type validation |

### 10.2 Validasi Angka

| Validasi | Detail |
|----------|--------|
| Nilai penawaran vendor | Tidak boleh melebihi HPS |
| Nilai negosiasi | Tidak boleh melebihi nilai penawaran awal |
| Nilai kontrak | Harus sesuai dengan nilai final BAHP |
| Nilai pencairan per termin | Harus sesuai dengan `contract_terms.amount` |

### 10.3 Auto-Generate Nomor Dokumen

| Dokumen | Format | Contoh |
|---------|--------|--------|
| Proposal Number | `PROP/{YYYY}/{MM}/{SEQ}` | PROP/2026/07/001 |
| Package Number | `PKT/{YYYY}/{MM}/{SEQ}` | PKT/2026/07/001 |
| Invitation Number | `UND/{YYYY}/{MM}/{SEQ}` | UND/2026/07/001 |
| BAHP Number | `BAHP/{YYYY}/{MM}/{SEQ}` | BAHP/2026/07/001 |
| Contract Number | `SPK/{YYYY}/{MM}/{SEQ}` | SPK/2026/07/001 |
| BAPK Number | `BAPK/{YYYY}/{MM}/{SEQ}` | BAPK/2026/07/001 |
| SP2D Number | `SP2D/{YYYY}/{MM}/{SEQ}` | SP2D/2026/07/001 |
| BAST Number | `BAST/{YYYY}/{MM}/{SEQ}` | BAST/2026/07/001 |

---

## 11. Arsitektur Teknis

### 11.1 Tech Stack

| Layer | Teknologi |
|-------|-----------|
| **Framework** | Laravel 12 |
| **UI/Panel** | Filament 3 (Admin Panel) |
| **Reactivity** | Livewire 3 |
| **Database** | MySQL (v8.0+) |
| **Auth & RBAC** | Spatie Permission |
| **Frontend Build** | Vite + Node v24 |
| **File Storage** | Laravel Filesystem (local/S3) |
| **PDF Generation** | DomPDF / Snappy PDF |
| **Excel Export** | Maatwebsite/Laravel-Excel |
| **WhatsApp** | Fonnte API (HTTP client) |
| **Queue** | Laravel Queue (database/redis) |

### 11.2 Struktur Filament

```
app/
├── Filament/
│   ├── Resources/
│   │   ├── WorkUnitResource.php
│   │   ├── VendorResource.php
│   │   ├── ProcurementProposalResource.php
│   │   ├── ProcurementPackageResource.php
│   │   ├── VendorInvitationResource.php
│   │   ├── VendorOfferResource.php
│   │   ├── NegotiationResource.php
│   │   ├── SelectionReportResource.php
│   │   ├── ContractResource.php
│   │   │   └── RelationManagers/
│   │   │       └── ContractTermsRelationManager.php
│   │   ├── ProgressClaimResource.php
│   │   ├── ProgressInspectionResource.php
│   │   ├── DisbursementResource.php
│   │   ├── HandoverResource.php
│   │   ├── AssetRegistrationResource.php
│   │   ├── DocumentTemplateResource.php
│   │   └── SettingResource.php
│   ├── Pages/
│   │   └── Dashboard.php
│   └── Widgets/
│       ├── StatsOverviewWidget.php
│       ├── DisbursementChartWidget.php
│       ├── ProcurementMethodChartWidget.php
│       ├── AssetConditionChartWidget.php
│       └── ContractDeadlineWidget.php
├── Models/
│   ├── WorkUnit.php
│   ├── User.php
│   ├── Vendor.php
│   ├── ProcurementProposal.php
│   ├── ProcurementPackage.php
│   ├── VendorInvitation.php
│   ├── VendorOffer.php
│   ├── Negotiation.php
│   ├── SelectionReport.php
│   ├── Contract.php
│   ├── ContractTerm.php
│   ├── ProgressClaim.php
│   ├── ProgressInspection.php
│   ├── Disbursement.php
│   ├── Handover.php
│   ├── AssetRegistration.php
│   ├── Setting.php
│   ├── DocumentTemplate.php
│   └── Notification.php
├── Policies/
│   └── (1 policy per model)
├── Observers/
│   ├── ProcurementProposalObserver.php
│   ├── ContractObserver.php
│   ├── ProgressClaimObserver.php
│   ├── HandoverObserver.php
│   └── VendorObserver.php
├── Services/
│   ├── FonnteService.php
│   ├── NotificationService.php
│   ├── DocumentGeneratorService.php
│   └── NumberingService.php
└── Enums/
    ├── ProposalStatus.php
    ├── PackageStatus.php
    ├── VendorStatus.php
    ├── InvitationStatus.php
    ├── OfferStatus.php
    ├── NegotiationStatus.php
    ├── ContractStatus.php
    ├── TermStatus.php
    ├── ClaimStatus.php
    ├── InspectionResult.php
    ├── DisbursementStatus.php
    ├── ContractType.php
    ├── ProcurementMethod.php
    └── AssetCondition.php
```

### 11.3 UI Guidelines

| Aspek | Spesifikasi |
|-------|-------------|
| **CRUD Operations** | Semua Create, Edit, Delete menggunakan Filament Modal |
| **View Detail** | Menggunakan Filament Modal atau Infolist |
| **Approvals** | Custom action button dengan modal konfirmasi + textarea catatan |
| **File Upload** | Filament FileUpload component dengan preview |
| **Status Badges** | Color-coded badges (green=approved, yellow=pending, red=rejected) |
| **Tables** | Searchable, sortable, filterable dengan pagination |
| **Responsive** | Mobile-friendly via Filament responsive layout |

---

## 12. Non-Functional Requirements

### 12.1 Keamanan

| Aspek | Implementasi |
|-------|--------------|
| Autentikasi | Laravel Fortify / Filament Auth |
| Otorisasi | Spatie Permission + Filament Policies |
| Enkripsi Data Sensitif | Laravel Crypt untuk API tokens |
| File Access Control | Signed URLs / middleware check |
| Audit Trail | Spatie Activity Log (opsional) |
| CSRF Protection | Laravel default |
| XSS Prevention | Blade auto-escaping |

### 12.2 Performa

| Aspek | Target |
|-------|--------|
| Response Time | < 2 detik untuk operasi biasa |
| File Upload | Max 10MB per file |
| Concurrent Users | Minimal 50 user simultan |
| Database Indexing | Semua kolom FK dan status sudah diindex |

### 12.3 Backup & Recovery

| Aspek | Rekomendasi |
|-------|-------------|
| Database Backup | Daily automated backup (mysqldump) |
| File Backup | Daily sync ke storage terpisah |
| Retention | Minimal 30 hari |

### 12.4 Deployment

| Aspek | Rekomendasi |
|-------|-------------|
| Server | Linux (Ubuntu 22.04+) |
| Web Server | Nginx + PHP-FPM |
| PHP Version | 8.2+ |
| SSL | Let's Encrypt / Certbot |
| Process Manager | Supervisor (untuk queue worker) |

---

> **Dokumen ini merupakan acuan utama untuk pengembangan SIL-PPD. Setiap perubahan signifikan terhadap scope, alur bisnis, atau arsitektur harus didokumentasikan sebagai revisi pada PRD ini.**
