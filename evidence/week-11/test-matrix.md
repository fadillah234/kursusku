# Test Matrix - Pertemuan 11 (CRUD Course KursusKu)

| No | Kasus | Expected | Actual | Status | Bukti |
|---|---|---|---|---|---|
| 1 | Duplicate code saat create | Ditolak, error dekat field code | Pesan "The code has already been taken." tampil di bawah field Kode | Pass | 04-validation-duplicate-code.png |
| 2 | Nama kosong | Ditolak, name required | Pesan "The name field is required." tampil di bawah field Nama | Pass | 08-test-02-nama-kosong.png |
| 3 | Nama pendek (AI) | Ditolak, minimal 3 karakter | Pesan "The name field must be at least 3 characters." tampil di bawah field Nama | Pass | 09-test-03-nama-pendek.png |
| 4 | Fee negatif (-1000) | Ditolak, minimal 0 | Pesan "The fee field must be at least 0." tampil di bawah field Biaya | Pass | 10-test-04-fee-negatif.png |
| 5 | Fee bukan integer (abc) | Ditolak, harus integer | Diuji lewat tinker dengan rules StoreCourseRequest: "The fee field must be an integer." | Pass | 14-test-05-fee-abc.png |
| 6 | Quota nol (0) | Ditolak | Pesan "The quota field must be between 1 and 500." tampil di bawah field Kuota | Pass | 11-test-06-quota-0.png |
| 7 | Quota 501 | Ditolak | Pesan "The quota field must be between 1 and 500." tampil di bawah field Kuota | Pass | 05-validation-quota-501.png |
| 8 | Quota minimum (1) | Diterima | Data Q-MIN tersimpan, muncul di index dengan kuota 1 dan pesan sukses | Pass | 12-test-08-quota-1.png |
| 9 | Quota maksimum (500) | Diterima | Data Q-MAX tersimpan, muncul di index dengan kuota 500 dan pesan sukses | Pass | 13-test-09-quota-500.png |
| 10 | Tanggal invalid (bukan-tanggal) | Ditolak oleh rule date | Diuji lewat tinker: "The start date field must be a valid date." | Pass | 15-test-10-tanggal-invalid.png |
| 11 | Status invalid (active) | Ditolak, hanya draft/open/closed | Diuji lewat tinker: "The selected status is invalid." | Pass | 16-test-11-status-active.png |
| 12 | Update dengan code sendiri | Berhasil | Nama diubah, kode API-101 tidak diubah, pindah ke detail dengan pesan "Kursus berhasil diperbarui." | Pass | 06-update-success.png |
| 13 | Update ke code Course lain | Ditolak unique | Kode diganti AJAX-101, muncul "The code has already been taken." di bawah field Kode, data tidak tersimpan | Pass | 17-test-13-update-code-lain.png |
| 14 | Update normal | Berhasil, detail menampilkan data baru | Status berubah dari Closed menjadi Open, halaman detail menampilkan data baru | Pass | 18-test-14-update-normal.png |
| 15 | Delete | Data hilang dari index + flash sukses | DEL-001 terhapus dari index dan muncul pesan "Kursus berhasil dihapus." | Pass | 07-delete-success.png |