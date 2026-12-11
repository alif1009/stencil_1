@echo off
rem Backup database stencil. Jalankan manual (klik 2x) atau dari Windows Task Scheduler.
rem Ubah dua baris di bawah sesuai komputer.
set PROYEK=C:\Users\alif\webstencil-app
set CADANGAN=C:\BackupStencil

cd /d %PROYEK%
php artisan backup:db
rem salinan kedua di tempat lain (flashdisk / drive lain / folder jaringan). Hapus baris ini kalau tidak perlu.
php artisan backup:db --ke=%CADANGAN% --simpan=30
