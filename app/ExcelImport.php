<?php
namespace App;

use Maatwebsite\Excel\Concerns\ToCollection;

class ExcelImport implements ToCollection
{
    public function collection($rows)
    {
        // Return the rows as a collection
        return collect($rows);
    }
}
