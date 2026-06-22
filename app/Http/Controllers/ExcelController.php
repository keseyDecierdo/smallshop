<?php

namespace App\Http\Controllers;

use App\Exports\UserExport;
use App\Imports\UserImport;
use App\Models\User;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Excel as ExcelWriter;
use Maatwebsite\Excel\Facades\Excel;

class ExcelController extends Controller
{
    public function index()
    {
        $users = User::query()->latest()->get();

        return view('users.index', compact('users'));
    }

    public function import(Request $request)
    {
        $validated = $request->validate([
            'file' => ['required', 'file', 'mimes:xlsx,xls,csv'],
        ]);

        Excel::import(new UserImport, $validated['file']);

        return back()->with('success', 'Users imported successfully.');
    }

    public function exportCsv()
    {
        return Excel::download(new UserExport, 'users.csv', ExcelWriter::CSV);
    }

    public function exportXlsx()
    {
        return Excel::download(new UserExport, 'users.xlsx', ExcelWriter::XLSX);
    }
}