# Sahabat Remaja — Catatan Redesign

Ringkasan perubahan dan langkah menjalankan project setelah full redesign.

## Cara menjalankan

```bash
composer install
npm install
cp .env.example .env      # jika belum ada .env
php artisan key:generate
# atur koneksi DB di .env, lalu:
php artisan migrate
php artisan storage:link
npm run build             # atau: npm run dev
php artisan serve
```

Migration bersifat additive dan aman dijalankan di atas database lama. Data
relawan lama (tabel `volunteers`) otomatis dipindahkan ke `volunteer_applications`
dan dikaitkan ke program arsip "Program Umum (Arsip Relawan Lama)".

## Yang berubah

### Dihapus
- Seluruh fitur Donation: `app/Filament/Resources/Donations/` dan opsi
  "Donasi & Bantuan" pada form kontak. Tidak ada tabel/relasi donation.

### Volunteer berbasis Program (fitur inti baru)
- `volunteers` global diganti `volunteer_applications` yang wajib terikat ke
  `program_id` (dan opsional `program_role_id`).
- Program kini punya: `slug`, `cover_image`, `overview`, `recruit_opens_at`,
  `recruit_closes_at`, `quota`, `pic_name`, `pic_contact`, override manual, dan
  status baru: `draft → coming_soon → recruiting → running → completed`.
- Tabel pendukung: `program_roles`, `program_timelines`, `program_faqs`.
- Rekrutmen buka/tutup otomatis lewat `Program::isRecruiting()` (dihitung dari
  tanggal + kuota). Bisa dioverride manual dari admin.

### Admin (Filament 5.6)
- `ProgramResource` diperluas: form bersection, tabel dengan progress kuota +
  tombol buka/tutup rekrutmen, dan 4 relation manager (Roles, Timeline, FAQ,
  Applications dengan approve/reject/bulk action).
- `VolunteerResource` menjadi tampilan global pelamar lintas program dengan
  filter per-program dan status.

### Frontend
- Design system baru (palette MP174 biru + Lemon Pie) via Tailwind v4 `@theme`
  di `resources/css/app.css`.
- Layout dengan SEO lengkap (meta, Open Graph, Twitter Card, schema.org NGO),
  skip-link aksesibilitas, dan `prefers-reduced-motion` dihormati.
- Navbar glass mengambang (dropdown + mobile drawer), footer navy baru.
- Homepage dibangun ulang total dengan section: Hero, Misi, Visi, Impact
  Numbers (animated counter), Focus Areas, Programs, Volunteer Recruitment,
  Latest Stories, Gallery, Testimonials, CTA.
- Halaman Volunteer (daftar program recruiting + empty state), form Apply,
  dan Program detail (hero, overview, timeline, roles, FAQ accordion, CTA,
  related) — semua dengan animasi AOS dan micro-interaction.

## Catatan
- Tabel `volunteers` lama dan model `Volunteer.php` sengaja dipertahankan
  sebagai arsip; hapus manual setelah verifikasi migrasi di produksi.
- Komponen partial homepage lama (`components/hero`, `about`, dst.) tidak lagi
  dipakai — `home.blade.php` sekarang self-contained. Aman dihapus bila mau.
