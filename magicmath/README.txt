MAGIC MATH BOX - RELEASE CANDIDATE

Persyaratan hosting:
- PHP 8.0+ dengan PDO SQLite (pdo_sqlite) dan session aktif.
- HTTPS aktif (disarankan wajib saat dipublikasikan).
- Folder aplikasi dapat membuat/menulis magic_math.sqlite. Set izin tulis folder sesuai kebutuhan hosting.

UPLOAD:
1. Buat folder situs di hosting (mis. public_html/magicmath/).
2. Upload ZIP dan ekstrak di folder tersebut.
3. Pastikan index.php, db.php, progress.php, assets/ berada dalam folder yang sama.
4. Pastikan folder aplikasi dapat ditulisi PHP untuk database SQLite.
5. Buka URL folder aplikasi; database dan materi awal dibuat otomatis.
6. Daftar siswa menggunakan username dan kata sandi minimal 10 karakter.
7. Pendaftaran guru: gunakan kode undangan pada TEACHER_INVITE_CODE.txt. File TXT ini hanya untuk operator; jangan bagikan publik. Sebaiknya hapus file TXT dari folder hosting setelah kode disimpan. File teacher_invite.php berisi token dan diblokir akses web oleh .htaccess.
8. Gunakan HTTPS, kata sandi unik, backup database rutin. Jika hosting tidak memakai Apache/.htaccess, konfigurasi server harus memblokir akses ke magic_math.sqlite dan file rahasia.

FITUR:
- Akun siswa dan guru terpisah; pendaftaran guru menggunakan token undangan.
- Login menggunakan password_hash/password_verify dan sesi diregenerasi.
- Panel guru: statistik ringkas siswa, rata-rata, nilai terbaik, skor akumulasi, riwayat kuis, edit materi.
- Progress dan riwayat kuis tersimpan di SQLite.
- Materi enam kelas, suara Miko (browser TTS) dan audio MP3.

CATATAN:
Ini adalah aplikasi PHP siap dipasang pada hosting yang memenuhi persyaratan, namun belum dipublikasikan ke domain nyata. Pengujian keamanan, konfigurasi server, backup, dan pengelolaan token tetap perlu dilakukan sebelum penggunaan produksi. File .htaccess cocok untuk Apache; pada Nginx, buat aturan deny yang setara.
