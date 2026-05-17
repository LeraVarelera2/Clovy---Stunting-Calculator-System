# TODO - CLOVY (Web 100% dulu)

## Saat ini

- [x] Logic deteksi WHO ada di `app/Services/StuntingDetectionService.php` dan dipakai saat `PemeriksaanController@store`.
- [x] Web: CRUD balita (index/create/show/edit/update/delete) sudah ada.
- [x] Web: tambah pemeriksaan (create/store) sudah ada.
- [ ] Web: edit/update pemeriksaan belum ada.
- [ ] Web: delete pemeriksaan belum ada.
- [ ] Web: riwayat pemeriksaan belum ditampilkan lengkap di `balitas/show`.
- [ ] Web: dashboard masih hardcoded (belum real dari data).
- [ ] Web: penyempurnaan UI admin vs user (sesuai role) masih perlu.

## Progres terbaru

- [ ] Mulai Langkah 1 (CRUD pemeriksaan: edit/update/destroy)

## Langkah Implementasi (tanpa mengubah logic WHO)

### Langkah 1 — Lengkapi CRUD pemeriksaan

- [ ] Update `app/Http/Controllers/PemeriksaanController.php` tambah method `edit`, `update`, `destroy`.
- [ ] Tambah route di `routes/web.php` untuk pemeriksaan: edit/update/delete.
- [ ] Buat view `resources/views/pemeriksaans/edit.blade.php`.

### Langkah 2 — Riwayat pemeriksaan di detail balita

- [ ] Update `resources/views/balitas/show.blade.php` menampilkan table riwayat pemeriksaan.
- [ ] Pastikan status terakhir terlihat dari pemeriksaan terbaru.

### Langkah 3 — Dashboard jadi real

- [ ] Update `resources/views/dashboard.blade.php` mengambil data statistik dari database.
- [ ] Hitung jumlah status berdasarkan pemeriksaan terakhir per balita.
- [ ] Tampilkan aktivitas/riwayat pemeriksaan terbaru dari database.

### Langkah 4 — UI admin vs user

- [ ] Pastikan akses admin vs user sesuai role (scope data di controller/repository).
- [ ] Sesuaikan menu/halaman jika admin harus punya kemampuan monitoring.

### Langkah 5 — QA simulasi

- [ ] Uji manual contoh 1 & 2 (umur_bulan, file WHO, dan status) lewat flow create/update pemeriksaan.
- [ ] Pastikan tidak ada perubahan pada logic perhitungan WHO.

## Selesai

- [ ] WEB siap UAS (admin & user, CRUD balita & pemeriksaan lengkap, riwayat, dashboard real)
- [ ] Setelah WEB 100%, baru lanjut API + JWT
