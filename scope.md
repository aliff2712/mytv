1️ Latar Belakang

Jelaskan 3–4 kalimat, bukan esai.

Contoh:

Aplikasi ini bertujuan menyediakan layanan streaming TV lokal dan internasional berbasis web yang dapat diakses melalui browser dan PWA. Sistem difokuskan pada pemutaran siaran TV secara real-time dengan manajemen channel terpusat melalui admin dashboard.

2️ Tujuan Sistem
Menyediakan daftar channel TV yang dapat diputar secara real-time
Memungkinkan admin mengelola channel dan stream URL
Menyediakan pengalaman menonton dasar melalui web & PWA

3️ Target Pengguna
Pisahkan. Jangan campur.
Pengguna Umum
Mengakses daftar channel
Memilih dan menonton channel
Menggunakan aplikasi tanpa login
Admin
Login ke dashboard
Menambah, mengubah, dan menonaktifkan channel
Mengelola kategori channel

4️ Ruang Lingkup Fitur (IN SCOPE)
Fitur Pengguna
Melihat daftar channel
Memutar streaming TV (HLS / MP4)
Navigasi kategori channel
Fitur Admin
Login admin
CRUD channel
CRUD kategori
Aktivasi / deaktivasi channel


5️ DI LUAR RUANG LINGKUP (OUT OF SCOPE) — PALING PENTING
Ini bagian yang bikin pembimbing percaya sama lu.
Contoh:
Sistem pembayaran / subscription
Digital Rights Management (DRM)
Rekaman siaran (recording)
Chat, komentar, atau interaksi sosial
Native Android TV / iOS App
Lisensi & hak siar

6️ Batasan Teknis
Backend menggunakan Laravel 11
Streaming menggunakan sumber publik / dummy
Frontend berbasis web dengan PWA
Tidak ada load balancer / CDN
Fokus pada skala kecil–menengah

7️ Kriteria Selesai (Definition of Done)
Channel dummy dapat diputar tanpa error
Admin dapat mengelola channel melalui dashboard
Aplikasi dapat diakses via browser & PWA
Dokumentasi dasar tersedia

8️ Risiko & Mitigasi 
Contoh:
Risiko: Stream publik mati
Mitigasi: Sediakan beberapa URL dummy cadangan
Risiko: Performa streaming tidak stabil
Mitigasi: Batasi concurrent user pada fase awal