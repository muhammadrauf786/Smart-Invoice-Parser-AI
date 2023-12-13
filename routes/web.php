<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InvoiceController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [InvoiceController::class, 'index'])->name('invoices.index');
Route::post('/upload', [InvoiceController::class, 'store'])->name('invoices.store');
