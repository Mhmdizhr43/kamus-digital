<?php

namespace App\Imports;

use App\Models\Word;
use App\Models\Language;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class WordsImport implements ToModel, WithHeadingRow
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        // Lewati baris jika data kosong
        if (!isset($row['bahasa']) || !isset($row['kata_daerah'])) {
            return null;
        }

        // 1. Cari Bahasa (Kalau tidak ada, otomatis buat baru)
        // Excel kolom: 'bahasa'
        $language = Language::firstOrCreate(
            ['name' => trim($row['bahasa'])], 
            ['region' => 'Wilayah Sulawesi Tenggara'] // Default region
        );

        // 2. Simpan Kata
        return new Word([
            'language_id'      => $language->id,
            'word'             => $row['kata_daerah'],    // Header Excel: kata_daerah
            'meaning'          => $row['arti_indonesia'], // Header Excel: arti_indonesia
            'example_sentence' => $row['contoh_kalimat'] ?? null, // Header Excel: contoh_kalimat
        ]);
    }
}