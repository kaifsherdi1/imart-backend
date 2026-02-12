<?php

namespace App\Imports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\ToModel;

use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Str;

class ProductImport implements ToModel, WithHeadingRow
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        return new Product([
            'category_id' => $row['category_id'],
            'brand_id' => $row['brand_id'],
            'name' => $row['name'],
            'slug' => $row['slug'] ?? Str::slug($row['name']),
            'sku' => $row['sku'],
            'price' => $row['price'],
            'stock_quantity' => $row['stock'] ?? $row['stock_quantity'] ?? 0,
            'status' => $row['status'] ?? 'published',
            'type' => $row['type'] ?? 'simple',
        ]);
    }
}
