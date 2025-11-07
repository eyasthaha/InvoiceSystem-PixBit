<?php

use App\Http\Controllers\InvoiceController;
use Illuminate\Support\Facades\Route;


Route::get('/generate-pdf', [InvoiceController::class, 'generatePdf']);
Route::get('/send-mail', [InvoiceController::class, 'mailInvoice']);