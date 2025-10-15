# TODO: Kreasikan Tampilan Tombol Edit dan Delete dengan Notifikasi

## Langkah-langkah:
1. [x] Update resources/views/list_mk.blade.php:
   - Tambahkan notifikasi sukses/error menggunakan Bootstrap alert berdasarkan session flash.
   - Ubah tombol Edit menjadi button Bootstrap dengan icon (misalnya edit icon).
   - Ubah tombol Delete menjadi button Bootstrap dengan icon (misalnya trash icon) dan tambahkan modal konfirmasi untuk delete.
2. [x] Update app/Http/Controllers/MataKuliahController.php:
   - Tambahkan try-catch pada method update dan destroy untuk menangani error.
3. [x] Update resources/views/edit_mk.blade.php:
   - Tambahkan notifikasi sukses/error.
   - Perbaiki tampilan form menggunakan Bootstrap components.
4. [ ] Test operasi Update dan Delete untuk memastikan notifikasi muncul.

## Progress:
- [x] Plan disetujui oleh user.
- [x] Implementasi selesai.
