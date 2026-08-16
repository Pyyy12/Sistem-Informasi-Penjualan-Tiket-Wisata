# 🎟️ WisataPass - Sistem Pemesanan & Rekap Tiket Wisata

WisataPass adalah aplikasi web berbasis **Laravel 11** dan **Tailwind CSS** yang dirancang untuk mengelola pemesanan tiket wisata, mencetak e-ticket secara instan, menyajikan rekapitulasi data penjualan, serta memantau analitik pendapatan melalui dashboard interaktif.

---

## ✨ Fitur Utama

- **📊 Dashboard Interaktif:** Menampilkan metrik pendapatan total, jumlah tiket terjual, total transaksi, destinasi aktif, serta grafik tren penjualan mingguan via *Chart.js*.
- **🎫 Pemesanan Tiket:** Perhitungan total biaya otomatis secara *real-time* berdasarkan destinasi dan kuantitas tiket yang dipilih.
- **🖨️ Cetak E-Ticket:** Halaman tiket dengan desain boarding pass, kode unik faktur (`TIX-XXXXXXXX`), dan layout siap cetak (teroptimasi *print CSS*).
- **📑 Rekapitulasi & Filter Transaksi:** Tabel rekapitulasi penjualan lengkap dengan filter berdasarkan rentang tanggal dan destinasi wisata, serta tombol cetak laporan.

---

## 🛠️ Tech Stack

- **Framework:** Laravel 11
- **Bahasa:** PHP >= 8.2
- **Database:** MySQL / MariaDB / PostgreSQL
- **Frontend / Styling:** Blade, Tailwind CSS (via CDN), Chart.js

---

## 🚀 Panduan Instalasi

Ikuti langkah-langkah berikut untuk menjalankan proyek di lingkungan lokal:

### 1. Clone Repositori
```bash
git clone [https://github.com/username/wisatapass.git](https://github.com/username/wisatapass.git)
cd wisatapass
