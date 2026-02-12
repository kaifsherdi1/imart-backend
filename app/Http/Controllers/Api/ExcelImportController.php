<?php

namespace App\Http\Controllers\Api;

use App\Imports\ProductImport;
use App\Imports\CategoryImport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ExcelImportController extends BaseController
{
  public function importProducts(Request $request)
  {
    $request->validate(['file' => 'required|mimes:xlsx,xls,csv']);
    Excel::import(new ProductImport, $request->file('file'));
    return $this->successResponse(null, 'Products imported successfully');
  }

  public function importCategories(Request $request)
  {
    $request->validate(['file' => 'required|mimes:xlsx,xls,csv']);
    Excel::import(new CategoryImport, $request->file('file'));
    return $this->successResponse(null, 'Categories imported successfully');
  }
}
