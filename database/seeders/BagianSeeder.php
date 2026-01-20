<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BagianSeeder extends Seeder
{
    public function run(): void
    {
        $jabatanIds = DB::table('jabatans')->pluck('id', 'nama');

        $struktur = [
            "Dekan" => [
                "Fakultas Pascasarjana",
                "Fakultas Teknik dan Ilmu Komputer",
                "Fakultas Ekonomi dan Bisni",
                "Fakultas Ilmu Sosial dan Ilmu Politik",
                "Fakultas Desain",
                "Fakultas Hukum",
                "Fakultas Ilmu Budaya",
            ],
            "Direktur" => [
                "Direktorat Penelitian, Pengabdian dan Pemberdayaan Masyarakat (DP3M)",
                "Internal Kontrol & Audit",
                "Penjaminan Mutu",
                "Inovasi & Kompetisi",
                "Humas & Protokoler",
                "International Program",
                "Manajemen Gedung",
                "Aplikasi Pengembangan Pelatihan & Service Center",
                "Pengembangan Teknologi & Sistem Informasi (PTSI)",
                "Kemahasiswaan",
                "Jurnal dan Publikasi Ilmiah",
                "International Affairs & Cooperation",
                "Pelatihan & Service Center",
                "Pengembangan Akademik dan Sumber Data Pembelajaran",
                "Administrasi Umum",
                "Keuangan",
                "Logistik",
                "Hits Unikom Radio",
                "PT. Unikom Kreasi Media",
                "IT Infrastructure & Network (Infranet)",
            ],
            "Divisi" => [
                "Divisi Kurikulum",
                "Divisi Roket",
                "Divisi ERG (Embedded Research Group)",
                "Divisi Codelabs",
                "Divisi Animasi Multimedia",
                "Divisi Robotika",
                "Divisi Academic Resource & Data Centre (ARDC)",
                "Divisi Infrastructure & Network (Infranet)",
                "Divisi International Class & Training",
                "Divisi Sistem Informasi Manajemen (SIM) Akademik, Kemahasiswaan dan PPJ",
                "Divisi Bimbingan Konseling , Karir Lulusan & Alumni",
                "Divisi Hak Kekayaan Intelektual & Inovasi Produk Riset",
                "Divisi Inkubator Bisnis & KUMKM",
                "Divisi Pengabdian Masyarakat",
                "Divisi SIM Sumber Daya, Kerjasama & Enterprise",
                "Divisi Website",
                "Divisi Sosial Media",
                "Divisi Security & Cleaning Service",
                "Divisi Keprotokolan",
                "Divisi DP3M, Akreditasi Inter & IT Policy",
                "Divisi SIM Akademik, PPJ & IT Education",
                "Divisi Fotografi",
                "Divisi Jabatan Fungsional & Studi Lanjut",
                "Divisi Beasiswa",
                "Divisi Pusat Bahasa",
                "Divisi Kerjasama",
                "Divisi Digital Marketing",
                "Divisi World Class University",
            ],
            "Fakultas" => [
                "Fakultas Teknik dan Ilmu Komputer",
                "Fakultas Ekonomi",
                "Fakultas Ilmu Sosial Dan Ilmu Politik",
                "Fakultas Desain",
                "Fakultas Sastra",
                "Fakultas Hukum",
            ],
            "Kepala Biro & Kepala Bagian" => [
                "Biro Administrasi PascaSarjana",
                "Perpustakaan",
                "Bagian Desain",
                "Bagian Sekretariat Rektorat",
                "Tax Center Unikom",
            ],
            "Koordinator UPT" => [
                "UPT Sistem Informasi Manajemen (SIM) Riset, Inovasi dan Akreditasi",
                "UPT Protokoler",
                "UPT Jabatan Fungsional dan Studi S3",
            ],
            "Laboratorium" => [
                "Laboratorium Komputerisasi Akutansi Terpadu",
                "Laboratorium Sistem Informasi Akutansi",
                "Laboratorium Fisika",
                "Laboratorium Elektronika",
                "Laboratorium Mikroprosesor",
                "Laboratorium Sistem Digital",
                "Laboratorium Komunikasi Data",
                "Laboratorium Perancangan Teknik Industri Terintegrasi",
                "Laboratorium Perancangan Sistem Kerja dan Ergonomi",
                "Laboratorium Sistem Produksi",
                "Laboratorium Proses Manufaktur & Pengembangan Produk",
                "Laboratorium Analisis & Perancangan Sistem Informasi",
                "Laboratorium Beton",
                "Laboratorium Perkerasan Jalan",
                "Laboratorium Ilmu Ukur Tanah",
                "Laboratorium Geoteknik",
                "Laboratorium Perancangan Tata Letak Fasilitas",
                "Laboratorium TV",
                "Laboratorium Radio",
                "Laboratorium PLC dan Sistem Cerdas",
                "Laboratorium Pengukuran Listrik",
                "Laboratorium Rangkaian Listrik",
                "Laboratorium Telekomunikasi",
                "Laboratorium Fotografi",
                "Laboratorium IoT",
            ],
            "PascaSarjana" => [
                "Program Studi Magister Manajemen",
                "Program Studi Magister Sistem Informasi",
                "Program Studi Magister Desain",
                "Doktor Ilmu Manajemen",
                "Doktor Ilmu Komunikasi",
                "Program Studi Magister Ilmu Komunikasi",
            ],
            "Wakil Rektor" => [
                "Bidang Akademik dan Kemahasiswaan",
                "Bidang Sumber Daya",
                "Bidang Riset, Inovasi, dan Akreditasi",
                "Bidang Teknologi Digital dan ICT, International Program & Center Of Excellence",
            ],
        ];

        foreach ($struktur as $jabatanNama => $items) {
            $jabatanId = $jabatanIds[$jabatanNama] ?? null;
            if (!$jabatanId) continue;

            foreach ($items as $val) {
                DB::table('bagians')->insert([
                    'nama' => $val,
                    'jabatan_id' => $jabatanId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
