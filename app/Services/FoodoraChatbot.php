<?php

namespace App\Services;

class FoodoraChatbot
{
    public function reply(string $message): string
    {
        $text = mb_strtolower(trim($message));

        /*
        |--------------------------------------------------------------------------
        | Permintaan Admin Manusia
        |--------------------------------------------------------------------------
        */

        if ($this->wantsHuman($text)) {

            return "Baik, permintaan kamu sudah tercatat dalam percakapan bantuan Foodora Market.\n\n"
                . "Admin akan membalas setelah membuka percakapan ini. "
                . "Silakan jelaskan kendala kamu secara lengkap agar admin dapat membantu.";
        }

        /*
        |--------------------------------------------------------------------------
        | Pendaftaran Vendor
        |--------------------------------------------------------------------------
        */

        if ($this->contains($text, [
            'vendor',
            'seller',
            'jadi penjual',
            'menjadi penjual',
            'buka toko',
            'daftar toko',
            'jualan',
            'berjualan',
            'mitra',
        ])) {

            return "Halo! Terima kasih sudah tertarik menjadi vendor Foodora Market. 😊\n\n"
                . "Untuk memulai, kamu dapat menyiapkan informasi berikut:\n\n"
                . "1. Akun Foodora Market.\n"
                . "2. Nama dan informasi toko.\n"
                . "3. Alamat usaha.\n"
                . "4. Informasi produk makanan yang ingin dijual.\n\n"
                . "Untuk prosedur pendaftaran dan aktivasi akun vendor, silakan konfirmasi kepada admin.\n\n"
                . "Ketik 'Hubungi admin' jika ingin mendapatkan bantuan langsung.";
        }

        /*
        |--------------------------------------------------------------------------
        | Pengembalian Dana
        |--------------------------------------------------------------------------
        */

        if ($this->contains($text, [
            'refund',
            'pengembalian dana',
            'uang kembali',
            'retur',
            'komplain',
            'barang rusak',
            'makanan rusak',
            'pesanan salah',
        ])) {

            return "Mohon maaf atas kendala yang kamu alami.\n\n"
                . "Untuk membantu pemeriksaan pengembalian dana atau keluhan pesanan, "
                . "silakan siapkan:\n\n"
                . "1. Nomor pesanan.\n"
                . "2. Nama produk atau toko.\n"
                . "3. Penjelasan kendala.\n\n"
                . "Keputusan pengembalian dana akan mengikuti hasil pemeriksaan admin "
                . "dan ketentuan Foodora Market.\n\n"
                . "Ketik 'Hubungi admin' untuk mendapatkan bantuan langsung.";
        }

        /*
        |--------------------------------------------------------------------------
        | Pembatalan Pesanan
        |--------------------------------------------------------------------------
        */

        if ($this->contains($text, [
            'batal',
            'cancel',
            'batalkan pesanan',
        ])) {

            return "Pembatalan pesanan bergantung pada status pesanan dan pembayaran.\n\n"
                . "Silakan buka menu Pesanan Saya dan periksa apakah opsi pembatalan tersedia.\n\n"
                . "Jika tidak tersedia, sampaikan nomor pesanan kepada admin "
                . "agar kendala dapat diperiksa lebih lanjut.";
        }

        /*
        |--------------------------------------------------------------------------
        | Kendala Pembayaran
        |--------------------------------------------------------------------------
        */

        if ($this->contains($text, [
            'gagal bayar',
            'pembayaran gagal',
            'sudah bayar',
            'sudah transfer',
            'saldo terpotong',
            'pembayaran pending',
            'pembayaran bermasalah',
            'pembayaran belum terverifikasi',
            'status pembayaran belum berubah',
        ])) {

            return "Mohon maaf atas kendala pembayaran yang kamu alami.\n\n"
                . "Silakan lakukan pemeriksaan berikut:\n\n"
                . "1. Periksa status pembayaran pada halaman Pesanan Saya.\n"
                . "2. Pastikan transaksi pembayaran telah berhasil.\n"
                . "3. Simpan bukti pembayaran.\n"
                . "4. Siapkan nomor pesanan.\n\n"
                . "Hindari melakukan pembayaran ulang sebelum status transaksi dipastikan.\n\n"
                . "Ketik 'Hubungi admin' agar transaksi dapat diperiksa lebih lanjut.";
        }

        /*
        |--------------------------------------------------------------------------
        | Pembayaran
        |--------------------------------------------------------------------------
        */

        if ($this->contains($text, [
            'pembayaran',
            'bayar',
            'midtrans',
            'transfer',
            'qris',
            'saldo',
            'payment',
        ])) {

            return "Untuk melakukan pembayaran pesanan di Foodora Market:\n\n"
                . "1. Pilih produk yang ingin dibeli.\n"
                . "2. Masukkan produk ke keranjang.\n"
                . "3. Lanjutkan ke halaman checkout.\n"
                . "4. Periksa alamat dan rincian pesanan.\n"
                . "5. Pilih metode pembayaran yang tersedia.\n\n"
                . "Jika pembayaran sudah dilakukan tetapi status belum berubah, "
                . "silakan sampaikan nomor pesanan kepada admin.\n\n"
                . "Jangan mengirimkan PIN, password, atau kode OTP melalui chat.";
        }

        /*
        |--------------------------------------------------------------------------
        | Pengiriman
        |--------------------------------------------------------------------------
        */

        if ($this->contains($text, [
            'pengiriman',
            'dikirim',
            'kurir',
            'ongkir',
            'resi',
            'belum sampai',
            'tidak sampai',
            'paket',
            'delivery',
        ])) {

            return "Kamu dapat memeriksa status pengiriman melalui menu Pesanan Saya.\n\n"
                . "1. Buka halaman Pesanan Saya.\n"
                . "2. Pilih pesanan yang ingin diperiksa.\n"
                . "3. Lihat informasi status pengiriman yang tersedia.\n\n"
                . "Jika pesanan belum sampai atau mengalami kendala, "
                . "kamu dapat menghubungi penjual maupun admin Foodora Market.";
        }

        /*
        |--------------------------------------------------------------------------
        | Akun dan Password
        |--------------------------------------------------------------------------
        */

        if ($this->contains($text, [
            'password',
            'kata sandi',
            'lupa sandi',
            'lupa password',
            'login',
            'masuk akun',
            'akun',
        ])) {

            return "Apakah kamu mengalami kendala pada akun Foodora Market?\n\n"
                . "Jika lupa password, gunakan fitur pemulihan password "
                . "apabila tersedia pada halaman login.\n\n"
                . "Untuk kendala lainnya, silakan jelaskan masalah kamu kepada admin.\n\n"
                . "Demi keamanan, jangan pernah memberikan password atau kode OTP.";
        }

        /*
        |--------------------------------------------------------------------------
        | Kendala Website
        |--------------------------------------------------------------------------
        */

        if ($this->contains($text, [
            'error',
            'bug',
            'website',
            'gagal',
            'tidak bisa',
            'bermasalah',
            'tidak berfungsi',
            'loading terus',
        ])) {

            return "Mohon maaf atas kendala yang terjadi.\n\n"
                . "Kamu dapat mencoba memuat ulang halaman dan memastikan koneksi internet stabil.\n\n"
                . "Jika kendala masih terjadi, silakan jelaskan:\n\n"
                . "1. Halaman yang mengalami masalah.\n"
                . "2. Pesan error yang muncul.\n"
                . "3. Aktivitas yang dilakukan sebelum error terjadi.\n\n"
                . "Ketik 'Hubungi admin' untuk mendapatkan pemeriksaan lebih lanjut.";
        }

        /*
        |--------------------------------------------------------------------------
        | Pemesanan Produk
        |--------------------------------------------------------------------------
        */

        if ($this->contains($text, [
            'pesanan',
            'order',
            'checkout',
            'keranjang',
            'cara beli',
            'cara pesan',
            'pemesanan',
            'memesan',
            'membeli',
        ])) {

            return "Berikut cara melakukan pemesanan di Foodora Market:\n\n"
                . "1. Buka menu Jelajahi Menu.\n"
                . "2. Pilih makanan atau produk yang kamu inginkan.\n"
                . "3. Tambahkan produk ke keranjang.\n"
                . "4. Lakukan checkout.\n"
                . "5. Selesaikan pembayaran.\n\n"
                . "Kamu dapat memantau status transaksi melalui menu Pesanan Saya.";
        }

        /*
        |--------------------------------------------------------------------------
        | Informasi Produk
        |--------------------------------------------------------------------------
        */

        if ($this->contains($text, [
            'produk',
            'makanan',
            'minuman',
            'stok',
            'harga',
            'menu',
        ])) {

            return "Kamu dapat melihat berbagai produk makanan dan minuman "
                . "melalui halaman Jelajahi Menu Foodora Market.\n\n"
                . "Untuk informasi stok, varian, bahan makanan, dan ketersediaan produk, "
                . "silakan hubungi toko penjual melalui fitur chat toko.";
        }

        /*
        |--------------------------------------------------------------------------
        | Promo dan Diskon
        |--------------------------------------------------------------------------
        */

        if ($this->contains($text, [
            'promo',
            'diskon',
            'voucher',
            'kupon',
            'potongan harga',
            'cashback',
        ])) {

            return "Terima kasih sudah tertarik dengan promo Foodora Market. 😊\n\n"
                . "Silakan periksa halaman utama dan informasi produk untuk mengetahui "
                . "promo atau potongan harga yang sedang tersedia.\n\n"
                . "Ketersediaan promo dapat berbeda sesuai produk dan toko penjual.";
        }

        /*
        |--------------------------------------------------------------------------
        | Ucapan Terima Kasih
        |--------------------------------------------------------------------------
        */

        if ($this->contains($text, [
            'terima kasih',
            'makasih',
            'makasi',
            'terimakasih',
            'thanks',
            'thank you',
        ])) {

            return "Sama-sama! 😊\n\n"
                . "Terima kasih telah menggunakan Foodora Market. "
                . "Jika ada pertanyaan lainnya, jangan ragu menghubungi kami kembali.\n\n"
                . "Selamat berbelanja!";
        }

        /*
        |--------------------------------------------------------------------------
        | Sapaan Pelanggan
        |--------------------------------------------------------------------------
        */

        if (preg_match(
            '/^(halo|hallo|hai|hello|hi|hei|pagi|siang|sore|malam|selamat pagi|selamat siang|selamat sore|selamat malam|assalamualaikum)[\s!.,?]*$/u',
            $text
        )) {

            return "Halo! Selamat datang di Foodora Market. 👋\n\n"
                . "Saya Foodora Assistant, asisten bantuan otomatis yang siap membantu kamu.\n\n"
                . "Saya dapat membantu mengenai:\n\n"
                . "• Cara menjadi vendor.\n"
                . "• Pemesanan produk.\n"
                . "• Pembayaran.\n"
                . "• Pengiriman.\n"
                . "• Promo dan diskon.\n"
                . "• Kendala akun.\n"
                . "• Keluhan pesanan.\n\n"
                . "Apa yang bisa saya bantu hari ini? 😊";
        }

        /*
        |--------------------------------------------------------------------------
        | Jawaban Default
        |--------------------------------------------------------------------------
        */

        return "Terima kasih sudah menghubungi Foodora Market.\n\n"
            . "Maaf, saya belum menemukan jawaban yang sesuai dengan pertanyaan kamu.\n\n"
            . "Saya dapat membantu mengenai pemesanan, pembayaran, pengiriman, "
            . "pendaftaran vendor, dan kendala akun.\n\n"
            . "Silakan jelaskan pertanyaan dengan lebih lengkap atau ketik "
            . "'Hubungi admin' untuk mendapatkan bantuan dari admin manusia.";
    }

    /*
    |--------------------------------------------------------------------------
    | Deteksi Permintaan Admin Manusia
    |--------------------------------------------------------------------------
    */

    public function wantsHuman(string $message): bool
    {
        $text = mb_strtolower(trim($message));

        return $this->contains($text, [
            'hubungi admin',
            'chat admin',
            'admin asli',
            'admin manusia',
            'bicara dengan admin',
            'customer service manusia',
            'operator manusia',
            'minta admin',
            'panggil admin',
            'ingin bicara dengan admin',
            'ingin chat dengan admin',
            'sambungkan ke admin',
            'sambungkan dengan admin',
            'bantuan admin',
            'mau chat admin',
            'mau bicara dengan admin',
            'live agent',
            'human agent',
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Pencocokan Kata Kunci
    |--------------------------------------------------------------------------
    */

    private function contains(
        string $message,
        array $keywords
    ): bool {

        foreach ($keywords as $keyword) {

            $pattern = '/(?<![\p{L}\p{N}])'
                . preg_quote($keyword, '/')
                . '(?![\p{L}\p{N}])/u';

            if (preg_match($pattern, $message) === 1) {

                return true;
            }
        }

        return false;
    }
}