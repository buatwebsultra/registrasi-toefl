<?php

namespace Database\Seeders;

use App\Models\Faq;
use Illuminate\Database\Seeder;

class FaqSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $items = [
            [
                'sort_order' => 1,
                'question' => 'Bagaimana alur pendaftaran tes TOEFL di SIPENA UHO?',
                'answer' => "Pendaftaran dilakukan dalam 2 tahap:\n1. Tahap 1 (Buat Akun): Pilih jenis peserta (Mahasiswa UHO D3/S1/S2/S3 atau Peserta Umum), isi data diri dan konfirmasi NIM/NIK, pilih Fakultas & Program Studi (atau Instansi & Keperluan Tes untuk Peserta Umum), ambil Pas Foto Selfie 3 sudut langsung dari kamera HP/Laptop serta unggah KTP, buat Kata Sandi (Nama Pengguna otomatis menggunakan NIM untuk Mahasiswa atau NIK untuk Peserta Umum), lalu review kebenaran data.\n2. Tahap 2 (Daftar Tes): Masuk ke Portal Peserta menggunakan NIM/NIK dan kata sandi, pilih jadwal ujian yang tersedia, isi tanggal dan jam transaksi sesuai slip, unggah bukti pembayaran, serta (opsional) isi Riwayat Kursus & Keterangan Tambahan.",
            ],
            [
                'sort_order' => 2,
                'question' => 'Apakah peserta umum (non-mahasiswa UHO atau alumni) bisa mengikuti tes TOEFL?',
                'answer' => 'Ya, bisa. Pada halaman Buat Akun, pilih jenis peserta Peserta Umum, isi NIK / Nomor Identitas (otomatis menjadi Nama Pengguna saat login), asal instansi/pekerjaan, serta Keperluan Tes (Melamar Kerja/CPNS/BUMN, Beasiswa/Studi Lanjut, Sertifikasi Dosen, atau Lainnya). Kategori tes untuk Peserta Umum otomatis menggunakan TOEFL Equivalent.',
            ],
            [
                'sort_order' => 3,
                'question' => 'Berkas apa saja yang harus disiapkan dan bagaimana ketentuan filenya?',
                'answer' => "1. Pas Foto Selfie (3 Sudut): Diambil langsung menggunakan kamera HP/Laptop pada Tahap 3 Buat Akun (Tampak Muka Depan, Samping Kiri, dan Samping Kanan) untuk verifikasi identitas dan ditampilkan pada Kartu Tes Peserta.\n2. KTP / Kartu Identitas: Diunggah saat Buat Akun dalam format JPG atau PNG (maksimal 1 MB, jelas dan terbaca).\n3. Bukti / Slip Pembayaran dari Bank Resmi: Diunggah saat Daftar Tes dalam format JPG atau PNG (maksimal 1 MB, pastikan nominal, tanggal, dan jam transaksi terlihat jelas).",
            ],
            [
                'sort_order' => 4,
                'question' => 'Bagaimana cara mengambil Pas Foto Selfie 3 sudut dan apa solusinya jika kamera tidak muncul?',
                'answer' => "Pada Tahap 3 Buat Akun, klik tombol Aktifkan Kamera lalu ambil foto wajah secara berurutan untuk 3 sudut: Tampak Muka Depan, Samping Kiri, dan Samping Kanan dengan pencahayaan terang serta tanpa masker atau kacamata hitam.\n\nJika kamera tidak muncul atau ditolak browser, klik ikon gembok/kamera di bilah alamat browser (Chrome/Safari/Edge), ubah izin Kamera menjadi Izinkan (Allow), lalu muat ulang halaman. Pastikan kamera tidak sedang dipakai aplikasi lain.",
            ],
            [
                'sort_order' => 5,
                'question' => 'Mengapa NIM saya ditolak atau tidak bisa lanjut di Tahap 2 (Informasi Akademik)?',
                'answer' => "Untuk mencegah kesalahan cetak sertifikat, sistem memeriksa NIM Mahasiswa UHO secara otomatis:\n- Pastikan NIM diketik ulang pada kolom Konfirmasi NIM secara manual (tanpa copy-paste) dan tidak menggunakan huruf I atau O pada bagian angka.\n- Pastikan NIM diawali kode huruf Fakultas/Prodi (bukan NIK atau nomor HP).\n- Pada Tahap 2, awalan NIM harus sesuai dengan Fakultas dan Program Studi yang dipilih. Jika ragu, periksa NIM resmi Anda di PDDIKTI (https://pddikti.kemdiktisaintek.go.id/).",
            ],
            [
                'sort_order' => 6,
                'question' => 'Apa saja jenis tes yang tersedia (TOEFL-LIKE dan TOEFL Equivalent)?',
                'answer' => "Tersedia dua jenis tes di UPA Bahasa UHO:\n- TOEFL-LIKE: Diperuntukkan bagi mahasiswa jenjang Diploma 3 (D3) dan Sarjana (S1).\n- TOEFL Equivalent: Diperuntukkan bagi mahasiswa Pascasarjana (Magister S2 / Doktor S3) dan Peserta Umum (alumni, instansi, pelamar kerja/CPNS/BUMN, beasiswa, dan sertifikasi dosen).",
            ],
            [
                'sort_order' => 7,
                'question' => 'Berapa biaya untuk sekali tes TOEFL di UPA Bahasa UHO?',
                'answer' => "Biaya untuk sekali tes TOEFL adalah:\n- Mahasiswa S1 (TOEFL-LIKE): Rp 50.000 / sekali tes\n- Peserta Umum (TOEFL Equivalent): Rp 300.000 / sekali tes\n\nPembayaran dilakukan melalui bank resmi, kemudian unggah slip pembayarannya saat mendaftar jadwal tes.",
            ],
            [
                'sort_order' => 8,
                'question' => 'Berapa batas nilai kelulusan (Passing Grade) tes TOEFL UHO?',
                'answer' => 'Ambang batas standar UHO adalah 410 untuk Diploma 3 (D3), Sarjana (S1), dan Peserta Umum, 450 untuk Magister (S2), serta 500 untuk Doktor (S3) — atau mengikuti passing grade khusus yang ditetapkan oleh Program Studi masing-masing.',
            ],
            [
                'sort_order' => 9,
                'question' => 'Apakah isian Riwayat Kursus & Keterangan Tambahan saat Daftar Tes wajib diisi?',
                'answer' => 'Tidak wajib (opsional). Kolom Riwayat Kursus & Keterangan Tambahan muncul saat Daftar Tes atau Daftar Ulang untuk seluruh peserta (Umum, D3, S1, S2, dan S3). Jika Anda pernah mengikuti kursus TOEFL atau memiliki keterangan tambahan yang perlu diketahui petugas, silakan tuliskan dengan jujur karena data tersebut akan diverifikasi kebenarannya oleh admin/petugas UPA Bahasa UHO.',
            ],
            [
                'sort_order' => 10,
                'question' => 'Kapan nomor kursi dan Kartu Ujian dapat diunduh?',
                'answer' => 'Setelah bukti pembayaran Anda diverifikasi oleh petugas UPA Bahasa (status pada Dashboard berubah menjadi Diverifikasi), nomor kursi akan terbit secara otomatis dan Kartu Ujian (PDF) lengkap dengan foto selfie 3 sudut langsung tersedia untuk diunduh melalui Dashboard Peserta.',
            ],
            [
                'sort_order' => 11,
                'question' => 'Apa yang harus dilakukan jika pendaftaran atau pembayaran ditolak?',
                'answer' => 'Anda tidak perlu membuat akun baru. Buka Dashboard Peserta untuk membaca alasan penolakan dari petugas, lalu klik tombol Upload Ulang Pembayaran untuk mengunggah kembali slip pembayaran yang benar dan jelas.',
            ],
            [
                'sort_order' => 12,
                'question' => 'Bagaimana jika skor belum memenuhi syarat kelulusan atau tidak hadir saat tes?',
                'answer' => 'Dashboard dan sertifikat hanya menampilkan skor resmi hasil tes. Peserta yang skornya belum memenuhi ambang batas ketentuan atau tidak hadir saat jadwal ujian dapat mendaftar ujian kembali melalui tombol Daftar Tes Ulang di Dashboard Peserta dengan memilih jadwal baru dan mengunggah slip pembayaran baru.',
            ],
            [
                'sort_order' => 13,
                'question' => 'Bagaimana cara mengunduh sertifikat resmi, masa berlakunya, dan pengesahan stempel basah?',
                'answer' => "Sertifikat resmi TOEFL (PDF) dapat diunduh melalui Dashboard Peserta setelah skor divalidasi oleh petugas dan memenuhi ambang batas yang berlaku, dengan masa berlaku 2 (dua) tahun sejak tanggal ujian.\n\nSetelah sertifikat dicetak, silakan membawanya ke UPA Bahasa UHO untuk pengesahan stempel basah. Keaslian setiap sertifikat dapat diperiksa melalui QR Code resmi dan dilindungi hukum (UU ITE & KUHP Nasional).",
            ],
            [
                'sort_order' => 14,
                'question' => 'Perlengkapan apa saja yang wajib dibawa saat hari pelaksanaan ujian?',
                'answer' => 'Peserta wajib hadir minimal 30 menit sebelum tes dimulai dengan membawa print out Kartu Ujian, kartu identitas asli (KTP/KTM/SIM), serta slip pembayaran tes TOEFL asli (berwarna pink).',
            ],
            [
                'sort_order' => 15,
                'question' => 'Bagaimana jika saya lupa Nama Pengguna atau Kata Sandi akun peserta?',
                'answer' => "Untuk akun baru, Nama Pengguna Anda adalah NIM (Mahasiswa D3/S1/S2/S3) atau NIK (Peserta Umum). Jika lupa kata sandi atau nama pengguna akun lama, silakan hubungi Help Desk UPA Bahasa (WhatsApp Only) melalui https://wa.me/6281392955256 (+6281392955256) untuk reset akun dengan melampirkan KTP, Slip Pembayaran TOEFL dari Bank Resmi, NIM, dan Nama sesuai terdaftar di PDDIKTI (https://pddikti.kemdiktisaintek.go.id/).",
            ],
        ];

        foreach ($items as $item) {
            Faq::updateOrCreate(
                ['question' => $item['question']],
                [
                    'answer' => $item['answer'],
                    'sort_order' => $item['sort_order'],
                    'is_active' => true,
                ]
            );
        }
    }
}
