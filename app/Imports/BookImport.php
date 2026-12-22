<?php
namespace App\Imports;

use App\Models\Book;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class BookImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        return new Book([
            // Sesuaikan nama key dalam array dengan header di file Excel kamu
            'judul'       => $row['judul'],
            'penulis'     => $row['penulis'],
            'penerbit'    => $row['penerbit'],
            'tahun_terbit'=> $row['tahun_terbit'],
            'category_id' => $row['category_id'] ?? null,
            'stok'        => $row['stok'] ?? 0,
        ]);
    }
}