<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Language;
use App\Models\Word;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ==========================================
        // 1. DATA MASTER VOCABULARY (MULTI-KATEGORI)
        // ==========================================
        $dictionaryData = [
            'Tolaki' => [
                'region' => 'Konawe, Konawe Selatan, Kendari, Kolaka, Konawe Utara',
                'words' => [
                    // --- ANGKA ---
                    ['word' => 'Oaso', 'meaning' => 'Satu', 'example' => 'Oaso oha (Satu rumah)'],
                    ['word' => 'Oruo', 'meaning' => 'Dua', 'example' => 'Oruo manu (Dua ayam)'],
                    ['word' => 'Otolu', 'meaning' => 'Tiga', 'example' => null],
                    ['word' => 'Ombaa', 'meaning' => 'Empat', 'example' => null],
                    ['word' => 'Olimo', 'meaning' => 'Lima', 'example' => null],
                    ['word' => 'Oono', 'meaning' => 'Enam', 'example' => null],
                    ['word' => 'Opitu', 'meaning' => 'Tujuh', 'example' => null],
                    ['word' => 'Ohalu', 'meaning' => 'Delapan', 'example' => null],
                    ['word' => 'Osio', 'meaning' => 'Sembilan', 'example' => null],
                    ['word' => 'Osapulo', 'meaning' => 'Sepuluh', 'example' => null],
                    
                    // --- KELUARGA ---
                    ['word' => 'Ina', 'meaning' => 'Ibu', 'example' => 'Ina laku i daoa (Ibu pergi ke pasar)'],
                    ['word' => 'Ama', 'meaning' => 'Bapak / Ayah', 'example' => 'Ama meembaja (Bapak sedang bekerja)'],
                    ['word' => 'Anakia', 'meaning' => 'Anak / Bangsawan', 'example' => null],
                    ['word' => 'Pubu', 'meaning' => 'Nenek / Kakek', 'example' => null],
                    ['word' => 'Tuama', 'meaning' => 'Laki-laki', 'example' => null],
                    ['word' => 'Wewine', 'meaning' => 'Perempuan', 'example' => null],

                    // --- KATA KERJA ---
                    ['word' => 'Maa', 'meaning' => 'Makan', 'example' => 'Maa kinaa (Makan nasi)'],
                    ['word' => 'Ninu', 'meaning' => 'Minum', 'example' => 'Ninu iwoi (Minum air)'],
                    ['word' => 'Laku', 'meaning' => 'Pergi', 'example' => 'Aaku laku (Saya pergi)'],
                    ['word' => 'Tudo', 'meaning' => 'Duduk', 'example' => null],
                    ['word' => 'Tore', 'meaning' => 'Berdiri', 'example' => null],
                    ['word' => 'Mombasa', 'meaning' => 'Membaca', 'example' => null],
                    ['word' => 'Meia', 'meaning' => 'Memancing', 'example' => 'Laku meia (Pergi memancing)'],

                    // --- BENDA & ALAM ---
                    ['word' => 'Oha', 'meaning' => 'Rumah', 'example' => 'Oha meohai (Rumah bagus)'],
                    ['word' => 'Meda', 'meaning' => 'Meja', 'example' => null],
                    ['word' => 'Iwoi', 'meaning' => 'Air', 'example' => null],
                    ['word' => 'Api', 'meaning' => 'Api', 'example' => null],
                    ['word' => 'Angi', 'meaning' => 'Angin', 'example' => null],
                    ['word' => 'Wuta', 'meaning' => 'Tanah', 'example' => null],
                    ['word' => 'Kinaa', 'meaning' => 'Nasi', 'example' => null],

                    // --- KATA SIFAT & LAINNYA ---
                    ['word' => 'Meohai', 'meaning' => 'Bagus / Cantik', 'example' => 'Meohai ano oha'],
                    ['word' => 'Mbukudu', 'meaning' => 'Kecil', 'example' => null],
                    ['word' => 'Mombaka', 'meaning' => 'Besar', 'example' => null],
                    ['word' => 'Tee', 'meaning' => 'Tidak', 'example' => 'Tee aaku mbaro (Saya tidak tahu)'],
                    ['word' => 'Io', 'meaning' => 'Iya', 'example' => null],
                    ['word' => 'Inae', 'meaning' => 'Siapa', 'example' => 'Inae aremu? (Siapa namamu?)'],
                ]
            ],
            'Muna' => [
                'region' => 'Pulau Muna, Muna Barat, Buton Tengah',
                'words' => [
                     // --- ANGKA ---
                    ['word' => 'Ise', 'meaning' => 'Satu', 'example' => null],
                    ['word' => 'Dua', 'meaning' => 'Dua', 'example' => null],
                    ['word' => 'Tolu', 'meaning' => 'Tiga', 'example' => null],
                    ['word' => 'Paa', 'meaning' => 'Empat', 'example' => null],
                    ['word' => 'Lima', 'meaning' => 'Lima', 'example' => null],
                    ['word' => 'Noo', 'meaning' => 'Enam', 'example' => null],
                    ['word' => 'Pitu', 'meaning' => 'Tujuh', 'example' => null],
                    ['word' => 'Halu', 'meaning' => 'Delapan', 'example' => null],
                    ['word' => 'Sio', 'meaning' => 'Sembilan', 'example' => null],
                    ['word' => 'Ofulu', 'meaning' => 'Sepuluh', 'example' => null],

                    // --- KELUARGA & ORANG ---
                    ['word' => 'Ina', 'meaning' => 'Ibu', 'example' => null],
                    ['word' => 'Ama', 'meaning' => 'Ayah', 'example' => null],
                    ['word' => 'Inodi', 'meaning' => 'Saya', 'example' => 'Inodi a fuma (Saya makan)'],
                    ['word' => 'Ihintu', 'meaning' => 'Kamu', 'example' => null],
                    ['word' => 'Ana', 'meaning' => 'Anak', 'example' => null],
                    
                    // --- KATA KERJA ---
                    ['word' => 'Fuma', 'meaning' => 'Makan', 'example' => 'Fuma ghule (Makan jagung/ubi)'],
                    ['word' => 'Horu', 'meaning' => 'Minum', 'example' => null],
                    ['word' => 'Kala', 'meaning' => 'Pergi', 'example' => 'A kala i daoa'],
                    ['word' => 'Mai', 'meaning' => 'Datang', 'example' => 'Mai ne ini (Datang kesini)'],
                    ['word' => 'Gaa', 'meaning' => 'Menikah', 'example' => null],
                    ['word' => 'Pogau', 'meaning' => 'Bicara', 'example' => null],

                    // --- BENDA & ALAM ---
                    ['word' => 'Lambu', 'meaning' => 'Rumah', 'example' => 'Lambuku (Rumahku)'],
                    ['word' => 'Wite', 'meaning' => 'Tanah', 'example' => null],
                    ['word' => 'Owe', 'meaning' => 'Air', 'example' => null],
                    ['word' => 'Ghule', 'meaning' => 'Ubi / Makanan', 'example' => null],
                    ['word' => 'Kenta', 'meaning' => 'Ikan', 'example' => null],
                    ['word' => 'Manu', 'meaning' => 'Ayam', 'example' => null],
                ]
            ],
            'Wolio' => [
                'region' => 'Bau-Bau & Buton',
                'words' => [
                    // --- ANGKA ---
                    ['word' => 'Saangu', 'meaning' => 'Satu', 'example' => null],
                    ['word' => 'Rua', 'meaning' => 'Dua', 'example' => null],
                    ['word' => 'Talu', 'meaning' => 'Tiga', 'example' => null],
                    ['word' => 'Apa', 'meaning' => 'Empat', 'example' => null],
                    ['word' => 'Lima', 'meaning' => 'Lima', 'example' => null],

                    // --- UMUM ---
                    ['word' => 'Banua', 'meaning' => 'Rumah / Kampung', 'example' => 'Banua Wolio'],
                    ['word' => 'Kenta', 'meaning' => 'Ikan', 'example' => null],
                    ['word' => 'Ogena', 'meaning' => 'Besar', 'example' => 'Ogena yinca (Sangat besar)'],
                    ['word' => 'Kiki', 'meaning' => 'Kecil', 'example' => null],
                    ['word' => 'Boli', 'meaning' => 'Jangan', 'example' => 'Boli yinca (Jangan begitu)'],
                    ['word' => 'Tabea', 'meaning' => 'Permisi / Salam', 'example' => 'Tabea, isau yinca?'],
                    ['word' => 'Lelema', 'meaning' => 'Pagi', 'example' => 'Tabea lelema (Selamat pagi)'],
                    ['word' => 'Yau', 'meaning' => 'Saya', 'example' => null],
                    ['word' => 'Iko', 'meaning' => 'Kamu', 'example' => null],
                    ['word' => 'Incana', 'meaning' => 'Dia', 'example' => null],
                    ['word' => 'Penenamo', 'meaning' => 'Bagaimana', 'example' => 'Penenamo kareba? (Apa kabar?)'],
                ]
            ],
            'Moronene' => [
                'region' => 'Bombana, Kabaena',
                'words' => [
                    ['word' => 'Dahani', 'meaning' => 'Tahu / Mengerti', 'example' => 'Ku dahani (Saya tahu)'],
                    ['word' => 'Sikola', 'meaning' => 'Sekolah', 'example' => null],
                    ['word' => 'Pia', 'meaning' => 'Berapa', 'example' => 'Pia hargana?'],
                    ['word' => 'Moico', 'meaning' => 'Baik / Bagus', 'example' => 'Moico kareba (Kabar baik)'],
                    ['word' => 'Ina', 'meaning' => 'Ibu', 'example' => null],
                    ['word' => 'Ama', 'meaning' => 'Bapak', 'example' => null],
                    ['word' => 'Mepene', 'meaning' => 'Naik', 'example' => 'Mepene i buete (Naik ke gunung)'],
                    ['word' => 'Ole', 'meaning' => 'Matahari', 'example' => null],
                ]
            ],
            'Wakatobi' => [
                'region' => 'Wangi-wangi, Kaledupa, Tomia, Binongko',
                'words' => [
                    ['word' => 'Heko', 'meaning' => 'Pergi', 'example' => 'Ku heko i daoa'],
                    ['word' => 'Manga', 'meaning' => 'Makan', 'example' => null],
                    ['word' => 'Uwe', 'meaning' => 'Air', 'example' => null],
                    ['word' => 'Ika', 'meaning' => 'Ikan', 'example' => null],
                    ['word' => 'Mai', 'meaning' => 'Mari / Ayo', 'example' => 'Mai moton du'],
                    ['word' => 'Baju', 'meaning' => 'Baju', 'example' => null],
                    ['word' => 'Sampu', 'meaning' => 'Turun', 'example' => null],
                    ['word' => 'Te', 'meaning' => 'Tidak', 'example' => null],
                ]
            ],
             'Cia-Cia' => [
                'region' => 'Buton Selatan (Lapandewa, Sampolawa)',
                'words' => [
                    ['word' => 'Penga', 'meaning' => 'Makan', 'example' => 'Penga ika (Makan ikan)'],
                    ['word' => 'Tado', 'meaning' => 'Duduk', 'example' => null],
                    ['word' => 'Hundowa', 'meaning' => 'Berhenti', 'example' => null],
                    ['word' => 'Laro', 'meaning' => 'Datang', 'example' => null],
                    ['word' => 'Minde', 'meaning' => 'Mau / Ingin', 'example' => null],
                    ['word' => 'Ana', 'meaning' => 'Anak', 'example' => null],
                    ['word' => 'Umane', 'meaning' => 'Laki-laki', 'example' => null],
                    ['word' => 'Bawine', 'meaning' => 'Perempuan', 'example' => null],
                ]
            ],
            'Kulisusu' => [
                'region' => 'Buton Utara',
                'words' => [
                    ['word' => 'Bae', 'meaning' => 'Besar', 'example' => null],
                    ['word' => 'Cucu', 'meaning' => 'Kecil', 'example' => null],
                    ['word' => 'Mami', 'meaning' => 'Manis', 'example' => null],
                    ['word' => 'Manga', 'meaning' => 'Makan', 'example' => null],
                    ['word' => 'Inu', 'meaning' => 'Minum', 'example' => null],
                ]
            ]
        ];

        // ==========================================
        // 2. EKSEKUSI DATA (OTOMATIS)
        // ==========================================
        foreach ($dictionaryData as $langName => $data) {
            // Buat Bahasa
            $language = Language::firstOrCreate(
                ['name' => $langName],
                ['region' => $data['region']]
            );

            // Masukkan Kata
            foreach ($data['words'] as $vocab) {
                Word::firstOrCreate(
                    [
                        'language_id' => $language->id,
                        'word' => $vocab['word']
                    ],
                    [
                        'meaning' => $vocab['meaning'],
                        'example_sentence' => $vocab['example'] ?? null,
                    ]
                );
            }
        }

        // ==========================================
        // 3. BUAT AKUN ADMIN
        // ==========================================
        User::firstOrCreate(
            ['email' => 'admin@balaibahasa.id'],
            [
                'name' => 'Admin Balai Bahasa',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );
    }
}