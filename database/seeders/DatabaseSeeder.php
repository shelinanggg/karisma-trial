<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Pegawai;
use App\Models\ButirKegiatan;
use App\Models\PegawaiButirKegiatan;
use App\Models\Skp;
use App\Models\Jadwal;
use App\Models\PenugasanAkademik;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Admin & Pimpinan ─────────────────────────────────────────────────
        $admin = User::create([
            'name'=>'Administrator','email'=>'admin@lib.unair.ac.id',
            'password'=>Hash::make('password'),'role'=>'admin','is_active'=>true,
        ]);
        $pimpinan1 = User::create([
            'name'=>'Kepala Perpustakaan','email'=>'pimpinan@lib.unair.ac.id',
            'password'=>Hash::make('password'),'role'=>'pimpinan','is_active'=>true,
        ]);
        $pimpinan2 = User::create([
            'name'=>'Kasie Layanan Teknis','email'=>'kasie.teknis@lib.unair.ac.id',
            'password'=>Hash::make('password'),'role'=>'pimpinan','is_active'=>true,
        ]);

        // ── Master Butir Kegiatan ────────────────────────────────────────────
        $butirData = [
            // Pustakawan
            ['kode'=>'I.A.1','nama'=>'Mengidentifikasi koleksi perpustakaan untuk penyiangan','satuan_hasil'=>'judul','fungsional'=>'Pustakawan','angka_kredit'=>0.005,'keterangan_admin'=>'Kegiatan seleksi bahan pustaka yang sudah tidak relevan. Bukti: daftar koleksi yang disiangi.'],
            ['kode'=>'I.A.2','nama'=>'Melakukan katalogisasi deskriptif bahan perpustakaan','satuan_hasil'=>'judul','fungsional'=>'Pustakawan','angka_kredit'=>0.006,'keterangan_admin'=>'Pengolahan bahan pustaka sesuai standar RDA/ISBD. Bukti: rekap katalog yang dibuat.'],
            ['kode'=>'I.A.3','nama'=>'Melakukan klasifikasi bahan perpustakaan','satuan_hasil'=>'judul','fungsional'=>'Pustakawan','angka_kredit'=>0.006,'keterangan_admin'=>'Penentuan nomor kelas DDC. Bukti: rekap klasifikasi.'],
            ['kode'=>'I.B.1','nama'=>'Memberikan layanan referensi kepada pemustaka','satuan_hasil'=>'kegiatan','fungsional'=>'Pustakawan','angka_kredit'=>0.003,'keterangan_admin'=>'Layanan bimbingan dan bantuan kepada pemustaka. Bukti: log layanan harian.'],
            ['kode'=>'I.B.2','nama'=>'Melaksanakan layanan sirkulasi (peminjaman & pengembalian)','satuan_hasil'=>'kegiatan','fungsional'=>'Pustakawan','angka_kredit'=>0.002,'keterangan_admin'=>'Pengelolaan peminjaman dan pengembalian bahan pustaka. Bukti: rekap transaksi.'],
            ['kode'=>'I.B.3','nama'=>'Memberikan bimbingan pemustaka (library instruction)','satuan_hasil'=>'kegiatan','fungsional'=>'Pustakawan','angka_kredit'=>0.01,'keterangan_admin'=>'Library class atau orientasi perpustakaan. Bukti: daftar hadir peserta.'],
            ['kode'=>'I.B.4','nama'=>'Melaksanakan penelusuran informasi/literatur','satuan_hasil'=>'judul','fungsional'=>'Pustakawan','angka_kredit'=>0.003,'keterangan_admin'=>'Penelusuran informasi atas permintaan pemustaka. Bukti: laporan penelusuran.'],
            ['kode'=>'I.C.1','nama'=>'Melakukan pendampingan akreditasi program studi','satuan_hasil'=>'kegiatan','fungsional'=>'Pustakawan','angka_kredit'=>0.02,'keterangan_admin'=>'Pendampingan persiapan akreditasi BAN-PT. Bukti: surat tugas + laporan.'],
            ['kode'=>'I.C.2','nama'=>'Menjadi narasumber seminar / workshop','satuan_hasil'=>'kegiatan','fungsional'=>'Pustakawan','angka_kredit'=>0.04,'keterangan_admin'=>'Sebagai narasumber kegiatan ilmiah. Bukti: surat tugas + sertifikat.'],
            ['kode'=>'I.D.1','nama'=>'Membuat karya tulis ilmiah dipublikasikan','satuan_hasil'=>'naskah','fungsional'=>'Pustakawan','angka_kredit'=>2.0,'keterangan_admin'=>'Artikel di jurnal terakreditasi. Bukti: artikel yang sudah terbit.'],
            ['kode'=>'I.D.2','nama'=>'Membuat makalah tidak dipublikasikan','satuan_hasil'=>'naskah','fungsional'=>'Pustakawan','angka_kredit'=>0.5,'keterangan_admin'=>'Makalah seminar/konferensi. Bukti: makalah + sertifikat.'],
            // Arsiparis
            ['kode'=>'II.A.1','nama'=>'Melakukan penilaian arsip untuk penyusutan','satuan_hasil'=>'berkas','fungsional'=>'Arsiparis','angka_kredit'=>0.004,'keterangan_admin'=>'Penilaian arsip sesuai jadwal retensi. Bukti: berita acara penilaian.'],
            ['kode'=>'II.A.2','nama'=>'Mendeskripsikan arsip statis','satuan_hasil'=>'berkas','fungsional'=>'Arsiparis','angka_kredit'=>0.005,'keterangan_admin'=>'Pembuatan daftar arsip statis. Bukti: daftar arsip yang dibuat.'],
            // Fungsional Umum
            ['kode'=>'III.A.1','nama'=>'Menyusun laporan bulanan unit kerja','satuan_hasil'=>'laporan','fungsional'=>'Fungsional Umum','angka_kredit'=>0,'keterangan_admin'=>'Laporan kegiatan dan kinerja bulanan. Bukti: file laporan.'],
            ['kode'=>'III.A.2','nama'=>'Mengelola surat masuk dan surat keluar','satuan_hasil'=>'surat','fungsional'=>'Fungsional Umum','angka_kredit'=>0,'keterangan_admin'=>'Pengelolaan arsip surat menyurat. Bukti: buku agenda surat.'],
            ['kode'=>'III.A.3','nama'=>'Melaksanakan tugas administrasi kepegawaian','satuan_hasil'=>'kegiatan','fungsional'=>'Fungsional Umum','angka_kredit'=>0,'keterangan_admin'=>'Pengelolaan data kepegawaian dan absensi. Bukti: rekap data.'],
            // Semua
            ['kode'=>'IV.A.1','nama'=>'Mengikuti pelatihan / diklat pengembangan kompetensi','satuan_hasil'=>'kegiatan','fungsional'=>'Semua','angka_kredit'=>0,'keterangan_admin'=>'Pelatihan, diklat, seminar, atau workshop. Bukti: sertifikat kehadiran.'],
            ['kode'=>'IV.A.2','nama'=>'Menjadi anggota panitia kegiatan perpustakaan','satuan_hasil'=>'kegiatan','fungsional'=>'Semua','angka_kredit'=>0,'keterangan_admin'=>'Kepanitiaan kegiatan di lingkungan perpustakaan. Bukti: SK panitia.'],
            ['kode'=>'IV.A.3','nama'=>'Melaksanakan piket / jaga layanan perpustakaan','satuan_hasil'=>'hari','fungsional'=>'Semua','angka_kredit'=>0,'keterangan_admin'=>'Tugas piket sesuai jadwal. Bukti: daftar hadir piket.'],
        ];

        $butirMap = []; // kode => model
        foreach ($butirData as $b) {
            $butirMap[$b['kode']] = ButirKegiatan::create(array_merge($b, ['is_active'=>true]));
        }

        // ── Pegawai Demo ─────────────────────────────────────────────────────
        $pegawaiDef = [
            [
                'nip'=>'198501012010011001','nama'=>'Dr. Siti Rahayu, S.Sos., M.Hum.',
                'tempat_lahir'=>'Surabaya','tanggal_lahir'=>'1985-01-01','jenis_kelamin'=>'P',
                'fungsional'=>'Pustakawan','jabatan_pustakawan'=>'Pustakawan Ahli Madya',
                'tmt_jabatan_pustakawan'=>'2020-04-01','pangkat'=>'Penata Tk. I','golongan'=>'III/d',
                'tmt_pangkat'=>'2020-04-01','pendidikan_terakhir'=>'S3',
                'kualifikasi_pendidikan'=>'Ilmu Perpustakaan','tanggal_kgb'=>'2022-01-01',
                'unit_kerja'=>'Layanan Referensi','status_kepegawaian'=>'PNS',
                'tmt_kerja'=>'2010-01-01','batas_usia_pensiun'=>'2050-01-01',
                'cluster_sertifikasi'=>'Layanan Teknis',
                'angka_kredit_kumulatif'=>350,'angka_kredit_dipersyaratkan'=>400,
                'email'=>'siti.rahayu@lib.unair.ac.id','no_hp'=>'08123456789',
                'butirs'=>['I.B.1','I.B.3','I.B.4','I.C.2','I.D.2','IV.A.1','IV.A.3'],
                'pimpinan_users'=>['pimpinan1','pimpinan2'],
            ],
            [
                'nip'=>'199002152015041002','nama'=>'Budi Santoso, S.IP.',
                'tempat_lahir'=>'Malang','tanggal_lahir'=>'1990-02-15','jenis_kelamin'=>'L',
                'fungsional'=>'Pustakawan','jabatan_pustakawan'=>'Pustakawan Ahli Pertama',
                'tmt_jabatan_pustakawan'=>'2015-04-01','pangkat'=>'Penata Muda Tk. I','golongan'=>'III/b',
                'tmt_pangkat'=>'2019-04-01','pendidikan_terakhir'=>'S1',
                'kualifikasi_pendidikan'=>'Ilmu Perpustakaan','tanggal_kgb'=>'2021-04-01',
                'unit_kerja'=>'Pengembangan Koleksi','status_kepegawaian'=>'PNS',
                'tmt_kerja'=>'2015-04-01','batas_usia_pensiun'=>'2055-02-15',
                'cluster_sertifikasi'=>'Pengembangan Koleksi',
                'angka_kredit_kumulatif'=>150,'angka_kredit_dipersyaratkan'=>200,
                'email'=>'budi.santoso@lib.unair.ac.id',
                'butirs'=>['I.A.1','I.A.2','I.A.3','I.B.2','IV.A.1','IV.A.3'],
                'pimpinan_users'=>['pimpinan2'],
            ],
            [
                'nip'=>'198808082012081003','nama'=>'Dewi Permatasari, A.Md.',
                'tempat_lahir'=>'Sidoarjo','tanggal_lahir'=>'1988-08-08','jenis_kelamin'=>'P',
                'fungsional'=>'Fungsional Umum','pangkat'=>'Pengatur Tk. I','golongan'=>'II/d',
                'tmt_pangkat'=>'2018-04-01','pendidikan_terakhir'=>'D3',
                'kualifikasi_pendidikan'=>'Administrasi','tanggal_kgb'=>'2020-04-01',
                'unit_kerja'=>'Administrasi Umum','status_kepegawaian'=>'PNS',
                'tmt_kerja'=>'2012-08-01','batas_usia_pensiun'=>'2053-08-08',
                'email'=>'dewi.permata@lib.unair.ac.id',
                'butirs'=>['III.A.1','III.A.2','III.A.3','IV.A.1','IV.A.2','IV.A.3'],
                'pimpinan_users'=>['pimpinan1'],
            ],
            [
                'nip'=>'197512312000121004','nama'=>'Hendra Kusuma, S.Sos.',
                'tempat_lahir'=>'Gresik','tanggal_lahir'=>'1975-12-31','jenis_kelamin'=>'L',
                'fungsional'=>'Pustakawan','jabatan_pustakawan'=>'Pustakawan Ahli Muda',
                'tmt_jabatan_pustakawan'=>'2016-04-01','pangkat'=>'Penata','golongan'=>'III/c',
                'tmt_pangkat'=>'2016-04-01','pendidikan_terakhir'=>'S1',
                'kualifikasi_pendidikan'=>'Sosiologi','tanggal_kgb'=>'2018-12-01',
                'unit_kerja'=>'Layanan Sirkulasi','status_kepegawaian'=>'PNS',
                'tmt_kerja'=>'2000-12-01',
                'batas_usia_pensiun'=>Carbon::parse('1975-12-31')->addYears(58)->format('Y-m-d'),
                'angka_kredit_kumulatif'=>290,'angka_kredit_dipersyaratkan'=>300,
                'email'=>'hendra.kusuma@lib.unair.ac.id',
                'butirs'=>['I.B.2','I.B.4','I.C.1','I.A.1','IV.A.2','IV.A.3'],
                'pimpinan_users'=>['pimpinan1','pimpinan2'],
            ],
        ];

        $uraianMap = [
            'I.A.1'=>'Melakukan penyiangan koleksi buku teks lama yang tidak relevan di bagian Pengembangan Koleksi',
            'I.A.2'=>'Katalogisasi deskriptif koleksi buku baru menggunakan standar RDA semester ini',
            'I.A.3'=>'Klasifikasi bahan pustaka baru dengan DDC edisi 23 untuk koleksi ilmu sosial dan humaniora',
            'I.B.1'=>'Layanan referensi tatap muka dan online kepada mahasiswa dan dosen Universitas Airlangga',
            'I.B.2'=>'Layanan sirkulasi harian: peminjaman, pengembalian, dan perpanjangan bahan pustaka',
            'I.B.3'=>'Library class literasi informasi untuk mahasiswa baru semester ganjil 2025/2026',
            'I.B.4'=>'Penelusuran literatur ilmiah untuk mendukung penelitian dosen dan mahasiswa pascasarjana',
            'I.C.1'=>'Pendampingan persiapan akreditasi BAN-PT untuk Fakultas Ilmu Budaya',
            'I.C.2'=>'Narasumber workshop literasi informasi tingkat nasional IPI Jawa Timur',
            'I.D.1'=>'Penulisan artikel ilmiah manajemen pengetahuan di perpustakaan PT untuk jurnal Visi Pustaka',
            'I.D.2'=>'Makalah untuk Seminar Nasional Perpustakaan di Surabaya',
            'II.A.1'=>'Penilaian arsip unit sesuai jadwal retensi arsip perpustakaan',
            'II.A.2'=>'Pembuatan daftar arsip statis koleksi perpustakaan',
            'III.A.1'=>'Penyusunan laporan bulanan kegiatan dan kinerja unit Administrasi Umum',
            'III.A.2'=>'Pengelolaan surat masuk, surat keluar, dan pengarsipan dokumen unit kerja',
            'III.A.3'=>'Pengelolaan data absensi, cuti, dan administrasi kepegawaian Perpustakaan UNAIR',
            'IV.A.1'=>'Diklat Pengembangan Kompetensi Pustakawan yang diselenggarakan Perpusnas RI',
            'IV.A.2'=>'Panitia pelaksana pameran buku dan literasi perpustakaan UNAIR',
            'IV.A.3'=>'Tugas piket layanan perpustakaan sesuai jadwal shift yang ditetapkan',
        ];

        $pimpinanRef = ['pimpinan1' => $pimpinan1->id, 'pimpinan2' => $pimpinan2->id];
        $tahun = now()->year;

        foreach ($pegawaiDef as $def) {
            $butirKodes = $def['butirs'];
            $pimpinanKeys = $def['pimpinan_users'];
            unset($def['butirs'], $def['pimpinan_users']);

            $pegawai = Pegawai::create($def);

            // User account (login via NIP)
            User::create([
                'name'       => $pegawai->nama,
                'email'      => $pegawai->email ?? "p{$pegawai->id}@lib.unair.ac.id",
                'password'   => Hash::make('password'),
                'role'       => 'pegawai',
                'pegawai_id' => $pegawai->id,
                'is_active'  => true,
            ]);

            // Assign pimpinan penilai
            $pimpinanIds = array_map(fn($k) => $pimpinanRef[$k], $pimpinanKeys);
            $pegawai->pimpinan()->sync($pimpinanIds);

            // Assign butir kegiatan
            foreach ($butirKodes as $kode) {
                if (!isset($butirMap[$kode])) continue;
                $butir = $butirMap[$kode];
                $targetDefault = match($butir->satuan_hasil) {
                    'judul'   => 40,
                    'naskah'  => 2,
                    'laporan' => 12,
                    'surat'   => 150,
                    'berkas'  => 30,
                    'hari'    => 48,
                    default   => 100,
                };
                PegawaiButirKegiatan::create([
                    'pegawai_id'        => $pegawai->id,
                    'butir_kegiatan_id' => $butir->id,
                    'tahun'             => $tahun,
                    'target_default'    => $targetDefault,
                    'catatan'           => null,
                ]);
            }

            // Seed SKP untuk tiap butir yang ditugaskan
            foreach ($butirKodes as $kode) {
                if (!isset($butirMap[$kode])) continue;
                $butir  = $butirMap[$kode];
                $target = match($butir->satuan_hasil) {
                    'judul'   => rand(20,50),
                    'naskah'  => rand(1,3),
                    'laporan' => rand(4,12),
                    'surat'   => rand(50,150),
                    'berkas'  => rand(15,40),
                    'hari'    => rand(24,52),
                    default   => rand(30,120),
                };
                $realisasi = rand((int)($target*0.4), $target);

                Skp::create([
                    'pegawai_id'        => $pegawai->id,
                    'tahun'             => $tahun,
                    'butir_kegiatan_id' => $butir->id,
                    'butir_kegiatan'    => $butir->nama,
                    'satuan_hasil'      => $butir->satuan_hasil,
                    'uraian_kegiatan'   => $uraianMap[$kode] ?? 'Pelaksanaan ' . strtolower($butir->nama),
                    'keterangan'        => 'Target tahun ' . $tahun,
                    'target'            => $target,
                    'realisasi'         => $realisasi,
                    'status'            => collect(['draft','menunggu','disetujui'])->random(),
                ]);
            }

            // Jadwal shift
            foreach (range(1, 20) as $d) {
                if ($d % rand(2,4) !== 0) continue;
                Jadwal::create([
                    'pegawai_id'  => $pegawai->id,
                    'tanggal'     => now()->startOfMonth()->addDays($d - 1),
                    'jenis_shift' => collect(['pagi','siang','malam','sabtu','jumat'])->random(),
                    'jam_mulai'   => '08:00',
                    'jam_selesai' => '16:00',
                ]);
            }

            // Penugasan akademik
            PenugasanAkademik::create([
                'pegawai_id'          => $pegawai->id,
                'jenis'               => 'surat_tugas',
                'judul'               => 'Surat Tugas Rapat Koordinasi Kepegawaian Perpustakaan UNAIR',
                'tanggal_pelaksanaan' => now()->subDays(rand(1, 10)),
                'keterangan'          => 'Rapat koordinasi bulanan',
            ]);
        }
    }
}
