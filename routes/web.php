
<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\LoginController;
use App\Http\Controllers\MasterController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SatuanController;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\MarginPenjualanController;
use App\Http\Controllers\OperasionalController;

/*
|--------------------------------------------------------------------------
| LOGIN DAN LOGOUT
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    Route::get('/login', [LoginController::class, 'showLoginForm'])
        ->name('login');

    Route::post('/login', [LoginController::class, 'login'])
        ->name('login.process');

});

/*
|--------------------------------------------------------------------------
| HALAMAN YANG WAJIB LOGIN
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    // LOGOUT
    Route::post('/logout', [LoginController::class, 'logout'])
        ->name('logout');

    // DASHBOARD
    Route::view('/', 'dashboard')
        ->name('dashboard');

    // HOME / MASTER HUB
    Route::view('/master', 'master.hub')
        ->middleware('role:kasir,super admin')
        ->name('master.hub');


    /*
    |--------------------------------------------------------------------------
    | MASTER BARANG
    |--------------------------------------------------------------------------
    */

    Route::get('/master/barang', [BarangController::class, 'index'])
        ->middleware('role:kasir,super admin')
        ->name('barang.index');

    Route::middleware('role:super admin')->group(function () {

        Route::resource('master/barang', BarangController::class)
            ->except(['show', 'index'])
            ->parameters([
                'barang' => 'idbarang'
            ])
            ->names([
                'create' => 'barang.create',
                'store' => 'barang.store',
                'edit' => 'barang.edit',
                'update' => 'barang.update',
                'destroy' => 'barang.destroy',
            ]);

    });


    /*
    |--------------------------------------------------------------------------
    | MASTER SATUAN
    |--------------------------------------------------------------------------
    */

    Route::get('/master/satuan', [SatuanController::class, 'index'])
        ->middleware('role:kasir,super admin')
        ->name('satuan.index');

    Route::middleware('role:super admin')->group(function () {

        Route::resource('master/satuan', SatuanController::class)
            ->except(['show', 'index'])
            ->parameters([
                'satuan' => 'idsatuan'
            ])
            ->names([
                'create' => 'satuan.create',
                'store' => 'satuan.store',
                'edit' => 'satuan.edit',
                'update' => 'satuan.update',
                'destroy' => 'satuan.destroy',
            ]);

    });


    /*
    |--------------------------------------------------------------------------
    | MASTER VENDOR
    |--------------------------------------------------------------------------
    */

    Route::get('/master/vendor', [VendorController::class, 'index'])
        ->middleware('role:kasir,super admin')
        ->name('vendor.index');

    Route::middleware('role:super admin')->group(function () {

        Route::resource('master/vendor', VendorController::class)
            ->except(['show', 'index'])
            ->parameters([
                'vendor' => 'idvendor'
            ])
            ->names([
                'create' => 'vendor.create',
                'store' => 'vendor.store',
                'edit' => 'vendor.edit',
                'update' => 'vendor.update',
                'destroy' => 'vendor.destroy',
            ]);

    });


    /*
    |--------------------------------------------------------------------------
    | MASTER ROLE, USER, DAN MARGIN
    |--------------------------------------------------------------------------
    */

    // ==========================================
    // READ: SUPER ADMIN DAN KASIR
    // ==========================================

    Route::middleware('role:kasir,super admin')->group(function () {

        Route::get('/master/role', [
            RoleController::class, 'index'
        ])->name('role.index');

        Route::get('/master/user', [
            UserController::class, 'index'
        ])->name('user.index');

        Route::get('/master/margin', [
            MarginPenjualanController::class, 'index'
        ])->name('margin.index');

    });


    // ==========================================
    // CREATE, UPDATE, DELETE: SUPER ADMIN
    // ==========================================

    Route::middleware('role:super admin')->group(function () {

        // MASTER ROLE
        Route::resource('master/role', RoleController::class)
            ->except(['show', 'index'])
            ->parameters([
                'role' => 'idrole'
            ])
            ->names([
                'create' => 'role.create',
                'store' => 'role.store',
                'edit' => 'role.edit',
                'update' => 'role.update',
                'destroy' => 'role.destroy',
            ]);

        // MASTER USER
        Route::resource('master/user', UserController::class)
            ->except(['show', 'index'])
            ->parameters([
                'user' => 'iduser'
            ])
            ->names([
                'create' => 'user.create',
                'store' => 'user.store',
                'edit' => 'user.edit',
                'update' => 'user.update',
                'destroy' => 'user.destroy',
            ]);

        // MASTER MARGIN PENJUALAN
        Route::resource(
            'master/margin',
            MarginPenjualanController::class
        )
            ->except(['show', 'index'])
            ->parameters([
                'margin' => 'idmargin_penjualan'
            ])
            ->names([
                'create' => 'margin.create',
                'store' => 'margin.store',
                'edit' => 'margin.edit',
                'update' => 'margin.update',
                'destroy' => 'margin.destroy',
            ]);

        // VIEW MASTER LAINNYA
        Route::get('/master/{master}', [
            MasterController::class, 'index'
        ])
            ->where('master', 'role|user|satuan|vendor|margin')
            ->name('master.index');

    });


    /*
    |--------------------------------------------------------------------------
    | OPERASIONAL LAMA
    |--------------------------------------------------------------------------
    */

    // HALAMAN OPERASIONAL
    Route::get('/operasional', [OperasionalController::class, 'index'])
        ->middleware('role:kasir,super admin')
        ->name('operasional.index');

    // MEMBUAT TRANSAKSI PENJUALAN
    Route::post(
        '/operasional/penjualan/baru',
        [OperasionalController::class, 'buatPenjualan']
    )
        ->middleware('role:kasir,super admin')
        ->name('operasional.penjualan.baru');

    // MENAMBAHKAN ITEM PENJUALAN
    Route::post(
        '/operasional/penjualan/item',
        [OperasionalController::class, 'tambahItemPenjualan']
    )
        ->middleware('role:kasir,super admin')
        ->name('operasional.penjualan.item');

    // MENYELESAIKAN PENJUALAN
    Route::post(
        '/operasional/penjualan/{idpenjualan}/selesai',
        [OperasionalController::class, 'selesaikanPenjualan']
    )
        ->middleware('role:kasir,super admin')
        ->name('operasional.penjualan.selesai');


    // ==========================================
    // PENGADAAN DAN PENERIMAAN
    // ==========================================

    Route::middleware('role:super admin')->group(function () {

        // HALAMAN PENGADAAN
        Route::get(
            '/pengadaan',
            [OperasionalController::class, 'pengadaan']
        )->name('pengadaan.index');

        // MEMBUAT TRANSAKSI PENGADAAN
        Route::post(
            '/operasional/pengadaan/baru',
            [OperasionalController::class, 'buatPengadaan']
        )->name('operasional.pengadaan.baru');

        // MENAMBAHKAN ITEM PENGADAAN
        Route::post(
            '/operasional/pengadaan/item',
            [OperasionalController::class, 'tambahItemPengadaan']
        )->name('operasional.pengadaan.item');

        // HALAMAN PENERIMAAN
        Route::get(
            '/penerimaan',
            [OperasionalController::class, 'penerimaan']
        )->name('penerimaan.index');

        // SELESAIKAN PENGADAAN
        Route::post(
            '/penerimaan/{idpengadaan}/selesai',
            [OperasionalController::class, 'selesaikanPengadaan']
        )->name('penerimaan.selesai');

        // BATALKAN PENGADAAN
        Route::post(
            '/penerimaan/{idpengadaan}/batal',
            [OperasionalController::class, 'batalkanPengadaan']
        )->name('penerimaan.batal');

    });

    /*
    |--------------------------------------------------------------------------
    | KASIR PENJUALAN BARU
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:kasir,super admin')->group(function () {

        // HALAMAN KASIR
        Route::get(
            '/kasir',
            [OperasionalController::class, 'kasir']
        )->name('kasir.index');

        // BUAT TRANSAKSI BARU
        Route::post(
            '/kasir/buat',
            [OperasionalController::class, 'buatPenjualanKasir']
        )->name('kasir.buat');

        // TOMBOL PLUS DAN MINUS
        Route::post(
            '/kasir/ubah-item',
            [OperasionalController::class, 'ubahItemKasir']
        )->name('kasir.ubah');

        // CHECKOUT
        Route::post(
            '/kasir/checkout/{idpenjualan}',
            [OperasionalController::class, 'checkoutKasir']
        )->name('kasir.checkout');

    });


// RETUR BARANG
Route::get('/retur-barang', [
    OperasionalController::class,
    'returBarang'
])->name('retur.index');
Route::get('/retur-barang', [
    OperasionalController::class,
    'returBarang'
])
->middleware('role:super admin')
->name('retur.index');

//stok
Route::get('/stok-barang', [
    OperasionalController::class,
    'stokBarang'
])
->middleware('role:kasir,super admin')
->name('stok.index');


});
