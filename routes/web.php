<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProtocolController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\FollowupController;
use App\Http\Controllers\MultimediaController;
use App\Http\Controllers\PromotionController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\AffiliationController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\PdfController;

// -------------------------------------------------------
// AUTENTICACIÓN
// -------------------------------------------------------
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// -------------------------------------------------------
// RUTA RAÍZ — accesible sin autenticación, redirige según estado
// -------------------------------------------------------
Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

// -------------------------------------------------------
// ÁREA AUTENTICADA
// -------------------------------------------------------
Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/notifications/{notification}/read', [DashboardController::class, 'markNotificationRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [DashboardController::class, 'markAllNotificationsRead'])->name('notifications.read-all');

    // -------------------------------------------------------
    // CONTACTOS
    // -------------------------------------------------------
    Route::prefix('contactos')->name('contacts.')->group(function () {
        Route::get('/', [ContactController::class, 'index'])->name('index');
        Route::get('/nuevo', [ContactController::class, 'create'])->name('create');
        Route::post('/', [ContactController::class, 'store'])->name('store');
        Route::get('/importar-texto', [ContactController::class, 'smartImport'])->name('smart-import');
        Route::post('/parsear-texto', [ContactController::class, 'parseText'])->name('parse-text');
        Route::post('/guardar-parseado', [ContactController::class, 'storeFromParsed'])->name('store-parsed');
        Route::get('/{contact}', [ContactController::class, 'show'])->name('show');
        Route::get('/{contact}/editar', [ContactController::class, 'edit'])->name('edit');
        Route::put('/{contact}', [ContactController::class, 'update'])->name('update');
        Route::delete('/{contact}', [ContactController::class, 'destroy'])->name('destroy');
    });

    // -------------------------------------------------------
    // AFILIACIONES
    // -------------------------------------------------------
    Route::prefix('afiliaciones')->name('affiliations.')->group(function () {
        Route::get('/',                          [AffiliationController::class, 'index'])->name('index');
        Route::get('/nueva',                     [AffiliationController::class, 'create'])->name('create');
        Route::post('/',                         [AffiliationController::class, 'store'])->name('store');
        Route::get('/{affiliation}',             [AffiliationController::class, 'show'])->name('show');
        Route::get('/{affiliation}/editar',      [AffiliationController::class, 'edit'])->name('edit');
        Route::put('/{affiliation}',             [AffiliationController::class, 'update'])->name('update');
        Route::delete('/{affiliation}',          [AffiliationController::class, 'destroy'])->name('destroy');
    });

    // Seguimientos
    Route::prefix('seguimientos')->name('followups.')->group(function () {
        Route::get('/',           [FollowupController::class, 'index'])->name('index');
        Route::get('/calendario', [FollowupController::class, 'calendar'])->name('calendar');
        Route::get('/eventos',    [FollowupController::class, 'calendarEvents'])->name('calendar-events');
        Route::post('/',          [FollowupController::class, 'store'])->name('store');
        Route::post('/{followup}/completar', [FollowupController::class, 'complete'])->name('complete');
        Route::delete('/{followup}', [FollowupController::class, 'destroy'])->name('destroy');
    });

    // -------------------------------------------------------
    // PRODUCTOS
    // -------------------------------------------------------
    Route::prefix('productos')->name('products.')->group(function () {
        Route::get('/', [ProductController::class, 'index'])->name('index');
        Route::get('/nuevo', [ProductController::class, 'create'])->name('create')->middleware('can:products.create');
        Route::post('/', [ProductController::class, 'store'])->name('store')->middleware('can:products.create');
        Route::get('/{product}', [ProductController::class, 'show'])->name('show');
        Route::get('/{product}/editar', [ProductController::class, 'edit'])->name('edit')->middleware('can:products.edit');
        Route::put('/{product}', [ProductController::class, 'update'])->name('update')->middleware('can:products.edit');
        Route::delete('/{product}', [ProductController::class, 'destroy'])->name('destroy')->middleware('can:products.delete');
    });

    // -------------------------------------------------------
    // PROTOCOLOS
    // -------------------------------------------------------
    Route::prefix('protocolos')->name('protocols.')->group(function () {
        Route::get('/', [ProtocolController::class, 'index'])->name('index');
        Route::get('/nuevo', [ProtocolController::class, 'create'])->name('create')->middleware('can:protocols.create');
        Route::post('/', [ProtocolController::class, 'store'])->name('store')->middleware('can:protocols.create');
        Route::get('/{protocol}', [ProtocolController::class, 'show'])->name('show');
        Route::get('/{protocol}/editar', [ProtocolController::class, 'edit'])->name('edit')->middleware('can:protocols.edit');
        Route::put('/{protocol}', [ProtocolController::class, 'update'])->name('update')->middleware('can:protocols.edit');
        Route::delete('/{protocol}', [ProtocolController::class, 'destroy'])->name('destroy')->middleware('can:protocols.delete');
        Route::post('/{protocol}/duplicar', [ProtocolController::class, 'duplicate'])->name('duplicate');
        Route::post('/asignar/{contact}', [ProtocolController::class, 'assignToContact'])->name('assign');
        Route::post('/asignacion/{contactProtocol}/estado', [ProtocolController::class, 'updateContactProtocolStatus'])->name('contact-status');
    });

    // -------------------------------------------------------
    // VENTAS
    // -------------------------------------------------------
    Route::prefix('ventas')->name('sales.')->group(function () {
        Route::get('/', [SaleController::class, 'index'])->name('index');
        Route::get('/nueva', [SaleController::class, 'create'])->name('create');
        Route::post('/', [SaleController::class, 'store'])->name('store');
        Route::get('/{sale}', [SaleController::class, 'show'])->name('show');
        Route::delete('/{sale}', [SaleController::class, 'destroy'])->name('destroy');
        Route::get('/ajax/producto-precio', [SaleController::class, 'getProductPrice'])->name('product-price');
    });

    // -------------------------------------------------------
    // MULTIMEDIA
    // -------------------------------------------------------
    Route::prefix('multimedia')->name('multimedia.')->group(function () {
        Route::get('/', [MultimediaController::class, 'index'])->name('index');
        Route::get('/nuevo', [MultimediaController::class, 'create'])->name('create');
        Route::post('/', [MultimediaController::class, 'store'])->name('store');
        Route::get('/{multimedia}', [MultimediaController::class, 'show'])->name('show');
        Route::get('/{multimedia}/editar', [MultimediaController::class, 'edit'])->name('edit');
        Route::put('/{multimedia}', [MultimediaController::class, 'update'])->name('update');
        Route::delete('/{multimedia}', [MultimediaController::class, 'destroy'])->name('destroy');
    });

    // -------------------------------------------------------
    // PROMOCIONES Y PAQUETES
    // -------------------------------------------------------
    Route::prefix('promociones')->name('promotions.')->group(function () {
        Route::get('/',                              [PromotionController::class, 'index'])->name('index');
        Route::get('/nueva',                         [PromotionController::class, 'create'])->name('create')->middleware('can:products.create');
        Route::post('/',                             [PromotionController::class, 'store'])->name('store')->middleware('can:products.create');
        Route::get('/sugerir',                       [PromotionController::class, 'suggestForContact'])->name('suggest');
        Route::get('/{promotion}',                   [PromotionController::class, 'show'])->name('show');
        Route::get('/{promotion}/editar',            [PromotionController::class, 'edit'])->name('edit')->middleware('can:products.edit');
        Route::put('/{promotion}',                   [PromotionController::class, 'update'])->name('update')->middleware('can:products.edit');
        Route::delete('/{promotion}',                [PromotionController::class, 'destroy'])->name('destroy')->middleware('can:products.delete');
    });

    // -------------------------------------------------------
    // REPORTES
    // -------------------------------------------------------
    Route::prefix('reportes')->name('reports.')->group(function () {
        Route::get('/', [ReportController::class, 'index'])->name('index');
        Route::get('/contactos', [ReportController::class, 'contacts'])->name('contacts');
        Route::get('/ventas', [ReportController::class, 'sales'])->name('sales');
        Route::get('/problemas-salud', [ReportController::class, 'healthConditions'])->name('health-conditions');
        Route::get('/alertas-agotamiento', [ReportController::class, 'depletionAlerts'])->name('depletion-alerts');
    });

    // -------------------------------------------------------
    // EXPORTACIÓN PDF
    // -------------------------------------------------------
    Route::prefix('pdf')->name('pdf.')->group(function () {
        Route::get('/venta/{sale}',               [PdfController::class, 'sale'])->name('sale');
        Route::get('/protocolo/{contactProtocol}',[PdfController::class, 'contactProtocol'])->name('protocol');
        Route::get('/contacto/{contact}',         [PdfController::class, 'contact'])->name('contact');
    });

    // -------------------------------------------------------
    // CONFIGURACIÓN (solo admin)
    // -------------------------------------------------------
    Route::prefix('configuracion')->name('settings.')->middleware('can:users.view')->group(function () {
        Route::get('/',   [SettingController::class, 'index'])->name('index');
        Route::post('/',  [SettingController::class, 'update'])->name('update');
    });

    // -------------------------------------------------------
    // USUARIOS (solo admin)
    // -------------------------------------------------------
    Route::prefix('usuarios')->name('users.')->middleware('can:users.view')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('index');
        Route::get('/nuevo', [UserController::class, 'create'])->name('create')->middleware('can:users.create');
        Route::post('/', [UserController::class, 'store'])->name('store')->middleware('can:users.create');
        Route::get('/{user}/editar', [UserController::class, 'edit'])->name('edit')->middleware('can:users.edit');
        Route::put('/{user}', [UserController::class, 'update'])->name('update')->middleware('can:users.edit');
        Route::delete('/{user}', [UserController::class, 'destroy'])->name('destroy')->middleware('can:users.delete');
    });
});
