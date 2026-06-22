<?php

use App\Http\Controllers\ProductExcelController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('products.index');
});

Route::get('/products', [ProductExcelController::class, 'index'])
    ->name('products.index');

Route::post('/products/import', [ProductExcelController::class, 'import'])
    ->name('products.import');

Route::get('/products/export/csv', [ProductExcelController::class, 'exportCsv'])
    ->name('products.export.csv');

Route::get('/products/export/xlsx', [ProductExcelController::class, 'exportXlsx'])
    ->name('products.export.xlsx');

Route::get('/products/template', [ProductExcelController::class, 'template'])
    ->name('products.template');
