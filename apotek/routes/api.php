<?php

use App\Http\Controllers\DetailPembelianController;
use App\Http\Controllers\DetailPenjualanController;
use App\Http\Controllers\DistributorController;
use App\Http\Controllers\KasirController;
use App\Http\Controllers\LogStokController;
use App\Http\Controllers\ObatController;
use App\Http\Controllers\PasienController;
use App\Http\Controllers\PembelianController;
use App\Http\Controllers\PenjualanController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::apiResource('detail_pembelian', DetailPembelianController::class);
Route::apiResource('detail_penjualan', DetailPenjualanController::class);
Route::apiResource('distributor', DistributorController::class);
Route::apiResource('kasir', KasirController::class);
Route::apiResource('log_stok', LogStokController::class);
Route::apiResource('obat', ObatController::class);
Route::apiResource('pasien', PasienController::class);
Route::apiResource('pembelian', PembelianController::class);
Route::apiResource('penjualan', PenjualanController::class);