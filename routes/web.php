<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use App\Http\Middleware\RedirectIfNotAdmin;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Admin\SejarahController;
use App\Http\Controllers\Admin\ProfilController;
use App\Models\Profil;
use App\Http\Controllers\Admin\TupoksiController;
use App\Models\Tupoksi;
use App\Http\Controllers\Admin\VisiMisiController;
use App\Models\Visi;
use App\Models\Misi;
use App\Http\Controllers\Admin\StrukturOrganisasiController;
use App\Models\StrukturOrganisasi;
use App\Http\Controllers\Admin\MaklumatController;
use App\Models\Maklumat;
use App\Http\Controllers\Admin\SopController;
use App\Models\Sop;
use App\Http\Controllers\Admin\RegulasiController;
use App\Models\Regulasi;
use App\Http\Controllers\Admin\BeritaController;
use App\Models\Berita;
use App\Http\Controllers\Admin\GaleriController;
use App\Http\Controllers\Admin\ArtikelController;
use App\Http\Controllers\Admin\VideoController;
use App\Http\Controllers\Admin\JenisLayananController;
use App\Models\JenisLayanan;
use App\Http\Controllers\Admin\PenghargaanController;
use App\Http\Controllers\Admin\AsnTeladanController;
use App\Http\Controllers\Admin\PengumumanController;
use App\Http\Controllers\Admin\AgendaController;
use App\Http\Controllers\Admin\PengaduanController;
use App\Http\Controllers\Admin\MekanismePengaduanController;
use App\Http\Controllers\Admin\SaranaPengaduanController;
use App\Http\Controllers\Admin\JangkaPengaduanController;
use App\Models\Artikel;
use App\Models\Video;
use App\Models\Pengumuman;
use App\Models\Agenda;
use App\Models\Galeri;
use App\Http\Controllers\Admin\HeaderHeroController;
use App\Http\Controllers\VisitorController;
use App\Http\Controllers\Admin\IKMController;
use App\Models\IKM;

Route::prefix('admin')->name('admin.')->group(function () {
    // Index
    Route::get('header', [HeaderHeroController::class, 'index'])->name('header.index');

    // HEADER
    Route::get('header/create', [HeaderHeroController::class, 'createHeader'])->name('header.create');
    Route::post('header/store', [HeaderHeroController::class, 'storeHeader'])->name('header.store');
    Route::get('header/{header}/edit', [HeaderHeroController::class, 'editHeader'])->name('header.edit');
    Route::put('header/{header}', [HeaderHeroController::class, 'updateHeader'])->name('header.update');
    Route::delete('header/{header}', [HeaderHeroController::class, 'destroyHeader'])->name('header.destroy');

    // HERO
    Route::get('hero/create', [HeaderHeroController::class, 'createHero'])->name('hero.create');
    Route::post('hero/store', [HeaderHeroController::class, 'storeHero'])->name('hero.store');
    Route::get('hero/{hero}/edit', [HeaderHeroController::class, 'editHero'])->name('hero.edit');
    Route::put('hero/{hero}', [HeaderHeroController::class, 'updateHero'])->name('hero.update');
    Route::delete('hero/{hero}', [HeaderHeroController::class, 'destroyHero'])->name('hero.destroy');
});

//statistik
Route::post('/visitor/record', [VisitorController::class, 'record'])->name('visitor.record');
Route::get('/visitor/stats', [VisitorController::class, 'getStats'])->name('visitor.stats');

Route::prefix('admin')->name('admin.')->group(function() {
    //Footer
    Route::resource('footer', App\Http\Controllers\Admin\FooterController::class);

    //Media Sosial
    Route::resource('medsos', \App\Http\Controllers\Admin\MedsosController::class)
    ->parameters([
        'medsos' => 'medsos'
    ]);

    //Kontak Kami
     Route::resource('kontak', \App\Http\Controllers\Admin\KontakController::class);
    });

    //Tentang Kami
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::resource('tentang', App\Http\Controllers\Admin\TentangController::class);
    });



    //Tautan Terkait
    Route::prefix('admin')->name('admin.')->group(function() {
        Route::resource('tautan', \App\Http\Controllers\Admin\TautanController::class);
    });


Route::get('/', function () {
    return view('welcome');
});

Route::prefix('admin')->name('admin.')->group(function () {
    // Login admin (tidak pakai middleware)
    Route::get('login', [AdminController::class, 'showLoginForm'])->name('login');
    Route::post('login', [AdminController::class, 'login'])->name('login.post');

    // Routes yang wajib login admin
    Route::middleware(RedirectIfNotAdmin::class)->group(function () {
        Route::get('dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('profile', [AdminController::class, 'profile'])->name('profile');
        Route::get('profile/edit', [AdminController::class, 'editProfile'])->name('profile.edit');
        Route::put('profile', [AdminController::class, 'updateProfile'])->name('profile.update');
        Route::post('logout', [AdminController::class, 'logout'])->name('logout');
    });
});


//PROFIL
Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('sejarah', SejarahController::class);
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('profil', ProfilController::class);
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('tupoksi', \App\Http\Controllers\Admin\TupoksiController::class);
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('ikm', IKMController::class);
});
Route::get('/NilaiIKM', function () {
    try {
        $ikm = App\Models\IKM::all();
        return view('user.profil.NilaiIKM', ['ikm' => $ikm]);
    } catch (Exception $e) {
        return "Error: " . $e->getMessage();
    }
})->name('NilaiIKM');



Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('berita', \App\Http\Controllers\Admin\BeritaController::class)->parameters([
        'berita' => 'berita'
    ]);
    Route::resource('berita', \App\Http\Controllers\Admin\BeritaController::class);

    Route::patch('berita/{id}/publish', 
        [\App\Http\Controllers\Admin\BeritaController::class, 'publish']
    )->name('berita.publish');
});

Route::prefix('admin')->name('admin.')->group(function () {
    // Artikel
    Route::resource('artikel', ArtikelController::class);

    // route tambahan publish/unpublish untuk artikel
    Route::patch('artikel/{id}/publish',
        [ArtikelController::class, 'publish']
    )->name('artikel.publish');
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('pengumuman', \App\Http\Controllers\Admin\PengumumanController::class);

    // route publish
    Route::patch('pengumuman/{id}/publish', 
        [\App\Http\Controllers\Admin\PengumumanController::class, 'publish']
    )->name('pengumuman.publish');

    // 🔹 route preview
    Route::patch('pengumuman/{id}/popup',
        [\App\Http\Controllers\Admin\PengumumanController::class, 'popup']
    )->name('pengumuman.popup');
});


Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('agenda', \App\Http\Controllers\Admin\AgendaController::class);

    // route tambahan publish/unpublish agenda
    Route::patch('agenda/{id}/publish', 
        [\App\Http\Controllers\Admin\AgendaController::class, 'publish']
    )->name('agenda.publish');
});


// ================== ROUTE GALERI ==================
Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('galeri', \App\Http\Controllers\Admin\GaleriController::class);

    Route::patch('galeri/{id}/publish',
        [\App\Http\Controllers\Admin\GaleriController::class, 'publish']
    )->name('galeri.publish');
});


Route::prefix('admin')->name('admin.')->group(function () {
    // Resource Video
    Route::resource('video', \App\Http\Controllers\Admin\VideoController::class);

    // Route tambahan untuk publish/unpublish video
    Route::patch('video/{id}/publish', [\App\Http\Controllers\Admin\VideoController::class, 'publish'])
        ->name('video.publish');
});

// CONTENT 
// Berita
Route::get('/berita/{id}', [\App\Http\Controllers\Admin\BeritaController::class, 'show'])->name('berita.show');

// Artikel
Route::get('/artikel/{id}', [\App\Http\Controllers\Admin\ArtikelController::class, 'show'])->name('artikel.show');



Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('penghargaan', App\Http\Controllers\Admin\PenghargaanController::class);
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('visi-misi', [VisiMisiController::class, 'index'])->name('visi_misi.index');

    // Visi
    Route::controller(VisiMisiController::class)->group(function () {
        Route::get('visi/create', 'createVisi')->name('visi.create');
        Route::post('visi', 'storeVisi')->name('visi.store');
        Route::get('visi/{id}/edit', 'editVisi')->name('visi.edit');
        Route::put('visi/{id}', 'updateVisi')->name('visi.update');
        Route::delete('visi/{id}', 'destroyVisi')->name('visi.destroy');
    });

    // Misi
    Route::controller(VisiMisiController::class)->group(function () {
        Route::get('misi/create', 'createMisi')->name('misi.create');
        Route::post('misi', 'storeMisi')->name('misi.store');
        Route::get('misi/{id}/edit', 'editMisi')->name('misi.edit');
        Route::put('misi/{id}', 'updateMisi')->name('misi.update');
        Route::delete('misi/{id}', 'destroyMisi')->name('misi.destroy');
    });
});


Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('jenis_layanan', \App\Http\Controllers\Admin\JenisLayananController::class);
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('sop', \App\Http\Controllers\Admin\SopController::class);
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('regulasi', \App\Http\Controllers\Admin\RegulasiController::class);
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('asn_teladan', \App\Http\Controllers\Admin\AsnTeladanController::class);
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('struktur', \App\Http\Controllers\Admin\StrukturOrganisasiController::class);
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('maklumat', \App\Http\Controllers\Admin\MaklumatController::class);
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('peta_investasi', \App\Http\Controllers\Admin\PetaInvestasiController::class);
});

 

/* INFORMASI USER */
Route::get('/pengumuman', [PengumumanController::class, 'userIndex'])->name('pengumuman.index');
Route::get('/artikel', [ArtikelController::class, 'userIndex'])->name('artikel.index');
Route::get('/berita', [BeritaController::class, 'userIndex'])->name('berita.index');
Route::get('/agenda', [AgendaController::class, 'userIndex'])->name('agenda.index');
Route::get('/galeri', [\App\Http\Controllers\Admin\GaleriController::class, 'userIndex'])->name('galeri');

Route::get('/', function () {
    $video = Video::where('is_published', true)
                  ->orderBy('created_at', 'desc') // atau sesuai kebutuhan
                  ->get();
    $pengumuman = Pengumuman::where('is_published', true)
    ->orderBy('tanggal', 'desc')
    ->take(5)
    ->get();

    $agenda = Agenda::where('is_published', true)
        ->orderBy('tanggal', 'desc')
        ->take(5)
        ->get();
    $berita = Berita::where('is_published', true)
        ->orderBy('tanggal', 'desc')
        ->get();

    $galeri = Galeri::where('is_published', true)
                    ->orderBy('tanggal', 'desc')
                    ->take(4)
                    ->get();

    $galeriJs = Galeri::where('is_published', true)
                  ->orderBy('tanggal', 'desc')
                  ->get();

    $artikel = Artikel::where('is_published', true)
        ->orderBy('tanggal', 'desc')
        ->get();

        // Hanya yang di-set sebagai popup *dan* sudah dipublish
    $popupPengumuman = Pengumuman::where('is_popup', true)
        ->orderBy('tanggal', 'desc')
        ->take(5)
        ->get();

    return view('user.index', compact('video', 'pengumuman','popupPengumuman', 'agenda', 'berita', 'galeri', 'artikel', 'galeriJs'));
});



/* SEJARAH */
Route::get('/sejarah', function () {
    return view('user.profil.sejarah');
})->name('sejarah');

/* PROFIL */
Route::get('/profil', function () {
    $profil = Profil::all();
    return view('user.profil.profil', compact('profil'));
})->name('profil');

Route::get('/visimisi', function () {
    $visi = Visi::all();
    $misi = Misi::all();
    return view('user.profil.visimisi', compact('visi', 'misi'));
})->name('visimisi');

Route::get('/tupoksi', function () {
    $tupoksi = Tupoksi::all();
    return view('user.profil.tupoksi', compact('tupoksi'));
})->name('tupoksi');

Route::get('/struktur', [StrukturOrganisasiController::class, 'userStruktur'])->name('struktur');

Route::get('/maklumat', function () {
    $maklumat = Maklumat::all();
    return view('user.profil.maklumat', compact('maklumat'));
})->name('maklumat');


/* PERIZINAN */
Route::get('/jenislayanan', function () {
    $layanan = JenisLayanan::all();
    return view('user.perizinan.jenislayanan', compact('layanan'));
})->name('jenislayanan');

Route::get('/dashboardperizinan', function () {
    return view('user.perizinan.dashboardperizinan');
})->name('dashboardperizinan');

Route::get('/sop', [SopController::class, 'userIndex'])->name('sop');

Route::get('/regulasi', [RegulasiController::class, 'userIndex'])->name('regulasi');

// route untuk user
Route::get('/penghargaan', [PenghargaanController::class, 'userIndex'])
     ->name('penghargaan');

Route::get('/asnteladan', [AsnTeladanController::class, 'userIndex'])->name('asnteladan');

/* MEKANISME DAN SARANA */
Route::get('/mekanisme', [PengaduanController::class, 'userIndex'])->name('mekanisme');

/* INFORMASI USER */
Route::get('/video', [VideoController::class, 'index'])->name('video.index');

/* PENANAMAN MODAL */
Route::get('/sitampan', function () {
    return view('user.penmo.sitampan');
})->name('sitampan');



// Visitor tracking routes
Route::post('/visitor/record', [App\Http\Controllers\VisitorController::class, 'record'])->name('visitor.record');
Route::get('/visitor/stats', [App\Http\Controllers\VisitorController::class, 'stats'])->name('visitor.stats');


// INFORMASI USER //
Route::get('/galeri', [GaleriController::class, 'userIndex'])->name('galeri.index');
Route::get('/video', [VideoController::class, 'userIndex'])->name('video.index');

Route::prefix('admin')->name('admin.')->middleware('web')->group(function () {
    Route::get('/pengaduan', [PengaduanController::class, 'index'])->name('pengaduan.index');
});

Route::prefix('admin/pengaduan')->name('admin.pengaduan.')->group(function () {
    Route::resource('mekanisme', MekanismePengaduanController::class);
    Route::resource('sarana', SaranaPengaduanController::class);
    Route::resource('jangka', JangkaPengaduanController::class);
});