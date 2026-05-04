# Sistem Manajemen Inventaris - Role Based Access Control (RBAC)

Sistem inventory dengan dua role utama: **Admin** (full access) dan **Technician** (limited access).

## 🔐 Default Login Credentials

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@inventaris.com | password123 |
| Technician 1 | teknisi1@inventaris.com | password123 |
| Technician 2 | teknisi2@inventaris.com | password123 |

## 👨‍💼 Admin Features (Full Access)

### Dashboard
- Ringkasan stok barang seluruh sistem
- Notifikasi barang yang habis/menipis
- Statistik barang masuk/keluar hari ini
- Total pengguna

### Kelola Data User
- ✅ Tambah akun teknisi
- ✅ Edit data user
- ✅ Hapus user

### Kelola Data Barang
- ✅ Tambah barang baru
- ✅ Edit data barang
- ✅ Hapus barang
- ✅ Lihat stok real-time

### Barang Masuk
- ✅ Input barang masuk
- ✅ Auto-update stok (+)
- ✅ Lihat riwayat

### Barang Keluar
- ✅ Input pengambilan barang manual
- ✅ Auto-update stok (-)
- ✅ Tracking teknisi

### Pengambilan (Approval)
- ✅ Lihat semua request pengambilan (pending/approved/rejected)
- ✅ Approve/reject pengambilan dari teknisi
- ✅ Auto-deduct stok saat approve

### Laporan
- ✅ Laporan Barang Masuk (filter tanggal)
- ✅ Laporan Barang Keluar (filter tanggal)
- ✅ Export/Print

### Logout
- ✅ Keluar dari sistem

---

## 👷 Technician Features (Limited Access)

### Dashboard
- Info stok barang umum
- Status pengambilan pribadi
- Pending vs. Diterima

### Cek Stok Barang
- ✅ Melihat daftar barang
- ✅ Melihat jumlah stok real-time
- ❌ Tidak bisa tambah/edit/hapus

### Riwayat Pengambilan
- ✅ Melihat barang yang pernah diambil
- ✅ Tracking penggunaan
- ✅ Filter status (pending/approved/rejected)

### Ajukan Pengambilan
- ✅ Request barang (pending approval admin)
- ✅ Masukkan jumlah & keterangan
- ✅ Tunggu approval dari admin
- ✅ Barang berkurang stok setelah diapprove

### Logout
- ✅ Keluar dari sistem

---

## 📊 Tabel Perbandingan

| Fitur | Admin | Technician |
|-------|:-----:|:-----------:|
| Lihat Dashboard | ✅ | ✅ |
| Kelola User | ✅ | ❌ |
| Kelola Barang | ✅ | ❌ |
| Barang Masuk | ✅ | ❌ |
| Barang Keluar Manual | ✅ | ❌ |
| Cek Stok | ✅ | ✅ |
| Riwayat Pengambilan | ✅ | ✅ |
| Ajukan Pengambilan | ❌ | ✅ |
| Approval Pengambilan | ✅ | ❌ |
| Cetak Laporan | ✅ | ❌ |

---

## 🗄️ Database Schema

### Users Table
```
id, name, email, password, role (admin/teknisi), email_verified_at, remember_token, timestamps
```

### Barangs Table
```
id, kode_barang (unique), nama_barang, deskripsi, stok, satuan, lokasi, timestamps
```

### Barang Masuks Table
```
id, barang_id (FK), user_id (FK), jumlah, keterangan, tanggal_masuk, timestamps
```

### Barang Keluars Table
```
id, barang_id (FK), teknisi_id (FK), jumlah, keterangan, tanggal_keluar, timestamps
```

### Pengambilans Table (Requests)
```
id, barang_id (FK), teknisi_id (FK), jumlah, status (pending/approved/rejected), keterangan, tanggal_pengajuan, tanggal_approval, timestamps
```

---

## 🚀 Setup Instructions

### 1. Database Migration
```bash
php artisan migrate
```

### 2. Seed Default Users
```bash
php artisan db:seed
```

Creates:
- 1 Admin user
- 2 Technician users

### 3. Jalankan Aplikasi
```bash
php artisan serve
```

Akses: `http://localhost:8000`

---

## 🔄 Workflow Pengambilan Barang

1. **Technician** → "Ajukan Pengambilan"
   - Pilih barang
   - Input jumlah
   - Submit request (status: pending)

2. **Admin** → "Approval Pengambilan"
   - Lihat request pending
   - Review jumlah & keterangan
   - Approve / Reject

3. **If Approved**:
   - Status berubah ke "approved"
   - Stok barang berkurang otomatis
   - Recorded di "Barang Keluar"
   - Technician lihat di "Riwayat Pengambilan"

4. **If Rejected**:
   - Status berubah ke "rejected"
   - Stok tidak berkurang
   - Technician dapat ajukan ulang

---

## 🛡️ Security & Authorization

- **Middleware `admin`**: Hanya admin yang bisa akses
- **Middleware `teknisi`**: Hanya technician yang bisa akses
- Technician tidak bisa:
  - Edit profil user lain
  - Kelola barang
  - Input barang masuk/keluar manual
  - Melihat data user lain
  - Approve pengambilan

---

## 📝 Routes Overview

### Admin Only
- `GET/POST /users` - Manage users
- `GET/POST /barangs` - Manage barang
- `GET/POST /barang-masuks` - Input barang masuk
- `GET/POST /barang-keluars` - Input barang keluar
- `GET /pengambilans` - Approval requests
- `POST /pengambilans/{id}/approve` - Approve
- `POST /pengambilans/{id}/reject` - Reject
- `GET /reports/*` - Print reports

### Technician Only
- `GET /barangs` - View barang (read-only)
- `GET /pengambilans/create` - Create request
- `GET /pengambilans/history` - View own history

### Both
- `GET /dashboard` - Role-based dashboard
- `POST /logout` - Logout

---

## 💡 Tips

- **Admin**: Monitor stok barang & approve semua request dari technician
- **Technician**: Check stok sebelum request, submit request dengan detail jelas
- **System**: Stok updated secara real-time setiap ada transaksi

---

## 📞 Support

Jika ada pertanyaan atau issue, contact admin atau development team.
