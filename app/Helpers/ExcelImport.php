<?php
namespace App\Helpers;

use Maatwebsite\Excel\Concerns\ToCollection;

class ExcelImport implements ToCollection
{
    public function collection($rows)
    {
        return collect($rows);
    }
}
