<?php

namespace App\Imports;

use Maatwebsite\Excel\Concerns\ToArray;

class SheetImport implements ToArray
{
    /**
     * @param array $array
     * @return array
     */
    public function array(array $array): array
    {
        return $array;
    }
}

