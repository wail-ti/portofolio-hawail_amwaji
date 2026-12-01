# Portofolio Hawail Amwaji

Portofolio pribadi untuk menampilkan identitas, pendidikan, keahlian, proyek, dan sertifikat. Formulir kontak menggunakan PHP dan MySQL/MariaDB untuk menyimpan pesan pengunjung.

## Informasi Pengembang

- Nama: Hawail Amwaji
- NIM: 241114019
- Perguruan Tinggi: Universitas Annuqayah
- Fakultas: Teknik dan Transformasi Digital
- Program Studi: Teknologi Informasi
- Lokasi: Sumenep, Jawa Timur

## Teknologi

- HTML5
- CSS3
- JavaScript
- PHP
- MySQL/MariaDB
- Git dan GitHub
- GitHub Pages

## Isi Portofolio

- Profil dan perkenalan
- Riwayat pendidikan
- Keahlian Web Development dan UI/UX Design
- Proyek SkillSwap
- Proyek Kasir Cafe
- Sertifikat kegiatan
- Informasi kontak

## Struktur Project

```text
.
|-- index.html
|-- index.php
|-- database.php
|-- database.sql
|-- assets/
|   |-- foto-profil.webp
|   |-- skillswap-project.jpeg
|   |-- kasir-cafe-project.png
|   `-- certificates/
|-- css/
|   `-- style.css
|-- js/
|   `-- script.js
`-- README.md
```

## Cara Menjalankan

### Menggunakan XAMPP

1. Letakkan folder project di `C:\xampp\htdocs\portofolio`.
2. Buka XAMPP Control Panel, lalu jalankan **Apache** dan **MySQL**.
3. Buka `http://localhost/phpmyadmin`.
4. Pilih tab **Import**, pilih file `database.sql` dari folder project, lalu tekan **Import**.
5. Buka `http://localhost/portofolio/index.php`.
6. Coba kirim formulir di bagian **Kontak**. Pesan akan masuk ke tabel `contact_messages` di database `portfolio_db`.

Pengaturan koneksi lokal ada di `database.php` (XAMPP di komputer ini: port `3307`, pengguna `root`, tanpa kata sandi). Jangan gunakan pengaturan default ini untuk server publik. Website GitHub Pages hanya melayani file statis dan tidak menjalankan PHP; formulir database memerlukan hosting yang mendukung PHP dan MySQL/MariaDB.

## Website

https://wail-ti.github.io/portofolio-hawail_amwaji/

Halaman GitHub Pages menggunakan versi statis `index.html`. Untuk mencoba formulir yang menyimpan pesan ke database, jalankan versi PHP melalui XAMPP seperti langkah di atas.

## Repository

https://github.com/wail-ti/portofolio-hawail_amwaji

## Kontak

- Email: wailmayor24@gmail.com
- GitHub: https://github.com/wail-ti
- Instagram: https://www.instagram.com/amwjs.il_/
