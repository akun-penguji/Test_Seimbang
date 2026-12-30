<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class IsbDataExport implements FromArray, WithHeadings
{
    protected $data;
    protected $keys = [];

    public function __construct(array $data)
    {
        $this->data = $data;

        // Kumpulkan semua keys unik dari seluruh baris data
        $keys = [];
        foreach ($data as $row) {
            if (is_array($row)) {
                foreach ($row as $k => $v) {
                    $keys[$k] = true;
                }
            }
        }
        $this->keys = array_keys($keys);
    }

    public function array(): array
    {
        return array_map(function ($row) {
            $flatRow = [];
            // Looping berdasarkan $this->keys agar urutan kolom selalu sama dan tidak bergeser
            foreach ($this->keys as $key) {
                $value = $row[$key] ?? null;

                if (is_array($value) || is_object($value)) {
                    // Flatten array/object dan gunakan separator |
                    $str = collect($value)->flatten()->implode(' | ');
                    $flatRow[] = str_replace(["\r", "\n"], " ", $str);
                } else {
                    $str = (string) $value;
                    $flatRow[] = str_replace(["\r", "\n"], " ", $str);
                }
            }
            return $flatRow;
        }, $this->data);
    }

    public function headings(): array
    {
        return $this->keys;
    }
}
