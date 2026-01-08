<?php

namespace Database\Seeders;

use App\Models\Exam;
use App\Models\Question;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create Admin
        User::create([
            'name' => 'Administrator',
            'username' => 'admin',
            'email' => 'admin@sekolah.id',
            'password' => Hash::make('admin123'),
            'role' => 'admin'
        ]);

        // 2. Create Student
        User::create([
            'name' => 'Siswa 01',
            'username' => 'siswa01',
            'email' => 'siswa01@sekolah.id',
            'password' => Hash::make('                           '),
            'role' => 'student'
        ]);

        // 3. Create Exams

        // --- CS Exam ---
        $examCS = Exam::create([
            'title' => 'Ulangan Customer Service',
            'slug' => 'customer-service',
            'description' => 'Uji pengetahuan layanan pelanggan.',
            'type' => 'academic',
            'duration_minutes' => 10
        ]);

        $questionsCS = [
            [
                'q' => "Apa definisi Customer Service menurut anda?",
                'options' => [
                    "Melayani pelanggan yang menyampaikan keluhan",
                    "Melayani pelanggan yang menyampaikan apa pun itu informasi bagi pihak perusahaan",
                    "Melayani pelanggan yang menyampaikan informasi apa pun dan menyampaikannya kepada pihak internal perusahaan terkait",
                    "Melayani pelanggan yang ingin meminta informasi tentang produk-produk perusahaan"
                ],
                'answer' => 2
            ],
            [
                'q' => "Langkah pertama saat menghadapi pelanggan yang marah adalah...",
                'options' => [
                    "Langsung memberikan solusi",
                    "Mendengarkan dengan seksama tanpa menyela",
                    "Menjelaskan kebijakan perusahaan terlebih dahulu",
                    "Menutup panggilan"
                ],
                'answer' => 1
            ],
            [
                'q' => "Ketika pelanggan menjelaskan masalahnya, hal yang sebaiknya Anda lakukan adalah...",
                'options' => [
                    "Mendengarkan pelanggan",
                    "Menangkap apa yang diinginkan pelanggan",
                    "Memberikan penjelasan bila perlu waktu untuk menyelesaikan",
                    "Semua benar"
                ],
                'answer' => 3
            ],
            [
                'q' => "Jika pelanggan bisa memperbaiki sendiri masalahnya, apa tindakan terbaik Anda?",
                'options' => [
                    "Memberi panduan langkah-langkah dengan sopan",
                    "Menyuruh pelanggan menunggu teknisi",
                    "Mengabaikan permintaan pelanggan",
                    "Meminta pelanggan menghubungi lain waktu"
                ],
                'answer' => 0
            ],
            [
                'q' => "Apa arti komitmen waktu dalam pelayanan pelanggan?",
                'options' => [
                    "Selalu memberikan janji tanpa batas waktu",
                    "Menepati waktu yang sudah dijanjikan kepada pelanggan",
                    "Tidak perlu menyebut waktu secara pasti",
                    "Membiarkan pelanggan menunggu"
                ],
                'answer' => 1
            ]
        ];

        foreach ($questionsCS as $q) {
            Question::create([
                'exam_id' => $examCS->id,
                'question_text' => $q['q'],
                'options' => $q['options'],
                'correct_answer' => $q['answer']
            ]);
        }

        // --- Likert Exam ---
        $examLikert = Exam::create([
            'title' => 'Kuesioner Skala Likert',
            'slug' => 'skala-likert',
            'description' => 'Survei sikap dan perilaku.',
            'type' => 'likert',
            'duration_minutes' => 10
        ]);

        $questionsLikert = [
            "Apakah dalam melaksanakan penugasan anda selaku staff Customer Service diperlukan empati?",
            "Anda sangat kesal dengan kata-kata pelanggan yang tengah menelepon anda. Bolehkah anda menunjukkan kekesalan anda tersebut dalam meresponnya?",
            "Staff Customer Service berperan sangat penting dalam mencerminkan citra (image) Perusahaan.",
            "Seorang Staff Customer Service wajib mengetahui hal-hal penanganan teknis standar terhadap produk-produk yang dibeli pelanggan.",
            "Artikulasi yang jelas wajib dimiliki oleh seorang staff Customer Service."
        ];

        $likertOptions = ["Sangat Setuju", "Setuju", "Netral", "Tidak Setuju", "Sangat Tidak Setuju"];

        foreach ($questionsLikert as $qText) {
            Question::create([
                'exam_id' => $examLikert->id,
                'question_text' => $qText,
                'options' => $likertOptions,
                'correct_answer' => null
            ]);
        }
    }
}
