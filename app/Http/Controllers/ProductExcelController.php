<?php

namespace App\Http\Controllers;

use App\Exports\ProductExport;
use App\Exports\ProductTemplateExport;
use App\Imports\ProductImport;
use App\Models\Product;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Excel as ExcelWriter;
use Maatwebsite\Excel\Facades\Excel;

class ProductExcelController extends Controller
{
    public function index()
    {
        $products = Product::query()->latest()->get();

        return view('products.index', compact('products'));
    }

    public function import(Request $request)
    {
        $validated = $request->validate([
            'file' => ['required', 'file', 'mimes:xlsx,xls,csv'],
        ]);

        $import = new ProductImport;

        Excel::import($import, $validated['file']);

        return back()->with('success', 'Products imported successfully. Duplicate SKU rows are updated instead of duplicated.');
    }

    public function exportCsv()
    {
        return Excel::download(new ProductExport, 'products.csv', ExcelWriter::CSV);
    }

    public function exportXlsx()
    {
        return Excel::download(new ProductExport, 'products.xlsx', ExcelWriter::XLSX);
    }

    public function template()
    {
        return Excel::download(new ProductTemplateExport, 'product-template.xlsx', ExcelWriter::XLSX);
    }
}