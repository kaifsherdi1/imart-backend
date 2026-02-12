<?php

namespace App\Http\Controllers\Api;

use App\Exports\ProductExport;
use App\Exports\CategoryExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;

class ExcelExportController extends BaseController
{
  public function exportProducts()
  {
    return Excel::download(new ProductExport, 'products.xlsx');
  }

  public function exportCategories()
  {
    return Excel::download(new CategoryExport, 'categories.xlsx');
  }
}
