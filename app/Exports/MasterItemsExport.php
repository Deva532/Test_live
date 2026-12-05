<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class MasterItemsExport implements FromCollection, WithHeadings
{
    public function __construct(private $query)
    {
    }

    public function headings(): array
    {
        return ['No', 'Kategori', 'Nama Item', 'Supplier', 'Harga', 'Laba', 'Harga Jual'];
    }

    public function collection()
    {
        // supplier is a plain column on master_items, so only kategoris needs eager loading
        return $this->query->with('kategoris')->orderBy('id')->get()->values()->map(fn ($item, $i) => [
            $i + 1,
            $item->kategoris->pluck('nama')->implode(', '),
            $item->nama,
            $item->supplier,
            $item->harga_beli,
            $item->laba,
            round($item->harga_beli + $item->harga_beli * $item->laba / 100), // same formula as the list page
        ]);
    }
}
