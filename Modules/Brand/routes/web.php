<?php

use Illuminate\Support\Facades\Route;
use Modules\Brand\app\Http\Controllers\BrandController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::group(['middleware' => ['auth:admin', 'translation'], 'prefix' => 'admin', 'as' => 'admin.'], function () {
    Route::put('brand/status-update/{id}', [BrandController::class, 'statusUpdate'])->name('brand.status-update');
    Route::put('brand/section-text', [BrandController::class, 'updateSectionText'])->name('brand.section-text.update');
    Route::resource('brand', BrandController::class)->names('brand');

    Route::get('certificates', [BrandController::class, 'certificatesIndex'])->name('certificates.index');
    Route::put('certificates/section-text', [BrandController::class, 'updateCertificateSectionText'])->name('certificates.section-text.update');
    Route::get('certificates/create', [BrandController::class, 'createCertificate'])->name('certificates.create');
    Route::post('certificates', [BrandController::class, 'storeCertificate'])->name('certificates.store');
    Route::get('certificates/{id}/edit', [BrandController::class, 'editCertificate'])->name('certificates.edit');
    Route::put('certificates/{id}', [BrandController::class, 'updateCertificate'])->name('certificates.update');
    Route::delete('certificates/{id}', [BrandController::class, 'destroyCertificate'])->name('certificates.destroy');
    Route::put('certificates/status-update/{id}', [BrandController::class, 'certificateStatusUpdate'])->name('certificates.status-update');
});
