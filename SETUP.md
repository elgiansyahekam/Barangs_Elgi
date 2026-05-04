# 🚀 SETUP PANDUAN - Sistem Inventory RBAC

## 📋 Checklist Setup

### Step 1: Database Migration
```bash
php artisan migrate
```

Ini akan membuat:
- `users` table (dengan role field: admin/teknisi)
- `barangs` table (kode, nama, stok, satuan, lokasi)
- `barang_masuks` table (input barang datang)
- `barang_keluars` table (input barang keluar)
- `pengambilans` table (approval workflow)
- `password_reset_tokens` table
- `sessions` table

### Step 2: Seed Database
```bash
php artisan db:seed
```

Ini akan membuat 3 user default:
- **Admin**: admin@inventaris.com / password123
- **Technician 1**: teknisi1@inventaris.com / password123
- **Technician 2**: teknisi2@inventaris.com / password123

### Step 3: Jalankan Aplikasi
```bash
php artisan serve
```

Akses: `http://localhost:8000`

### Step 4: Login
Gunakan salah satu credentials di atas. Admin dan Technician memiliki fitur berbeda.

---

## ✅ Apa yang Sudah Diimplementasi

### Core Features
- ✅ Role-Based Access Control (Admin & Technician)
- ✅ User Management (admin only)
- ✅ Barang Management (CRUD dengan stok tracking)
- ✅ Barang Masuk (Auto increment stok)
- ✅ Barang Keluar (Auto decrement stok)
- ✅ Pengambilan Workflow (Request → Approve/Reject → Auto stok update)
- ✅ Dashboard with role-based data
- ✅ Middleware protection (admin & teknisi)
- ✅ Authentication (Login & Register)

### Database
- ✅ User roles (enum: admin, teknisi)
- ✅ Relationships (belongs-to, has-many)
- ✅ Foreign keys with cascading
- ✅ Timestamps for audit trail

### Views
- ✅ Dashboard (role-based)
- ✅ Users index (admin only)
- ✅ Barangs index (technician read-only, admin full)
- ✅ Pengambilans index (admin approval view)
- ✅ Pengambilans history (technician own requests)
- ✅ Pengambilans create (technician request form)
- ✅ Auth layouts (login/register with AdminLTE)
- ✅ Sidebar menu (role-based conditional)

### Controllers
- ✅ UserController (admin only)
- ✅ BarangController (with stok tracking)
- ✅ BarangMasukController (auto increment stok)
- ✅ BarangKeluarController (auto decrement stok)
- ✅ PengambilanController (approval workflow + history)
- ✅ DashboardController (role-based data)

### Routes
- ✅ Authentication routes
- ✅ Admin-only routes (middleware protected)
- ✅ Technician-only routes (middleware protected)
- ✅ Shared routes (both can access)
- ✅ Report routes (admin only)

### Security
- ✅ Middleware untuk admin check
- ✅ Middleware untuk technician check
- ✅ Route protection dengan auth middleware
- ✅ CSRF protection
- ✅ Password hashing

---

## 🎯 Fitur yang Belum Dibuat (Skeleton/Blank Views)

Berikut views yang masih perlu diisi dengan form/content:

### Form Views (Create/Edit)
- [ ] `users/create.blade.php` - Form tambah user
- [ ] `users/edit.blade.php` - Form edit user
- [ ] `barangs/create.blade.php` - Form tambah barang
- [ ] `barangs/edit.blade.php` - Form edit barang
- [ ] `barang-masuks/create.blade.php` - Form input barang masuk
- [ ] `barang-masuks/edit.blade.php` - Form edit barang masuk
- [ ] `barang-keluars/create.blade.php` - Form input barang keluar manual
- [ ] `barang-keluars/edit.blade.php` - Form edit barang keluar

### Detail/Show Views
- [ ] `users/show.blade.php`
- [ ] `barangs/show.blade.php`
- [ ] `barang-masuks/show.blade.php`
- [ ] `barang-keluars/show.blade.php`
- [ ] `pengambilans/show.blade.php`

### Report Views
- [ ] `reports/barang-masuk.blade.php` - Laporan dengan date filter
- [ ] `reports/barang-keluar.blade.php` - Laporan dengan date filter

---

## 📝 Contoh Cara Membuat Views (Quick Reference)

### Form Create/Edit Pattern
```blade
@extends('layouts.app')
@section('title', 'Tambah Barang')
@section('page-title', 'Tambah Barang')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('barangs.index') }}">Barang</a></li>
    <li class="breadcrumb-item active">Tambah</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-6">
        <div class="card">
            <form method="POST" action="{{ route('barangs.store') }}">
                @csrf
                <div class="card-body">
                    <div class="form-group">
                        <label>Kode Barang</label>
                        <input type="text" name="kode_barang" class="form-control" required>
                    </div>
                    <!-- Add more fields -->
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
```

---

## 🔄 Workflow Examples

### Admin Approving Pengambilan
1. Admin lihat menu "Pengambilan" → "Approval Pengambilan"
2. Lihat semua request dari technician (status: pending)
3. Klik approve → stok barang otomatis berkurang
4. Atau reject → stok tidak berubah

### Technician Requesting Barang
1. Technician lihat menu "Pengambilan" → "Ajukan Pengambilan"
2. Pilih barang & jumlah
3. Submit (status: pending)
4. Lihat "Riwayat Pengambilan" untuk tracking
5. Saat admin approve → stok barang berkurang

### Admin Input Barang Masuk
1. Admin ke "Barang Masuk" → "Tambah Barang Masuk"
2. Pilih barang, input jumlah
3. Submit → stok barang otomatis bertambah

---

## 🛠️ Quick Commands

```bash
# Run migrations
php artisan migrate

# Seed database
php artisan db:seed

# Rollback migrations (reset db)
php artisan migrate:rollback

# Fresh migration (drop & recreate)
php artisan migrate:fresh --seed

# Create new controller
php artisan make:controller ControllerName

# Create new model
php artisan make:model ModelName

# Create new migration
php artisan make:migration create_table_name

# Running server
php artisan serve
```

---

## 📚 File Structure

```
app/
├── Http/
│   ├── Middleware/
│   │   ├── CheckAdmin.php ✅
│   │   └── CheckTechnician.php ✅
│   └── Controllers/
│       ├── DashboardController.php ✅
│       ├── UserController.php ✅
│       ├── BarangController.php ✅
│       ├── BarangMasukController.php ✅
│       ├── BarangKeluarController.php ✅
│       └── PengambilanController.php ✅
├── Models/
│   ├── User.php ✅
│   ├── Barang.php ✅
│   ├── BarangMasuk.php ✅
│   ├── BarangKeluar.php ✅
│   └── Pengambilan.php ✅

database/
├── migrations/
│   ├── create_users_table ✅
│   ├── add_role_to_users_table ✅
│   ├── create_barangs_table ✅
│   ├── create_barang_masuks_table ✅
│   ├── create_barang_keluars_table ✅
│   └── create_pengambilans_table ✅
└── seeders/
    └── DatabaseSeeder.php ✅

resources/views/
├── layouts/
│   ├── app.blade.php ✅
│   └── auth.blade.php ✅
├── auth/
│   ├── login.blade.php ✅
│   └── register.blade.php ✅
├── dashboard.blade.php ✅
├── users/
│   ├── index.blade.php ✅
│   ├── create.blade.php ❌
│   ├── edit.blade.php ❌
│   └── show.blade.php ❌
├── barangs/
│   ├── index.blade.php ✅
│   ├── create.blade.php ❌
│   ├── edit.blade.php ❌
│   └── show.blade.php ❌
├── barang-masuks/
│   ├── index.blade.php ❌
│   ├── create.blade.php ❌
│   ├── edit.blade.php ❌
│   └── show.blade.php ❌
├── barang-keluars/
│   ├── index.blade.php ❌
│   ├── create.blade.php ❌
│   ├── edit.blade.php ❌
│   └── show.blade.php ❌
├── pengambilans/
│   ├── index.blade.php ✅
│   ├── history.blade.php ✅
│   ├── create.blade.php ✅
│   └── show.blade.php ❌
└── reports/
    ├── barang-masuk.blade.php ❌
    └── barang-keluar.blade.php ❌

routes/
└── web.php ✅

bootstrap/
└── app.php ✅

config/
└── auth.php ✅
```

---

## 🔐 Test Credentials

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@inventaris.com | password123 |
| Technician 1 | teknisi1@inventaris.com | password123 |
| Technician 2 | teknisi2@inventaris.com | password123 |

---

## 📖 Next Steps

1. **Create remaining form views** (create/edit forms)
2. **Add validation messages** to forms
3. **Implement report views** dengan date filtering
4. **Add search/filter** untuk index pages
5. **Add export to PDF** untuk reports
6. **Add notification system** untuk pending requests
7. **Add activity logging** untuk audit trail
8. **Add email notifications** untuk approval
9. **Customize AdminLTE theme colors**
10. **Add more validation** dan error handling

---

## 💡 Tips

- Semua CRUD operations sudah di-handle di controllers
- Stok tracking otomatis pada setiap transaksi
- Role-based sidebar menu di layout
- Middleware protection di routes
- Database relationships sudah defined

**Silahkan lanjutkan dengan membuat views yang masih kosong (❌)**

---

Untuk pertanyaan atau bantuan, lihat file `INVENTORY_RBAC.md` untuk dokumentasi lengkap.
