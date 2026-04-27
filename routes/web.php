<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\SKPController;
use App\Http\Controllers\EWSController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\PenugasanAkademikController;
use App\Http\Controllers\AdministrasiController;
use App\Http\Controllers\PimpinanController;
use App\Http\Controllers\UserManagementController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ButirKegiatanController;
use App\Http\Controllers\PenugasanSKPController;

// Auth
Route::get('/', fn() => redirect()->route('login'));
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ── Pegawai ──────────────────────────────────────────────────────────────
    Route::prefix('pegawai')->name('pegawai.')->middleware('role:pegawai,admin')->group(function () {
        Route::get('/profil', [ProfileController::class, 'show'])->name('profil');
        Route::put('/profil', [ProfileController::class, 'update'])->name('profil.update');

        Route::resource('skp', SKPController::class);
        Route::post('/skp/{skp}/realisasi', [SKPController::class, 'inputRealisasi'])->name('skp.realisasi');
        Route::post('/skp/{skp}/bukti', [SKPController::class, 'uploadBukti'])->name('skp.bukti');
        Route::delete('/skp/{skp}/bukti/{bukti}', [SKPController::class, 'deleteBukti'])->name('skp.bukti.delete');

        Route::get('/jadwal', [JadwalController::class, 'pegawaiIndex'])->name('jadwal');
        Route::get('/penugasan', [PenugasanAkademikController::class, 'pegawaiIndex'])->name('penugasan');
        Route::get('/penugasan/{id}', [PenugasanAkademikController::class, 'show'])->name('penugasan.show');
    });

    // ── Pimpinan ─────────────────────────────────────────────────────────────
    Route::prefix('pimpinan')->name('pimpinan.')->middleware('role:pimpinan,admin')->group(function () {
        Route::get('/dashboard', [PimpinanController::class, 'dashboard'])->name('dashboard');
        Route::get('/dashboard/sdm', [PimpinanController::class, 'sdm'])->name('dashboard.sdm');
        Route::get('/dashboard/risiko', [PimpinanController::class, 'risiko'])->name('dashboard.risiko');
        Route::get('/dashboard/kinerja', [PimpinanController::class, 'kinerja'])->name('dashboard.kinerja');
        Route::get('/dashboard/penugasan', [PimpinanController::class, 'penugasan'])->name('dashboard.penugasan');

        Route::get('/monitoring-skp', [SKPController::class, 'pimpinanIndex'])->name('monitoring-skp');
        Route::get('/kegiatan', [SKPController::class, 'kegiatanPimpinan'])->name('kegiatan');
        Route::get('/kegiatan/{skp}/detail', [SKPController::class, 'detailKegiatan'])->name('kegiatan.detail');
        Route::post('/skp/{skp}/approve', [SKPController::class, 'approve'])->name('skp.approve');
        Route::post('/skp/{skp}/reject', [SKPController::class, 'reject'])->name('skp.reject');

        Route::get('/ews', [EWSController::class, 'index'])->name('ews');
        Route::get('/ews/kenaikan-jabatan', [EWSController::class, 'kenaikanJabatan'])->name('ews.kenaikan-jabatan');
        Route::get('/ews/kenaikan-pangkat', [EWSController::class, 'kenaikanPangkat'])->name('ews.kenaikan-pangkat');
        Route::get('/ews/kgb', [EWSController::class, 'kgb'])->name('ews.kgb');
        Route::get('/ews/pensiun', [EWSController::class, 'pensiun'])->name('ews.pensiun');
        Route::get('/ews/disiplin', [EWSController::class, 'disiplin'])->name('ews.disiplin');
    });

    // ── Admin ─────────────────────────────────────────────────────────────────
    Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function () {
        Route::resource('pegawai', PegawaiController::class);
        Route::get('/pegawai/{pegawai}/riwayat', [PegawaiController::class, 'riwayat'])->name('pegawai.riwayat');
        Route::get('/pegawai/{pegawai}/dokumen', [PegawaiController::class, 'dokumen'])->name('pegawai.dokumen');
        Route::post('/pegawai/{pegawai}/dokumen', [PegawaiController::class, 'uploadDokumen'])->name('pegawai.dokumen.upload');

        // Penugasan Butir SKP ke pegawai
        Route::get('/penugasan-skp', [PenugasanSKPController::class, 'index'])->name('penugasan-skp.index');
        Route::get('/penugasan-skp/{pegawai}', [PenugasanSKPController::class, 'show'])->name('penugasan-skp.show');
        Route::post('/penugasan-skp/{pegawai}/assign', [PenugasanSKPController::class, 'assign'])->name('penugasan-skp.assign');
        Route::get('/penugasan-skp-pimpinan', [PenugasanSKPController::class, 'pimpinanIndex'])->name('penugasan-skp.pimpinan');
        Route::post('/penugasan-skp-pimpinan/assign', [PenugasanSKPController::class, 'assignPimpinan'])->name('penugasan-skp.pimpinan.assign');

        Route::resource('jadwal', JadwalController::class);
        Route::get('/jadwal/kalender', [JadwalController::class, 'kalender'])->name('jadwal.kalender');

        Route::resource('penugasan', PenugasanAkademikController::class);
        Route::get('/penugasan/library-class', [PenugasanAkademikController::class, 'libraryClass'])->name('penugasan.library-class');
        Route::get('/penugasan/narasumber', [PenugasanAkademikController::class, 'narasumber'])->name('penugasan.narasumber');
        Route::get('/penugasan/akreditasi', [PenugasanAkademikController::class, 'akreditasi'])->name('penugasan.akreditasi');
        Route::get('/penugasan/konsultasi', [PenugasanAkademikController::class, 'konsultasi'])->name('penugasan.konsultasi');

        Route::get('/administrasi', [AdministrasiController::class, 'index'])->name('administrasi');
        Route::get('/administrasi/surat-tugas', [AdministrasiController::class, 'suratTugas'])->name('administrasi.surat-tugas');
        Route::post('/administrasi/surat-tugas', [AdministrasiController::class, 'storeSuratTugas'])->name('administrasi.surat-tugas.store');
        Route::get('/administrasi/surat-tugas/{id}/download', [AdministrasiController::class, 'downloadSuratTugas'])->name('administrasi.surat-tugas.download');
        Route::get('/administrasi/template-surat', [AdministrasiController::class, 'templateSurat'])->name('administrasi.template-surat');
        Route::post('/administrasi/template-surat', [AdministrasiController::class, 'storeTemplateSurat'])->name('administrasi.template-surat.store');
        Route::get('/administrasi/template-surat/{id}/download', [AdministrasiController::class, 'downloadTemplate'])->name('administrasi.template-surat.download');
        Route::delete('/administrasi/template-surat/{id}', [AdministrasiController::class, 'destroyTemplate'])->name('administrasi.template-surat.destroy');
        Route::get('/administrasi/kgb', [AdministrasiController::class, 'templateKGB'])->name('administrasi.kgb');
        Route::get('/administrasi/kenaikan-pangkat', [AdministrasiController::class, 'usulanKenaikanPangkat'])->name('administrasi.kenaikan-pangkat');
        Route::get('/administrasi/arsip', [AdministrasiController::class, 'arsip'])->name('administrasi.arsip');

        Route::resource('butir-kegiatan', ButirKegiatanController::class);
        Route::resource('users', UserManagementController::class);
        Route::get('/audit-log', [UserManagementController::class, 'auditLog'])->name('audit-log');
        Route::get('/ews', [EWSController::class, 'index'])->name('ews');
    });
});
